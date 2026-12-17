<?
    
    include './system/common.php';
    
 include './system/functions.php';
        
      include './system/user.php';
    
if(!$user) {

  header('location: /');
    
exit;

}

$id = _string(_num($_GET['id']));

if(!$id && $clan) {
    $id = $clan['id'];
}

  $i = mysql_query('SELECT * FROM `clans` WHERE `id` = "'.$id.'"');
  $i = mysql_fetch_array($i);

  if(!$i) {
  
      header('location: /clans/');
  
  exit;
  
  }

// Server-side clan management actions.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $clan && (int)$clan['id'] === (int)$i['id']) {
  $is_clan_leader = ((int)$clan_memb['rank'] === 4);
  if ($is_clan_leader && isset($_POST['change_rank_for_invite'])) {
    $rank = isset($_POST['rank']) ? (int)$_POST['rank'] : -1;
    if ($rank >= 0 && $rank <= 4) {
      $pdo = _legacy_pg_connect();
      $stmt = $pdo->prepare('UPDATE clans SET rank_for_invite = :rank WHERE id = :id');
      $stmt->execute([':rank' => $rank, ':id' => (int)$clan['id']]);
    }
    header('Location: /clan/'); exit;
  }
  if ($is_clan_leader && isset($_POST['change_rank_for_delete'])) {
    $rank = isset($_POST['rank']) ? (int)$_POST['rank'] : -1;
    if ($rank >= 0 && $rank <= 4) {
      $pdo = _legacy_pg_connect();
      $stmt = $pdo->prepare('UPDATE clans SET rank_for_delete = :rank WHERE id = :id');
      $stmt->execute([':rank' => $rank, ':id' => (int)$clan['id']]);
    }
    header('Location: /clan/'); exit;
  }
  if ($is_clan_leader && isset($_POST['change_name'])) {
    $name = trim((string)($_POST['name'] ?? ''));
    $name_len = function_exists('mb_strlen') ? mb_strlen($name, 'UTF-8') : strlen($name);
    if ($name_len >= 3 && $name_len <= 24) {
      $pdo = _legacy_pg_connect();
      $pdo->beginTransaction();
      try {
        $dupe = $pdo->prepare('SELECT id FROM clans WHERE LOWER(name) = LOWER(:name) AND id <> :id LIMIT 1');
        $dupe->execute([':name' => $name, ':id' => (int)$clan['id']]);
        if (!$dupe->fetch(PDO::FETCH_ASSOC)) {
          $rename = $pdo->prepare('UPDATE clans SET name = :name, g = g - 500 WHERE id = :id AND g >= 500');
          $rename->execute([':name' => $name, ':id' => (int)$clan['id']]);
        }
        $pdo->commit();
      } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log('CLAN_RENAME_ERROR: '.$e->getMessage());
      }
    }
    header('Location: /clan/'); exit;
  }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['leave_clan']) && $clan && (int)$clan['id'] === (int)$i['id']) {
  $pdo = _legacy_pg_connect();
  if ($pdo) {
    try {
      $pdo->beginTransaction();
      if ((int)$clan_memb['rank'] === 4) {
        $next = $pdo->prepare('SELECT id FROM clan_memb WHERE clan = :clan AND user <> :user ORDER BY rank DESC, exp DESC, id ASC LIMIT 1 FOR UPDATE');
        $next->execute([':clan' => (int)$clan['id'], ':user' => (int)$user['id']]);
        $successor = $next->fetch(PDO::FETCH_ASSOC);
        if ($successor) {
          $promote = $pdo->prepare('UPDATE clan_memb SET rank = 4 WHERE id = :id AND clan = :clan');
          $promote->execute([':id' => (int)$successor['id'], ':clan' => (int)$clan['id']]);
        }
      }
      $leave = $pdo->prepare('DELETE FROM clan_memb WHERE id = :membership AND clan = :clan AND user = :user');
      $leave->execute([':membership' => (int)$clan_memb['id'], ':clan' => (int)$clan['id'], ':user' => (int)$user['id']]);
      $pdo->commit();
      header('Location: /clans/'); exit;
    } catch (Throwable $e) {
      if ($pdo->inTransaction()) $pdo->rollBack();
      error_log('CLAN_LEAVE_ERROR: '.$e->getMessage());
    }
  }
  header('Location: /clan/'); exit;
}

