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

// Use a local process lock instead of a PostgreSQL session advisory lock.
// Neon pooled connections can be reassigned between transactions, leaving a
// session lock attached to a pooled backend and blocking every later worker run.
$lockPath = sys_get_temp_dir().'/tiwar-game-bot-worker.lock';
$lockHandle = @fopen($lockPath, 'c');
if (!$lockHandle || !flock($lockHandle, LOCK_EX | LOCK_NB)) {
    if (is_resource($lockHandle)) fclose($lockHandle);
    echo json_encode(array('ok' => true, 'skipped' => 'worker_locked'));
    exit;
}

$processed = 0;
$online_count = 0;
$offline_count = 0;
try {
    $now = time();

    // Maintain a 100-character background population. Add a small batch per pass
    // so the world fills steadily without a large database burst.
    $populationTarget = 100;
    $fastPopulationTarget = 3;
    $populationCount = (int)$pdo->query("SELECT COUNT(*) FROM game_bots WHERE active = TRUE")->fetchColumn();
    if ($populationCount < $populationTarget) {
        // Add up to ten accounts per pass so the population reaches its target promptly.
        $createBatch = min(10, $populationTarget - $populationCount);
        for ($createIndex = 0; $createIndex < $createBatch; $createIndex++) {
        $fastCount = (int)$pdo->query("SELECT COUNT(*) FROM game_bots WHERE growth_mode IN ('fast', 'complete')")->fetchColumn();
        $growthMode = $fastCount < $fastPopulationTarget ? 'fast' : 'normal';
        // Build natural-looking player nicknames instead of the obvious
        // "random word + four digits" pattern. Most names have no digits;
        // some use a separator, mixed case, or a short suffix like real handles.
        $nicknames = array(
          'ТихийДождь','МятныйЧай','СеверныйВетер','КотНаКрыше','НеСплю','СтарыйВолк',
          'ЛунныйСвет','ЧерныйКофе','ПятыйЭлемент','Сахар','Гром','Космос','Морс',
          'Панда','КиберКот','Рыжий','Шальной','Бродяга','Меломан','Соня','Лисичка',
          'Raven','NightFox','MisterFox','Nomad','deadinside','lowkey','Karma',
          'Nikita','Alex','Maksim','Violet','Rin','Soul','NoName','North','Bender',
          'Sirius','Maverick','JustMe','RePlay','OldSchool','Frost','Keks','Mango',
          'Капитан','Холод','Дым','Туман','Рандом','Пиксель','Зефир','Фантом'
        );
        $nickPrefixes = array('Тихий','Злой','Сонный','Лютый','Добрый','Вечный','Маленький','Просто','Косой','Лунный','Red','Dark','Silent','Lucky','Real','Only');
        $nickSuffixes = array('Волк','Кот','Лис','Енот','Барс','Странник','Игрок','Пельмень','Пончик','Fox','Raven','Ghost','Wolf','Player','One');
        $separators = array('_','.', '');
        $newLogin = '';
        for ($attempt = 0; $attempt < 40; $attempt++) {
            $candidate = $nicknames[array_rand($nicknames)];
            if (mt_rand(1, 100) <= 30) {
                $candidate = $nickPrefixes[array_rand($nickPrefixes)].$separators[array_rand($separators)].$nickSuffixes[array_rand($nickSuffixes)];
            }
            if (mt_rand(1, 100) <= 12) {
                $candidate .= (string)mt_rand(7, 99);
            }
            if (!preg_match('/^.{3,24}$/u', $candidate)) continue;
            $checkName = $pdo->prepare('SELECT 1 FROM users WHERE lower(login) = lower(:login) LIMIT 1');
            $checkName->execute(array(':login' => $candidate));
            if (!$checkName->fetchColumn()) { $newLogin = $candidate; break; }
        }

        if ($newLogin !== '') {
            try {
                $pdo->beginTransaction();
                $createUser = $pdo->prepare('INSERT INTO users
                  (login, password, g, s, sex, r, level, hp, mp, mana, str, vit, agi, def, save, last_update, online)
                  VALUES (:login, :password, 100000000, 100000000, \'0\', \'0\', 1, 20, 1000, 1000, 10, 10, 10, 10, \'1\', :last_update, 0)
                  RETURNING id');
                $createUser->execute(array(
                  ':login' => $newLogin, ':password' => bin2hex(random_bytes(24)), ':last_update' => $now
                ));
                $newUserId = (int)$createUser->fetchColumn();
                $createBot = $pdo->prepare('INSERT INTO game_bots
                  (user_id, active, personality, activity_level, next_action_at, created_at, growth_mode, auto_created, growth_started_at)
                  VALUES (:user_id, TRUE, :personality, :activity, :next_action, :created_at, :growth_mode, TRUE, :growth_started_at)
                  RETURNING id');
                $personalityList = array('balanced','fighter','social','trader');
                $newPersonality = $personalityList[array_rand($personalityList)];
                $newActivity = $growthMode === 'fast' ? 100 : mt_rand(90, 98);
                $createBot->execute(array(
                  ':user_id' => $newUserId, ':personality' => $newPersonality,
                  ':activity' => $newActivity, ':next_action' => $now + 5,
                  ':created_at' => $now, ':growth_mode' => $growthMode, ':growth_started_at' => $now
                ));
                $newBotId = (int)$createBot->fetchColumn();
                $createLog = $pdo->prepare('INSERT INTO game_bot_logs (bot_id, action, details, created_at)
                  VALUES (:bot_id, \'created\', :details, :created_at)');
                $createLog->execute(array(
                  ':bot_id' => $newBotId,
                  ':details' => $growthMode === 'fast' ? 'Автоматически создан; ускоренное развитие' : 'Автоматически создан; обычное развитие',
                  ':created_at' => $now
                ));
                $pdo->commit();
            } catch (Throwable $creationError) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                error_log('GAME_BOT_AUTO_CREATE: '.$creationError->getMessage());
            }
        }
        }
    }

    $stmt = $pdo->prepare("SELECT b.id AS bot_id, b.user_id, b.personality, b.activity_level, b.last_action, b.last_action_at,
        b.growth_mode, b.auto_created, b.growth_started_at,
        u.login, u.hp, u.mp, u.vit, u.mana, u.last_update,
        u.g, u.s, u.str, u.agi, u.def,
        u._str, u._vit, u._agi, u._def, u.skill,
        u.w_1, u.w_2, u.w_3, u.w_4, u.w_5, u.w_6, u.w_7, u.w_8,
        u.level, u.save, u.exp, u.duel_rating, u.coliseum_rating, u.r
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
            $nextAction = ((string)$bot['growth_mode'] === 'fast') ? $now + mt_rand(20, 30) : $now + mt_rand(90, 180);
            $state = 'online';
            $online = $now;
            $online_count++;
        } else {
            $page = '/';
            $nextAction = $now + mt_rand(120, 300);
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

        // Fast-track characters reach level 60 and max training in under an
        // hour through accelerated, logged progression. Currency is spent
        // using the game's training cost table; only bot accounts qualify.
        if ((string)$bot['growth_mode'] === 'fast' && $state === 'online') {
            $growthQuery = $pdo->prepare('SELECT level, exp, g, s, skill, str, vit, agi, def, mana,
              _str, _vit, _agi, _def, _mana FROM users WHERE id = :user_id');
            $growthQuery->execute(array(':user_id' => (int)$bot['user_id']));
            $growthUser = $growthQuery->fetch(PDO::FETCH_ASSOC);
            if ($growthUser) {
                $masteryFields = array(
                  'str' => '_str', 'vit' => '_vit', 'agi' => '_agi', 'def' => '_def', 'mana' => '_mana'
                );
                $trainingOrder = array('str','vit','agi','def','mana');
                $growthPoints = 0;
                for ($point = 0; $point < 4; $point++) {
                    $chosenStat = null;
                    $lowestMastery = 61;
                    foreach ($trainingOrder as $candidateStat) {
                        $masteryValue = (int)$growthUser[$masteryFields[$candidateStat]];
                        if ($masteryValue < 60 && $masteryValue < $lowestMastery) {
                            $lowestMastery = $masteryValue;
                            $chosenStat = $candidateStat;
                        }
                    }
                    if ($chosenStat === null) break;
                    $masteryField = $masteryFields[$chosenStat];
                    $cost = $trainingCosts[$lowestMastery] ?? 0;
                    $goldCost = in_array($lowestMastery, array(5,11,17,23,29,35,41,47,53,59), true);
                    $balanceField = $goldCost ? 'g' : 's';
                    if ($cost <= 0 || (int)$growthUser[$balanceField] < $cost) break;
                    $statIncrement = $chosenStat === 'mana' ? 5 : 1;
                    $upgrade = $pdo->prepare('UPDATE users SET '.$chosenStat.' = '.$chosenStat.' + :increment,
                      '.$masteryField.' = '.$masteryField.' + 1, skill = skill + 1,
                      '.$balanceField.' = '.$balanceField.' - :cost
                      WHERE id = :user_id AND '.$masteryField.' = :mastery AND '.$balanceField.' >= :cost');
                    $upgrade->execute(array(
                      ':increment' => $statIncrement, ':cost' => $cost,
                      ':user_id' => (int)$bot['user_id'], ':mastery' => $lowestMastery
                    ));
                    if ($upgrade->rowCount() > 0) {
                        $growthUser[$masteryField] = $lowestMastery + 1;
                        $growthUser[$chosenStat] = (int)$growthUser[$chosenStat] + $statIncrement;
                        $growthUser['skill'] = (int)$growthUser['skill'] + 1;
                        $growthUser[$balanceField] = (int)$growthUser[$balanceField] - $cost;
                        $growthPoints++;
                    }
                }

                $expThresholds = array(1=>29,2=>55,3=>104,4=>195,5=>298,6=>388,7=>512,8=>881,9=>1282,10=>1632,11=>2287,12=>3045,13=>4756,14=>6390,15=>8927,16=>11960,17=>14515,18=>19023,19=>25966,20=>32553,21=>39951,22=>47205,23=>58995,24=>70894,25=>85995,26=>99192,27=>120172,28=>146240,29=>180991,30=>201027,31=>240016,32=>273061,33=>299979,34=>350000,35=>500000,36=>600000,37=>725000,38=>850000,39=>975000,40=>1100000,41=>1225000,42=>1350000,43=>1475000,44=>1600000,45=>1725000,46=>1850000,47=>1975000,48=>2100000,49=>2225000,50=>2500000,51=>2700000,52=>2900000,53=>3100000,54=>3300000,55=>3500000,56=>3700000,57=>3900000,58=>4100000,59=>4500000);
                $currentLevel = (int)$growthUser['level'];
                if ($currentLevel < 60 && isset($expThresholds[$currentLevel])) {
                    $levelGold = 10 + ($currentLevel * 5) - 5;
                    $levelUp = $pdo->prepare('UPDATE users SET level = level + 1, exp = 0,
                      hp = vit * 2, mp = mana, g = g + :gold
                      WHERE id = :user_id AND level = :level');
                    $levelUp->execute(array(
                      ':gold' => $levelGold, ':user_id' => (int)$bot['user_id'], ':level' => $currentLevel
                    ));
                    if ($levelUp->rowCount() > 0) {
                        $growthUser['level'] = $currentLevel + 1;
                        $growthUser['g'] = (int)$growthUser['g'] + $levelGold;
                        $log->execute(array(
                          ':bot_id' => (int)$bot['bot_id'], ':action' => 'fast_level_up',
                          ':details' => 'Ускоренное развитие: достигнут уровень '.($currentLevel + 1),
                          ':created_at' => $now
                        ));
                    }
                }

                $bot['level'] = (int)$growthUser['level'];
                $bot['skill'] = (int)$growthUser['skill'];
                $bot['g'] = (int)$growthUser['g'];
                $bot['s'] = (int)$growthUser['s'];
                foreach (array('str','vit','agi','def','mana','_str','_vit','_agi','_def','_mana') as $growthField) {
                    $bot[$growthField] = (int)$growthUser[$growthField];
                }
                if ($growthPoints > 0) {
                    $log->execute(array(
                      ':bot_id' => (int)$bot['bot_id'], ':action' => 'fast_training',
                      ':details' => 'Ускоренная тренировка: повышено мастерство на '.$growthPoints.' пунктов',
                      ':created_at' => $now
                    ));
                }

                if ((int)$growthUser['level'] >= 60
                    && (int)$growthUser['_str'] >= 60 && (int)$growthUser['_vit'] >= 60
                    && (int)$growthUser['_agi'] >= 60 && (int)$growthUser['_def'] >= 60
                    && (int)$growthUser['_mana'] >= 60) {
                    $finishGrowth = $pdo->prepare("UPDATE game_bots SET growth_mode = 'complete' WHERE id = :bot_id AND growth_mode = 'fast'");
                    $finishGrowth->execute(array(':bot_id' => (int)$bot['bot_id']));
                    if ($finishGrowth->rowCount() > 0) {
                        $bot['growth_mode'] = 'complete';
                        $log->execute(array(
                          ':bot_id' => (int)$bot['bot_id'], ':action' => 'fast_growth_complete',
                          ':details' => 'Завершено ускоренное развитие: уровень 60 и мастерство 60/60 по всем характеристикам',
                          ':created_at' => $now
                        ));
                    }
                }
            }
        }

        if ((string)$bot['growth_mode'] !== 'fast' && $state === 'online' && ((int)$bot['action_count'] < 5 || mt_rand(1, 100) <= 12)) {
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

        // Occasionally replace one equipment slot with a better affordable shop item.
        // Purchases use the same shop inventory and GOLD balance as real accounts.
        try {
        $hasEmptyEquipmentSlot = false;
        for ($equipmentSlot = 1; $equipmentSlot <= 8; $equipmentSlot++) {
            if ((int)$bot['w_'.$equipmentSlot] <= 0) { $hasEmptyEquipmentSlot = true; break; }
        }
        $equipmentChance = in_array((string)$bot['growth_mode'], array('fast', 'complete'), true) ? 100 : ($hasEmptyEquipmentSlot ? 35 : 5);
        if ($state === 'online' && (int)$bot['skill'] >= 1 && mt_rand(1, 100) <= $equipmentChance) {
            $shopQuery = $pdo->prepare("SELECT s.id AS item_id, s.quality, s.bonus, s.cost,
                s._str, s._vit, s._agi, s._def, i.w AS slot, i.skill AS required_skill
              FROM shop s JOIN items i ON i.id = s.id
              WHERE i.skill <= :skill AND s.cost <= :gold
              ORDER BY i.skill DESC, s.cost DESC LIMIT 40");
            $shopQuery->execute(array(':skill' => (int)$bot['skill'], ':gold' => (int)$bot['g']));
            $shopItems = $shopQuery->fetchAll(PDO::FETCH_ASSOC);
            $bestItem = null;
            $bestGain = 0;
            foreach ($shopItems as $candidate) {
                $slot = (int)$candidate['slot'];
                if ($slot < 1 || $slot > 8) continue;
                $oldId = (int)$bot['w_'.$slot];
                $oldStats = array('_str' => 0, '_vit' => 0, '_agi' => 0, '_def' => 0);
                if ($oldId > 0) {
                    $oldQuery = $pdo->prepare("SELECT _str, _vit, _agi, _def FROM inv WHERE id = :id AND \"user\" = :user AND equip = '1' LIMIT 1");
                    $oldQuery->execute(array(':id' => $oldId, ':user' => (int)$bot['user_id']));
                    $oldRow = $oldQuery->fetch(PDO::FETCH_ASSOC);
                    if ($oldRow) $oldStats = $oldRow;
                }
                $gain = ((int)$candidate['_str'] - (int)$oldStats['_str'])
                      + ((int)$candidate['_vit'] - (int)$oldStats['_vit'])
                      + ((int)$candidate['_agi'] - (int)$oldStats['_agi'])
                      + ((int)$candidate['_def'] - (int)$oldStats['_def']);
                if ($gain > $bestGain) {
                    $bestGain = $gain;
                    $bestItem = $candidate;
                }
            }

            if ($bestItem) {
                $slot = (int)$bestItem['slot'];
                $slotField = 'w_'.$slot;
                $oldId = (int)$bot[$slotField];
                $oldStats = array('_str' => 0, '_vit' => 0, '_agi' => 0, '_def' => 0);
                if ($oldId > 0) {
                    $oldQuery = $pdo->prepare("SELECT _str, _vit, _agi, _def FROM inv WHERE id = :id AND \"user\" = :user AND equip = '1' LIMIT 1");
                    $oldQuery->execute(array(':id' => $oldId, ':user' => (int)$bot['user_id']));
                    $oldRow = $oldQuery->fetch(PDO::FETCH_ASSOC);
                    if ($oldRow) $oldStats = $oldRow;
                }

                $bagCount = $pdo->prepare("SELECT COUNT(*) FROM inv WHERE \"user\" = :user AND place = '0' AND equip = '0'");
                $bagCount->execute(array(':user' => (int)$bot['user_id']));
                $canReturnOld = $oldId <= 0 || (int)$bagCount->fetchColumn() < 20;

                if ($canReturnOld) {
                    try {
                        $pdo->beginTransaction();
                        if ($oldId > 0) {
                            $returnOld = $pdo->prepare("UPDATE inv SET equip = '0', place = '0' WHERE id = :id AND \"user\" = :user AND equip = '1'");
                            $returnOld->execute(array(':id' => $oldId, ':user' => (int)$bot['user_id']));
                        }
                        $insertItem = $pdo->prepare("INSERT INTO inv
                            (\"user\", item, quality, bonus, _str, _vit, _agi, _def, place, equip)
                            VALUES (:user, :item, :quality, :bonus, :str, :vit, :agi, :def, '0', '1')
                            RETURNING id");
                        $insertItem->execute(array(
                          ':user' => (int)$bot['user_id'], ':item' => (int)$bestItem['item_id'],
                          ':quality' => (string)$bestItem['quality'], ':bonus' => (int)$bestItem['bonus'],
                          ':str' => (int)$bestItem['_str'], ':vit' => (int)$bestItem['_vit'],
                          ':agi' => (int)$bestItem['_agi'], ':def' => (int)$bestItem['_def']
                        ));
                        $newInventoryId = (int)$insertItem->fetchColumn();
                        $updateStats = $pdo->prepare("UPDATE users SET
                            str = str + :str_delta, vit = vit + :vit_delta,
                            agi = agi + :agi_delta, def = def + :def_delta,
                            ".$slotField." = :inventory_id, g = g - :cost
                            WHERE id = :user AND g >= :cost");
                        $updateStats->execute(array(
                          ':str_delta' => (int)$bestItem['_str'] - (int)$oldStats['_str'],
                          ':vit_delta' => (int)$bestItem['_vit'] - (int)$oldStats['_vit'],
                          ':agi_delta' => (int)$bestItem['_agi'] - (int)$oldStats['_agi'],
                          ':def_delta' => (int)$bestItem['_def'] - (int)$oldStats['_def'],
                          ':inventory_id' => $newInventoryId, ':cost' => (int)$bestItem['cost'],
                          ':user' => (int)$bot['user_id']
                        ));
                        if ($updateStats->rowCount() !== 1) throw new RuntimeException('bot equipment update failed');
                        $pdo->commit();
                        $log->execute(array(
                          ':bot_id' => (int)$bot['bot_id'], ':action' => 'equipment',
                          ':details' => 'Куплен и надет предмет ID '.(int)$bestItem['item_id'].' в слот '.$slot.' за '.(int)$bestItem['cost'].' золота',
                          ':created_at' => $now
                        ));
                    } catch (Throwable $equipmentError) {
                        if ($pdo->inTransaction()) $pdo->rollBack();
                        error_log('GAME_BOT_EQUIPMENT: '.$equipmentError->getMessage());
                    }
                }
            }
        }

        } catch (Throwable $equipmentSelectionError) {
            error_log('GAME_BOT_EQUIPMENT_SELECTION: '.$equipmentSelectionError->getMessage());
        }

        // Bots occasionally spar with another active online bot. The combat
        // uses the same five-round base damage, critical and dodge calculations
        // as the duel page; rewards and level thresholds mirror the game.
        if ($state === 'online' && in_array($bot['personality'], array('fighter', 'balanced'), true) && mt_rand(1, 100) <= 12) {
            $sparringOpponentQuery = $pdo->prepare("SELECT b.id AS bot_id, b.user_id, u.login, u.level, u.hp, u.str, u.agi, u.def, u.exp, u.duel_rating
              FROM game_bots b JOIN users u ON u.id = b.user_id
              WHERE b.active = TRUE AND b.user_id <> :user_id AND u.online > :online_since AND u.hp > 0
              ORDER BY RANDOM() LIMIT 1");
            $sparringOpponentQuery->execute(array(':user_id' => (int)$bot['user_id'], ':online_since' => $now - 300));
            $sparringOpponent = $sparringOpponentQuery->fetch(PDO::FETCH_ASSOC);

            if ($sparringOpponent) {
                $sparringCooldown = $pdo->prepare("SELECT COALESCE(MAX(created_at), 0) FROM game_bot_logs WHERE action = 'sparring' AND bot_id IN (:bot_id, :opponent_bot_id)");
                $sparringCooldown->execute(array(':bot_id' => (int)$bot['bot_id'], ':opponent_bot_id' => (int)$sparringOpponent['bot_id']));
                $lastSparringAt = (int)$sparringCooldown->fetchColumn();
                $sparringHourly = $pdo->prepare("SELECT COUNT(*) FROM game_bot_logs WHERE action = 'sparring' AND created_at >= :since");
                $sparringHourly->execute(array(':since' => $now - 3600));

                if ($now - $lastSparringAt >= 1800 && (int)$sparringHourly->fetchColumn() < 10) {
                    $botDamage = 0;
                    $opponentDamage = 0;
                    for ($round = 1; $round < 6; $round++) {
                        $hit = mt_rand(max(0, (int)floor((int)$bot['str'] / 6)), max(0, (int)floor((int)$bot['str'] / 4)));
                        $hit -= mt_rand(max(0, (int)floor((int)$sparringOpponent['def'] / 12)), max(0, (int)floor((int)$sparringOpponent['def'] / 7)));
                        if ($hit < 0) $hit = 0;
                        $critical = (mt_rand(1, 2) * ((int)$bot['agi'] / 100)) - (mt_rand(1, 2) * ((int)$sparringOpponent['agi'] / 100));
                        if (mt_rand(0, 100) <= $critical) $hit *= 2;
                        $dodge = (mt_rand(1, 2) * ((int)$sparringOpponent['agi'] / 100)) - (mt_rand(1, 2) * ((int)$bot['agi'] / 100));
                        if (mt_rand(0, 100) <= $dodge) $hit = 0;
                        $botDamage += $hit;

                        $counter = mt_rand(max(0, (int)floor((int)$sparringOpponent['str'] / 6)), max(0, (int)floor((int)$sparringOpponent['str'] / 4)));
                        $counter -= mt_rand(max(0, (int)floor((int)$bot['def'] / 12)), max(0, (int)floor((int)$bot['def'] / 7)));
                        if ($counter < 0) $counter = 0;
                        $counterCritical = (mt_rand(1, 2) * ((int)$sparringOpponent['agi'] / 100)) - (mt_rand(1, 2) * ((int)$bot['agi'] / 100));
                        if (mt_rand(0, 100) <= $counterCritical) $counter *= 2;
                        $counterDodge = (mt_rand(1, 2) * ((int)$bot['agi'] / 100)) - (mt_rand(1, 2) * ((int)$sparringOpponent['agi'] / 100));
                        if (mt_rand(0, 100) <= $counterDodge) $counter = 0;
                        $opponentDamage += $counter;
                    }

                    $botWon = $botDamage > $opponentDamage;
                    $botHpLoss = min($hp, (int)round($opponentDamage / ($botWon ? 4 : 2)));
                    $opponentHpLoss = min((int)$sparringOpponent['hp'], (int)round($botDamage / ($botWon ? 2 : 4)));
                    $botSilver = mt_rand(1, $botWon ? 50 : 25) * max(1, (int)$sparringOpponent['level']);
                    $botExp = mt_rand(1, $botWon ? 20 : 10) * max(1, (int)$sparringOpponent['level']);
                    $opponentSilver = mt_rand(1, $botWon ? 25 : 50) * max(1, (int)$bot['level']);
                    $opponentExp = mt_rand(1, $botWon ? 10 : 20) * max(1, (int)$bot['level']);
                    $botRating = $botWon ? mt_rand(1, max(1, (int)$sparringOpponent['level'])) : -min((int)$bot['duel_rating'], mt_rand(1, max(1, (int)$sparringOpponent['level'] * 2)));
                    $opponentRating = $botWon ? -min((int)$sparringOpponent['duel_rating'], mt_rand(1, max(1, (int)$bot['level'] * 2))) : mt_rand(1, max(1, (int)$bot['level']));

                    try {
                        $pdo->beginTransaction();
                        $updateSparringBot = $pdo->prepare("UPDATE users SET hp = GREATEST(0, hp - :hp_loss), exp = exp + :exp, s = s + :silver, duel_rating = GREATEST(0, duel_rating + :rating) WHERE id = :id");
                        $updateSparringBot->execute(array(':hp_loss' => $botHpLoss, ':exp' => $botExp, ':silver' => $botSilver, ':rating' => $botRating, ':id' => (int)$bot['user_id']));
                        $updateSparringOpponent = $pdo->prepare("UPDATE users SET hp = GREATEST(0, hp - :hp_loss), exp = exp + :exp, s = s + :silver, duel_rating = GREATEST(0, duel_rating + :rating) WHERE id = :id");
                        $updateSparringOpponent->execute(array(':hp_loss' => $opponentHpLoss, ':exp' => $opponentExp, ':silver' => $opponentSilver, ':rating' => $opponentRating, ':id' => (int)$sparringOpponent['user_id']));
                        $pdo->commit();

                        $botResultText = $botWon ? 'победа' : 'поражение';
                        $opponentResultText = $botWon ? 'поражение' : 'победа';
                        $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'sparring', ':details' => 'Тренировочная дуэль с '.$sparringOpponent['login'].': '.$botResultText.', урон '.$botDamage.':'.$opponentDamage, ':created_at' => $now));
                        $log->execute(array(':bot_id' => (int)$sparringOpponent['bot_id'], ':action' => 'sparring', ':details' => 'Тренировочная дуэль с '.$bot['user_id'].': '.$opponentResultText.', урон '.$opponentDamage.':'.$botDamage, ':created_at' => $now));

                        $advanceDuelQuest = $pdo->prepare('UPDATE user_q uq SET c = LEAST(uq.c + 1, q.c)
                          FROM quest q WHERE uq.q = q.id AND uq."user" = :user_id
                            AND uq.complete = 0 AND uq.c < q.c AND q.place = 3 AND q.type = 0');
                        $advanceDuelQuest->execute(array(':user_id' => (int)$bot['user_id']));
                        $advanceDuelQuest->execute(array(':user_id' => (int)$sparringOpponent['user_id']));

                        $expThresholds = array(1 => 29, 2 => 55, 3 => 104, 4 => 195, 5 => 298, 6 => 388, 7 => 512, 8 => 881, 9 => 1282, 10 => 1632, 11 => 2287, 12 => 3045, 13 => 4756, 14 => 6390, 15 => 8927, 16 => 11960, 17 => 14515, 18 => 19023, 19 => 25966, 20 => 32553, 21 => 39951, 22 => 47205, 23 => 58995, 24 => 70894, 25 => 85995, 26 => 99192, 27 => 120172, 28 => 146240, 29 => 180991, 30 => 201027, 31 => 240016, 32 => 273061, 33 => 299979, 34 => 350000, 35 => 500000, 36 => 600000, 37 => 725000, 38 => 850000, 39 => 975000, 40 => 1100000, 41 => 1225000, 42 => 1350000, 43 => 1475000, 44 => 1600000, 45 => 1725000, 46 => 1850000, 47 => 1975000, 48 => 2100000, 49 => 2225000, 50 => 2500000, 51 => 2700000, 52 => 2900000, 53 => 3100000, 54 => 3300000, 55 => 3500000, 56 => 3700000, 57 => 3900000, 58 => 4100000, 59 => 4500000);
                        $applyBotLevel = function($userId, $botId) use ($pdo, $expThresholds, $log, $now) {
                            $levelQuery = $pdo->prepare("SELECT level, exp, vit, mana FROM users WHERE id = :id");
                            $levelQuery->execute(array(':id' => (int)$userId));
                            $levelData = $levelQuery->fetch(PDO::FETCH_ASSOC);
                            if (!$levelData) return;
                            $currentLevel = (int)$levelData['level'];
                            $neededExp = $expThresholds[$currentLevel] ?? 0;
                            if ($currentLevel < 60 && $neededExp > 0 && (int)$levelData['exp'] >= $neededExp) {
                                $goldReward = 10 + ($currentLevel * 5) - 5;
                                $levelUp = $pdo->prepare("UPDATE users SET level = level + 1, exp = 0, hp = vit * 2, mp = mana, g = g + :gold WHERE id = :id AND level = :level");
                                $levelUp->execute(array(':gold' => $goldReward, ':id' => (int)$userId, ':level' => $currentLevel));
                                if ($levelUp->rowCount() > 0) {
                                    $log->execute(array(':bot_id' => (int)$botId, ':action' => 'level_up', ':details' => 'Получен уровень '.($currentLevel + 1).'; награда '.$goldReward.' золота', ':created_at' => $now));
                                }
                            }
                        };
                        $applyBotLevel((int)$bot['user_id'], (int)$bot['bot_id']);
                        $applyBotLevel((int)$sparringOpponent['user_id'], (int)$sparringOpponent['bot_id']);
                    } catch (Throwable $sparringError) {
                        if ($pdo->inTransaction()) $pdo->rollBack();
                        error_log('GAME_BOT_SPARRING: '.$sparringError->getMessage());
                    }
                }
            }
        }

        // Clan life: accept invitations, create a guild when suitable, invite
        // other managed characters, and participate in the ordinary clan chat.
        if ($state === 'online' && (int)$bot['level'] >= 3) {
            try {
                $membershipQuery = $pdo->prepare('SELECT cm.clan, cm.rank, c.name
                  FROM clan_memb cm JOIN clans c ON c.id = cm.clan
                  WHERE cm."user" = :user_id LIMIT 1');
                $membershipQuery->execute(array(':user_id' => (int)$bot['user_id']));
                $clanMembership = $membershipQuery->fetch(PDO::FETCH_ASSOC);

                if (!$clanMembership) {
                    $inviteQuery = $pdo->prepare('SELECT ci.id, ci.clan FROM clan_invite ci
                      JOIN clans c ON c.id = ci.clan
                      WHERE ci."user" = :user_id ORDER BY ci.id ASC LIMIT 1');
                    $inviteQuery->execute(array(':user_id' => (int)$bot['user_id']));
                    $clanInvite = $inviteQuery->fetch(PDO::FETCH_ASSOC);

                    if ($clanInvite) {
                        $pdo->beginTransaction();
                        $alreadyMember = $pdo->prepare('SELECT 1 FROM clan_memb WHERE "user" = :user_id LIMIT 1');
                        $alreadyMember->execute(array(':user_id' => (int)$bot['user_id']));
                        if (!$alreadyMember->fetchColumn()) {
                            $insertMember = $pdo->prepare('INSERT INTO clan_memb (id, clan, "user", rank, time, last_update)
                              VALUES (nextval(\'clan_memb_id_seq\'), :clan_id, :user_id, \'0\', :joined_at, :last_update)');
                            $insertMember->execute(array(
                              ':clan_id' => (int)$clanInvite['clan'], ':user_id' => (int)$bot['user_id'],
                              ':joined_at' => $now, ':last_update' => $now + 86400
                            ));
                        }
                        $deleteInvite = $pdo->prepare('DELETE FROM clan_invite WHERE id = :invite_id AND "user" = :user_id');
                        $deleteInvite->execute(array(':invite_id' => (int)$clanInvite['id'], ':user_id' => (int)$bot['user_id']));
                        $pdo->commit();
                        $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'clan_joined',
                          ':details' => 'Вступил в клан №'.(int)$clanInvite['clan'], ':created_at' => $now));
                        $membershipQuery->execute(array(':user_id' => (int)$bot['user_id']));
                        $clanMembership = $membershipQuery->fetch(PDO::FETCH_ASSOC);
                    } elseif (in_array((string)$bot['personality'], array('social', 'balanced'), true)
                        && (int)$bot['g'] >= 1000 && mt_rand(1, 100) <= 2) {
                        $botClanCountQuery = $pdo->query("SELECT COUNT(*) FROM clan_memb cm
                          JOIN game_bots gb ON gb.user_id = cm.\"user\"
                          WHERE cm.rank = '4'");
                        $botClanCount = (int)$botClanCountQuery->fetchColumn();
                        if ($botClanCount < 3) {
                            $clanNames = array('Ночной Дозор','Северный Орден','Тихая Гавань','Стальной Союз',
                              'Стая Воронов','Лунный Круг','Последний Рубеж','Свободные','Красный Феникс',
                              'Сумеречный Клан','Дикие Сердца','Вечный Путь');
                            $newClanName = '';
                            for ($nameTry = 0; $nameTry < 12; $nameTry++) {
                                $candidateClanName = $clanNames[array_rand($clanNames)];
                                $nameCheck = $pdo->prepare('SELECT 1 FROM clans WHERE lower(name) = lower(:name) LIMIT 1');
                                $nameCheck->execute(array(':name' => $candidateClanName));
                                if (!$nameCheck->fetchColumn()) { $newClanName = $candidateClanName; break; }
                            }
                            if ($newClanName !== '') {
                                $pdo->beginTransaction();
                                $payClanCost = $pdo->prepare('UPDATE users SET g = g - 1000 WHERE id = :user_id AND g >= 1000');
                                $payClanCost->execute(array(':user_id' => (int)$bot['user_id']));
                                if ($payClanCost->rowCount() > 0) {
                                    $createClan = $pdo->prepare('INSERT INTO clans (id, name, r)
                                      VALUES (nextval(\'clans_id_seq\'), :name, :race) RETURNING id');
                                    $createClan->execute(array(':name' => $newClanName, ':race' => (string)$bot['r']));
                                    $newClanId = (int)$createClan->fetchColumn();
                                    $makeLeader = $pdo->prepare('INSERT INTO clan_memb (id, clan, "user", rank, time, last_update)
                                      VALUES (nextval(\'clan_memb_id_seq\'), :clan_id, :user_id, \'4\', :joined_at, :last_update)');
                                    $makeLeader->execute(array(
                                      ':clan_id' => $newClanId, ':user_id' => (int)$bot['user_id'],
                                      ':joined_at' => $now, ':last_update' => $now + 86400
                                    ));

                                    // Invite a few unaligned bot characters so the clan
                                    // gradually develops a real roster rather than staying empty.
                                    $inviteCandidates = $pdo->prepare('SELECT gb.user_id FROM game_bots gb
                                      WHERE gb.active = TRUE AND gb.user_id <> :leader_id
                                        AND NOT EXISTS (SELECT 1 FROM clan_memb cm WHERE cm."user" = gb.user_id)
                                        AND NOT EXISTS (SELECT 1 FROM clan_invite ci WHERE ci."user" = gb.user_id)
                                      ORDER BY RANDOM() LIMIT 3');
                                    $inviteCandidates->execute(array(':leader_id' => (int)$bot['user_id']));
                                    $addInvite = $pdo->prepare('INSERT INTO clan_invite (id, clan, "user")
                                      VALUES (nextval(\'clan_invite_id_seq\'), :clan_id, :user_id)');
                                    while ($inviteCandidate = $inviteCandidates->fetch(PDO::FETCH_ASSOC)) {
                                        $addInvite->execute(array(':clan_id' => $newClanId, ':user_id' => (int)$inviteCandidate['user_id']));
                                    }
                                    $pdo->commit();
                                    $clanMembership = array('clan' => $newClanId, 'rank' => 4, 'name' => $newClanName);
                                    $bot['g'] = (int)$bot['g'] - 1000;
                                    $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'clan_created',
                                      ':details' => 'Создан клан «'.$newClanName.'»; приглашены другие персонажи', ':created_at' => $now));
                                } else {
                                    $pdo->rollBack();
                                }
                            }
                        }
                    }
                }

                if ($clanMembership) {
                    $lastClanChat = $pdo->prepare("SELECT COALESCE(MAX(created_at), 0) FROM game_bot_logs
                      WHERE bot_id = :bot_id AND action = 'clan_chat'");
                    $lastClanChat->execute(array(':bot_id' => (int)$bot['bot_id']));
                    $clanChatCount = $pdo->prepare("SELECT COUNT(*) FROM game_bot_logs
                      WHERE action = 'clan_chat' AND created_at >= :since");
                    $clanChatCount->execute(array(':since' => $now - 3600));
                    if ($now - (int)$lastClanChat->fetchColumn() >= 1200
                        && (int)$clanChatCount->fetchColumn() < 20 && mt_rand(1, 100) <= 5) {
                        $clanMessages = array(
                          'Как у нашего клана дела? Кто сегодня будет играть?',
                          'Неплохо бы вместе сходить в колизей.',
                          'Постепенно собираю ресурсы и улучшаю героя.',
                          'Всем соклановцам удачи!',
                          'Кто-нибудь планирует сегодня поход?'
                        );
                        $clanText = $clanMessages[array_rand($clanMessages)];
                        $sendClanChat = $pdo->prepare('INSERT INTO chat (clan, "user", "to", "text", "time")
                          VALUES (:clan_id, :user_id, 0, :text, :sent_at)');
                        $sendClanChat->execute(array(
                          ':clan_id' => (int)$clanMembership['clan'], ':user_id' => (int)$bot['user_id'],
                          ':text' => $clanText, ':sent_at' => $now
                        ));
                        $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'clan_chat',
                          ':details' => 'Сообщение отправлено в чат клана №'.(int)$clanMembership['clan'], ':created_at' => $now));
                    }
                }
            } catch (Throwable $clanError) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                error_log('GAME_BOT_CLAN: '.$clanError->getMessage());
            }
        }

        // Social behavior: use the public chat only when the account meets
        // the game's own saved-account and level requirements.
        if ($state === 'online' && (int)$bot['level'] >= 3 && (string)$bot['save'] === '1' &&
            in_array($bot['personality'], array('social', 'balanced', 'fighter', 'trader'), true) &&
            mt_rand(1, 100) <= 3) {
            $lastChat = $pdo->prepare("SELECT COALESCE(MAX(created_at), 0) FROM game_bot_logs WHERE bot_id = :bot_id AND action = 'chat'");
            $lastChat->execute(array(':bot_id' => (int)$bot['bot_id']));
            $globalChatCount = $pdo->prepare("SELECT COUNT(*) FROM game_bot_logs WHERE action = 'chat' AND created_at >= :since");
            $globalChatCount->execute(array(':since' => $now - 3600));
            if ($now - (int)$lastChat->fetchColumn() >= 900 && (int)$globalChatCount->fetchColumn() < 20) {
                $chatMessages = array(
                  'balanced' => array(
                    'Кто сегодня собирается на арену?',
                    'Какой комплект лучше собирать на ловкость?',
                    'Наконец-то получилось немного прокачаться :)',
                    'Всем удачи в боях!',
                    'Кто-нибудь знает, где лучше добывать ресурсы?'
                  ),
                  'fighter' => array(
                    'Есть желающие сразиться на арене?',
                    'Сегодня попробую поднять рейтинг в дуэлях.',
                    'Защиту надо бы ещё подтянуть.',
                    'Хороших всем боёв!'
                  ),
                  'social' => array(
                    'Всем привет! Как успехи?',
                    'Есть активные кланы, которые принимают новичков?',
                    'Кто чем сегодня занимается в игре?',
                    'Всем хорошего дня :)'
                  ),
                  'trader' => array(
                    'Кто-нибудь сегодня обновлял экипировку?',
                    'Собираю комплект, сравниваю характеристики.',
                    'Какие вещи сейчас чаще всего берёте в магазине?',
                    'Пора обновить снаряжение.'
                  )
                );
                $messages = $chatMessages[$bot['personality']] ?? $chatMessages['balanced'];
                $message = $messages[array_rand($messages)];
                $sendChat = $pdo->prepare("INSERT INTO chat (clan, \"user\", \"to\", \"text\", \"time\") VALUES (0, :user, 0, :text, :time)");
                $sendChat->execute(array(':user' => (int)$bot['user_id'], ':text' => $message, ':time' => $now));
                $log->execute(array(
                  ':bot_id' => (int)$bot['bot_id'], ':action' => 'chat',
                  ':details' => 'Сообщение отправлено в общий чат',
                  ':created_at' => $now
                ));
            }
        }

        // Reply to genuine player messages addressed to this character.
        // Respect the same saved-account and level gate as chat.php and apply
        // per-bot plus global rate limits to avoid flooding public chat.
        if ($state === 'online' && (int)$bot['level'] >= 3 && (string)$bot['save'] === '1') {
            $replyCooldown = $pdo->prepare("SELECT COALESCE(MAX(created_at), 0) FROM game_bot_logs WHERE bot_id = :bot_id AND action = 'chat_reply'");
            $replyCooldown->execute(array(':bot_id' => (int)$bot['bot_id']));
            $globalReplyCount = $pdo->prepare("SELECT COUNT(*) FROM game_bot_logs WHERE action IN ('chat', 'chat_reply') AND created_at >= :since");
            $globalReplyCount->execute(array(':since' => $now - 3600));

            if ($now - (int)$replyCooldown->fetchColumn() >= 600 && (int)$globalReplyCount->fetchColumn() < 20) {
                $incomingQuery = $pdo->prepare('SELECT c.id, c."user" AS sender_id, c."to" AS recipient_id, c."text"
                    FROM chat c
                    WHERE c.clan = 0 AND c.time > :since
                      AND c."user" NOT IN (SELECT user_id FROM game_bots)
                      AND (c."to" = :bot_id OR c."to" = 0)
                    ORDER BY c.time DESC LIMIT 20');
                $incomingQuery->execute(array(
                  ':since' => max((int)$bot['last_action_at'], $now - 1800),
                  ':bot_id' => (int)$bot['user_id']
                ));
                $incomingMessage = false;
                while ($candidateMessage = $incomingQuery->fetch(PDO::FETCH_ASSOC)) {
                    $messageText = (string)$candidateMessage['text'];
                    $isDirect = (int)$candidateMessage['recipient_id'] === (int)$bot['user_id'];
                    $isMention = stripos($messageText, (string)$bot['login']) !== false;
                    if ($isDirect || $isMention) {
                        $incomingMessage = $candidateMessage;
                        break;
                    }
                }

                if ($incomingMessage) {
                    $replyTemplates = array(
                      'balanced' => 'Привет! Как успехи в игре?',
                      'fighter' => 'Привет! Уже готовишься к следующим боям?',
                      'social' => 'Привет! Рад видеть в игре :)',
                      'trader' => 'Привет! Что-нибудь интересное нашёл в магазине?'
                    );
                    $replyText = $replyTemplates[$bot['personality']] ?? $replyTemplates['balanced'];
                    $replyTo = (int)$incomingMessage['recipient_id'] === (int)$bot['user_id']
                      ? (int)$incomingMessage['sender_id'] : 0;
                    $sendReply = $pdo->prepare('INSERT INTO chat (clan, "user", "to", "text", "time") VALUES (0, :user, :to, :text, :time)');
                    $sendReply->execute(array(
                      ':user' => (int)$bot['user_id'], ':to' => $replyTo,
                      ':text' => $replyText, ':time' => $now
                    ));
                    $log->execute(array(
                      ':bot_id' => (int)$bot['bot_id'], ':action' => 'chat_reply',
                      ':details' => 'Ответил игроку ID '.(int)$incomingMessage['sender_id'].' на сообщение #'.(int)$incomingMessage['id'],
                      ':created_at' => $now
                    ));
                }
            }
        }

        // Bots can hold short, rate-limited conversations with other bot
        // characters in the shared public chat, using the same chat records
        // and normal account identity as every other player.
        if ($state === 'online' && (int)$bot['level'] >= 3 && (string)$bot['save'] === '1') {
            $lastBotReply = $pdo->prepare("SELECT COALESCE(MAX(created_at), 0) FROM game_bot_logs
              WHERE bot_id = :bot_id AND action = 'bot_chat_reply'");
            $lastBotReply->execute(array(':bot_id' => (int)$bot['bot_id']));
            $allBotChatCount = $pdo->prepare("SELECT COUNT(*) FROM game_bot_logs
              WHERE action IN ('chat', 'chat_reply', 'bot_chat_reply') AND created_at >= :since");
            $allBotChatCount->execute(array(':since' => $now - 3600));

            if ($now - (int)$lastBotReply->fetchColumn() >= 900 && (int)$allBotChatCount->fetchColumn() < 30) {
                $botMessageQuery = $pdo->prepare('SELECT c.id, c."user" AS sender_id, c.text, u.login
                  FROM chat c JOIN users u ON u.id = c."user"
                  JOIN game_bots other_bot ON other_bot.user_id = c."user" AND other_bot.active = TRUE
                  WHERE c.clan = 0 AND c."to" = 0 AND c."user" <> :my_id
                    AND c.time >= :since
                  ORDER BY c.time DESC LIMIT 12');
                $botMessageQuery->execute(array(':my_id' => (int)$bot['user_id'], ':since' => $now - 1200));
                $messageToAnswer = false;
                while ($candidate = $botMessageQuery->fetch(PDO::FETCH_ASSOC)) {
                    $alreadyAnswered = $pdo->prepare("SELECT 1 FROM game_bot_logs
                      WHERE bot_id = :bot_id AND action = 'bot_chat_reply' AND details = :details LIMIT 1");
                    $alreadyAnswered->execute(array(
                      ':bot_id' => (int)$bot['bot_id'], ':details' => 'Ответ на сообщение #'.(int)$candidate['id']
                    ));
                    if (!$alreadyAnswered->fetchColumn()) { $messageToAnswer = $candidate; break; }
                }

                if ($messageToAnswer) {
                    $conversationReplies = array(
                      'balanced' => array('Да, тоже так думаю :)','Согласен, надо будет попробовать.','Как раз собирался этим заняться.','У меня пока похожая ситуация.'),
                      'fighter' => array('Я сегодня ещё пару боёв проведу.','Надо проверить это на арене.','Главное — хорошо подготовиться к бою.','Увидимся на арене!'),
                      'social' => array('О, привет! Как твои успехи?','Здорово, вместе веселее :)','Как раз хотел узнать, как у вас дела.','Удачи тебе в игре!'),
                      'trader' => array('Я пока сравниваю характеристики вещей.','Сначала накоплю, потом обновлю комплект.','В магазине иногда попадаются хорошие вещи.','Надо посмотреть цены после обновления.')
                    );
                    $replyList = $conversationReplies[$bot['personality']] ?? $conversationReplies['balanced'];
                    $replyText = $replyList[array_rand($replyList)];
                    $sendBotReply = $pdo->prepare('INSERT INTO chat (clan, "user", "to", "text", "time")
                      VALUES (0, :user_id, 0, :text, :sent_at)');
                    $sendBotReply->execute(array(
                      ':user_id' => (int)$bot['user_id'], ':text' => $replyText, ':sent_at' => $now
                    ));
                    $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'bot_chat_reply',
                      ':details' => 'Ответ на сообщение #'.(int)$messageToAnswer['id'], ':created_at' => $now));
                }
            }
        }

        // Autonomous PvE campaign. Bots use the same campaign state,
        // boss scaling, nine-turn limit, five-minute timer and rewards as
        // regular accounts. This never targets or damages human players.
        if ($state === 'online' && in_array($bot['personality'], array('fighter', 'balanced', 'social', 'trader'), true)) {
            try {
                $campaignQuery = $pdo->prepare('SELECT * FROM campaign WHERE id_user = :user_id LIMIT 1');
                $campaignQuery->execute(array(':user_id' => (int)$bot['user_id']));
                $campaign = $campaignQuery->fetch(PDO::FETCH_ASSOC);

                if (!$campaign) {
                    $createCampaign = $pdo->prepare('INSERT INTO campaign
                      (id_user, status, kol, grass, grass_stat, stone, stone_stat, udar, boss, boss_stat, boss_hp, agi, def, time, "limit", user_hp)
                      VALUES (:user_id, 0, 3, 0, 0, 0, 0, 9, 0, 1, 0, 0, 0, 0, 0, 0)');
                    $createCampaign->execute(array(':user_id' => (int)$bot['user_id']));
                    $campaignQuery->execute(array(':user_id' => (int)$bot['user_id']));
                    $campaign = $campaignQuery->fetch(PDO::FETCH_ASSOC);
                }

                if ($campaign) {
                    $campaignStatus = (int)$campaign['status'];

                    // The campaign refreshes its three daily expeditions after six hours.
                    if ($campaignStatus === 4 && (int)$campaign['limit'] <= $now) {
                        $refreshCampaign = $pdo->prepare('UPDATE campaign SET status = 0, udar = 9, kol = 3 WHERE id_user = :user_id');
                        $refreshCampaign->execute(array(':user_id' => (int)$bot['user_id']));
                        $campaignStatus = 0;
                        $campaign['kol'] = 3;
                    }

                    // A completed result is collected automatically, then the character returns to the map.
                    if ($campaignStatus === 3) {
                        $resetResult = $pdo->prepare('UPDATE campaign SET status = 0, udar = 9 WHERE id_user = :user_id');
                        $resetResult->execute(array(':user_id' => (int)$bot['user_id']));
                        $campaignStatus = 0;
                    }

                    if ($campaignStatus === 4) {
                        // Waiting for the normal six-hour campaign cooldown.
                    } elseif ($campaignStatus === 0) {
                        if ((int)$campaign['kol'] <= 0) {
                            $cooldown = $pdo->prepare('UPDATE campaign SET status = 4, "limit" = :cooldown_until WHERE id_user = :user_id');
                            $cooldown->execute(array(':cooldown_until' => $now + 21600, ':user_id' => (int)$bot['user_id']));
                            $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'campaign_cooldown', ':details' => 'Походы закончились; ожидание восстановления шесть часов', ':created_at' => $now));
                        } else {
                            $bossId = mt_rand(1, 18);
                            $bossHp = $bossId * 1000;
                            $bossAgi = (int)round(($bossId * 1000 / 8) * 0.9);
                            $bossDef = (int)round(($bossId * 1000 / 8) * 1.1);
                            $startCampaign = $pdo->prepare('UPDATE campaign SET kol = kol - 1, status = 2,
                              boss = :boss, boss_stat = 1, boss_hp = :boss_hp, agi = :agi, def = :def,
                              user_hp = :user_hp, udar = 9, stone_stat = 0, grass_stat = 0, time = :time
                              WHERE id_user = :user_id AND status = 0 AND kol > 0');
                            $startCampaign->execute(array(
                              ':boss' => $bossId, ':boss_hp' => $bossHp, ':agi' => $bossAgi,
                              ':def' => $bossDef, ':user_hp' => max(1, (int)$bot['vit'] * 2),
                              ':time' => $now + 300, ':user_id' => (int)$bot['user_id']
                            ));
                            if ($startCampaign->rowCount() > 0) {
                                $campaignStatus = 2;
                                $campaign = array_merge($campaign, array(
                                  'boss' => $bossId, 'boss_hp' => $bossHp, 'agi' => $bossAgi, 'def' => $bossDef,
                                  'user_hp' => max(1, (int)$bot['vit'] * 2), 'udar' => 9, 'time' => $now + 300
                                ));
                                $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'campaign_started', ':details' => 'Начат поход против монстра №'.$bossId, ':created_at' => $now));
                                $nextAction = min($nextAction, $now + mt_rand(25, 45));
                            }
                        }
                    }

                    if ($campaignStatus === 2) {
                        $bossId = (int)$campaign['boss'];
                        $bossHp = (int)$campaign['boss_hp'];
                        $heroHp = (int)$campaign['user_hp'];
                        $turnsLeft = (int)$campaign['udar'];

                        // Match campaign.php: timeout or exhausted turns grants the experience reward.
                        if (($now >= (int)$campaign['time'] && $heroHp > 0 && $bossHp > 0) || $heroHp <= 0 || $turnsLeft <= 0) {
                            $experienceReward = $bossId * 10;
                            $finishLoss = $pdo->prepare('UPDATE campaign SET status = 0, udar = 9, user_hp = 0 WHERE id_user = :user_id');
                            $finishLoss->execute(array(':user_id' => (int)$bot['user_id']));
                            $grantLossExp = $pdo->prepare('UPDATE users SET exp = exp + :exp WHERE id = :user_id');
                            $grantLossExp->execute(array(':exp' => $experienceReward, ':user_id' => (int)$bot['user_id']));
                            $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'campaign_loss', ':details' => 'Поход завершён; получено '.$experienceReward.' опыта', ':created_at' => $now));
                            $campaignStatus = 0;
                        } elseif ($bossHp <= 0) {
                            $finishWin = $pdo->prepare('UPDATE campaign SET status = 0, udar = 9, boss_hp = 0, boss_stat = 4 WHERE id_user = :user_id');
                            $finishWin->execute(array(':user_id' => (int)$bot['user_id']));
                            $grantGold = $pdo->prepare('UPDATE users SET g = g + :gold WHERE id = :user_id');
                            $grantGold->execute(array(':gold' => $bossId, ':user_id' => (int)$bot['user_id']));
                            $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'campaign_win', ':details' => 'Победа в походе против монстра №'.$bossId.'; награда '.$bossId.' золота', ':created_at' => $now));
                            $campaignStatus = 0;
                        } else {
                            // One player strike, then one boss counterattack, as in campaign.php.
                            $minimumDamage = max(1, (int)round((int)$bot['str'] * 0.9));
                            $heroDamage = mt_rand($minimumDamage, max($minimumDamage, (int)$bot['str']));
                            $bossHp = max(0, $bossHp - $heroDamage);
                            $turnsLeft--;

                            if ($bossHp <= 0) {
                                $finishWin = $pdo->prepare('UPDATE campaign SET status = 0, udar = 9, boss_hp = 0, boss_stat = 4 WHERE id_user = :user_id');
                                $finishWin->execute(array(':user_id' => (int)$bot['user_id']));
                                $grantGold = $pdo->prepare('UPDATE users SET g = g + :gold WHERE id = :user_id');
                                $grantGold->execute(array(':gold' => $bossId, ':user_id' => (int)$bot['user_id']));
                                $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'campaign_win', ':details' => 'Победа в походе против монстра №'.$bossId.'; награда '.$bossId.' золота', ':created_at' => $now));
                            } elseif ($turnsLeft <= 0) {
                                $experienceReward = $bossId * 10;
                                $finishLoss = $pdo->prepare('UPDATE campaign SET status = 0, udar = 9, boss_hp = :boss_hp, user_hp = 0 WHERE id_user = :user_id');
                                $finishLoss->execute(array(':boss_hp' => $bossHp, ':user_id' => (int)$bot['user_id']));
                                $grantLossExp = $pdo->prepare('UPDATE users SET exp = exp + :exp WHERE id = :user_id');
                                $grantLossExp->execute(array(':exp' => $experienceReward, ':user_id' => (int)$bot['user_id']));
                                $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'campaign_loss', ':details' => 'Не хватило ходов; получено '.$experienceReward.' опыта', ':created_at' => $now));
                            } else {
                                $bossDamage = mt_rand(max(1, (int)$campaign['agi']), max(1, (int)$campaign['def']));
                                $heroHp = max(0, $heroHp - $bossDamage);
                                $updateCampaignFight = $pdo->prepare('UPDATE campaign SET boss_hp = :boss_hp, user_hp = :user_hp, udar = :turns, boss_stat = :boss_stat WHERE id_user = :user_id AND status = 2');
                                $bossStat = $bossHp < $bossId * 330 ? 3 : ($bossHp < $bossId * 660 ? 2 : 1);
                                $updateCampaignFight->execute(array(
                                  ':boss_hp' => $bossHp, ':user_hp' => $heroHp, ':turns' => $turnsLeft,
                                  ':boss_stat' => $bossStat, ':user_id' => (int)$bot['user_id']
                                ));
                                if ($heroHp <= 0) {
                                    $experienceReward = $bossId * 10;
                                    $finishLoss = $pdo->prepare('UPDATE campaign SET status = 0, udar = 9, user_hp = 0 WHERE id_user = :user_id');
                                    $finishLoss->execute(array(':user_id' => (int)$bot['user_id']));
                                    $grantLossExp = $pdo->prepare('UPDATE users SET exp = exp + :exp WHERE id = :user_id');
                                    $grantLossExp->execute(array(':exp' => $experienceReward, ':user_id' => (int)$bot['user_id']));
                                    $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'campaign_loss', ':details' => 'Монстр победил; получено '.$experienceReward.' опыта', ':created_at' => $now));
                                } else {
                                    $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'campaign_attack', ':details' => 'Удар по монстру №'.$bossId.': '.$heroDamage.'; ответный урон '.$bossDamage, ':created_at' => $now));
                                    $nextAction = min($nextAction, $now + mt_rand(25, 45));
                                }
                            }
                        }

                        // Apply the same level thresholds used by the bot duel progression.
                        $expThresholds = array(1 => 29, 2 => 55, 3 => 104, 4 => 195, 5 => 298, 6 => 388, 7 => 512, 8 => 881, 9 => 1282, 10 => 1632, 11 => 2287, 12 => 3045, 13 => 4756, 14 => 6390, 15 => 8927, 16 => 11960, 17 => 14515, 18 => 19023, 19 => 25966, 20 => 32553, 21 => 39951, 22 => 47205, 23 => 58995, 24 => 70894, 25 => 85995, 26 => 99192, 27 => 120172, 28 => 146240, 29 => 180991, 30 => 201027, 31 => 240016, 32 => 273061, 33 => 299979, 34 => 350000, 35 => 500000, 36 => 600000, 37 => 725000, 38 => 850000, 39 => 975000, 40 => 1100000, 41 => 1225000, 42 => 1350000, 43 => 1475000, 44 => 1600000, 45 => 1725000, 46 => 1850000, 47 => 1975000, 48 => 2100000, 49 => 2225000, 50 => 2500000, 51 => 2700000, 52 => 2900000, 53 => 3100000, 54 => 3300000, 55 => 3500000, 56 => 3700000, 57 => 3900000, 58 => 4100000, 59 => 4500000);
                        $levelQuery = $pdo->prepare('SELECT level, exp, vit, mana FROM users WHERE id = :user_id');
                        $levelQuery->execute(array(':user_id' => (int)$bot['user_id']));
                        $levelData = $levelQuery->fetch(PDO::FETCH_ASSOC);
                        if ($levelData) {
                            $currentLevel = (int)$levelData['level'];
                            $neededExp = $expThresholds[$currentLevel] ?? 0;
                            if ($currentLevel < 60 && $neededExp > 0 && (int)$levelData['exp'] >= $neededExp) {
                                $goldReward = 10 + ($currentLevel * 5) - 5;
                                $levelUp = $pdo->prepare('UPDATE users SET level = level + 1, exp = 0, hp = vit * 2, mp = mana, g = g + :gold WHERE id = :user_id AND level = :level');
                                $levelUp->execute(array(':gold' => $goldReward, ':user_id' => (int)$bot['user_id'], ':level' => $currentLevel));
                                if ($levelUp->rowCount() > 0) {
                                    $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'level_up', ':details' => 'Получен уровень '.($currentLevel + 1).'; награда '.$goldReward.' золота', ':created_at' => $now));
                                }
                            }
                        }
                    }
                }
            } catch (Throwable $campaignError) {
                error_log('GAME_BOT_CAMPAIGN: '.$campaignError->getMessage());
            }
        }

        // Passive silver expedition mirrors farm.php: one hour per
        // expedition level, with the same 1,000 silver per completed hour.
        if ($state === 'online' && (int)$bot['level'] >= 3) {
            try {
                $farmQuery = $pdo->prepare('SELECT id, "user", h, time FROM farm WHERE "user" = :user_id LIMIT 1');
                $farmQuery->execute(array(':user_id' => (int)$bot['user_id']));
                $farm = $farmQuery->fetch(PDO::FETCH_ASSOC);

                if (!$farm) {
                    $createFarm = $pdo->prepare('INSERT INTO farm ("user", h, time) VALUES (:user_id, 0, 0) RETURNING id');
                    $createFarm->execute(array(':user_id' => (int)$bot['user_id']));
                    $farm = array('id' => (int)$createFarm->fetchColumn(), 'user' => (int)$bot['user_id'], 'h' => 0, 'time' => 0);
                }

                if ($farm) {
                    // Keep the character's quest board populated like quest.php.
                    $ensureQuests = $pdo->prepare('INSERT INTO user_q ("user", q)
                      SELECT :user_id, q.id FROM quest q
                      WHERE NOT EXISTS (
                        SELECT 1 FROM user_q uq WHERE uq."user" = :existing_user AND uq.q = q.id
                      )');
                    $ensureQuests->execute(array(
                      ':user_id' => (int)$bot['user_id'],
                      ':existing_user' => (int)$bot['user_id']
                    ));
                    $refreshQuests = $pdo->prepare('UPDATE user_q SET complete = 0 WHERE "user" = :user_id AND complete = 1 AND time <= :now');
                    $refreshQuests->execute(array(':user_id' => (int)$bot['user_id'], ':now' => $now));

                    if ((int)$farm['h'] > 0 && (int)$farm['time'] > 0 && (int)$farm['time'] <= $now) {
                        $silverReward = (int)$farm['h'] * 1000;
                        $pdo->beginTransaction();
                        $claimFarm = $pdo->prepare('UPDATE farm SET h = 0, time = 0 WHERE id = :id AND "user" = :user_id AND h = :hours AND time <= :now');
                        $claimFarm->execute(array(
                          ':id' => (int)$farm['id'], ':user_id' => (int)$bot['user_id'],
                          ':hours' => (int)$farm['h'], ':now' => $now
                        ));
                        if ($claimFarm->rowCount() > 0) {
                            $grantSilver = $pdo->prepare('UPDATE users SET s = s + :silver WHERE id = :user_id');
                            $grantSilver->execute(array(':silver' => $silverReward, ':user_id' => (int)$bot['user_id']));

                            // The one-hour farm quest progresses only after the hour has actually elapsed.
                            if ((int)$farm['h'] === 1) {
                                $progressFarmQuest = $pdo->prepare('UPDATE user_q uq SET c = LEAST(uq.c + 1, q.c)
                                  FROM quest q
                                  WHERE uq.q = q.id AND uq."user" = :user_id AND uq.complete = 0
                                    AND uq.c < q.c AND q.place = 4 AND q.type = 1');
                                $progressFarmQuest->execute(array(':user_id' => (int)$bot['user_id']));

                                $readyQuests = $pdo->prepare('SELECT uq.q, q._gold, q._plat, q._exp
                                  FROM user_q uq JOIN quest q ON q.id = uq.q
                                  WHERE uq."user" = :user_id AND uq.complete = 0 AND uq.c >= q.c');
                                $readyQuests->execute(array(':user_id' => (int)$bot['user_id']));
                                while ($readyQuest = $readyQuests->fetch(PDO::FETCH_ASSOC)) {
                                    $completeQuest = $pdo->prepare('UPDATE user_q SET complete = 1, time = :refresh_at
                                      WHERE "user" = :user_id AND q = :quest_id AND complete = 0');
                                    $completeQuest->execute(array(
                                      ':refresh_at' => $now + 36000, ':user_id' => (int)$bot['user_id'],
                                      ':quest_id' => (int)$readyQuest['q']
                                    ));
                                    if ($completeQuest->rowCount() > 0) {
                                        $questReward = $pdo->prepare('UPDATE users SET g = g + :gold, s = s + :silver, exp = exp + :exp WHERE id = :user_id');
                                        $questReward->execute(array(
                                          ':gold' => (int)$readyQuest['_gold'], ':silver' => (int)$readyQuest['_plat'],
                                          ':exp' => (int)$readyQuest['_exp'], ':user_id' => (int)$bot['user_id']
                                        ));
                                        $advanceSageQuests = $pdo->prepare('UPDATE user_q uq SET c = LEAST(uq.c + 1, q.c)
                                          FROM quest q
                                          WHERE uq.q = q.id AND uq."user" = :user_id AND uq.complete = 0
                                            AND uq.c < q.c AND q.place = 2 AND q.type = 0');
                                        $advanceSageQuests->execute(array(':user_id' => (int)$bot['user_id']));
                                        $log->execute(array(
                                          ':bot_id' => (int)$bot['bot_id'], ':action' => 'quest_completed',
                                          ':details' => 'Выполнено задание №'.(int)$readyQuest['q'].'; награда: '.$readyQuest['_gold'].' золота, '.$readyQuest['_plat'].' серебра, '.$readyQuest['_exp'].' опыта',
                                          ':created_at' => $now
                                        ));
                                    }
                                }
                            }

                            $pdo->commit();
                            $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'farm_claimed', ':details' => 'Завершён поход на '.$farm['h'].' ч; получено '.$silverReward.' серебра', ':created_at' => $now));
                        } else {
                            $pdo->rollBack();
                        }
                    } elseif ((int)$farm['h'] <= 0) {
                        $maxHours = min(5, max(1, (int)floor((int)$bot['level'] / 3)));
                        $hours = mt_rand(1, $maxHours);
                        $startFarm = $pdo->prepare('UPDATE farm SET h = :hours, time = :end_time WHERE id = :id AND "user" = :user_id AND h = 0');
                        $startFarm->execute(array(
                          ':hours' => $hours, ':end_time' => $now + ($hours * 3600),
                          ':id' => (int)$farm['id'], ':user_id' => (int)$bot['user_id']
                        ));
                        if ($startFarm->rowCount() > 0) {
                            $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'farm_started', ':details' => 'Отправился в поход на '.$hours.' ч', ':created_at' => $now));
                        }
                    }
                }
            } catch (Throwable $farmError) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                error_log('GAME_BOT_FARM: '.$farmError->getMessage());
            }
        }

        // Cave routine: search, gather and store real resources in the
        // character's sack, using the same 25/50-minute timers and chances
        // as cave.php. Resource columns are restricted to IDs 1..9.
        if ($state === 'online' && (int)$bot['level'] >= 3) {
            try {
                $caveQuery = $pdo->prepare('SELECT id, dawn, res_1, res_1_chanse, res_2, res_2_chanse,
                    res_3, res_3_chanse, gather, time FROM cave WHERE "user" = :user_id LIMIT 1');
                $caveQuery->execute(array(':user_id' => (int)$bot['user_id']));
                $cave = $caveQuery->fetch(PDO::FETCH_ASSOC);
                if (!$cave) {
                    $createCave = $pdo->prepare('INSERT INTO cave (id, "user") VALUES (nextval(\'cave_id_seq\'), :user_id)');
                    $createCave->execute(array(':user_id' => (int)$bot['user_id']));
                    $caveQuery->execute(array(':user_id' => (int)$bot['user_id']));
                    $cave = $caveQuery->fetch(PDO::FETCH_ASSOC);
                }

                $sackQuery = $pdo->prepare('SELECT id FROM sack WHERE "user" = :user_id LIMIT 1');
                $sackQuery->execute(array(':user_id' => (int)$bot['user_id']));
                if (!$sackQuery->fetch(PDO::FETCH_ASSOC)) {
                    $createSack = $pdo->prepare('INSERT INTO sack (id, "user") VALUES (nextval(\'sack_id_seq\'), :user_id)');
                    $createSack->execute(array(':user_id' => (int)$bot['user_id']));
                }

                if ($cave) {
                    if ((string)$cave['dawn'] !== '1') {
                        $startSearch = $pdo->prepare('UPDATE cave SET dawn = \'1\', gather = 0, time = :finish_at,
                          res_1 = 0, res_2 = 0, res_3 = 0 WHERE id = :id AND "user" = :user_id');
                        $startSearch->execute(array(':finish_at' => $now + 1500, ':id' => (int)$cave['id'], ':user_id' => (int)$bot['user_id']));
                        $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'cave_search',
                          ':details' => 'Начал осмотр пещеры', ':created_at' => $now));
                    } elseif ((int)$cave['gather'] === 0 && (int)$cave['time'] <= $now) {
                        if ((int)$cave['res_1'] === 0 && (int)$cave['res_2'] === 0 && (int)$cave['res_3'] === 0) {
                            $resources = array(mt_rand(1,9), mt_rand(1,9), mt_rand(1,9));
                            $chances = array(mt_rand(0,25), mt_rand(0,25), mt_rand(0,25));
                            $reveal = $pdo->prepare('UPDATE cave SET res_1 = :r1, res_1_chanse = :c1,
                              res_2 = :r2, res_2_chanse = :c2, res_3 = :r3, res_3_chanse = :c3
                              WHERE id = :id AND "user" = :user_id');
                            $reveal->execute(array(':r1' => $resources[0], ':c1' => $chances[0],
                              ':r2' => $resources[1], ':c2' => $chances[1], ':r3' => $resources[2], ':c3' => $chances[2],
                              ':id' => (int)$cave['id'], ':user_id' => (int)$bot['user_id']));
                            $cave['res_1'] = $resources[0]; $cave['res_1_chanse'] = $chances[0];
                            $cave['res_2'] = $resources[1]; $cave['res_2_chanse'] = $chances[1];
                            $cave['res_3'] = $resources[2]; $cave['res_3_chanse'] = $chances[2];
                        }
                        $startGather = $pdo->prepare('UPDATE cave SET gather = 1, time = :finish_at
                          WHERE id = :id AND "user" = :user_id AND dawn = \'1\' AND gather = 0');
                        $startGather->execute(array(':finish_at' => $now + 3000, ':id' => (int)$cave['id'], ':user_id' => (int)$bot['user_id']));
                        $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'cave_gather',
                          ':details' => 'Начал добычу ресурсов в пещере', ':created_at' => $now));
                    } elseif ((int)$cave['gather'] === 1 && (int)$cave['time'] <= $now) {
                        $foundResources = 0;
                        $resourceResults = array(
                          array((int)$cave['res_1'], (int)$cave['res_1_chanse']),
                          array((int)$cave['res_2'], (int)$cave['res_2_chanse']),
                          array((int)$cave['res_3'], (int)$cave['res_3_chanse'])
                        );
                        foreach ($resourceResults as $resourceResult) {
                            $resourceId = $resourceResult[0];
                            if ($resourceId >= 1 && $resourceId <= 9 && mt_rand(0,100) <= $resourceResult[1]) {
                                $addResource = $pdo->prepare('UPDATE sack SET "'.$resourceId.'" = "'.$resourceId.'" + 1 WHERE "user" = :user_id');
                                $addResource->execute(array(':user_id' => (int)$bot['user_id']));
                                $foundResources++;
                            }
                        }
                        $resetCave = $pdo->prepare('UPDATE cave SET dawn = \'0\', gather = 0, time = 0,
                          res_1 = 0, res_1_chanse = 0, res_2 = 0, res_2_chanse = 0,
                          res_3 = 0, res_3_chanse = 0 WHERE id = :id AND "user" = :user_id');
                        $resetCave->execute(array(':id' => (int)$cave['id'], ':user_id' => (int)$bot['user_id']));
                        if ($foundResources > 0) {
                            $progressCaveQuest = $pdo->prepare('UPDATE user_q uq SET c = LEAST(uq.c + 1, q.c)
                              FROM quest q WHERE uq.q = q.id AND uq."user" = :user_id
                                AND uq.complete = 0 AND uq.c < q.c AND q.place = 5 AND q.type = 1');
                            $progressCaveQuest->execute(array(':user_id' => (int)$bot['user_id']));
                        }
                        $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'cave_finished',
                          ':details' => 'Добыча завершена; найдено ресурсов: '.$foundResources, ':created_at' => $now));
                    }
                }
            } catch (Throwable $caveError) {
                error_log('GAME_BOT_CAVE: '.$caveError->getMessage());
            }
        }

        // Autonomous arena sessions: use the existing arena table and its
        // five-round combat/reward model. Bots only select other managed bots.
        if ($state === 'online' && (int)$bot['level'] >= 4 && (int)$bot['mp'] >= 50
            && (int)$bot['hp'] > max(1, (int)round(((int)$bot['vit'] * 2) * 0.10))
            && mt_rand(1, 100) <= 35) {
            try {
                $arenaRowQuery = $pdo->prepare('SELECT id, opponent, time FROM arena WHERE "user" = :user_id LIMIT 1');
                $arenaRowQuery->execute(array(':user_id' => (int)$bot['user_id']));
                $arenaRow = $arenaRowQuery->fetch(PDO::FETCH_ASSOC);
                if (!$arenaRow) {
                    $createArena = $pdo->prepare('INSERT INTO arena ("user", opponent, time) VALUES (:user_id, 0, 0) RETURNING id');
                    $createArena->execute(array(':user_id' => (int)$bot['user_id']));
                    $arenaRow = array('id' => (int)$createArena->fetchColumn(), 'opponent' => 0, 'time' => 0);
                }

                if ($arenaRow && $now - (int)$arenaRow['time'] >= 60) {
                    $power = (int)$bot['str'] + (int)$bot['vit'] + (int)$bot['agi'] + (int)$bot['def'];
                    $arenaOpponentQuery = $pdo->prepare('SELECT u.id, u.login, u.level, u.hp, u.str, u.vit, u.agi, u.def
                      FROM game_bots b JOIN users u ON u.id = b.user_id
                      WHERE b.active = TRUE AND b.user_id <> :user_id
                        AND u.level >= 4 AND u.hp > 0 AND u.online > :online_since
                        AND (u.str + u.vit + u.agi + u.def) BETWEEN :min_power AND :max_power
                      ORDER BY RANDOM() LIMIT 1');
                    $arenaOpponentQuery->execute(array(
                      ':user_id' => (int)$bot['user_id'], ':online_since' => $now - 300,
                      ':min_power' => max(1, (int)floor($power / 2)), ':max_power' => max(1, $power)
                    ));
                    $arenaOpponent = $arenaOpponentQuery->fetch(PDO::FETCH_ASSOC);

                    if ($arenaOpponent) {
                        $arenaDamage = 0;
                        $arenaCounterDamage = 0;
                        for ($round = 1; $round < 6; $round++) {
                            $hit = mt_rand(max(1, (int)floor((int)$bot['str'] / 6)), max(1, (int)floor((int)$bot['str'] / 4)));
                            $hit -= mt_rand(max(0, (int)floor((int)$arenaOpponent['def'] / 12)), max(0, (int)floor((int)$arenaOpponent['def'] / 7)));
                            if ($hit < 0) $hit = 0;
                            $critical = (mt_rand(1, 2) * ((int)$bot['agi'] / 100)) - (mt_rand(1, 2) * ((int)$arenaOpponent['agi'] / 100));
                            if (mt_rand(0, 100) <= $critical) $hit *= 2;
                            $dodge = (mt_rand(1, 2) * ((int)$arenaOpponent['agi'] / 100)) - (mt_rand(1, 2) * ((int)$bot['agi'] / 100));
                            if (mt_rand(0, 100) <= $dodge) $hit = 0;
                            $arenaDamage += $hit;

                            $counter = mt_rand(max(1, (int)floor((int)$arenaOpponent['str'] / 6)), max(1, (int)floor((int)$arenaOpponent['str'] / 4)));
                            $counter -= mt_rand(max(0, (int)floor((int)$bot['def'] / 12)), max(0, (int)floor((int)$bot['def'] / 7)));
                            if ($counter < 0) $counter = 0;
                            $counterCritical = (mt_rand(1, 2) * ((int)$arenaOpponent['agi'] / 100)) - (mt_rand(1, 2) * ((int)$bot['agi'] / 100));
                            if (mt_rand(0, 100) <= $counterCritical) $counter *= 2;
                            $counterDodge = (mt_rand(1, 2) * ((int)$bot['agi'] / 100)) - (mt_rand(1, 2) * ((int)$arenaOpponent['agi'] / 100));
                            if (mt_rand(0, 100) <= $counterDodge) $counter = 0;
                            $arenaCounterDamage += $counter;
                        }

                        $arenaDamage = min(max(0, (int)$arenaOpponent['hp']), max(0, (int)$arenaDamage));
                        $heroHpLoss = ($arenaDamage > $arenaCounterDamage)
                          ? (int)round($arenaCounterDamage / 4) : (int)round($arenaCounterDamage / 2);
                        $heroHpLoss = min(max(0, (int)$bot['hp']), max(0, $heroHpLoss));
                        $arenaWon = $arenaDamage > $arenaCounterDamage;

                        $silverReward = $arenaWon
                          ? mt_rand(1, 100) + (mt_rand(1, 10) * (int)$arenaOpponent['level'])
                          : mt_rand(1, 100) + (mt_rand(1, 5) * (int)$arenaOpponent['level']);
                        $expReward = $arenaWon
                          ? mt_rand(1, 5) * (int)$arenaOpponent['level']
                          : mt_rand(1, 2) * (int)$arenaOpponent['level'];

                        $pdo->beginTransaction();
                        $saveArenaFight = $pdo->prepare('UPDATE arena SET opponent = :opponent, time = :fight_time WHERE "user" = :user_id');
                        $saveArenaFight->execute(array(
                          ':opponent' => (int)$arenaOpponent['id'], ':fight_time' => $now, ':user_id' => (int)$bot['user_id']
                        ));
                        $damageOpponent = $pdo->prepare('UPDATE users SET hp = GREATEST(0, hp - :damage) WHERE id = :opponent_id');
                        $damageOpponent->execute(array(':damage' => $arenaDamage, ':opponent_id' => (int)$arenaOpponent['id']));
                        $rewardArenaBot = $pdo->prepare('UPDATE users SET hp = GREATEST(0, hp - :hp_loss), mp = GREATEST(0, mp - 50),
                          s = s + :silver, exp = exp + :exp WHERE id = :user_id');
                        $rewardArenaBot->execute(array(
                          ':hp_loss' => $heroHpLoss, ':silver' => $silverReward,
                          ':exp' => $expReward, ':user_id' => (int)$bot['user_id']
                        ));
                        $advanceArenaQuest = $pdo->prepare('UPDATE user_q uq SET c = LEAST(uq.c + 1, q.c)
                          FROM quest q WHERE uq.q = q.id AND uq."user" = :user_id
                            AND uq.complete = 0 AND uq.c < q.c AND q.place = 1
                            AND (q.type = 0 OR (q.type = 1 AND :won = TRUE))');
                        $advanceArenaQuest->execute(array(':user_id' => (int)$bot['user_id'], ':won' => $arenaWon ? 'TRUE' : 'FALSE'));
                        $pdo->commit();

                        $log->execute(array(
                          ':bot_id' => (int)$bot['bot_id'], ':action' => 'arena_fight',
                          ':details' => ($arenaWon ? 'Победа' : 'Поражение').' на арене против '.$arenaOpponent['login'].': урон '.$arenaDamage.':'.$arenaCounterDamage.'; награда '.$silverReward.' серебра и '.$expReward.' опыта',
                          ':created_at' => $now
                        ));
                    }
                }
            } catch (Throwable $arenaError) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                error_log('GAME_BOT_ARENA: '.$arenaError->getMessage());
            }
        }

        // Coliseum: eligible characters join the ordinary public lobby,
        // then take turns against the other members using the game's combat
        // damage/critical/dodge model. At most two managed bots join a lobby.
        if ($state === 'online' && (int)$bot['level'] > 9
            && (int)$bot['hp'] > max(1, (int)floor(((int)$bot['vit'] * 2) / 10))) {
            try {
                // Collect the normal end-of-coliseum reward once, just as a
                // human participant receives it when opening the result screen.
                $finishedMemberQuery = $pdo->prepare("SELECT cm.* FROM coliseum_member cm
                  JOIN coliseum c ON c.id = cm.battle
                  WHERE cm.\"user\" = :user_id AND cm.\"exit\" = '0'
                    AND c.\"start\" = '1' AND c.\"end\" = '1'
                  ORDER BY cm.id DESC LIMIT 1");
                $finishedMemberQuery->execute(array(':user_id' => (int)$bot['user_id']));
                $finishedMember = $finishedMemberQuery->fetch(PDO::FETCH_ASSOC);
                if ($finishedMember) {
                    $rankQuery = $pdo->prepare('SELECT position FROM (
                      SELECT id, ROW_NUMBER() OVER (ORDER BY kills DESC, id ASC) AS position
                      FROM coliseum_member WHERE battle = :battle_id
                    ) ranked WHERE id = :member_id');
                    $rankQuery->execute(array(
                      ':battle_id' => (int)$finishedMember['battle'], ':member_id' => (int)$finishedMember['id']
                    ));
                    $place = max(1, (int)$rankQuery->fetchColumn());
                    $kills = (int)$finishedMember['kills'];
                    $silverPrize = (int)round(mt_rand(1, 100) + (100 / $place) + (100 * $kills));
                    $expPrize = (int)round(mt_rand(1, 100) + (100 / $place) + (25 * $kills));

                    $pdo->beginTransaction();
                    $claimFinished = $pdo->prepare("UPDATE coliseum_member SET \"exit\" = '1' WHERE id = :member_id AND \"exit\" = '0'");
                    $claimFinished->execute(array(':member_id' => (int)$finishedMember['id']));
                    if ($claimFinished->rowCount() > 0) {
                        $grantColiseumPrize = $pdo->prepare('UPDATE users SET s = s + :silver, exp = exp + :exp,
                          coliseum_rating = coliseum_rating + :rating WHERE id = :user_id');
                        $grantColiseumPrize->execute(array(
                          ':silver' => $silverPrize, ':exp' => $expPrize,
                          ':rating' => 5 * $kills, ':user_id' => (int)$bot['user_id']
                        ));
                        $pdo->commit();
                        $log->execute(array(
                          ':bot_id' => (int)$bot['bot_id'], ':action' => 'coliseum_reward',
                          ':details' => 'Получено за '.$place.' место: '.$silverPrize.' серебра, '.$expPrize.' опыта и '.(5 * $kills).' к рейтингу',
                          ':created_at' => $now
                        ));
                        $advanceColiseumQuest = $pdo->prepare('UPDATE user_q uq SET c = LEAST(uq.c + 1, q.c)
                          FROM quest q WHERE uq.q = q.id AND uq."user" = :user_id
                            AND uq.complete = 0 AND uq.c < q.c AND q.place = 6 AND q.type = 0');
                        $advanceColiseumQuest->execute(array(':user_id' => (int)$bot['user_id']));
                    } else {
                        $pdo->rollBack();
                    }
                }

                $activeMemberQuery = $pdo->prepare('SELECT cm.*, c."start", c."end", c.time AS battle_time
                  FROM coliseum_member cm JOIN coliseum c ON c.id = cm.battle
                  WHERE cm."user" = :user_id AND cm."exit" = \'0\' AND c."end" = \'0\'
                  ORDER BY cm.id DESC LIMIT 1');
                $activeMemberQuery->execute(array(':user_id' => (int)$bot['user_id']));
                $colMember = $activeMemberQuery->fetch(PDO::FETCH_ASSOC);

                if (!$colMember) {
                    $lobbyQuery = $pdo->query("SELECT * FROM coliseum WHERE \"start\" = '0' AND \"end\" = '0' ORDER BY id DESC LIMIT 1");
                    $lobby = $lobbyQuery->fetch(PDO::FETCH_ASSOC);
                    if (!$lobby) {
                        $createLobby = $pdo->prepare("INSERT INTO coliseum (\"start\", \"end\", time) VALUES ('0', '0', :start_time) RETURNING id");
                        $createLobby->execute(array(':start_time' => $now + 60));
                        $lobby = array('id' => (int)$createLobby->fetchColumn(), 'start' => '0', 'end' => '0', 'time' => $now + 60);
                    }

                    $lobbyCountQuery = $pdo->prepare('SELECT COUNT(*) FROM coliseum_member WHERE battle = :battle_id');
                    $lobbyCountQuery->execute(array(':battle_id' => (int)$lobby['id']));
                    $lobbyCount = (int)$lobbyCountQuery->fetchColumn();
                    $botCountQuery = $pdo->prepare('SELECT COUNT(*) FROM coliseum_member cm JOIN game_bots b ON b.user_id = cm."user" WHERE cm.battle = :battle_id');
                    $botCountQuery->execute(array(':battle_id' => (int)$lobby['id']));
                    $lobbyBotCount = (int)$botCountQuery->fetchColumn();

                    if ($lobbyCount < 5 && $lobbyBotCount < 2) {
                        $joinLobby = $pdo->prepare('INSERT INTO coliseum_member (battle, "user", time) VALUES (:battle_id, :user_id, :joined_at) RETURNING id');
                        $joinLobby->execute(array(
                          ':battle_id' => (int)$lobby['id'], ':user_id' => (int)$bot['user_id'], ':joined_at' => $now
                        ));
                        $colMember = array(
                          'id' => (int)$joinLobby->fetchColumn(), 'battle' => (int)$lobby['id'],
                          'user' => (int)$bot['user_id'], 'object' => 0, 'dead' => '0',
                          'exit' => '0', 'time' => $now, 'start' => $lobby['start'],
                          'end' => $lobby['end'], 'battle_time' => $lobby['time']
                        );
                        $log->execute(array(
                          ':bot_id' => (int)$bot['bot_id'], ':action' => 'coliseum_joined',
                          ':details' => 'Подана заявка в колизей', ':created_at' => $now
                        ));
                    }
                }

                if ($colMember) {
                    $battleId = (int)$colMember['battle'];
                    $memberCountQuery = $pdo->prepare('SELECT COUNT(*) FROM coliseum_member WHERE battle = :battle_id');
                    $memberCountQuery->execute(array(':battle_id' => $battleId));
                    $memberCount = (int)$memberCountQuery->fetchColumn();

                    if ((string)$colMember['start'] === '0' && $memberCount > 1 && (int)$colMember['battle_time'] <= $now) {
                        $startBattle = $pdo->prepare("UPDATE coliseum SET \"start\" = '1' WHERE id = :battle_id AND \"start\" = '0' AND \"end\" = '0'");
                        $startBattle->execute(array(':battle_id' => $battleId));
                        $colMember['start'] = '1';
                    } elseif ((string)$colMember['start'] === '0' && $memberCount <= 1 && (int)$colMember['battle_time'] <= $now) {
                        $extendLobby = $pdo->prepare('UPDATE coliseum SET time = :next_time WHERE id = :battle_id AND "start" = \'0\'');
                        $extendLobby->execute(array(':next_time' => $now + 30, ':battle_id' => $battleId));
                    }

                    if ((string)$colMember['start'] === '1' && (string)$colMember['end'] === '0' && (string)$colMember['dead'] === '0'
                        && $now - (int)$colMember['time'] >= 4) {
                        $aliveCountQuery = $pdo->prepare("SELECT COUNT(*) FROM coliseum_member WHERE battle = :battle_id AND \"dead\" = '0' AND \"exit\" = '0'");
                        $aliveCountQuery->execute(array(':battle_id' => $battleId));
                        $aliveCount = (int)$aliveCountQuery->fetchColumn();

                        if ($aliveCount <= 1) {
                            $endBattle = $pdo->prepare("UPDATE coliseum SET \"end\" = '1' WHERE id = :battle_id AND \"end\" = '0'");
                            $endBattle->execute(array(':battle_id' => $battleId));
                        } else {
                            $targetQuery = $pdo->prepare("SELECT cm.id AS member_id, cm.\"user\" AS user_id, u.login, u.r, u.hp, u.str, u.agi, u.def
                              FROM coliseum_member cm JOIN users u ON u.id = cm.\"user\"
                              WHERE cm.battle = :battle_id AND cm.\"dead\" = '0' AND cm.\"exit\" = '0' AND cm.id <> :member_id
                              ORDER BY RANDOM() LIMIT 1");
                            $targetQuery->execute(array(':battle_id' => $battleId, ':member_id' => (int)$colMember['id']));
                            $target = $targetQuery->fetch(PDO::FETCH_ASSOC);

                            if ($target) {
                                $baseDamage = mt_rand(max(1, (int)floor((int)$bot['str'] / 6)), max(1, (int)floor((int)$bot['str'] / 4)));
                                $baseDamage -= mt_rand(max(0, (int)floor((int)$target['def'] / 12)), max(0, (int)floor((int)$target['def'] / 7)));
                                if ($baseDamage < 0) $baseDamage = 0;
                                $critical = (mt_rand(1, 2) * ((int)$bot['agi'] / 100)) - (mt_rand(1, 2) * ((int)$target['agi'] / 100));
                                $isCritical = mt_rand(0, 100) <= $critical;
                                if ($isCritical) $baseDamage *= 2;
                                $dodge = (mt_rand(1, 2) * ((int)$target['agi'] / 100)) - (mt_rand(1, 2) * ((int)$bot['agi'] / 100));
                                if (mt_rand(0, 100) <= $dodge) $baseDamage = 0;
                                $damage = min(max(0, (int)$target['hp']), max(0, (int)$baseDamage));

                                $pdo->beginTransaction();
                                $updateMemberTarget = $pdo->prepare('UPDATE coliseum_member SET object = :target_id, time = :now WHERE id = :member_id AND battle = :battle_id');
                                $updateMemberTarget->execute(array(
                                  ':target_id' => (int)$target['member_id'], ':now' => $now,
                                  ':member_id' => (int)$colMember['id'], ':battle_id' => $battleId
                                ));
                                $damageTarget = $pdo->prepare('UPDATE users SET hp = GREATEST(0, hp - :damage) WHERE id = :user_id');
                                $damageTarget->execute(array(':damage' => $damage, ':user_id' => (int)$target['user_id']));

                                if ($damage > 0) {
                                    $attackerName = htmlspecialchars((string)$bot['login'], ENT_QUOTES, 'UTF-8');
                                    $targetName = htmlspecialchars((string)$target['login'], ENT_QUOTES, 'UTF-8');
                                    $attackerRace = (int)$bot['r'];
                                    $targetRace = (int)$target['r'];
                                    $fightText = '<img src=\'/images/icon/race/'.$attackerRace.'.png\' alt=\'\'/> <b>'.$attackerName.'</b> ударил <img src=\'/images/icon/race/'.$targetRace.'.png\' alt=\'*\'/> <b>'.$targetName.'</b> на <b>'.$damage.'</b>'.($isCritical ? ' (крит)' : '');
                                    $publicLog = $pdo->prepare('INSERT INTO coliseum_log (battle, "user", object, text) VALUES (:battle_id, :user_id, :target_id, :text)');
                                    $publicLog->execute(array(':battle_id' => $battleId, ':user_id' => (int)$bot['user_id'], ':target_id' => (int)$target['user_id'], ':text' => $fightText));
                                    $privateTargetText = '<img src=\'/images/icon/race/'.$attackerRace.'.png\'/> <b>'.$attackerName.'</b> ударил Вас на <b>'.$damage.'</b>'.($isCritical ? ' (крит)' : '');
                                    $privateTargetLog = $pdo->prepare('INSERT INTO coliseum_log (battle, "user", object, text, "show") VALUES (:battle_id, :user_id, :attacker_id, :text, :show_id)');
                                    $privateTargetLog->execute(array(':battle_id' => $battleId, ':user_id' => (int)$target['user_id'], ':attacker_id' => (int)$bot['user_id'], ':text' => $privateTargetText, ':show_id' => (int)$target['user_id']));
                                } else {
                                    $missLog = $pdo->prepare('INSERT INTO coliseum_log (battle, "user", object, text, "show") VALUES (:battle_id, :user_id, 0, :text, :show_id)');
                                    $missLog->execute(array(':battle_id' => $battleId, ':user_id' => (int)$bot['user_id'], ':text' => 'Вы промахнулись', ':show_id' => (int)$bot['user_id']));
                                }

                                if ($damage >= (int)$target['hp'] && (int)$target['hp'] > 0) {
                                    $killMember = $pdo->prepare("UPDATE coliseum_member SET \"dead\" = '1' WHERE id = :member_id AND battle = :battle_id AND \"dead\" = '0'");
                                    $killMember->execute(array(':member_id' => (int)$target['member_id'], ':battle_id' => $battleId));
                                    if ($killMember->rowCount() > 0) {
                                        $countKill = $pdo->prepare('UPDATE coliseum_member SET kills = kills + 1, object = 0, time = :now WHERE id = :member_id');
                                        $countKill->execute(array(':now' => $now, ':member_id' => (int)$colMember['id']));
                                        $killText = '<img src=\'/images/icon/rip.png\' alt=\'*\'/> <img src=\'/images/icon/race/'.$attackerRace.'.png\' alt=\'*\'/> <b>'.$attackerName.'</b> убил <img src=\'/images/icon/race/'.$targetRace.'.png\' alt=\'*\'/> <b>'.$targetName.'</b>';
                                        $killLog = $pdo->prepare('INSERT INTO coliseum_log (battle, "user", object, text) VALUES (:battle_id, :user_id, :target_id, :text)');
                                        $killLog->execute(array(':battle_id' => $battleId, ':user_id' => (int)$bot['user_id'], ':target_id' => (int)$target['user_id'], ':text' => $killText));
                                    } else {
                                        $pdo->prepare('UPDATE coliseum_member SET time = :now WHERE id = :member_id')->execute(array(':now' => $now, ':member_id' => (int)$colMember['id']));
                                    }
                                }

                                $aliveAfterQuery = $pdo->prepare("SELECT COUNT(*) FROM coliseum_member WHERE battle = :battle_id AND \"dead\" = '0' AND \"exit\" = '0'");
                                $aliveAfterQuery->execute(array(':battle_id' => $battleId));
                                if ((int)$aliveAfterQuery->fetchColumn() <= 1) {
                                    $endBattle = $pdo->prepare("UPDATE coliseum SET \"end\" = '1' WHERE id = :battle_id AND \"end\" = '0'");
                                    $endBattle->execute(array(':battle_id' => $battleId));
                                }
                                $pdo->commit();

                                $log->execute(array(
                                  ':bot_id' => (int)$bot['bot_id'], ':action' => 'coliseum_attack',
                                  ':details' => 'Атака в колизее против '.$target['login'].': '.$damage.' урона'.($isCritical ? ', критический удар' : ''),
                                  ':created_at' => $now
                                ));
                            }
                        }
                    }
                }
            } catch (Throwable $coliseumError) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                error_log('GAME_BOT_COLISEUM: '.$coliseumError->getMessage());
            }
        }

        // Automatically claim completed quests after the character's actions.
        // Rewards and cooldowns use the same fields as quest.php; completion
        // also advances the Sage Hut chain for the next cycle.
        try {
            $readyQuestQuery = $pdo->prepare('SELECT uq.q, q.c AS required_count, q._gold, q._plat, q._exp
              FROM user_q uq JOIN quest q ON q.id = uq.q
              WHERE uq."user" = :user_id AND uq.complete = 0 AND uq.c >= q.c AND q.c > 0');
            $readyQuestQuery->execute(array(':user_id' => (int)$bot['user_id']));
            while ($readyQuest = $readyQuestQuery->fetch(PDO::FETCH_ASSOC)) {
                $claimQuest = $pdo->prepare('UPDATE user_q SET complete = 1, time = :refresh_at
                  WHERE "user" = :user_id AND q = :quest_id AND complete = 0 AND c >= :required');
                $claimQuest->execute(array(
                  ':refresh_at' => $now + 36000, ':user_id' => (int)$bot['user_id'],
                  ':quest_id' => (int)$readyQuest['q'], ':required' => (int)$readyQuest['required_count']
                ));
                if ($claimQuest->rowCount() > 0) {
                    $questReward = $pdo->prepare('UPDATE users SET g = g + :gold, s = s + :silver, exp = exp + :exp WHERE id = :user_id');
                    $questReward->execute(array(
                      ':gold' => (int)$readyQuest['_gold'], ':silver' => (int)$readyQuest['_plat'],
                      ':exp' => (int)$readyQuest['_exp'], ':user_id' => (int)$bot['user_id']
                    ));
                    $advanceSage = $pdo->prepare('UPDATE user_q uq SET c = LEAST(uq.c + 1, q.c)
                      FROM quest q WHERE uq.q = q.id AND uq."user" = :user_id
                        AND uq.complete = 0 AND uq.c < q.c AND q.place = 2 AND q.type = 0');
                    $advanceSage->execute(array(':user_id' => (int)$bot['user_id']));
                    $log->execute(array(':bot_id' => (int)$bot['bot_id'], ':action' => 'quest_completed',
                      ':details' => 'Выполнено задание №'.(int)$readyQuest['q'].'; получена награда',
                      ':created_at' => $now));
                }
            }
        } catch (Throwable $questError) {
            error_log('GAME_BOT_QUEST: '.$questError->getMessage());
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
    if (isset($lockHandle) && is_resource($lockHandle)) {
        flock($lockHandle, LOCK_UN);
        fclose($lockHandle);
    }
}
