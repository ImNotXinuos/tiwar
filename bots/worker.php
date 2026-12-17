<?php
require_once __DIR__ . '/../system/common.php';

header('Content-Type: application/json; charset=utf-8');
$expected = getenv('BOT_WORKER_TOKEN') ?: '';
$provided = (string)($_POST['token'] ?? '');
if (PHP_SAPI !== 'cli' && ($expected === '' || $provided === '' || !hash_equals($expected, $provided))) {
    http_response_code(403);
    echo json_encode(array('ok' => false, 'error' => 'forbidden'));
    exit;
}

$pdo = _legacy_pg_connect();
if (!$pdo) {
    http_response_code(503);
    echo json_encode(array('ok' => false, 'error' => 'database_unavailable'));
    exit;
}

$lock = $pdo->query("SELECT pg_try_advisory_lock(7281946201)")->fetchColumn();
if (!$lock) {
    echo json_encode(array('ok' => true, 'skipped' => 'worker_locked'));
    exit;
}

$processed = 0;
$online_count = 0;
$offline_count = 0;
try {
    $now = time();
    $stmt = $pdo->prepare("SELECT b.id AS bot_id, b.user_id, b.personality, b.activity_level, b.last_action,
        u.hp, u.mp, u.vit, u.mana, u.last_update,
        u.g, u.s, u.str, u.agi, u.def,
        u._str, u._vit, u._agi, u._def, u.skill
      FROM game_bots b
      JOIN users u ON u.id = b.user_id
      WHERE b.active = TRUE AND b.next_action_at <= :now
      ORDER BY b.next_action_at ASC
      LIMIT 30");
    $stmt->execute(array(':now' => $now));
    $bots = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $onlinePages = array(
      'balanced' => array('/user/', '/arena/', '/rating/', '/shop/', '/online/'),
      'fighter' => array('/arena/', '/duel/', '/coliseum/', '/campaign/'),
      'social' => array('/chat/', '/forum/', '/clans/', '/online/'),
      'trader' => array('/shop/', '/trade/exchange/', '/rating/', '/user/')
    );

    $updateUser = $pdo->prepare("UPDATE users SET online = :online, self = :self, hp = :hp, mp = :mp, last_update = :last_update WHERE id = :id");
    $updateBot = $pdo->prepare("UPDATE game_bots SET next_action_at = :next_action, last_action_at = :last_action_at,
      action_count = action_count + 1, last_action = :last_action WHERE id = :id");
    $log = $pdo->prepare("INSERT INTO game_bot_logs (bot_id, action, details, created_at) VALUES (:bot_id, :action, :details, :created_at)");

    foreach ($bots as $bot) {
        $elapsed = max(0, $now - (int)$bot['last_update']);
        $regen = (int)floor($elapsed / 2);
        $maxHp = max(1, (int)$bot['vit'] * 2);
        $maxMp = max(0, (int)$bot['mana']);
        $hp = min($maxHp, max(0, (int)$bot['hp']) + $regen);
        $mp = min($maxMp, max(0, (int)$bot['mp']) + $regen);

        $wasOnline = ((string)$bot['last_action'] === 'online');
        if ($wasOnline) {
            $stayOnline = mt_rand(1, 100) <= max(10, (int)$bot['activity_level']);
        } else {
            $stayOnline = mt_rand(1, 100) <= (int)$bot['activity_level'];
        }

        if ($stayOnline) {
            $pageSet = $onlinePages[$bot['personality']] ?? $onlinePages['balanced'];
            $page = $pageSet[array_rand($pageSet)];
            $nextAction = $now + mt_rand(60, 180);
            $state = 'online';
            $online = $now;
            $online_count++;
        } else {
            $page = '/';
            $nextAction = $now + mt_rand(300, 1200);
            $state = 'offline';
            $online = $now - 600;
            $offline_count++;
        }

        $updateUser->execute(array(
          ':online' => $online, ':self' => $page, ':hp' => $hp, ':mp' => $mp,
          ':last_update' => $now, ':id' => (int)$bot['user_id']
        ));

        // Autonomous training follows the same 60-step mastery and currency
        // schedule as train.php. Only real bot accounts are processed here.
        $trainingCosts = array(
          200,400,600,800,1000,1,1600,3200,4800,6400,8000,10,
          2400,4800,7200,9600,12000,20,3200,7200,10800,14400,18000,40,
          3600,7200,10800,14400,18000,80,4800,9600,14400,19200,24000,160,
          5600,11200,16800,22400,28000,320,6400,12800,19200,25600,32000,640,
          7200,14400,21600,28800,36000,1280,5000,16000,24000,32000,40000,2560
        );
        if ($state === 'online' && ((int)$bot['action_count'] < 5 || mt_rand(1, 100) <= 12)) {
            $stats = array('str' => '_str', 'vit' => '_vit', 'agi' => '_agi', 'def' => '_def');
            $preferred = array(
              'fighter' => array('str', 'agi', 'def', 'vit'),
              'balanced' => array('vit', 'str', 'agi', 'def'),
              'social' => array('vit', 'agi', 'str', 'def'),
              'trader' => array('def', 'vit', 'str', 'agi')
            );
            $order = $preferred[$bot['personality']] ?? $preferred['balanced'];
            // Shuffle within the personality's preference order to avoid identical builds.
            $offset = array_rand($order);
            $orderedStats = array_merge(array_slice($order, $offset), array_slice($order, 0, $offset));
            foreach ($orderedStats as $stat) {
                $masteryField = $stats[$stat];
                $mastery = (int)$bot[$masteryField];
                if ($mastery >= 60) continue;
                $cost = $trainingCosts[$mastery] ?? 0;
                $goldCost = in_array($mastery, array(5,11,17,23,29,35,41,47,53,59), true);
                $balanceField = $goldCost ? 'g' : 's';
                if ($cost <= 0 || (int)$bot[$balanceField] < $cost) continue;

                $sql = "UPDATE users SET ".$stat." = ".$stat." + 1, ".$masteryField." = ".$masteryField." + 1, skill = skill + 1, ".$balanceField." = ".$balanceField." - :cost WHERE id = :id AND ".$masteryField." = :mastery AND ".$balanceField." >= :cost";
                $train = $pdo->prepare($sql);
                $train->execute(array(':cost' => $cost, ':id' => (int)$bot['user_id'], ':mastery' => $mastery));
                if ($train->rowCount() > 0) {
                    $log->execute(array(
                      ':bot_id' => (int)$bot['bot_id'],
                      ':action' => 'training',
                      ':details' => 'Повышена характеристика '.$stat.' до '.((int)$bot[$stat] + 1).'; потрачено '.$cost.' '.($goldCost ? 'золота' : 'серебра'),
                      ':created_at' => $now
                    ));
                    break;
                }
            }
        }

        $updateBot->execute(array(
          ':next_action' => $nextAction, ':last_action_at' => $now,
          ':last_action' => $state, ':id' => (int)$bot['bot_id']
        ));

        if ($state !== (string)$bot['last_action']) {
            $log->execute(array(
              ':bot_id' => (int)$bot['bot_id'],
              ':action' => $state,
              ':details' => $state === 'online' ? 'Начало игровой сессии' : 'Завершение игровой сессии',
              ':created_at' => $now
            ));
        }
        $processed++;
    }

    echo json_encode(array('ok' => true, 'processed' => $processed, 'online' => $online_count, 'offline' => $offline_count));
} catch (Throwable $e) {
    error_log('GAME_BOT_WORKER: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(array('ok' => false, 'error' => 'worker_failed'));
} finally {
    $pdo->query("SELECT pg_advisory_unlock(7281946201)");
}
