<?
    
    include './system/common.php';
    
 include './system/functions.php';
        
      include './system/user.php';
    
if(!$user) {

  header('location: /');
  exit;

}

$id = _string(_num($_GET['id']));
  if($id) {
    $i = mysql_query('SELECT * FROM `users` WHERE `id` = "'.$id.'"');
    $i = mysql_fetch_array($i);
    
    if(!$i) {
      header('location: /user/');
      exit;
    }

    }
    else
    { 
      $i = $user;
    }
    
    $title = $i['login'];


include './system/h.php';
echo '<div class="main">';

$w_1 = mysql_query('SELECT * FROM `inv` WHERE `user` = "'.$i['id'].'" AND `id` = "'.$i['w_1'].'"');
$w_1 = mysql_fetch_array($w_1);
if(!$w_1) {
  $w_1['item'] = 0;
}
$w_1_item = mysql_query('SELECT * FROM `items` WHERE `id` = "'.$w_1['item'].'"');
$w_1_item = mysql_fetch_array($w_1_item);

$w_2 = mysql_query('SELECT * FROM `inv` WHERE `user` = "'.$i['id'].'" AND `id` = "'.$i['w_2'].'"');
$w_2 = mysql_fetch_array($w_2);
if(!$w_2) {
  $w_2['item'] = 0;
}

$w_2_item = mysql_query('SELECT * FROM `items` WHERE `id` = "'.$w_2['item'].'"');
$w_2_item = mysql_fetch_array($w_2_item);

$w_3 = mysql_query('SELECT * FROM `inv` WHERE `user` = "'.$i['id'].'" AND `id` = "'.$i['w_3'].'"');
$w_3 = mysql_fetch_array($w_3);
if(!$w_3) {
  $w_3['item'] = 0;
}

$w_3_item = mysql_query('SELECT * FROM `items` WHERE `id` = "'.$w_3['item'].'"');
$w_3_item = mysql_fetch_array($w_3_item);


$w_4 = mysql_query('SELECT * FROM `inv` WHERE `user` = "'.$i['id'].'" AND `id` = "'.$i['w_4'].'"');
$w_4 = mysql_fetch_array($w_4);

if(!$w_4) {
  $w_4['item'] = 0;
}

$w_4_item = mysql_query('SELECT * FROM `items` WHERE `id` = "'.$w_4['item'].'"');
$w_4_item = mysql_fetch_array($w_4_item);

$w_5 = mysql_query('SELECT * FROM `inv` WHERE `user` = "'.$i['id'].'" AND `id` = "'.$i['w_5'].'"');
$w_5 = mysql_fetch_array($w_5);
if(!$w_5) {
  $w_5['item'] = 0;
}
$w_5_item = mysql_query('SELECT * FROM `items` WHERE `id` = "'.$w_5['item'].'"');
$w_5_item = mysql_fetch_array($w_5_item);

$w_6 = mysql_query('SELECT * FROM `inv` WHERE `user` = "'.$i['id'].'" AND `id` = "'.$i['w_6'].'"');
$w_6 = mysql_fetch_array($w_6);
if(!$w_6) {
  $w_6['item'] = 0;
}
$w_6_item = mysql_query('SELECT * FROM `items` WHERE `id` = "'.$w_6['item'].'"');
$w_6_item = mysql_fetch_array($w_6_item);

$w_7 = mysql_query('SELECT * FROM `inv` WHERE `user` = "'.$i['id'].'" AND `id` = "'.$i['w_7'].'"');
$w_7 = mysql_fetch_array($w_7);
if(!$w_7) {
  $w_7['item'] = 0;
}
$w_7_item = mysql_query('SELECT * FROM `items` WHERE `id` = "'.$w_7['item'].'"');
$w_7_item = mysql_fetch_array($w_7_item);

