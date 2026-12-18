<?php
include './system/common.php';
include './system/functions.php';
include './system/user.php';
if (!$user) { header('Location: /'); exit; }
require_once __DIR__.'/system/pets.php';
pet_ensure_schema();
$owned=pet_owned_list((int)$user['id']);
$title='Питомец'; include './system/h.php';
?>
<div class='main'>
<div class='block_zero center'>Питомец</div>
<div class='mini-line'></div>
<div class='block_zero center'><img src='https://tiwar.ru/images/town/hd/petshop.jpg' alt='' style='display:block;width:100%;height:auto;'/></div>
<?php if($owned){ $row=$owned[0]; $catalog=pet_catalog(); $type=(int)$row['pet_type']; if(isset($catalog[$type])){ $pet=$catalog[$type]; ?>
<div class='mini-line'></div>
<div class='block_zero'>
<a href='/petshop/<?= (int)$row['id'] ?>/' style='display:block;color:inherit;text-decoration:none;'>
<img src='<?=pet_escape($pet['big'])?>' alt='' style='width:64px;height:64px;object-fit:contain;float:left;margin-right:8px;'/>
<img src='<?=pet_escape($pet['icon'])?>' alt=''/> <b><?=pet_escape($pet['name'])?></b><br/>
<?php foreach(['str'=>'Сила','vit'=>'Живучесть','agi'=>'Ловкость','def'=>'Защита','mana'=>'Мана'] as $stat=>$label){ ?>
<?=$label?>: <?=number_format((int)$row[$stat],0,'.',' ')?> · улучшение <?=$row['lvl_'.$stat]?><br/>
<?php } ?>
<span class='blue'>Открыть питомца и улучшить характеристики</span><div style='clear:both;'></div>
</a>
</div>
<?php } } else { ?>
<div class='mini-line'></div>
<div class='block_zero center'>У тебя пока нет питомца.</div>
<?php } ?>
<div class='mini-line'></div>
<div class='block_zero center'>Покупка новых питомцев временно закрыта: в доступном оригинальном файле не подтверждены цены и стартовые характеристики каталога. Я не стал назначать их наугад.</div>
</div>
<?php include './system/f.php'; ?>
