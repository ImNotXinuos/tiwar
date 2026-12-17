<?php
include './system/common.php';
include './system/functions.php';
include './system/user.php';
if (!$user) { header('Location: /'); exit; }
require_once __DIR__.'/system/pets.php';
pet_ensure_schema();
$catalog = pet_catalog();
$type = (int)($_GET['id'] ?? 0);
if (!isset($catalog[$type])) { header('Location: /petshop/'); exit; }
$petInfo = $catalog[$type];
$message = '';
$pdo = _legacy_pg_connect();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $action = (string)($_POST['pet_action'] ?? '');
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT * FROM player_pets WHERE user_id = :uid AND pet_type = :type FOR UPDATE');
        $stmt->execute([':uid'=>(int)$user['id'], ':type'=>$type]);
        $owned = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$owned) {
            $message = 'Сначала купите этого питомца.';
            $pdo->rollBack();
        } elseif ($action === 'main') {
            $pdo->prepare('UPDATE player_pets SET is_main = FALSE WHERE user_id = :uid')->execute([':uid'=>(int)$user['id']]);
            $pdo->prepare('UPDATE player_pets SET is_main = TRUE, updated_at = :now WHERE user_id = :uid AND pet_type = :type')->execute([':now'=>time(), ':uid'=>(int)$user['id'], ':type'=>$type]);
            $pdo->commit();
            header('Location: /pet/'.$type.'/'); exit;
        } elseif ($action === 'train') {
            $level = (int)$owned['level'];
            $cost = pet_training_cost($level);
            if ($cost === null) {
                $message = 'Стоимость следующей тренировки пока не определена.';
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
                    header('Location: /pet/'.$type.'/'); exit;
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
    $stmt->execute([':uid'=>(int)$user['id'], ':type'=>$type]);
    $owned = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
} catch (Throwable $e) { $owned = null; }
$level = $owned ? max(1,(int)$owned['level']) : 1;
$chance = round($petInfo['base_chance'] + ($level - 1) * 0.1, 1);
$bonus = 25 + max(0,$level - 1);
$nextCost = $owned ? pet_training_cost($level) : null;
$title = $petInfo['name'];
include './system/h.php';
?>
<div class='main'>
<div class='block_zero center'>
  <img src='<?=pet_escape($petInfo['big'])?>' alt='<?=pet_escape($petInfo['name'])?>' style='display:block;width:auto;max-width:100%;max-height:140px;object-fit:contain;margin:0 auto;'/><br/>
  <img src='<?=pet_escape($petInfo['icon'])?>' alt=''/> <b><?=pet_escape($petInfo['name'])?></b><br/>
  Уровень: <b><?=$level?></b><br/>
  <span class='dgreen'>+<?=$bonus?> к параметрам</span>
</div>
<div class='mini-line'></div>
<div class='block_zero'>
  <b><?=pet_escape($petInfo['skill_name'])?></b><br/>
  <?=pet_escape($petInfo['skill_desc'])?><br/>
  Шанс: <b><?=$chance?>%</b>
</div>
<?php if ($message !== '') { ?><div class='block_zero center'><?=pet_escape($message)?></div><?php } ?>
<div class='mini-line'></div>
<div class='block_zero center'>
<?php if (!$owned) { ?>
  <a class='btn' href='/petshop/'>Купить питомца в магазине</a>
<?php } else { ?>
  <?php if (!empty($owned['is_main'])) { ?><span class='green'>Основной питомец</span><br/><?php } else { ?>
  <form method='post'><button type='submit' name='pet_action' value='main'>Выбрать основным</button></form>
  <?php } ?>
  <?php if ($nextCost !== null) { ?>
  <form method='post'><button type='submit' name='pet_action' value='train'>Тренировать за <?=n_f($nextCost)?> серебра</button></form>
  <?php } else { ?>
  <span class='grey'>Стоимость следующей тренировки ещё не установлена.</span>
  <?php } ?>
<?php } ?>
  <div class='mb10'></div><a href='/petshop/'>К боевым питомцам</a>
</div>
</div>
<?php include './system/f.php'; ?>