$w_8 = mysql_query('SELECT * FROM `inv` WHERE `user` = "'.$i['id'].'" AND `id` = "'.$i['w_8'].'"');
$w_8 = mysql_fetch_array($w_8);
if(!$w_8) {
  $w_8['item'] = 0;
}
$w_8_item = mysql_query('SELECT * FROM `items` WHERE `id` = "'.$w_8['item'].'"');
$w_8_item = mysql_fetch_array($w_8_item);


  $i_clan_memb = mysql_query('SELECT * FROM `clan_memb` WHERE `user` = "'.$i['id'].'"');
  $i_clan_memb = mysql_fetch_array($i_clan_memb);
  
    if(!$i_clan_memb) {
    
    if($clan && $clan_memb['rank'] >= $clan['rank_for_invite'] && $clan['r'] == $i['r'] && $_GET['clan_invite'] == true) {
    
    if(mysql_result(mysql_query('SELECT COUNT(`id`) FROM `clan_invite` WHERE `user` = "'.$i['id'].'" AND `clan` = "'.$clan['id'].'"'),0) == 0) {
      mysql_query('INSERT INTO `clan_invite` (`clan`,
                                              `user`) VALUES ("'.$clan['id'].'",
                                                                 "'.$i['id'].'")');
?>

<div class='block_zero' align='center'><img src='/images/icon/ok.png' alt='*'/> <font color='#30c030'>Приглашение отправлено!</font></div><div class='line'></div>

<?

    }
    else
    {
    
    }

  
    }
  
  }
  
?>

<div class='block_zero'>
<img src='/images/icon/race/<?=$i['r'].($i['online'] > (time() - 300) ? '':'-off')?>.png' alt='*'/> <b><?=$i['login']?></b> <img src='/images/icon/level.png' alt='*'/> <?=$i['level']?> ур, <?=($i['r'] == 0 ? 'Асура':'Борея')?><br/>

<?

  if($i_clan_memb) {

    $i_clan = mysql_query('SELECT * FROM `clans` WHERE `id` = "'.$i_clan_memb['clan'].'"');
    $i_clan = mysql_fetch_array($i_clan);

  switch($i_clan_memb['rank']) {
  
    case 0:
    $rank = 'Новобранец';
     break;
    case 1:
    $rank = 'Боец';
     break;
    case 2:
    $rank = 'Офицер';
     break;
    case 3:
    $rank = 'Генерал';
     break;
    case 4:
    $rank = '<font color=\'#30c030\'>Лидер клана</font>';
     break;
    
  }

?>

<img src='/images/icon/clan/<?=$i_clan['r']?>.png' alt='*'/> <a href='/clan/<?=$i_clan['id']?>/'><?=$i_clan['name']?></a>, <?=$rank?><br/>

<?

  }

?>

<?
  // Keep the character mannequin exactly as before. The pet is rendered
  // separately in the pet section below, as on the original Tiwar profile.
  require_once __DIR__.'/system/pets.php';
  $profileActivePet = pet_active((int)$i['id']);
  $profileMannequinImage = '/manekenimage/'.$i['sex'].'/0/m/'.$w_1['item'].'/'.$w_2['item'].'/'.$w_3['item'].'/'.$w_4['item'].'/'.$w_5['item'].'/'.$w_6['item'].'/'.$w_7['item'].'/'.$w_8['item'].'/886242319.w?6&bg=3&b=&bc=837';
?>
  <table cellpadding='0' cellspacing='0'>
  <tr>
  <td>
    <div class='p_dummy' style='background-image:url("<?=htmlspecialchars($profileMannequinImage, ENT_QUOTES, 'UTF-8');?>");'><div class='brd'></div></div>
  </td>
  <td valign='top' style='padding: 5px 0px 0px 5px;'>

    <img src='/images/icon/str.png' alt='*'/>   Сила: <?=$i['str']?><br/>
    <img src='/images/icon/vit.png' alt='*'/>  Жизнь: <?=$i['vit']?><br/>
    <img src='/images/icon/agi.png' alt='*'/>  Удача: <?=$i['agi']?><br/>
    <img src='/images/icon/def.png' alt='*'/> Защита: <?=$i['def']?><br/>
    <img src='/images/icon/mana.png' alt='*'/>  Мана: <?=$i['mana']?>
 
 
 </td>
 </tr></table>

<?

  $all_ability = 0;

  if($i['ability_1'] > 0) {
    $all_ability += 1;
?>
  <img src='/images/ability/1.<?=$i['ability_1_quality']?>.png' width='25px' height='25px' alt='*'/>
<?
  }
  if($i['ability_2'] > 0) {
    $all_ability += 1;
?>
  <img src='/images/ability/2.<?=$i['ability_2_quality']?>.png' width='25px' height='25px' alt='*'/>
<?
  }
  if($i['ability_3'] > 0) {
    $all_ability += 1;
?>
  <img src='/images/ability/3.<?=$i['ability_3_quality']?>.png' width='25px' height='25px' alt='*'/>
<?
  }
  if($i['ability_4'] > 0) {
    $all_ability += 1;
?>
  <img src='/images/ability/4.<?=$i['ability_4_quality']?>.png' width='25px' height='25px' alt='*'/>
<?
  }
  if($i['ability_5'] > 0) {
    $all_ability += 1;
?>
  <img src='/images/ability/5.<?=$i['ability_5_quality']?>.png' width='25px' height='25px' alt='*'/>
<?
  }
