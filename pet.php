<?php
include './system/common.php';
include './system/functions.php';
include './system/user.php';
if (!$user) { header('Location: /'); exit; }
require_once __DIR__.'/system/pets.php';
pet_ensure_schema();
$catalog = pet_catalog();
$pdo = _legacy_pg_connect();
$recordId = (int)($_GET['record'] ?? 0);
$type = (int)($_GET['id'] ?? 0);
$ownerId = (int)($_GET['owner'] ?? 0);
if ($recordId > 0 && $pdo) {
    $recordLookup = $pdo->prepare('SELECT user_id, pet_type FROM player_pets WHERE id = :id LIMIT 1');
    $recordLookup->execute([':id'=>$recordId]);
    $recordPet = $recordLookup->fetch(PDO::FETCH_ASSOC);
    if (!$recordPet) { header('Location: /petshop/'); exit; }
    $ownerId = (int)$recordPet['user_id'];
    $type = (int)$recordPet['pet_type'];
}
if (!isset($catalog[$type])) { header('Location: /petshop/'); exit; }
$petInfo = $catalog[$type];
$message = '';
$displayOwnerId = $ownerId > 0 ? $ownerId : (int)$user['id'];
$canManage = ($ownerId === 0 || $ownerId === (int)$user['id']);
$actionRedirect = $recordId > 0 ? '/petshop/'.$recordId.'/' : '/pet/'.(int)$user['id'].'/'.$type.'/';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo && $canManage) {
    $action = (string)($_POST['pet_action'] ?? '');
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT * FROM player_pets WHERE user_id = :uid AND pet_type = :type FOR UPDATE');
        $stmt->execute([':uid'=>(int)$user['id'], ':type'=>$type]);
        $owned = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$owned && $action === 'buy') {
            $wallet = $pdo->prepare('SELECT g FROM users WHERE id = :uid FOR UPDATE');
            $wallet->execute([':uid'=>(int)$user['id']]);
            $gold = (int)$wallet->fetchColumn();
            if ($petInfo['price'] === null) {
                $message = 'Цена покупки этого питомца пока не подтверждена.';
                $pdo->rollBack();
            } elseif ($gold < (int)$petInfo['price']) {
                $message = 'Недостаточно золота для покупки питомца.';
                $pdo->rollBack();
            } else {
                $pdo->prepare('UPDATE users SET g = g - :price WHERE id = :uid AND g >= :price')->execute([':price'=>(int)$petInfo['price'], ':uid'=>(int)$user['id']]);
                $mainCheck = $pdo->prepare('SELECT COUNT(*) FROM player_pets WHERE user_id = :uid AND is_main = TRUE');
                $mainCheck->execute([':uid'=>(int)$user['id']]);
                $isMain = ((int)$mainCheck->fetchColumn() === 0);
                $mainSql = $isMain ? 'TRUE' : 'FALSE';
                $insert = $pdo->prepare("INSERT INTO player_pets (user_id, pet_type, level, is_main, created_at, updated_at) VALUES (:uid, :type, 1, $mainSql, :now, :now)");
                $insert->execute([':uid'=>(int)$user['id'], ':type'=>$type, ':now'=>time()]);
                $pdo->commit();
                header('Location: '.$actionRedirect); exit;
            }
        } elseif (!$owned) {
            $message = 'Сначала купите этого питомца.';
            $pdo->rollBack();
        } elseif ($action === 'main') {
            $pdo->prepare('UPDATE player_pets SET is_main = FALSE WHERE user_id = :uid')->execute([':uid'=>(int)$user['id']]);
            $pdo->prepare('UPDATE player_pets SET is_main = TRUE, updated_at = :now WHERE user_id = :uid AND pet_type = :type')->execute([':now'=>time(), ':uid'=>(int)$user['id'], ':type'=>$type]);
            $pdo->commit();
            header('Location: /pet/'.(int)$user['id'].'/'.$type.'/'); exit;
        } elseif ($action === 'train') {
            $level = min(80, max(1, (int)$owned['level']));
            $cost = pet_training_cost($level);
            if ($cost === null) {
                $message = 'Питомец достиг максимального 80 уровня.';
                $pdo->rollBack();
            } else {
                $wallet = $pdo->prepare('SELECT s FROM users WHERE id = :uid FOR UPDATE');
                $wallet->execute([':uid'=>(int)$user['id']]);
                $silver = (int)$wallet->fetchColumn();
                if ($silver < $cost) {
                    $message = 'Недостаточно серебра для тренировки.';
                    $pdo->rollBack();
                } else {
                    $pdo->prepare('UPDATE users SET s = s - :cost WHERE id = :uid AND s >= :cost')->execute([':cost'=>$cost, ':uid'=>(int)$user['id']]);
                    $pdo->prepare('UPDATE player_pets SET level = level + 1, updated_at = :now WHERE user_id = :uid AND pet_type = :type')->execute([':now'=>time(), ':uid'=>(int)$user['id'], ':type'=>$type]);
                    $pdo->commit();
                    header('Location: /pet/'.(int)$user['id'].'/'.$type.'/'); exit;
                }
            }
        } else {
            $pdo->rollBack();
        }
    } catch (Throwable $e) {
        if ($pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
        error_log('PET_ACTION_ERROR: '.$e->getMessage());
        $message = 'Не удалось выполнить действие. Средства не списаны.';
    }
}
$owned = null;
try {
    $stmt = $pdo->prepare('SELECT * FROM player_pets WHERE user_id = :uid AND pet_type = :type LIMIT 1');
    $stmt->execute([':uid'=>$displayOwnerId, ':type'=>$type]);
    $owned = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
} catch (Throwable $e) { $owned = null; }
$level = $owned ? min(80, max(1,(int)$owned['level'])) : 1;
$chance = pet_skill_chance(array_merge($petInfo, ['pet_type'=>$type, 'level'=>$level]));
$bonus = pet_parameter_bonus(array_merge($petInfo, ['pet_type'=>$type, 'level'=>$level]));
$imageOwner = mysql_fetch_array(mysql_query('SELECT sex,w_1,w_2,w_3,w_4,w_5,w_6,w_7,w_8 FROM users WHERE id = "'.(int)$displayOwnerId.'"'));
$petEquipment = [];
for ($slot = 1; $slot <= 8; $slot++) {
    $equippedId = (int)($imageOwner['w_'.$slot] ?? 0);
    $equippedRow = $equippedId > 0 ? mysql_fetch_array(mysql_query('SELECT item FROM inv WHERE user = "'.(int)$displayOwnerId.'" AND id = "'.$equippedId.'"')) : false;
    $petEquipment[] = (int)($equippedRow['item'] ?? 0);
}
$imageSex = (int)($imageOwner['sex'] ?? 0);
$petImageUrl = pet_image_url(array_merge($petInfo, ['pet_type'=>$type]), $imageSex, $petEquipment);
$nextCost = $owned ? pet_training_cost($level) : null;
$title = $petInfo['name'];
include './system/h.php';
?>
<div class='main'>
<div class='block_zero center'>
  <img src='<?=pet_escape($petImageUrl)?>' alt='<?=pet_escape($petInfo['name'])?>' onerror="this.onerror=null;this.src='<?=pet_escape($petInfo['big'])?>';" style='display:block;width:auto;max-width:100%;max-height:180px;object-fit:contain;margin:0 auto;'/><br/>
  <img src='<?=pet_escape($petInfo['icon'])?>' alt=''/> <b><?=pet_escape($petInfo['name'])?></b><br/>
  Уровень: <b><?=$level?></b><br/>
  <span class='dgreen'>+<?=$bonus?> к параметрам</span>
