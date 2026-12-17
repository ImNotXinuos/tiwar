<?
    
    include './system/common.php';
    
 include './system/functions.php';
        
      include './system/user.php';
    
if(!$user OR $user['access'] < 1) {

  header('location: /');
    
exit;

}

switch($_GET['action']) {
  default:

    $title = 'Панель управления';    

include './system/h.php';

?>

<div class='main'>
<div class='menuList'>
  <li><a href='/adm/clon/'><img src='/images/icon/arrow.png' alt='*'/> Проверка на мультаводство</a></li>
  <li><a href='/adm/ban/'><img src='/images/icon/arrow.png' alt='*'/> Управление банами</a></li>
<?

  if($user['access'] == 2) {

?>
  <li><a href='/adm/acc/'><img src='/images/icon/arrow.png' alt='*'/> Управление аккаунтами</a></li>
  <li><a href='/adm.php?action=unitpay'><img src='/images/icon/arrow.png' alt='*'/> UnitPay</a></li>
  <li><a href='/adm/deposit/'><img src='/images/icon/arrow.png' alt='*'/> Выдача золота и серебра</a></li>
  <li><a href='/adm/trade/'><img src='/images/icon/arrow.png' alt='*'/> Передача вещей</a></li>
  <li><a href='/adm/training/'><img src='/images/icon/arrow.png' alt='*'/> Выдать полностью прокаченную тренировку</a></li>
  <li><a href='/adm/bots/'><img src='/images/icon/arrow.png' alt='*'/> Управление игровыми персонажами</a></li>

<?

  }
  
?>

</div>
</div>
<?

include './system/f.php';
  
  break;
  case 'clon':

    $title = 'Проверка на мультаводство';    

include './system/h.php';

?>

<div class='main'>
<div class='block_zero'>

<?

$id = _string(_num($_POST['id']));
  if($id) {
    $users = mysql_query('SELECT * FROM `users` WHERE `id` = "'.$id.'"');
    $users = mysql_fetch_array($users);
  
  if(!$users) {
      header('location: /adm/clon/');
  exit;
  }

  $count = mysql_result(mysql_query('SELECT COUNT(*) FROM `users` WHERE `ip` = "'.$users['ip'].'" AND `id` != "'.$users['id'].'"'),0);

?>
IP: <?=$users['ip']?> [<?=$users['ua']?>]<br/>
</div>
 <div class='mini-line'></div>
<div class='block_zero'>


<?

if($count > 0) {

$q = mysql_query('SELECT * FROM `users` WHERE `ip` = "'.$users['ip'].'" AND `id` != "'.$users['id'].'"');

  while($row = mysql_fetch_array($q)) {

?>

<img src='/images/icon/race/<?=$row['r']?>.png' alt='*'/> <a href='/user/<?=$row['id']?>/'><?=$row['login']?></a><br/>

<?

  }

}
else
{

?>

<font color='#999'>Персонажей нет!</font>

<?

}
  
  }
  else
  {

?>

  <form action='/adm/clon/' method='post'>
    ID персонажа:<br/><input name='id'/><br/>
    <input type='submit' value='Поиск'/>
  </form>

<?

  }

?>

</div>

</div>
<?

include './system/f.php';

  break;

  case 'ban':

    $title = 'Управление банами';    

include './system/h.php';

?>

<div class='main'>
 <div class='mini-line'></div>

<?

if($_GET['list'] == true) {
    $max = 10;
  $count = mysql_result(mysql_query('SELECT COUNT(*) FROM `ban` WHERE `time` > "'.time().'"'),0);
  $pages = ceil($count/$max);
   $page = _string(_num($_GET['page']));

    if($page > $pages) {
    
   $page = $pages;
    
    }
  
    if($page < 1) {
    
   $page = 1;
    
    }
    
  $start = $page * $max - $max;

if($count > 0) {


$id = _string(_num($_GET['id']));

  if($id) {
  
  $ban = mysql_query('SELECT * FROM `ban` WHERE `id` = "'.$id.'"');
  $ban = mysql_fetch_array($ban);
  
  if(!$ban) {
  
    header('location: /adm/ban/list/?page='.$page);
    
  exit;
  
  }
  
?>

  <div class='block_zero'>
    
  </div>
  <div class='mini-line'></div>

<?

  if($_GET['delete'] == true) {
  
    mysql_query('DELETE FROM `ban` WHERE `id` = "'.$id.'"');
  
  header('location: /adm/ban/list/?page='.$page);
  
  }
  
  }

?>

<div class='block_zero'>

<?

$q = mysql_query('SELECT * FROM `ban` WHERE `time` > "'.time().'" ORDER BY `id` DESC LIMIT '.$start.', '.$max.'');

  while($row = mysql_fetch_array($q)) {

  $u = mysql_query('SELECT * FROM `users` WHERE `id` = "'.$row['user'].'"');
  $u = mysql_fetch_array($u);

?>

  <span style='float: right;'><a href='/adm/ban/list/?id=<?=$row['id']?>&delete=true&page=<?=$page?>'>x</a></span><img src='/images/icon/race/<?=$u['r'].($u['online'] > time() - 300 ? '':'-off')?>.png' alt='*'/> <a href='/user/<?=$u['id']?>/'><?=$u['login']?></a>
  <br/>
  Осталось: <?=_time($row['time'] - time())?> 
<br>
<?
  }
?>

  <hr><?=pages('/adm/ban/list/?')?><hr>

<?
 
}
else
{


}

?>

</div>
</div>
<?

}
else
{

$id = _string(_num($_POST['id']));
  if($id) {
    $users = mysql_query('SELECT * FROM `users` WHERE `id` = "'.$id.'"');
    $users = mysql_fetch_array($users);
  
  if(!$users OR $users['access'] >= $user['access']) {
      header('location: /adm/ban/');
  exit;
  }

  $d = _string(_num($_POST['d']));

  $h = _string(_num($_POST['h']));
  if($h > 24) {
     $h = 24;
  }

  $m = _string(_num($_POST['m']));
  if($m > 60) {
     $m = 60;
  }
  
  $count = mysql_result(mysql_query('SELECT COUNT(*) FROM `ban` WHERE `user` = "'.$users['id'].'"'),0);
  if($count == 0) {
  
    mysql_query('INSERT INTO `ban` (`user`,
                                    `time`,
                                      `ip`) VALUES ("'.$users['id'].'",
               "'.(time() + ($d * 86400) + ($h * 3600) + ($m * 60)).'",
                                                    "'.$users['ip'].'")');

?>

<div class='content' align='center'>
   <img src='/images/icon/ok.png' alt='*'/> <font color='#3c3'>Персонаж заблокирован!</font></div>

<?
  
  }
  else
  {

?>

<div class='content' align='center'>
<img src='/images/icon/error.png' alt='*'/> <font color='#c66'>Персонаж уже заблокирован!</font><br/></div>

<?
  
  }

?>

<div class='mini-line'></div>

<?
  
  }

?>

<div class='block_zero'>

  <form action='/adm/ban/' method='post'>
    ID персонажа:<br/><input name='id'/><br/>
    <br/>д <input name='d' size='2' value='0'/><br/>
    <br/>ч <input name='h' size='2' value='0'/><br/>
    <br/>м <input name='m' size='2' value='0'/><br/>   
    <input type='submit' value='Забанить'/>
  </form>

</div>

<div class='mini-line'></div>
<div class='menuLiist'>
  <li><a href='/adm/ban/list/'><img src='/images/icon/arrow.png' alt='*'/> Список забаненых</a> (<?=mysql_result(mysql_query('SELECT COUNT(*) FROM `ban` WHERE `time` > "'.time().'"'),0)?>)</li>
</div>

<?

  }

include './system/f.php';

  break;

  case 'unitpay':

  if($user['access'] < 2) {

    header('location: /adm/');

  exit;

  }

    $title = 'UnitPay';    

include './system/h.php';

?>

<div class='title'><?=$title?></div>
 <div class='line'></div>

<?

    $max = 10;
  $count = mysql_result(mysql_query('SELECT COUNT(*) FROM `unitpay_payments`'),0);
  $pages = ceil($count/$max);
   $page = _string(_num($_GET['page']));

    if($page > $pages) {
    
   $page = $pages;
    
    }
  
    if($page < 1) {
    
   $page = 1;
    
    }
    
  $start = $page * $max - $max;

if($count > 0) {

?>

<div class='menu'>
  <li><table width='100%' cellpadding='0' cellspacing='0'>
  <tr>
  <td width='30%'>Имя персонажа<td>
  <td width='30%'>Сумма</td>
  <td>Статус</td>
 </tr></table></li>
<?

$q = mysql_query('SELECT * FROM `unitpay_payments` ORDER BY `id` DESC LIMIT '.$start.', '.$max.'');

  while($row = mysql_fetch_array($q)) {

  $account = mysql_query('SELECT * FROM `users` WHERE `id` = "'.$row['account'].'"');
  $account = mysql_fetch_array($account);


?>

<li><table width='100%' cellpadding='0' cellspacing='0'>
  <tr>
  <td width='30%'><img src='/images/icon/race/<?=$account['r'].($account['online'] > time() - 300 ? '':'-off')?>.png' alt='*'/> <a href='/user/<?=$account['id']?>/'><?=$account['login']?></a></td>
  <td width='30%'><?=number_format($row['sum'], 2, '.', '')?> руб.</td>
  <td><?=($row['status'] == 0 ? '<font color=\'#c06060\'>Ошибка</font>':'<font color=\'#3c3\'>Успешно</font>')?></td>
 </tr></table></li>

<?

  }

?>

 <li class='no_b'><?=pages('/adm.php?action=unitpay&')?></li>

</div>

<?

}
else
{

?>

<?

}


include './system/f.php';

  break;

  case 'deposit':

  if((int)$user['access'] < 2) {
    header('location: /adm/');
    exit;
  }

  $title = 'Выдача золота и серебра';
  include './system/h.php';
  $deposit_message = '';

  if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $target_id_raw = trim((string)($_POST['id'] ?? ''));
    $amount_raw = trim((string)($_POST['count'] ?? ''));
    $type = (string)($_POST['type'] ?? '');

    if(!in_array($type, array('g', 's'), true)) {
      $deposit_message = 'Выберите золото или серебро.';
    } elseif(!preg_match('/^[0-9]+$/D', $target_id_raw) || (int)$target_id_raw < 1) {
      $deposit_message = 'Укажите корректный ID персонажа.';
    } elseif(!preg_match('/^[0-9]+$/D', $amount_raw) || trim($amount_raw, '0') === '') {
      $deposit_message = 'Укажите положительное целое количество.';
    } elseif(strlen(ltrim($amount_raw, '0')) > 19 || (strlen(ltrim($amount_raw, '0')) === 19 && strcmp(ltrim($amount_raw, '0'), '9223372036854775807') > 0)) {
      $deposit_message = 'Сумма превышает максимальное значение хранилища.';
    } else {
      $amount_raw = ltrim($amount_raw, '0');
      $pdo = _legacy_pg_connect();
      try {
        $pdo->beginTransaction();
        $check = $pdo->prepare('SELECT id FROM users WHERE id = :id FOR UPDATE');
        $check->execute(array(':id'=>(int)$target_id_raw));
        if(!$check->fetchColumn()) {
          $deposit_message = 'Персонаж с таким ID не найден.';
          $pdo->rollBack();
        } else {
          $sql = 'UPDATE users SET '.$type.' = '.$type.' + CAST(:amount AS BIGINT) WHERE id = :id';
          $update = $pdo->prepare($sql);
          $update->execute(array(':amount'=>$amount_raw, ':id'=>(int)$target_id_raw));
          $pdo->commit();
          $deposit_message = 'Средства успешно выданы персонажу ID '.(int)$target_id_raw.'.';
        }
      } catch (Throwable $e) {
        if($pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
        error_log('ADMIN_CURRENCY_GRANT_ERROR: '.$e->getMessage());
        $deposit_message = 'Не удалось выдать средства: проверьте текущий баланс и допустимую сумму.';
      }
    }
  }

?>
<div class='main'>
  <div class='block_zero'>
    <?php if($deposit_message !== '') { ?><div class='center'><?=htmlspecialchars($deposit_message, ENT_QUOTES, 'UTF-8')?></div><div class='mini-line'></div><?php } ?>
    <b>Выдача валюты</b><br/>
    Можно выдать золото или серебро себе либо любому персонажу по его ID. Лимит поля ввода не установлен; хранилище поддерживает значения BIGINT.
    <form action='/adm/deposit/' method='post'>
      ID персонажа:<br/><input name='id' inputmode='numeric' required/><br/>
      Валюта:<br/>
      <select name='type'>
        <option value='g'>Золото</option>
        <option value='s'>Серебро</option>
      </select><br/>
      Количество:<br/><input name='count' inputmode='numeric' pattern='[0-9]+' required/><br/>
      <input type='submit' name='submit' value='Выдать'/>
    </form>
  </div>
</div>
<?
  include './system/f.php';
  break;

  case 'trade':

  if($user['access'] < 2) {

    header('location: /adm/');

  exit;

  }

    $title = 'Передача вещей';    

include './system/h.php';

?>

<div class='title'><?=$title?></div>
 <div class='line'></div>

<?

  if($_POST['submit']) {

  $id = _string(_num($_POST['id']));
$item = _string(_num($_POST['item']));


  $users = mysql_query('SELECT * FROM `users` WHERE `id` = "'.$id.'"');
  $users = mysql_fetch_array($users);

   $item = mysql_query('SELECT * FROM `items` WHERE `id` = "'.$item.'"');
   $item = mysql_fetch_array($item);

  switch($item['quality']) {
    case 0:
  $bonus = 0;
    $str =28;
    $vit =28;
    $agi =28;
    $def =28;
     break;
    case 1:
  $bonus = 5;
    $str =31;
    $vit =31;
    $agi =31;
    $def =31;

     break;

    case 2:
 $bonus = 10;
    $str =45;
    $vit =45;
    $agi =45;
    $def =45;

     break;

    case 3:
 $bonus = 10;
    $str =52;
    $vit =52;
    $agi =52;
    $def =52;

      break;

    case 4:
 $bonus = 10;
    $str =60;
    $vit =60;
    $agi =60;
    $def =60;

     break;
     
    case 5:
 $bonus = 10;
    $str =120;
    $vit =120;
    $agi =120;
    $def =120;

     break;

    case 6:
 $bonus = 10; 
    $str =170;
    $vit =170;
    $agi =170;
    $def =170;

     break;

  }

  if($users && $item) {
  
           $type = _string($_POST['type']);
    $count= _string(_num($_POST['count']));
  
  if(mysql_query('INSERT INTO `inv` (`user`,
                                     `item`,
                                    `bonus`,
                                     `_str`,
                                     `_vit`,
                                     `_agi`,
                                     `_def`) VALUES ("'.$users['id'].'",
                                                      "'.$item['id'].'",
                                                           "'.$bonus.'",
                                                             "'.$str.'",
                                                             "'.$vit.'",
                                                             "'.$agi.'",
                                                             "'.$def.'")')) {

?>

<div class='content' align='center'>Вещь успешно передана!</div>
<div class='line'></div>

<?  
  
  }
  else
  {
  
  }

  }
  else
  {
  
  
  }
  
  }

?>

<div class='content'>

  <form action='/adm/trade/' method='post'>
    ID персонажа:<br/><input name='id'/> 
    <select name='item'>
<?

    $q = mysql_query('SELECT * FROM `items` ORDER BY `id`');
while($row = mysql_fetch_array($q)) {

  switch($row['quality']) {
    case 0:
  $quality = 'П';
     break;
    case 1:
  $quality = 'О';

     break;

    case 2:
  $quality = 'Р';

     break;

    case 3:
  $quality = 'Э';

      break;

    case 4:
  $quality = 'Л';

     break;
     
    case 5:
  $quality = 'Б';

     break;

    case 6:
  $quality = 'С Б';
     break;

  }  
?>
      <option value='<?=$row['id']?>'><?=$row['id']?> / <?=$quality?> / <?=$row['name']?></option>
<?

  }

?>
    </select><br/>
    <input type='submit' name='submit' value='Передать'/>
  </form>

</div>

<?

include './system/f.php';

  break;
  case 'bots':

    if ((int)$user['access'] < 2) {
      header('location: /adm/');
      exit;
    }

    $title = 'Управление игровыми персонажами';
    include './system/h.php';
    $message = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_bot'])) {
      $bot_id = (int)_num($_POST['bot_id'] ?? 0);
      $bot = mysql_fetch_array(mysql_query('SELECT * FROM game_bots WHERE id = '.$bot_id.' LIMIT 1'));
      if ($bot) {
        $active = ((string)$bot['active'] === 't' || (string)$bot['active'] === '1') ? 0 : 1;
        mysql_query('UPDATE game_bots SET active = '.($active ? 'TRUE' : 'FALSE').', next_action_at = '.time().' WHERE id = '.$bot_id);
        $message = $active ? 'Персонаж снова активен.' : 'Персонаж приостановлен.';
      }
    }


