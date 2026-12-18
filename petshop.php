<?php
include './system/common.php';
include './system/functions.php';
include './system/user.php';
if (!$user) { header('Location: /'); exit; }
require_once __DIR__.'/system/pets.php';
$title = 'Боевые питомцы';
pet_ensure_schema();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_pet'])) {
    $type = (int)($_POST['pet_type'] ?? 0);
    $catalog = pet_catalog();
    if (!isset($catalog[$type]) || $catalog[$type]['price'] === null) {
        $message = 'Неизвестный питомец.';
    } else {
        $pdo = _legacy_pg_connect();
        try {
            $pdo->beginTransaction();
            $check = $pdo->prepare('SELECT id FROM player_pets WHERE user_id = :uid AND pet_type = :type FOR UPDATE');
            $check->execute([':uid'=>(int)$user['id'], ':type'=>$type]);
            if ($check->fetch(PDO::FETCH_ASSOC)) {
                $message = 'Этот питомец уже есть у вас.';
                $pdo->rollBack();
            } else {
                $wallet = $pdo->prepare('SELECT g FROM users WHERE id = :uid FOR UPDATE');
                $wallet->execute([':uid'=>(int)$user['id']]);
                $balance = (int)$wallet->fetchColumn();
                if ($balance < (int)$catalog[$type]['price']) {
                    $message = 'Недостаточно золота для покупки питомца.';
                    $pdo->rollBack();
                } else {
                    $debit = $pdo->prepare('UPDATE users SET g = g - :cost WHERE id = :uid AND g >= :cost');
                    $debit->execute([':cost'=>(int)$catalog[$type]['price'], ':uid'=>(int)$user['id']]);
                    $mainCheck = $pdo->prepare('SELECT COUNT(*) FROM player_pets WHERE user_id = :uid AND is_main = TRUE');
                    $mainCheck->execute([':uid'=>(int)$user['id']]);
                    $isMain = ((int)$mainCheck->fetchColumn() === 0);
                    $insert = $pdo->prepare('INSERT INTO player_pets (user_id, pet_type, level, is_main, created_at, updated_at) VALUES (:uid, :type, 1, :main, :now, :now)');
                    $insert->execute([':uid'=>(int)$user['id'], ':type'=>$type, ':main'=>$isMain, ':now'=>time()]);
                    $pdo->commit();
                    header('Location: /petshop/'); exit;
                }
            }
        } catch (Throwable $e) {
            if ($pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
            error_log('PET_BUY_ERROR: '.$e->getMessage());
            $message = 'Не удалось купить питомца. Средства не списаны.';
        }
    }
}
$owned = [];
foreach (pet_owned_list((int)$user['id']) as $row) $owned[(int)$row['pet_type']] = $row;
$title = 'Боевые питомцы';
include './system/h.php';
?>
<div class='main'>
<div class='block_zero center'>Боевые питомцы:</div>
<div class='mini-line'></div>
<div class='block_zero center'><img src='https://tiwar.ru/images/town/hd/petshop.jpg' alt='' style='display:block;width:100%;height:auto;'/></div>
<div class='mini-line'></div>
<?php if ($message !== '') { ?><div class='block_zero center'><?=pet_escape($message)?></div><?php } ?>
<?php foreach (pet_catalog() as $id=>$pet) { $row=$owned[$id] ?? null; $detailUrl='/pet/'.(!empty($row) ? (int)$user['id'] : 0).'/'.$id.'/'; ?>
<div class='mini-line'></div>
<div class='block_zero'>
  <a href='<?=pet_escape($detailUrl)?>' style='display:block;color:inherit;text-decoration:none;min-height:56px;'>
    <img src='<?=pet_escape($pet['big'])?>' alt='<?=pet_escape($pet['name'])?>' style='width:56px;height:56px;object-fit:contain;float:left;margin-right:8px;'/>
    <img src='<?=pet_escape($pet['icon'])?>' alt=''/> <b><?=pet_escape($pet['name'])?></b><br/>
    <?php if ($row) { ?>
      Уровень: <b><?=((int)$row['level'])?></b><br/>
      <span class='dgreen'>+<?=pet_parameter_bonus(array_merge($row, ['pet_type'=>$id]))?> к параметрам</span><br/>
      <?=!empty($row['is_main']) ? "<span class='green'>Основной питомец</span>" : "<span class='blue'>Подробнее и выбрать основным</span>"?>
    <?php } else { ?>
      Уровень: 1<br/><span class='dgreen'>+<?=pet_parameter_bonus(['pet_type'=>$id,'level'=>1])?> к параметрам</span><br/>
    <?php } ?>
    <div style='clear:both;'></div>
  </a>
  <?php if (!$row) { ?>
  <div class='center'>
    <a class='btn' href='<?=pet_escape($detailUrl)?>'><span class='end'><span class='label'>Посмотреть</span></span></a>
  </div>
  <?php } ?>
</div>
<?php } ?>
<div class='mini-line'></div>
<div class='block_zero center'>Все питомцы дают параметры твоему герою. В бою действует умение только питомца, который выбран основным. Выбирай правильного питомца на бой.</div>
</div>
<?php include './system/f.php'; ?>
