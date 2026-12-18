<?php
include './system/common.php';
include './system/functions.php';
include './system/user.php';
if (!$user) { header('Location: /'); exit; }
require_once __DIR__.'/system/pets.php';
pet_ensure_schema();
$owned=pet_owned_list((int)$user['id']);
$catalog=pet_catalog();
$title='Питомцы'; include './system/h.php';
?>
<div class='main'>
<div class='block_zero center'>Питомцы (<?=count($owned)?>/6)</div>
<div class='mini-line'></div>
<div class='block_zero center'><img src='https://tiwar.ru/images/town/hd/petshop.jpg' alt='' style='display:block;width:100%;height:auto;'/></div>
<?php if($owned){ foreach($owned as $row){ $type=(int)$row['pet_type']; if(!isset($catalog[$type])) continue; $pet=$catalog[$type]; $level=max(1,(int)($row['pet_level'] ?? 1)); $bonus=(int)($row['all_bonus'] ?? 0); if($level>=80) $bonus=max($bonus,239); ?>
<div class='mini-line'></div>
<div class='block_zero'>
<a href='/petshop/<?= (int)$row['id'] ?>/' style='display:block;color:inherit;text-decoration:none;'>
<img src='<?=pet_escape($pet['big'])?>' alt='' style='width:64px;height:64px;object-fit:contain;float:left;margin-right:8px;'/>
<img src='<?=pet_escape($pet['icon'])?>' alt=''/> <b><?=pet_escape($pet['name'])?></b><br/>
Уровень питомца: <?=$level?>/80<br/>
Бонус ко всем параметрам: +<?=$bonus?><br/>
<span class='blue'>Открыть питомца</span><div style='clear:both;'></div>
</a>
</div>
<?php } } else { ?>
<div class='mini-line'></div><div class='block_zero center'>У тебя пока нет питомцев.</div>
<?php } ?>
<div class='mini-line'></div>
<div class='block_zero center'>
Все питомцы усиливают силу, живучесть, ловкость, защиту и ману.<br/>
Максимум: 6 питомцев. Каждый следующий стоит вдвое дороже предыдущего.
</div>
<div class='mini-line'></div>
<div class='block_zero center'><b>Другие питомцы</b><br/>Каждый следующий питомец стоит в два раза дороже предыдущего.</div>
<?php
$ownedTypes=[];
foreach($owned as $ownedRow) $ownedTypes[(int)$ownedRow['pet_type']]=true;
$nextCost=pet_purchase_cost(count($owned));
if(count($owned)<6){
  foreach($catalog as $petId=>$petInfo){
    if(isset($ownedTypes[(int)$petId])) continue;
?>
<div class='mini-line'></div>
<div class='block_zero'>
<a href='/pet/<?= (int)$petId ?>/' style='display:block;color:inherit;text-decoration:none;'>
<img src='<?=pet_escape($petInfo['big'])?>' alt='' style='width:64px;height:64px;object-fit:contain;float:left;margin-right:8px;'/>
<b><?=pet_escape($petInfo['name'])?></b><br/>
Цена: <?=number_format($nextCost,0,'.',' ')?> GOLD<br/>
<span class='blue'>Посмотреть и приобрести</span><div style='clear:both;'></div>
</a>
</div>
<?php
  }
} else {
  echo "<div class='mini-line'></div><div class='block_zero center'>Уже собрано 6 питомцев — это максимум.</div>";
}
?>
</div>
<?php include './system/f.php'; ?>