?>
<div class='main'>
  <div class='block_zero'>
    <? if ($message !== '') { ?><div align='center'><?=htmlspecialchars($message, ENT_QUOTES, 'UTF-8')?></div><div class='mini-line'></div><? } ?>
    <b>Автоматическое население игры</b><br/>
    Сервер самостоятельно поддерживает пул из 12 игровых персонажей. Три из них получают ускоренное развитие до 60 уровня и полного мастерства. Новые персонажи создаются фоновым обработчиком без ручного добавления.
    <br/><br/>
    Всего персонажей: <?=mysql_result(mysql_query('SELECT COUNT(*) FROM game_bots'),0)?> / 12<br/>
    Ускоренное развитие: <?=mysql_result(mysql_query("SELECT COUNT(*) FROM game_bots WHERE growth_mode = 'fast' AND active = TRUE"),0)?> активных<br/>
    Уже достигли максимума: <?=mysql_result(mysql_query("SELECT COUNT(*) FROM game_bots WHERE growth_mode = 'complete'"),0)?>
  </div>
  <div class='mini-line'></div>
  <div class='block_zero'>
    <b>Созданные персонажи</b><br/>
    <?php
      $bots = mysql_query('SELECT b.id AS bot_id, b.active, b.personality, b.activity_level, b.action_count, b.last_action, b.last_action_at, b.growth_mode, b.auto_created, u.id AS user_id, u.login, u.level, u.online
        FROM game_bots b JOIN users u ON u.id = b.user_id ORDER BY b.id DESC LIMIT 100');
      $found_bots = false;
      while ($bot_row = mysql_fetch_array($bots)) {
        $found_bots = true;
        $is_active = ((string)$bot_row['active'] === 't' || (string)$bot_row['active'] === '1');
        $is_online = (int)$bot_row['online'] > time() - 300;
        $personality_names = array('balanced' => 'Сбалансированный', 'fighter' => 'Боец', 'social' => 'Общительный', 'trader' => 'Торговец');
        echo '<div class="mini-line"></div>';
        echo '<img src="/images/icon/race/0.png" alt=""/> <a href="/user/'.(int)$bot_row['user_id'].'/">'.htmlspecialchars($bot_row['login'], ENT_QUOTES, 'UTF-8').'</a> ';
        echo '<span class="small grey">ID '.(int)$bot_row['user_id'].' · '.$personality_names[$bot_row['personality']].' · активность '.(int)$bot_row['activity_level'].'% · '.((string)$bot_row['growth_mode'] === 'fast' ? 'ускоренный рост' : ((string)$bot_row['growth_mode'] === 'complete' ? 'максимум достигнут' : 'обычный рост')).((string)$bot_row['auto_created'] === 't' ? ' · создан автоматически' : '').'</span><br/>';
        echo '<span class="small">'.($is_online ? '<font color="#30c030">В игре</font>' : '<font color="#999">Не в игре</font>').' · '.($is_active ? 'Работает' : 'Приостановлен').' · действий: '.(int)$bot_row['action_count'].'</span><br/>';
        $bot_logs = mysql_query('SELECT action, details, created_at FROM game_bot_logs WHERE bot_id = '.(int)$bot_row['bot_id'].' ORDER BY created_at DESC LIMIT 3');
        while ($bot_log = mysql_fetch_array($bot_logs)) {
          echo '<div class="small grey">'.date('d.m H:i', (int)$bot_log['created_at']).' · '.htmlspecialchars($bot_log['details'], ENT_QUOTES, 'UTF-8').'</div>';
        }
        echo '<form action="/adm/bots/" method="post"><input type="hidden" name="bot_id" value="'.(int)$bot_row['bot_id'].'"/><input type="submit" name="toggle_bot" value="'.($is_active ? 'Приостановить' : 'Включить').'"/></form>';
      }
      if (!$found_bots) echo '<span class="small grey">Пока ни одного персонажа нет.</span>';
    ?>
  </div>
</div>
<?
    include './system/f.php';
    break;

  case 'training':

    if($user['access'] < 2) {
      header('location: /adm/');
      exit;
    }

    $title = 'Полностью прокаченная тренировка';
    include './system/h.php';

    $message = '';
    if(isset($_POST['submit'])) {
      $target_id = (int)_num($_POST['id']);
      $target = mysql_fetch_array(mysql_query('SELECT * FROM `users` WHERE `id` = "'.$target_id.'" LIMIT 1'));

      if(!$target) {
        $message = 'Персонаж с таким ID не найден.';
      } else {
        $str_left = max(0, 60 - (int)$target['_str']);
        $vit_left = max(0, 60 - (int)$target['_vit']);
        $agi_left = max(0, 60 - (int)$target['_agi']);
        $def_left = max(0, 60 - (int)$target['_def']);
        $mana_left = max(0, 60 - (int)$target['_mana']);
        $skill_add = $str_left + $vit_left + $agi_left + $def_left + $mana_left;

        $updated = mysql_query('UPDATE `users` SET
          `str` = `str` + '.$str_left.',
          `vit` = `vit` + '.$vit_left.',
          `agi` = `agi` + '.$agi_left.',
          `def` = `def` + '.$def_left.',
          `mana` = `mana` + '.($mana_left * 5).',
          `_str` = 60,
          `_vit` = 60,
          `_agi` = 60,
          `_def` = 60,
          `_mana` = 60,
          `skill` = `skill` + '.$skill_add.'
          WHERE `id` = "'.$target_id.'"');

        if($updated) {
          $message = 'Тренировка персонажа '.$target['login'].' (ID '.$target_id.') полностью прокачена!';
        } else {
          $message = 'Не удалось обновить тренировку. Проверьте журнал сервера.';
        }
      }
    }
?>
<div class='title'><?=$title?></div>
<div class='line'></div>
<div class='content'>
  <? if($message != '') { ?>
    <div align='center'><?=htmlspecialchars($message)?></div>
    <div class='mini-line'></div>
  <? } ?>
  Выдаёт максимальное мастерство по всем пяти характеристикам: 60/60. Недостающие характеристики и мастерство будут начислены автоматически.
  <br/><br/>
  <form action='/adm/training/' method='post'>
    ID персонажа:<br/>
    <input name='id' inputmode='numeric' required/><br/><br/>
    <input type='submit' name='submit' value='Прокачать тренировку'/>
  </form>
</div>
<?
    include './system/f.php';
    break;

	case 'acc':
		if($user['access'] < 2) {
			header('location: /adm/');
			exit;
		}
		$title = 'Редактирование Игрока';
		include './system/h.php';
		if(isset($_GET['yes'])){
		echo _string($_POST['login']);
			mysql_query('UPDATE `users` SET `login` = \''._string($_POST['login']).'\', `s` = '._string(_num($_POST['s'])).', `g` = '._string(_num($_POST['g'])).', `level` = '._string(_num($_POST['level'])).', `exp` = '._string(_num($_POST['exp'])).', `str` = '._string(_num($_POST['str'])).', `vit` = '._string(_num($_POST['vit'])).', `agi` = '._string(_num($_POST['agi'])).', `def` = '._string(_num($_POST['def'])).', `mana` = '._string(_num($_POST['mana'])).' WHERE `id` = '._string(_num($_GET['yes'])).' LIMIT 1');
			header('location: /adm/acc/');
			exit;
		}
		if(isset($_POST['submit']) & !empty($_POST['id'])){
			$acc = mysql_fetch_array(mysql_query('SELECT * FROM `users` WHERE `id` = '._string(_num($_POST['id'])).' LIMIT 1'));
			?>
			<div class="content">
				<form action='/adm/acc/yes/<?=_string(_num($_POST['id']))?>/' method='post'>
					Никнейм:
					<br/>
					<input type='text' name='login' value='<?=$acc['login']?>'/> 
					<br/>
					Кол-во серебра:
					<br/>
					<input name='s' value='<?=$acc['s']?>'/> 
					<br/>
					Кол-во золота:
					<br/>
					<input name='g' value='<?=$acc['g']?>'/> 
					<br/>
					Уровень:
					<br/>
					<input name='level' value='<?=$acc['level']?>'/> 
					<br/>	
					Опыт:
					<br/>
					<input name='exp' value='<?=$acc['exp']?>'/> 
					<br/>	
					Сила:
					<br/>
					<input name='str' value='<?=$acc['str']?>'/> 
					<br/>	
					Жизнь:
					<br/>
					<input name='vit' value='<?=$acc['vit']?>'/> 
					<br/>	
					Удача:
					<br/>
					<input name='agi' value='<?=$acc['agi']?>'/> 
					<br/>
					Защита:
					<br/>
					<input name='def' value='<?=$acc['def']?>' /> 
					<br/>
					Мана:
					<br/>
					<input name='mana' value='<?=$acc['mana']?>'/> 
					<br/>
					<input type='submit' name='submit' value='Enjoy'/>
				</form>
			</div>
			<?
		}
		else{
		?>
		<div class="content">
			<form action='/adm/acc/' method='post'>
				ID персонажа:
				<br/>
				<input name='id'/> 
				<br/>
				<input type='submit' name='submit' value='Enjoy'/>
			</form>
		</div>
		
		<?
		}
		include './system/f.php';
	break;

}
  
?>