</div>
<div class='mini-line'></div>
<div class='mini-line'></div>
<div class='block_zero'>
<?php if (!empty($petInfo['skill_name']) && !empty($petInfo['skill_desc'])) { ?>
  <span class='blue'>Умение:</span> <img src='<?=pet_escape($petInfo['icon'])?>' alt=''/> <b><?=pet_escape($petInfo['skill_name'])?></b><br/>
  <?=pet_escape($petInfo['skill_desc'])?><br/>
  Шанс: <b><?=$chance?>%</b>
<?php } else { ?>
  <span class='blue'>Умение:</span> описание и шанс уточняются по оригинальной странице питомца.
<?php } ?>
</div>
<?php if ($message !== '') { ?><div class='block_zero center'><?=pet_escape($message)?></div><?php } ?>
<div class='mini-line'></div>
<div class='block_zero center'>
<?php if (!$canManage) { ?>
  <span class='grey'>Питомец игрока</span>
<?php } elseif (!$owned) { ?>
  <?php if ($petInfo['price'] !== null) { ?><form method='post'><button class='btn' type='submit' name='pet_action' value='buy'><span class='end'><span class='label'>Купить</span></span></button></form><br/><div class='grey'>Цена: <img src='/images/icon/gold.png' alt=''/> <?=n_f((int)$petInfo['price'])?> золота</div><?php } else { ?><div class='grey'>Цена покупки не указана в предоставленном HTML.</div><?php } ?>
<?php } else { ?>
  <?php if (!empty($owned['is_main'])) { ?><span class='green'>Основной питомец</span><br/><?php } else { ?>
  <form method='post'><button class='btn' type='submit' name='pet_action' value='main'><span class='end'><span class='label'>Выбрать основным</span></span></button></form>
  <?php } ?>
  <?php if ($level >= 80) { ?>
  <span class='green'>Максимальный уровень питомца — 80</span>
  <?php } elseif ($nextCost !== null) { ?>
  <form method='post'><button class='btn' type='submit' name='pet_action' value='train'><span class='end'><span class='label'>Тренировать за <?=n_f($nextCost)?> серебра</span></span></button></form>
  <?php } else { ?>
  <span class='grey'>Стоимость следующей тренировки ещё не установлена.</span>
  <?php } ?>
<?php } ?>
  <div class='mb10'></div><a href='<?= $displayOwnerId === (int)$user['id'] ? '/petshop/' : '/user/'.$displayOwnerId.'/' ?>'>К питомцам</a>
</div>
</div>
<?php include './system/f.php'; ?>