switch($_GET['action']) {
  default:

    $title = 'Клан "'.$i['name'].'"';    

include './system/h.php';

?>

<div class='main'>
<?

if($clan && $clan['id'] == $i['id'] && $clan_memb['rank'] == 4 && $_GET['adm'] == true) {
  $text = _string($_POST['text']);
  if($text) {
    mysql_query('INSERT INTO `clan_msg` (`clan`,
                                             `user`,
                                             `text`,
                                             `time`) VALUES ("'.$clan['id'].'",
                                                             "'.$user['id'].'",
                                                                   "'.$text.'",
                                                                   "'.time().'")');
    header('location: /clan/');  
  }

?>

<div class='block_zero'>
<form action='/clan/?adm=true' method='post'>
  Новое обьявление:<br/> <input name='text' class='text'/> <br>
<span class='btn'><span class='end'><input class='label' type='submit' value='Отправить'>Отправить</span></span>
</form>
</div>
 <div class='mini-line'></div>

<?

  }

?>

<div class='block_zero'>

<?

  $clan_exp_required = max(1, (int)clan_exp((int)$i['level']));
  $_exp = (int)round(((int)$i['exp'] / $clan_exp_required) * 100);
  $_exp = min(100, max(0, $_exp));

  if($_exp > 100) {
  
     $_exp = 100;
  
  }

?>

<table cellpadding='0' cellspacing='0'><tr>
<td>

<img src='/images/icon/clan/gerb/<?=((int)$i['gerb'] > 0 ? (int)$i['gerb'] : 1)?>.png' alt='Герб клана'/>

</td><td valign='top' style='padding-left: 5px;'><img src='/images/icon/clan/<?=$i['r']?>.png' alt=''*/> <b><?=$i['name']?></b><br/>

<img src='/images/icon/level.png'/> Уровень: <b><?=$i['level']?></b><br/>
<img src='/images/icon/exp.png' alt='*'/> Опыт: <?=n_f($i['exp'])?> / <?=n_f(clan_exp($i['level']))?> <font color='#999'>(<?=$_exp?>%)</font></td>
</tr></table>

</div>
<div class='mini-line'></div>

<?

if($clan['id'] == $i['id']) {

?>

<div class='block_zero'>
<a href='/clan/built/'><img src='/images/icon/clan.png' alt='*'/> <font color='#ffffff'>Статуя клана<br/><?=($clan['built_1'] > 0 ? '<font color=\'#90c090\'><b>+'.$clan_buff.'</b></font> к параметрам':'')?></font></a>
</div><div class='mini-line'></div>
<div class='block_zero'>
<a href='/clan/money/'><img src='/images/icon/seif.png' alt='*'/> <font color='#ffffff'>Казна клана</font></a>: <img src='/images/icon/gold.png' alt='*'/> <?=n_f($clan['g'])?> <img src='/images/icon/silver.png' alt='*'/> <?=n_f($clan['s'])?>
</div><div class='mini-line'></div>
<?

  $_chat = mysql_query('SELECT COUNT(*) FROM `chat` WHERE `clan` = "'.$clan['id'].'" AND `to` = "'.$user['id'].'" AND `read` = "0"');
  $_chat = mysql_result($_chat,0);

?>
<div class='block_zero'>
<a href='/chat/clan/'><img src='/images/icon/chat.png' alt='*'/> Чат <?=($_chat > 0 ? '<font color=\'#3c3\'>(+)</font>':'')?></a>
</div><div class='mini-line'></div>

<?

}

    $max = 10;
  $count = mysql_result(mysql_query('SELECT COUNT(*) FROM `clan_memb` WHERE `clan` = "'.$i['id'].'"'),0);
  $pages = ceil($count/$max);
   $page = _string(_num($_GET['page']));

    if($page > $pages) {
    
   $page = $pages;
    
    }
  
    if($page < 1) {
    
   $page = 1;
    
    }
    
  $start = $page * $max - $max;

?>

<div class='block_zero'>
  <b>Состав клана: (<?=$count?>)</b><br>

<?

if($count > 0) {

$q = mysql_query('SELECT * FROM `clan_memb` WHERE `clan` = "'.$i['id'].'" ORDER BY `rank` DESC,`exp` DESC LIMIT '.$start.', '.$max.'');
  while($row = mysql_fetch_array($q)) {

  $memb = mysql_query('SELECT * FROM `users` WHERE `id` = "'.$row['user'].'"');
  $memb = mysql_fetch_array($memb);

  switch($row['rank']) {
  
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
    $rank = '<font color=\'#3c3\'>Лидер клана</font>';
     break;
    
  }

?>

<?
  
if($clan && $clan['id'] == $i['id'] && $row['user'] != $user['id'] && ((int)$clan_memb['rank'] === 4 ? $_GET['adm'] == true : ((int)$clan_memb['rank'] >= (int)$clan['rank_for_delete'] && (int)$row['rank'] < (int)$clan_memb['rank']))) {

?>

<span style='float: right;'><a href='/clan/memb/<?=$row['id']?>/'><img src='/images/icon/settings.png' alt='*'/></a></span>

<?

}

?> 

<img src='/images/icon/race/<?=$memb['r'],($memb['online'] > time() - 300 ? '':'-off')?>.png' alt='*'/> <a href='/user/<?=$row['user']?>/'><?=$memb['login']?></a>, <?=n_f($row['exp'])?> - <?=$rank?><br>

<?

  }

?>

<hr><?=pages('/clan/'.$i['id'].'/'.($_GET['adm'] == true ? '?adm=true&':'?'))?><hr>

<?
  
  }
  else
  {
 
?>


<?

  }

?>

</div>

<?

if($clan && $clan['id'] == $i['id']) {

?>

<div class='mini-line'></div>
<div class='menuList'>

<?

if($clan['id'] == $i['id'] && $clan_memb['rank'] == 4) {

?>

  <li><a href='/clan/<?=($_GET['adm'] == true ? '':'?adm=true')?>' <?=($_GET['adm'] == true ? 'style="color:#999;"':'')?>><img src='/images/icon/arrow.png' alt='*'/> <?=($_GET['adm'] == true ? 'Скрыть управление':'Управление кланом')?></a></li>

<?

  }

?>

  <li><form action='/clan/' method='post' style='display:inline;'><button type='submit' name='leave_clan' value='1' style='background:none;border:0;color:inherit;padding:0;font:inherit;cursor:pointer;'><img src='/images/icon/arrow.png' alt='*'/> Покинуть клан</button></form></li>

</div>

<?

}

?>

<?

if($clan['id'] == $i['id'] && $clan_memb['rank'] == 4) {

?>

 <div class='mini-line'></div>
<div class='block_zero'>

<?

  if($_POST['change_rank_for_invite']) {
  
    $rank = _string(_num($_POST['rank']));
    
    mysql_query('UPDATE `clans` SET `rank_for_invite` = "'.$rank.'" WHERE `id` = "'.$clan['id'].'"');
  
  
    header('location: /clan/');
  
  }

?>

  Приглашать в клан может:<br/>
   <form action='/clan/' method='post'>
   <select name='rank'>
   <option value='0' <?=((int)$clan['rank_for_invite'] === 0 ? 'selected':'')?>>Новобранец</option>
   <option value='1' <?=((int)$clan['rank_for_invite'] === 1 ? 'selected':'')?>>Боец</option>
   <option value='2' <?=((int)$clan['rank_for_invite'] === 2 ? 'selected':'')?>>Офицер</option>
   <option value='3' <?=((int)$clan['rank_for_invite'] === 3 ? 'selected':'')?>>Генерал</option>
   <option value='4' <?=((int)$clan['rank_for_invite'] === 4 ? 'selected':'')?>>Лидер клана</option>
   </select><br/>
   
    <input type='submit' value='Сохранить' name='change_rank_for_invite'/>
   </form>
</div>
 <div class='mins-line'></div>
<div class='block_zero'>

<?

  if($_POST['change_rank_for_delete']) {
  
    $rank = _string(_num($_POST['rank']));
    
    mysql_query('UPDATE `clans` SET `rank_for_delete` = "'.$rank.'" WHERE `id` = "'.$clan['id'].'"');
  
  
    header('location: /clan/');
  
  }

?>

   Удалять из клана может:<br/>
   <form action='/clan/' method='post'>
   <select name='rank'>
   <option value='0' <?=((int)$clan['rank_for_delete'] === 0 ? 'selected':'')?>>Новобранец</option>
   <option value='1' <?=((int)$clan['rank_for_delete'] === 1 ? 'selected':'')?>>Боец</option>
   <option value='2' <?=((int)$clan['rank_for_delete'] === 2 ? 'selected':'')?>>Офицер</option>
   <option value='3' <?=((int)$clan['rank_for_delete'] === 3 ? 'selected':'')?>>Генерал</option>
   <option value='4' <?=((int)$clan['rank_for_delete'] === 4 ? 'selected':'')?>>Лидер клана</option>
   </select><br/>
   
   <input type='submit' value='Сохранить' name='change_rank_for_delete'/>
   </form>
</div>
 <div class='mini-line'></div>
<div class='block_zero'>

<?

  if($_POST['change_name']) {
  
    if($clan['g'] < 500) {
    
      header('location: /clan/');
     
    exit;
    
    }
    
    $name = _string($_POST['name']);
    
    if($name) {
    
    mysql_query('UPDATE `clans` SET `g` = `g` - 500,
                                 `name` = "'.$name.'" WHERE `id` = "'.$clan['id'].'"');
  
    }
  
    header('location: /clan/');
  
  }

?>

  <form action='/clan/?change_name=true' method='post'>
  Новое название:<br/>
  <input name='name'/> <input type='submit' value='Сохранить' name='change_name'/>
  </form>
</div>
</div>
<?

}
  
include './system/f.php';
  break;



  case 'money':
    $title = 'Казна клана';
    if(!$clan['id'] OR $clan['id'] != $i['id']) { header('Location: /clan/'); exit; }
    $money_error = '';
    if($_SERVER['REQUEST_METHOD'] === 'POST') {
      $raw_g = trim((string)($_POST['g'] ?? '0'));
      $raw_s = trim((string)($_POST['s'] ?? '0'));
      if($raw_g === '') $raw_g = '0';
      if($raw_s === '') $raw_s = '0';
      if(!preg_match('/^\\d+$/D', $raw_g) || !preg_match('/^\\d+$/D', $raw_s)) {
        $money_error = 'Введите корректное количество золота и серебра.';
      } else {
        $gold_amount = (int)$raw_g; $silver_amount = (int)$raw_s;
        if($gold_amount === 0 && $silver_amount === 0) {
          $money_error = 'Укажите сумму пополнения больше нуля.';
        } else {
          try {
            $pdo = _legacy_pg_connect();
            if(!$pdo) throw new Exception('Database connection unavailable');
            $pdo->beginTransaction();
            $debit = $pdo->prepare('UPDATE users SET g = g - :gold_sub, s = s - :silver_sub WHERE id = :uid AND g >= :gold_check AND s >= :silver_check');
            $debit->execute([':gold_sub'=>$gold_amount, ':silver_sub'=>$silver_amount, ':uid'=>(int)$user['id'], ':gold_check'=>$gold_amount, ':silver_check'=>$silver_amount]);
            if($debit->rowCount() !== 1) {
              $pdo->rollBack();
              $money_error = 'Недостаточно средств на вашем счету.';
            } else {
              $credit = $pdo->prepare('UPDATE clans SET g = g + :gold, s = s + :silver WHERE id = :clan_id');
              $credit->execute([':gold'=>$gold_amount, ':silver'=>$silver_amount, ':clan_id'=>(int)$clan['id']]);
              if($credit->rowCount() !== 1) throw new Exception('Clan treasury update failed');
              $pdo->commit();
              header('Location: /clan/money/'); exit;
            }
          } catch(Throwable $e) {
            if(isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
            error_log('CLAN_TREASURY_ERROR: '.$e->getMessage());
            $money_error = 'Не удалось пополнить казну. Средства не списаны, попробуйте ещё раз.';
          }
        }
      }
    }
    include './system/h.php';
?>
<div class='main'>
<div class='block_zero'>
   Казна клана: <img src='/images/icon/silver.png' alt='*'/> <?=n_f($i['s'])?> <img src='/images/icon/gold.png' alt='*'/> <?=n_f($i['g'])?><br/>
У вас на счету: <img src='/images/icon/silver.png' alt='*'/> <?=n_f($user['s'])?> <img src='/images/icon/gold.png' alt='*'/> <?=n_f($user['g'])?>
</div>
 <div class='mini-line'></div>
<div class='block_zero'>
<?php if($money_error) { ?><div style='color:#ff7777;'><?=htmlspecialchars($money_error, ENT_QUOTES, 'UTF-8')?></div><?php } ?>
<form action='/clan/money/' method='post'>
  <img src='/images/icon/gold.png' alt='*'/>   <input name='g' type='number' min='0' step='1' value='0'/><br/>
  <img src='/images/icon/silver.png' alt='*'/> <input name='s' type='number' min='0' step='1' value='0'/><br/>
  <input type='submit' value='Пополнить'/>
</form>
</div>
</div>
<?
include './system/f.php';
  break;

  case 'memb':

if(!$clan['id'] OR $clan['id'] != $i['id']) {
  header('location: /clan/');
  exit;
}

$memb = _string(_num($_GET['memb']));

  $memb = mysql_query('SELECT * FROM `clan_memb` WHERE `clan` = "'.$clan['id'].'" AND `id` = "'.$memb.'"');
  $memb = mysql_fetch_array($memb);

  if(!$memb) {
  header('location: /clan/');
  exit;
  }

  $is_leader = ((int)$clan_memb['rank'] === 4);
  $can_delete_this_member = ((int)$memb['rank'] < (int)$clan_memb['rank'] && (int)$clan_memb['rank'] >= (int)$clan['rank_for_delete']);
  if (!$is_leader && !$can_delete_this_member) {
    header('location: /clan/'); exit;
  }

  $memb_user = mysql_query('SELECT * FROM `users` WHERE `id` = "'.$memb['user'].'"');
  $memb_user = mysql_fetch_array($memb_user);
  
    $title = $memb_user['login'];    

include './system/h.php';  

    if($is_leader && $memb['rank'] != 3 && $memb['rank'] < $clan_memb['rank']) {
  
  if($_GET['up'] == true) {
  
      mysql_query('UPDATE `clan_memb` SET `rank` = "'.($memb['rank'] + 1).'" WHERE `clan` = "'.$clan['id'].'" AND `id` = "'.$memb['id'].'"');

      header('location: /clan/memb/'.$memb['id'].'/');
  
  }
     
  }

  if($is_leader && $memb['rank'] < $clan_memb['rank'] && $memb['rank'] > 0) {

    if($_GET['down'] == true) {

      mysql_query('UPDATE `clan_memb` SET `rank` = "'.($memb['rank'] - 1).'" WHERE `clan` = "'.$clan['id'].'" AND `id` = "'.$memb['id'].'"');

        header('location: /clan/memb/'.$memb['id'].'/');

    }

  }

?>

<div class='main'>

<div class='block_zero'>

<?

  switch($memb['rank']) {
  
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
    $rank = '<font color=\'#3c3\'>Лидер клана</font>';
     break;
    
  }

?>

Звание: <?=$rank?><br/>
  <img src='/images/icon/exp.png' alt='*'/> Опыт: <?=n_f($memb['exp'])?><br/>
  <img src='/images/icon/gold.png' alt='*'/> <?=n_f($memb['g'])?><br/>
<img src='/images/icon/silver.png' alt='*'/> <?=n_f($memb['s'])?><br/>
Дата вступления: <?=date('d.m.y', $memb['time'])?>

</div>
<div class='mini-line'></div>
<div class='block_zero' align='center'>
<?

     if($memb['rank'] != 3 && $memb['rank'] < $clan_memb['rank']) {

?>

  <a href='/clan/memb/<?=$memb['id']?>/?up=true' class='button'>Повысить</a>

<?

  }

  if($memb['rank'] < $clan_memb['rank'] && $memb['rank'] > 0) {

?>

 <a href='/clan/memb/<?=$memb['id']?>/?down=true' class='button'>Понизить</a>

<?
  
  }


?>

</div>
</div>

<?

  if($is_leader) {
  
    if($_GET['lider'] == true) {
    
      mysql_query('UPDATE `clan_memb` SET `rank` = "4" WHERE `id` = "'.$memb['id'].'"');
      mysql_query('UPDATE `clan_memb` SET `rank` = "3" WHERE `user` = "'.$user['id'].'"');
    
    header('location: /clan/');
    
    }
  
?>

<div class='mini-line'></div>
   <div class='block_zero' align='center'>

  <a href='/clan/memb/<?=$memb['id']?>/?lider=true' class='button'>Передать лидерство</a>

</div>

<?
  
  }

  if($can_delete_this_member) {
  
  if($_GET['delete'] == true) {
  
    mysql_query('DELETE FROM `clan_memb` WHERE `id` = "'.$memb['id'].'" AND `clan` = "'.$clan['id'].'" AND `rank` < "'.$clan_memb['rank'].'"');
  
  header('location: /clan/');
  exit;
  
  }
  
?>

<div class='mini-line'></div>
   <div class='block_zero' align='center'>

  <a href='/clan/memb/<?=$memb['id']?>/?delete=true' class='button'>Исключить</a>

</div>
</div>
<?

  }

include './system/f.php';
  break;

  case 'built':
    $title = 'Статуя клана';    

  

if(!$clan['id'] OR $clan['id'] != $i['id']) {

  header('location: /clan/');

exit;

}

  $progress = (int)round(((int)$i['built_1'] / 34) * 100);
  $progress = min(100, max(0, $progress));

  function cost($i) {
    
    switch($i) {
      case 0:
      $cost = 60000; 
       break;
      case 1:
      $cost = 60000; 
       break;
      case 2:
      $cost = 120000; 
       break;
      case 3:
      $cost = 180000; 
       break;
      case 4:
      $cost = 1800; 
       break;
      case 5:
      $cost = 120000; 
       break;
      case 6:
      $cost = 240000; 
       break;
      case 7:
      $cost = 360000; 
       break;
      case 8:
      $cost = 3600; 
       break;
      case 9:
      $cost = 180000; 
       break;
      case 10:
      $cost = 360000; 
       break;
      case 11:
      $cost = 540000; 
       break;
      case 12:
      $cost = 7200; 
       break;
      case 13:
      $cost = 240000; 
       break;
      case 14:
      $cost = 480000; 
       break;
      case 15:
      $cost = 720000; 
       break;
      case 16:
      $cost = 14400; 
       break;
      case 17:
      $cost = 300000; 
       break;
      case 18:
      $cost = 600000; 
       break;
      case 19:
      $cost = 900000; 
       break;
      case 20:
      $cost = 28800; 
       break;
      case 21:
      $cost = 360000; 
       break;
      case 22:
      $cost = 720000; 
       break;
      case 23:
      $cost = 1080000; 
       break;
      case 24:
      $cost = 57600; 
       break;
      case 25:
      $cost = 420000; 
       break;
      case 26:
      $cost = 840000; 
       break;
      case 27:
      $cost = 1260000; 
       break;
      case 28:
      $cost = 115200; 
       break;
      case 29:
      $cost = 480000; 
       break;
      case 30:
      $cost = 960000; 
       break;
      case 31:
      $cost = 230400; 
       break;
      case 32:
      $cost = 540000; 
       break;
      case 33:
      $cost = 1080000; 
       break;
      case 34:
      $cost = 1620000;
       break;
      case 35:
      $cost = 1620000;
       break;
    }
  
  return $cost;
  
  }
  
  function value($i) {
  
    switch($i) {
      case 0:
      $value = 0; 
       break;
      case 1:
      $value = 0; 
       break;
      case 2:
      $value = 0; 
       break;
      case 3:
      $value = 0; 
       break;
      case 4:
      $value = 1; 
       break;
      case 5:
      $value = 0; 
       break;
      case 6:
      $value = 0; 
       break;
      case 7:
      $value = 0; 
       break;
      case 8:
      $value = 1; 
       break;
      case 9:
      $value = 0; 
       break;
      case 10:
      $value = 0; 
       break;
      case 11:
      $value = 0; 
       break;
      case 12:
      $value = 1; 
       break;
      case 13:
      $value = 0; 
       break;
      case 14:
      $value = 0; 
       break;
      case 15:
      $value = 0; 
       break;
      case 16:
      $value = 1; 
       break;
      case 17:
      $value = 0; 
       break;
      case 18:
      $value = 0; 
       break;
      case 19:
      $value = 0; 
       break;
      case 20:
      $value = 1; 
       break;
      case 21:
      $value = 0; 
       break;
      case 22:
      $value = 0; 
       break;
      case 23:
      $value = 0; 
       break;
      case 24:
      $value = 1; 
       break;
      case 25:
      $value = 0; 
       break;
      case 26:
      $value = 0; 
       break;
      case 27:
      $value = 0; 
       break;
      case 28:
      $value = 1; 
       break;
      case 29:
      $value = 0; 
       break;
      case 30:
      $value = 0; 
       break;
      case 31:
      $value = 1; 
       break;
      case 32:
      $value = 0; 
       break;
      case 33:
      $value = 0; 
       break;
      case 34:
      $value = 0; 
       break;

    }
    
  return $value;
      
  }

?>
<?php
$upgrade_error = '';
if(isset($_GET['up']) && $_GET['up'] === 'true' && (int)$clan_memb['rank'] === 4) {
  try {
    $pdo = _legacy_pg_connect();
    if(!$pdo) throw new Exception('Database connection unavailable');
    $pdo->beginTransaction();
    $lock = $pdo->prepare('SELECT built_1, g, s FROM clans WHERE id = :id FOR UPDATE');
    $lock->execute([':id'=>(int)$clan['id']]);
    $current = $lock->fetch(PDO::FETCH_ASSOC);
    if(!$current) throw new Exception('Clan not found');
    $current_level = (int)$current['built_1'];
    if($current_level >= 34) {
      $pdo->rollBack();
      $upgrade_error = 'Статуя уже достигла максимального уровня.';
    } else {
      $upgrade_cost = (int)cost($current_level);
      $upgrade_currency = ((int)value($current_level) === 1) ? 'g' : 's';
      if((int)$current[$upgrade_currency] < $upgrade_cost) {
        $pdo->rollBack();
        $upgrade_error = 'В казне клана недостаточно средств для улучшения.';
      } else {
        $gold_cost = ($upgrade_currency === 'g') ? $upgrade_cost : 0;
        $silver_cost = ($upgrade_currency === 's') ? $upgrade_cost : 0;
        $upgrade = $pdo->prepare('UPDATE clans SET built_1=:next_level, g=g-:gold_cost, s=s-:silver_cost WHERE id=:id AND built_1=:current_level AND g>=:gold_check AND s>=:silver_check');
        $upgrade->execute([':next_level'=>$current_level+1, ':gold_cost'=>$gold_cost, ':silver_cost'=>$silver_cost, ':id'=>(int)$clan['id'], ':current_level'=>$current_level, ':gold_check'=>$gold_cost, ':silver_check'=>$silver_cost]);
        if($upgrade->rowCount() !== 1) throw new Exception('Statue upgrade update did not affect one clan');
        $pdo->commit();
        header('Location: /clan/built/'); exit;
      }
    }
  } catch(Throwable $e) {
    if(isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
    error_log('CLAN_STATUE_UPGRADE_ERROR: '.$e->getMessage());
    $upgrade_error = 'Не удалось улучшить статую. Средства не списаны, попробуйте ещё раз.';
  }
}
include './system/h.php';
?>
<div class='main'>
<div class='block_zero'>
<?php if($upgrade_error) { ?><div style='color:#ff7777;'><?=htmlspecialchars($upgrade_error, ENT_QUOTES, 'UTF-8')?></div><?php } ?>
<img src='/images/icon/clan.png' alt='*'/> <b>Статуя клана:</b> <img src='/images/icon/level.png' alt='*'/> <?=$i['built_1']?> уровень<br/>
<?
  
  if($i['built_1'] > 0) {

?>

Бонус: <font color='#90c090'>+<?=clan_buff($i['built_1'])?></font> к сумме параметров<br/>

<?
  
  }

?>

<font color='#90b0c0'>Прогресс:</font> <?=$progress?>%
</div>
 <div class='mini-line'></div>
<div class='block_zero'>

<?

  if($i['id'] == $clan['id'] && $clan_memb['rank'] == 4 && $i['built_1'] < 34) {

  if($_GET['up'] == true) {
  
    if($i[(value($i['built_1']) == 1 ? 'g':'s')] >= cost($i['built_1'])) {
    
      mysql_query('UPDATE `clans` SET `built_1` = `built_1` + 1,
     `'.(value($i['built_1']) == 1 ? 'g':'s').'` = `'.(value($i['built_1']) == 1 ? 'g':'s').'` - '.cost($i['built_1']).' WHERE `id` = "'.$i['id'].'"');
    
    header('location: /clan/built/');
    
    }
  
  }

?>

  <center><a href='/clan/built/?up=true' class='button'>Улучшить за <img src='/images/icon/<?=(value($i['built_1']) == 1 ? 'gold':'silver')?>.png' alt= '*' /> <?=cost($i['built_1'])?></a></center>

<?

  }

?>

</div>
</div>
<?

include './system/f.php';
  break;


}

?>