?>
<?
  if ($profileActivePet) {
    $profilePetName = htmlspecialchars((string)$profileActivePet['name'], ENT_QUOTES, 'UTF-8');
    $profilePetLevel = min(80, max(1, (int)$profileActivePet['level']));
    $petImageParts = explode('?', (string)$profileActivePet['detail_image'], 2);
    $petImageParams = explode(',', $petImageParts[1] ?? '');
    if (count($petImageParams) >= 13) {
      $petImageParams[0] = (string)(int)$i['sex'];
      $petImageParams[1] = (string)(int)$profileActivePet['pet_type'];
      if (isset($profileActivePet['screen'])) $petImageParams[2] = (string)(int)$profileActivePet['screen'];
      $petEquipment = [$w_1['item'], $w_2['item'], $w_3['item'], $w_4['item'], $w_5['item'], $w_6['item'], $w_7['item'], $w_8['item']];
      for ($petSlot = 0; $petSlot < 8; $petSlot++) $petImageParams[3 + $petSlot] = (string)(int)$petEquipment[$petSlot];
      $profilePetImage = 'https://tiwar.ru/petimage/pet.w?'.implode(',', $petImageParams);
    } else {
      $profilePetImage = (string)$profileActivePet['detail_image'];
    }
    $profilePetImage = htmlspecialchars($profilePetImage, ENT_QUOTES, 'UTF-8');
    echo "<div class='block_zero'><span class='yellow'>".$profilePetName."</span>, <img src='/images/icon/level.png' alt=''/> ".$profilePetLevel." уровень<br/><img src='".$profilePetImage."' alt='".$profilePetName."'/></div>";
    echo "<div class='mini-line'></div>";
  }
?>
<?
  $equips = 0;

  if($i['w_1']) {
    $equips++;
  }
  if($i['w_2']) {
    $equips++;
  }
  if($i['w_3']) {
    $equips++;
  }
  if($i['w_4']) {
    $equips++;
  }
  if($i['w_5']) {
    $equips++;
  }
  if($i['w_6']) {
    $equips++;
  }
  if($i['w_7']) {
    $equips++;
  }
  if($i['w_8']) {
    $equips++;
  }

?>

<div class='menuList'>
  <li><a href='/equip/<?=$i['id']?>/'><img src='/images/icon/equip.png' alt='*'/> Снаряжение (<?=$equips?>/8)</a>

