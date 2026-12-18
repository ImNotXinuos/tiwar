<?php
include './system/common.php';
include './system/functions.php';
include './system/user.php';
if (!$user) { header('Location: /'); exit; }
require_once __DIR__.'/system/pets.php';
pet_ensure_schema();
$catalog=pet_catalog();
$pdo=_legacy_pg_connect();
$recordId=(int)($_GET['record'] ?? 0);
$type=(int)($_GET['id'] ?? 0);
$ownerId=(int)($_GET['owner'] ?? 0);
if ($recordId>0 && $pdo) {
    $q=$pdo->prepare('SELECT user_id,pet_type FROM player_pets WHERE id=:id');
    $q->execute([':id'=>$recordId]); $r=$q->fetch(PDO::FETCH_ASSOC);
    if (!$r) { header('Location: /petshop/'); exit; }
    $ownerId=(int)$r['user_id']; $type=(int)$r['pet_type'];
}
if (!isset($catalog[$type])) { header('Location: /petshop/'); exit; }
$info=$catalog[$type]; $ownerId=$ownerId ?: (int)$user['id'];
$canManage=$ownerId===(int)$user['id']; $message='';
$petRecordId=$recordId;
$statNames=['str'=>'Сила','vit'=>'Живучесть','agi'=>'Ловкость','def'=>'Защита','mana'=>'Мана'];
$gains=['str'=>10,'vit'=>10,'agi'=>10,'def'=>10,'mana'=>6];
if ($_SERVER['REQUEST_METHOD']==='POST' && $pdo && $canManage) {
    $action=(string)($_POST['pet_action'] ?? '');
    try {
        $pdo->beginTransaction();
        if ($action==='buy') {
            $ownedRows=pet_owned_list($ownerId);
            if (count($ownedRows)>=6) {
                $message='У тебя уже есть максимальные 6 питомцев.';
                $pdo->rollBack();
            } else {
                foreach ($ownedRows as $ownedRow) {
                    if ((int)$ownedRow['pet_type']===$type) {
                        throw new RuntimeException('Pet type already owned');
                    }
                }
                $cost=pet_purchase_cost(count($ownedRows));
                $wallet=$pdo->prepare('SELECT g FROM users WHERE id=:uid FOR UPDATE');
                $wallet->execute([':uid'=>$ownerId]); $gold=(int)$wallet->fetchColumn();
                if ($gold<$cost) {
                    $message='Недостаточно GOLD. Нужно: '.number_format($cost,0,'.',' ').'.';
                    $pdo->rollBack();
                } else {
                    $debit=$pdo->prepare('UPDATE users SET g=g-:cost WHERE id=:uid AND g>=:cost');
                    $debit->execute([':cost'=>$cost,':uid'=>$ownerId]);
                    if ($debit->rowCount()!==1) throw new RuntimeException('Gold debit failed');
                    $insert=$pdo->prepare('INSERT INTO player_pets (user_id,pet_type,pet_level,all_bonus,level,is_main,created_at,updated_at) VALUES (:uid,:type,1,0,1,FALSE,:now,:now) RETURNING id');
                    $insert->execute([':uid'=>$ownerId,':type'=>$type,':now'=>time()]);
                    $newId=(int)$insert->fetchColumn();
                    $pdo->commit();
                    header('Location: /petshop/'.$newId.'/'); exit;
                }
            }
        } else {
        $q=$pdo->prepare('SELECT * FROM player_pets WHERE id=:pid AND user_id=:uid FOR UPDATE');
        $q->execute([':pid'=>$petRecordId,':uid'=>$ownerId]); $pet=$q->fetch(PDO::FETCH_ASSOC);
        if (!$pet) {
            $message='У тебя пока нет этого питомца.';
            $pdo->rollBack();
        } elseif ($action==='level_up') {
            $currentLevel=max(1,(int)($pet['pet_level'] ?? 1));
            if ($currentLevel>=80) {
                $message='Питомец уже достиг максимального 80-го уровня.';
                $pdo->rollBack();
            } else {
                $cost=pet_levelup_cost($currentLevel);
                $wallet=$pdo->prepare('SELECT g FROM users WHERE id=:uid FOR UPDATE');
                $wallet->execute([':uid'=>$ownerId]); $gold=(int)$wallet->fetchColumn();
                if ($gold<$cost) {
                    $message='Недостаточно GOLD. Нужно: '.number_format($cost,0,'.',' ').'.';
                    $pdo->rollBack();
                } else {
                    $debit=$pdo->prepare('UPDATE users SET g=g-:cost WHERE id=:uid AND g>=:cost');
                    $debit->execute([':cost'=>$cost,':uid'=>$ownerId]);
                    if ($debit->rowCount()!==1) throw new RuntimeException('Gold debit failed');
                    $newLevel=$currentLevel+1;
                    $newBonus=pet_level_bonus($newLevel);
                    $upd=$pdo->prepare('UPDATE player_pets SET pet_level=:level, all_bonus=:bonus, level=:level, updated_at=:now WHERE id=:pid AND user_id=:uid');
                    $upd->execute([':level'=>$newLevel,':bonus'=>$newBonus,':now'=>time(),':pid'=>$petRecordId,':uid'=>$ownerId]);
                    $pdo->commit();
                    header('Location: /petshop/'.$petRecordId.'/'); exit;
                }
            }
        } elseif ($action==='upgrade') {
            $stat=(string)($_POST['stat'] ?? '');
            if (!isset($gains[$stat])) { throw new RuntimeException('Invalid pet stat'); }
            $level=max(1,(int)$pet['lvl_'.$stat]);
            $cost=pet_upgrade_cost($level,$stat);
            $wallet=$pdo->prepare('SELECT g FROM users WHERE id=:uid FOR UPDATE');
            $wallet->execute([':uid'=>$ownerId]); $gold=(int)$wallet->fetchColumn();
            if ($gold<$cost) {
                $message='Недостаточно GOLD. Нужно: '.number_format($cost,0,'.',' ').'.';
                $pdo->rollBack();
            } else {
                $debit=$pdo->prepare('UPDATE users SET g=g-:cost WHERE id=:uid AND g>=:cost');
                $debit->execute([':cost'=>$cost,':uid'=>$ownerId]);
                if ($debit->rowCount()!==1) throw new RuntimeException('Gold debit failed');
                $gain=$gains[$stat];
                $upd=$pdo->prepare("UPDATE player_pets SET $stat=$stat+:gain, lvl_$stat=lvl_$stat+1, updated_at=:now WHERE id=:pid AND user_id=:uid");
                $upd->execute([':gain'=>$gain,':now'=>time(),':pid'=>$petRecordId,':uid'=>$ownerId]);
                $pdo->commit();
                header('Location: /pet/'.$ownerId.'/'.$type.'/'); exit;
            }
        } elseif ($action==='dismiss') {
            $pdo->prepare('DELETE FROM player_pets WHERE id=:pid AND user_id=:uid')->execute([':pid'=>$petRecordId,':uid'=>$ownerId]);
            $pdo->commit();
            header('Location: /petshop/'); exit;
        } else { $pdo->rollBack(); }
        }
    } catch (Throwable $e) {
        if ($pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
        error_log('PET_ACTION_ERROR: '.$e->getMessage());
        $message='Не удалось выполнить действие. Проверь баланс и попробуй ещё раз.';
    }
}
$q=$pdo->prepare('SELECT * FROM player_pets WHERE id=:pid AND user_id=:uid');
$q->execute([':pid'=>$petRecordId,':uid'=>$ownerId]); $owned=$q->fetch(PDO::FETCH_ASSOC) ?: null;
if (!$owned && $recordId===0) { $q=$pdo->prepare('SELECT * FROM player_pets WHERE user_id=:uid AND pet_type=:type'); $q->execute([':uid'=>$ownerId,':type'=>$type]); $owned=$q->fetch(PDO::FETCH_ASSOC) ?: null; }
$title=$info['name']; include './system/h.php';
?>
<div class='main'>
<div class='block_zero center'>
<img src='<?=pet_escape($info['detail_image'])?>' alt='' onerror="this.onerror=null;this.src='<?=pet_escape($info['big'])?>';" style='max-width:100%;max-height:180px;object-fit:contain;'/><br/>
<img src='<?=pet_escape($info['icon'])?>' alt=''/> <b><?=pet_escape($info['name'])?></b>
</div>
<?php if($message!==''){ ?><div class='block_zero center'><?=pet_escape($message)?></div><?php } ?>
<?php if($owned){ $petLevel=max(1,(int)($owned['pet_level'] ?? 1)); $petBonus=pet_level_bonus($petLevel); $nextLevelCost=$petLevel<80 ? pet_levelup_cost($petLevel) : 0; ?>
<div class='mini-line'></div>
<div class='block_zero'>
<b>Характеристики питомца</b><br/>Уровень: <?=$petLevel?>/80 · Бонус ко всем параметрам: +<?=$petBonus?><br/>
<?php if($petLevel<80){ ?><div class='mini-line'></div>
Следующий уровень: +<?=pet_level_bonus($petLevel+1)?> ко всем параметрам<br/>
<form method='post'><button class='btn' type='submit' name='pet_action' value='level_up'><span class='end'><span class='label'>Повысить уровень за <?=number_format($nextLevelCost,0,'.',' ')?> GOLD</span></span></button></form>
<?php } else { ?><b>Максимальный уровень достигнут.</b><br/><?php } ?>
<?php foreach($statNames as $stat=>$label){ $level=max(1,(int)$owned['lvl_'.$stat]); $cost=pet_upgrade_cost($level,$stat); ?>
<div class='mini-line'></div>
<?=$label?>: <b><?=number_format((int)$owned[$stat],0,'.',' ')?></b><br/>
Уровень улучшения: <?=$level?> · Следующее улучшение: +<?=$gains[$stat]?><br/>
<form method='post'><input type='hidden' name='stat' value='<?=$stat?>'/><button class='btn' type='submit' name='pet_action' value='upgrade'><span class='end'><span class='label'>Улучшить за <?=number_format($cost,0,'.',' ')?> GOLD</span></span></button></form>
<?php } ?>
</div>
<?php if($canManage){ ?>
<div class='mini-line'></div><div class='block_zero center'>
<form method='post' onsubmit="return confirm('Отказаться от питомца? Его бонусы будут сняты.');"><button class='btn' type='submit' name='pet_action' value='dismiss'><span class='end'><span class='label'>Отказаться от питомца</span></span></button></form>
</div>
<?php } ?>
<?php } elseif($canManage){ ?>
<div class='mini-line'></div><div class='block_zero center'>
Питомец ещё не приобретён.<br/>
<?php $purchaseCount=count(pet_owned_list((int)$user['id'])); $purchaseCost=pet_purchase_cost($purchaseCount); if($purchaseCount<6){ ?>
Цена: <?=number_format($purchaseCost,0,'.',' ')?> GOLD
<form method='post'><button class='btn' name='pet_action' value='buy' type='submit'><span class='end'><span class='label'>Купить питомца</span></span></button></form>
<?php } else { ?>Достигнут лимит — 6 питомцев.<?php } ?>
</div>
<?php } ?>
<div class='mini-line'></div><div class='block_zero center'><a href='<?= $canManage ? '/petshop/' : '/user/'.$ownerId.'/' ?>'>Назад</a></div>
</div>
<?php include './system/f.php'; ?>
