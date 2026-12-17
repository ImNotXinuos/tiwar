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
        u.hp, u.mp, u.vit, u.mana, u.last_update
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
