<?

    include 'system/common.php';
    
 include 'system/functions.php';
        
      include 'system/user.php';
	  $title = 'Кристалы';    

include './system/h.php';  
    $act = isset($_GET['act']) ? $_GET['act'] : null;
switch($act)
{


default:
session_start();

if($_SESSION['plat']>time()){
echo '<b><font color="red">Подбирать кристалы можно раз в минуту</font></b>';
}else{

  if($user['plat_open']>0){
$_SESSION['plat'] = time()+60;
  ?>

<div class='block'>

<font color='#f05010'>Вы подобрали кристал</font>
  <div class='separator'></div>
<?

  mysql_query('UPDATE `users` SET `plat_open` = "0" WHERE `id` = "'.$user['id'].'"');
    mysql_query('UPDATE `users` SET `plat` = `plat`+"1" WHERE `id` = "'.$user['id'].'"');
	  ?>
	  
  У вас теперь : <?=$user['plat']+1?> кристал(-ов)
</div>

<?

  }else{
  header('location: /');
  }
  $_SESSION['plat'] = time()+60;
  }
  break;
  case 'top':
  $top = mysql_query("SELECT * FROM `users` WHERE `plat` > 0 ORDER BY `plat` DESC LIMIT 10");
    echo "<div class=\"content\"><center><b>ТОП 10 по турниру</b></center></div>";
	   echo '<div class=\'line\'></div>';
	   $count = mysql_num_rows(mysql_query("SELECT * FROM `users` WHERE `plat` > 0"));
  if($count==0){echo "<div class=\"content\"><center><b>Список пуст</b></center></div>";}
  while($t = mysql_fetch_assoc($top))
{
echo "<div class=\"content\"><img src='/images/icon/race/".$t['r'].($t['online'] > time() - 300 ? '':'-off').".png' alt='*'/> <a href='/user/".$t['id']."/'>".$t['login']."</a></br>
Кристалов : <b>".$t['plat']."</b> <img src='/images/plat.png'></div>";
}
  break;
  case 'wins':
  $wins = mysql_query("SELECT * FROM `win_plat` ORDER BY `id` DESC LIMIT 10");
   $count = mysql_num_rows(mysql_query("SELECT * FROM `win_plat`"));
  if($count==0){echo "<div class=\"content\"><center><b>Список пуст</b></center></div>";}
  while($w = mysql_fetch_assoc($wins))
{
$t = mysql_fetch_array(mysql_query("SELECT * FROM `users` WHERE `id` = '".$w['id_user']."'"));
echo "<div class=\"content\"><img src='/images/icon/race/".$t['r'].($t['online'] > time() - 300 ? '':'-off').".png' alt='*'/> <a href='/user/".$t['id']."/'>".$t['login']."</a></br>
Набрал Кристалов : <b>".$w['plat']."</b> <img src='/images/plat.png'></div>";
}
  break;
  }
include 'system/f.php';

?>