<?
  
  if($i['w_1'] OR $i['w_2'] OR $i['w_3'] OR $i['w_4'] OR $i['w_5'] OR $i['w_6'] OR $i['w_7'] OR $i['w_8']) {
  
  $runes = 0;
  
  if($w_1['rune'] != 0) {
    $rune .= '<img src="/images/icon/quality/'.$w_1['rune'].'.png" alt="*"/> ';  
    $runes ++;
  }
  
  if($w_2['rune'] != 0) {
    $rune .= '<img src="/images/icon/quality/'.$w_2['rune'].'.png" alt="*"/> ';  
    $runes ++;
  }

  if($w_3['rune'] != 0) {
    $rune .= '<img src="/images/icon/quality/'.$w_3['rune'].'.png" alt="*"/> ';    
    $runes ++;
  }
  if($w_4['rune'] != 0) {
    $rune .= '<img src="/images/icon/quality/'.$w_4['rune'].'.png" alt="*"/> ';  
    $runes ++;
  }
  if($w_5['rune'] != 0) {
    $rune .= '<img src="/images/icon/quality/'.$w_5['rune'].'.png" alt="*"/> ';  
    $runes ++;
  }
  if($w_6['rune'] != 0) {
    $rune .= '<img src="/images/icon/quality/'.$w_6['rune'].'.png" alt="*"/> ';  
    $runes ++;
  }
  if($w_7['rune'] != 0) {
    $rune .= '<img src="/images/icon/quality/'.$w_7['rune'].'.png" alt="*"/> ';  
    $all_runes ++;
  }
  if($w_8['rune'] != 0) {
    $rune .= '<img src="/images/icon/quality/'.$w_8['rune'].'.png" alt="*"/> ';  
    $runes++;
  }
  
  if($runes > 0) {

?>

<img src='/images/icon/rune.png' alt='*'/> Руны: <?=$rune?><br/>

<?

  }
  
      $smith = 0;
      
      $bonus = 0;
  $all_bonus = 0;

  function bonus($_i) {

    switch($_i) {
      case 0:
    $bonus = 0;
       break;
      case 1:
    $bonus = 5;
       break;
      case 2:
   $bonus = 10;
       break;
      case 3:
   $bonus = 15;
        break;
      case 4:
   $bonus = 20;
       break;
      case 5:
   $bonus = 50;
     break;
      case 6:
   $bonus = 65; 
       break;
    }
  
  return $bonus;
  
  }

  if($i['w_1']) {
    if($w_1['smith'] > 0) {
    $smith +=$w_1['smith'];
    }
    $bonus += $w_1['bonus'];
$all_bonus += bonus($w_1_item['quality']);  
  }
  if($i['w_2']) {
    if($w_2['smith'] > 0) {
      $smith +=$w_2['smith'];
    }
    $bonus += $w_2['bonus'];
$all_bonus += bonus($w_2_item['quality']);  
  }

  if($i['w_3']) {

  if($w_3['smith'] > 0) {
  
  $smith +=$w_3['smith'];
  
  }

  $bonus += $w_3['bonus'];
  
    $all_bonus += bonus($w_3_item['quality']);
  
  }

  if($i['w_4']) {

  if($w_4['smith'] > 0) {
  
  $smith +=$w_4['smith'];
  
  }

  $bonus += $w_4['bonus'];
  
    $all_bonus += bonus($w_4_item['quality']);
  
  }

  if($i['w_5']) {

  if($w_5['smith'] > 0) {
  
  $smith +=$w_5['smith'];
  
  }

  $bonus += $w_5['bonus'];
  
    $all_bonus += bonus($w_5_item['quality']);
  
  }

  if($i['w_6']) {

  if($w_6['smith'] > 0) {
  
  $smith +=$w_6['smith'];
  
  }

  $bonus += $w_6['bonus'];
    $all_bonus += bonus($w_6_item['quality']);  
  }
  if($i['w_7']) {
    if($w_7['smith'] > 0) {
    $smith +=$w_7['smith'];
    }
    $bonus += $w_7['bonus'];
$all_bonus += bonus($w_7_item['quality']);  
  }
  if($i['w_8']) {
    if($w_8['smith'] > 0) {
    $smith +=$w_8['smith'];    
    }
    $bonus += $w_8['bonus'];
$all_bonus += bonus($w_8_item['quality']); 
  }
  if($smith > 0) {
?>
<img src='/images/icon/smith.png' alt='*'/> Заточка: <font color='#90c090'>+<?=$smith?></font><br/>
<?
  }
?>
<img src='/images/icon/smith.png' alt='*'/> Бонус: <font color='#90c090'><?=$bonus?></font> из <font color='#90c090'><?=$all_bonus?></font><br/>

<?

  }

?>
  </li>
