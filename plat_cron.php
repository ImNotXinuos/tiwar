<?
    include 'system/common.php';
    
 include 'system/functions.php';
        
      include 'system/user.php';
	  $title = 'Кристалы';    

include './system/h.php';  
   
  $top = mysql_fetch_assoc(mysql_query("SELECT * FROM `users` WHERE `plat` > 0 ORDER BY `plat` DESC LIMIT 1"));
	   echo '<div class=\'line\'></div>';
	   $count = mysql_num_rows(mysql_query("SELECT * FROM `users` WHERE `plat` > 0 ORDER BY `plat` DESC LIMIT 1"));
  if($count==0){echo "<div class=\"content\"><center><b>Список пуст</b></center></div>";}else{
  mysql_query("INSERT INTO `win_plat` SET `id_user` = '".$top['id']."',`plat` = '".$top['plat']."'");
  mysql_query("UPDATE `users` SET `g` = `g`+'10000' WHERE `id` = '".$top['id']."'");
mysql_query("UPDATE `users` SET `plat_open` = '0', `plat` = '0' WHERE `plat` > 0");
}
include 'system/f.php';

?>