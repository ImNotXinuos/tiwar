<?
    
    include './system/common.php';
    
 include './system/functions.php';
        
      include './system/user.php';
    
if(!$user) {

  header('location: /');
    
exit;

}


switch($_GET['action']) {

default:

    $title = 'Рейтинг кланов';    

include './system/h.php';  

?>

<div class='main'>
<div class='block_zero'>
<?

    $max = 10;
  $count = mysql_result(mysql_query('SELECT COUNT(*) FROM `clans`'),0);
  $pages = ceil($count/$max);
   $page = _string(_num($_GET['page']));

    if($page > $pages) {
    
   $page = $pages;
    
    }
  
    if($page < 1) {
    
   $page = 1;
    
    }
    
  $start = $page * $max - $max;


  if($page == 1) {
  
    $i = $page - 1;
  
  }
  elseif($page == 2) {
    
    $i = ($page + 9);
  
  }
  else
  {
  
    $i = ($page * 10) - 9;
  
  }

if($count > 0) {

$q = mysql_query('SELECT * FROM `clans` ORDER BY `level` DESC,`exp` DESC LIMIT '.$start.', '.$max.'');
  while($row = mysql_fetch_array($q)) {
  
  $i++;

if(true) {

?>
<?=$i?> место<br/>
<table cellpadding='0' cellspacing='0'>
<tr>
<td><img src='/images/icon/clan/gerb/<?=$row['gerb']?>.png' alt='*'/></td><td valign='top' style='padding-left: 5px;'><img src='/images/icon/clan/<?=$row['r']?>.png' alt=''*/> <a href='/clan.php?id=<?=$row['id']?>'><?=$row['name']?></a><br/>
<img src='/images/icon/level.png'/> Уровень: <b><?=$row['level']?></b><br/>
<img src='/images/icon/exp.png' alt='*'/> Опыт: <?=n_f($row['exp'])?></td>
</tr></table>
</div><div class='mini-line'></div>

<?

  }
  else
  {

?>

<img src='/images/icon/clan/<?=$row['r']?>.png' alt=''*/> <a href='/clan/<?=$row['id']?>'><?=$row['name']?></a>, <img src='/images/icon/level.png'/> <?=$row['level']?><br>

<?

  }


  }

?>

<hr><?=pages('?')?>

<?

  }
  else
  {

?>


<?

  }
  
?>
<div class='menuList'><li>
<a href='/clans/create/'><img src='/images/icon/clan.png' alt='*'/> Создать клан</a></li></div>
</div>
</div>
</div>

<?

include './system/f.php';

  break;

  case 'create':

    $title = 'Создать клан';    

include './system/h.php';  

$cost = 2500;

?>

<div class='main'>

<?

  if($clan) {

?>

<div class='block_zero center'><font color='#999'>Для создания клана необходимо выйти из уже существующего</font></div>

<?

  }
  else
  {
  
$create_error = '';
$name = trim((string)($_POST['name'] ?? ''));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $name !== '') {
  $name_len = preg_match_all('/./us', $name, $name_chars);
  if ($name_len < 5 || $name_len > 20 || !preg_match('/^[\\p{Cyrillic}\\p{Latin} ]+$/u', $name)) {
    $create_error = 'Название должно содержать от 5 до 20 русских или латинских символов.';
  } else {
    try {
      $pdo = _legacy_pg_connect();
      if (!$pdo) throw new Exception('Database connection unavailable');
      $pdo->beginTransaction();
      $wallet = $pdo->prepare('SELECT g FROM users WHERE id = :uid FOR UPDATE');
      $wallet->execute([':uid'=>(int)$user['id']]);
      $gold = (int)$wallet->fetchColumn();
      if ($gold < $cost) {
        $create_error = 'Недостаточно золота. Для создания клана нужно '.$cost.' золота.';
        $pdo->rollBack();
      } else {
        $duplicate = $pdo->prepare('SELECT id FROM clans WHERE LOWER(name) = LOWER(:name) LIMIT 1');
        $duplicate->execute([':name'=>$name]);
        if ($duplicate->fetch(PDO::FETCH_ASSOC)) {
          $create_error = 'Клан с таким названием уже существует.';
          $pdo->rollBack();
        } else {
          $debit = $pdo->prepare('UPDATE users SET g = g - :cost WHERE id = :uid AND g >= :cost');
          $debit->execute([':cost'=>$cost, ':uid'=>(int)$user['id']]);
          if ($debit->rowCount() !== 1) throw new Exception('Gold debit failed');
          $insert = $pdo->prepare('INSERT INTO clans (name, r) VALUES (:name, :race) RETURNING id');
          $insert->execute([':name'=>$name, ':race'=>(int)$user['r']]);
          $clan_id = (int)$insert->fetchColumn();
          $now = time();
          $member = $pdo->prepare('INSERT INTO clan_memb (clan, user, rank, time, last_update) VALUES (:clan, :user, 4, :joined, :next_update)');
          $member->execute([':clan'=>$clan_id, ':user'=>(int)$user['id'], ':joined'=>$now, ':next_update'=>$now + 86400]);
          $pdo->commit();
          header('Location: /clan/'); exit;
        }
      }
    } catch (Throwable $e) {
      if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
      error_log('CLAN_CREATE_ERROR: '.$e->getMessage());
      $create_error = 'Не удалось создать клан. Золото не списано.';
    }
  }
}

?>

<div class='block_zero' align='center'>
  <?php if ($create_error !== '') { ?><div class='error'><?=htmlspecialchars($create_error, ENT_QUOTES, 'UTF-8')?></div><?php } ?>
  <form action='' method='post'>
  Название клана:<br/>
  <input name='name' class='text medium-text' maxlength='20' minlength='5' pattern='[А-Яа-яЁёA-Za-z ]{5,20}' required><br/>
  <span class='btn'><span class='end'><input class='label' type='submit' value='Создать'>Создать</span></span><br/>
  <font color='#999'>Цена: <img src='/images/icon/gold.png' alt='*'/> <?=$cost?> золота</font>
  </form>
  <div class='grey'>В названии можно использовать от 5 до 20 русских или латинских символов.</div>
</div>
</div>
<?
  
  }

include './system/f.php';

  break;
  
}

?>