</div>
<div class='mini-line'></div>
<?
  if($i['id'] == $user['id']) {
?>
<?
  require_once __DIR__.'/system/pets.php';
  $profilePets = pet_owned_list((int)$i['id']);
  $profilePetCatalog = pet_catalog();
  echo "<div class='menuList'>";
  foreach ($profilePets as $profilePet) {
    $petType = (int)$profilePet['pet_type'];
    if (!isset($profilePetCatalog[$petType])) continue;
    $petInfo = $profilePetCatalog[$petType];
    $petHref = '/petshop/'.(int)$profilePet['id'].'/';
    $petBig = htmlspecialchars($petInfo['big'], ENT_QUOTES, 'UTF-8');
    $petIcon = htmlspecialchars($petInfo['icon'], ENT_QUOTES, 'UTF-8');
    $petName = htmlspecialchars($petInfo['name'], ENT_QUOTES, 'UTF-8');
    $petLevel = max(1, (int)$profilePet['level']);
    $petBonus = 25 + max(0, $petLevel - 1);
    echo "<li><a class='white' href='".$petHref."'><img src='".$petBig."' alt='' height='35' width='35' style='margin-right:3px;float:left;'/><img src='".$petIcon."' alt=''/> <span class='yellow'>".$petName."</span><br/>Уровень: ".$petLevel." (<span class='dgreen bold'>+".$petBonus."</span>)<div style='clear:both;'></div></a></li>";
  }
  if (count($profilePets) === 0) {
    echo "<li><a class='white' href='/petshop/".(int)$i['id']."/'><img src='/images/pets/icon.gif' alt=''/><span class='yellow'>Питомец</span><br>У вас нет питомца</a></li>";
  }
  echo "</div>";
?>
<div class='mini-line'></div>
<div class='menuList'>
<?
  if($user['level'] > 4) {
?>
  <li><a href='/ability/<?=$i['id']?>/'><img src='/images/icon/seif.png' alt='*'/> Умения (<?=$all_ability?>/4)</a></li>
<?
  }
?>
   <li><a href='/inv.php?place=0'> <img src='/images/icon/bag.png' alt='*'/> Сумка  (<?=mysql_result(mysql_query('SELECT COUNT(`id`) FROM `inv` WHERE `user` = "'.$user['id'].'" AND `equip` = "0" AND `place` = "0"'),0)?>/20) <?=(mysql_result(mysql_query('SELECT COUNT(*) FROM `inv` WHERE `user` = "'.$user['id'].'" AND `equip` = "0" AND `place` = "0" AND `new` = "0"'),0) > 0 ? '<font color=\'#30c030\'>(+)</font>':'')?></a></li>
<?
  if($user['chest'] == 1) {
?>
<li><a href='/inv.php?place=1'> <img src='/images/icon/bag.png' alt='*'/> Сундук (<?=mysql_result(mysql_query('SELECT COUNT(`id`) FROM `inv` WHERE `user` = "'.$user['id'].'" AND `equip` = "0" AND `place` = "1"'),0)?>/20) <?=(mysql_result(mysql_query('SELECT COUNT(*) FROM `inv` WHERE `user` = "'.$user['id'].'" AND `equip` = "0" AND `place` = "1" AND `new` = "0"'),0) > 0 ? '<font color=\'#30c030\'>(+)</font>':'')?> </a></li>
<?
  }

  $sack = mysql_query('SELECT * FROM `sack` WHERE `user` = "'.$user['id'].'"');      
  $sack = mysql_fetch_array($sack);
  
  $resources = 0;
  
  for($resource = 1; $resource < 10; $resource++) {

    if($sack[$resource] > 0) {

      $resources++;

    }

  }
?>

  <li><a href='/sack/'><img src='/images/icon/res.png' alt='*'/> Ресурсы (<?=$resources?>/9)</a>
  <li><a href='/mail/'><img src='/images/icon/mail.png' alt='*'/> Почта</a></li>
</div>

<div class='mini-line'></div>

<div class='menuList'>
  <li><a href='/train/'><img src='/images/icon/train.png' alt='*'/> Тренировка</a></li>
</div>

<div class='mini-line'></div>

<?

  }
  else
  {

?>
<div class='menuList'>
<?
  if(!$i_clan_memb && $clan && $clan_memb['rank'] >= $clan['rank_for_invite'] && $clan['r'] == $i['r']) {

    if(mysql_result(mysql_query('SELECT COUNT(*) FROM `clan_invite` WHERE `user` = "'.$i['id'].'" AND `clan` = "'.$clan['id'].'"'),0) == 0) {

?>
  <li><a href='/user/<?=$i['id']?>/?clan_invite=true'><img src='/images/icon/clan.png' alt='*'/> Пригласить в клан</a></li>
<?

  }

  }

?>
  <li><a href='/mail/<?=$i['id']?>/'><img src='/images/icon/mail.png' alt='*'/> Отправить почту</a></li>
</div>
  <div class='mini-line'></div>
<?

    }

  if($i_clan_memb) {

?>

<div class='menuList'>
  <li><a href='/user/<?=$i['id']?>/?show=faith'><img src='/images/icon/clan.png' alt='*'/> <font color='#90c090'>Бонус клан. опыта: <?=$i_clan_memb['v']?>%</font></a></li>
</div>
<div class='mini-line'></div>
<?

  }

    if($user['id'] == $i['id'] OR !$i['id']) {

?>
<div class='block_zero'>
<img src='/images/icon/exp.png' alt='*'/> Опыт: <?=n_f($user['exp'])?>/<?=n_f($exp)?> <font color='#909090'>(<?=$exp_progress?>%)</font>
</div>
   <div class='mini-line'></div>
<?
    }
?>
<div class='block_zero'>
  <img src='/images/icon/sumstat.png' alt='*'/> Рейтинг дуэлей: <?=n_f($i['duel_rating'])?><br/>
<img src='/images/icon/rage.png' alt='*'/> Рейтинг колизея: <?=n_f($i['coliseum_rating'])?>
</div>
</div>
<?

include './system/f.php';


?>