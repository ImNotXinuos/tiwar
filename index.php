<?
    
    include './system/common.php';
    
 include './system/functions.php';
        
      include './system/user.php';
        
    $title = 'Главная'; 

   include './system/h.php';  

   


    if($user) {

?>

<?



if ($user['news_read'] == '1') 
{ 

    $newsCheck = mysql_query("SELECT * FROM `forum_topic` WHERE `sub`='$subNews' ORDER BY `id` DESC LIMIT 1");
    $data = mysql_fetch_assoc($newsCheck); 

    if (isset($_GET['readandgo'])) 
    { 
        mysql_query("UPDATE `users` SET `news_read` ='0' WHERE `id`='".$user['id']."'");
        header("Location:/forum/topic/".$data['id']); 
        exit; 
    } 


        ?> 
    <div class='content'> 
        <center> 
            <font color='#30c030'> 
                Новая тема в новостях! 
            </font> 
            <div class='separator'></div> 
            <img src='/images/icon/forum_2.png' alt=''/> 
            <b> 
                <?=$news['name']?> 
            </b>  
            <img src='/images/icon/forum_2.png' alt=''/> 
            <div class='mb10'></div> 
            <a class='btn' href='/?readandgo'> 
                <span class='end'> 
                    <span class='label'> 
                        Посмотреть новость 
                    </span> 
                </span> 
            </a> 
        </center> 
    </div> 
    <? 
} 


?>
<div class='main'>
<div style='padding-top:6px;margin-bottom:3px;'>
<center><img src='/images/town/hd/main.jpg' width='98%' alt=''/></center></div>
<div class='mini-line'></div>
<div class='menuList'>
  <li><a href='/arena/' style='display: block;'><img src='/images/icon/arena.png' alt='*'/> Арена <?=($user['mp'] > 49 ? '<font color=\'#30c030\'>(+)</font>':'')?></a></li>

<?

  if($user['level'] > 4) {

?>

  <li><a href='/duel/' style='display: block;'><img src='/images/icon/league.png' alt='*'/> Дуэли <?=($user['duel_fights'] > 0 ? '<font color=\'#30c030\'>(+)</font>':'')?></a></li>

<?

  }

  if($user['level'] > 9) {

?>

  <li><a href='/coliseum/' style='display: block;'><img src='/images/icon/coliseum.png' alt='*'/> Колизей</a></li>
<li><a href='/pvp.php'><img src='https://ods.tiwar.mobi/images/icon/clanwar.png' alt='*'/> PVP Хаотические бои</a></li>

<?

  }

  $undying = mysql_query('SELECT * FROM `undying` WHERE `start` = "0" LIMIT 1');
  $undying = mysql_fetch_array($undying);  

?>

  <li><a href='/undying/'><img src='/images/icon/bar.png' alt='*'/> Долина бессмертных 

<?
  
  if($undying) {

   $undying_time = round(($undying['time'] - time()) / 3600);
if($undying_time > 1) {

?>

<font color='#909090'>(< <?=$undying_time?> час<?=($undying_time > 1 ? 'ов':'а')?>)</font>

<?

}
else
{

?>

<font color='#909090'>(<?=_time(($undying['time'] - time()))?>)</font>

<?

}

  }

?>

  </a></li>
  <li><a href='/king/'><img src='/images/icon/king.png' alt='*'/> Король бессмертных
<li><a href='/lair.php'><img src='/images/lair.gif' alt='*'/> Логово монтстров
</a></li>
<?

  $cave = mysql_query('SELECT * FROM `cave` WHERE `user` = "'.$user['id'].'"');
  $cave = mysql_fetch_array($cave);

?>
  <li><a href='/cave/'><img src='/images/icon/cave.png' alt='*'/> Пещера <?=(($cave['dawn'] == 0 OR $cave['dawn'] == 1 && $cave['time'] <= time() OR $cave['dawn'] == 1 && $cave['gather'] == 1 && $cave['time'] <= time()) ? '<font color="#30c030">(+)</font>':'')?></a></li>

</div>

<div class='mini-line'></div>

<div class='menuList'>
  <li><a href='/trade/exchange/' style='display: block;'><img src='/images/icon/gold.png' alt='*'/> <span class='dgreen'> Получить золото</span></a></li>
  <li><a href='/shop/' style='display: block;'><img src='/images/icon/equip.png' alt='*'/> Магазин снаряжения</a></li>
<?

if($user['level'] > 2) {

?>
<?
$camp=mysql_fetch_assoc(mysql_query("SELECT * FROM `campaign` WHERE `id_user`='".$user['id']."' LIMIT 1"));
               if($camp['limit']<=time() AND $camp['status']=='4'){
    mysql_query("UPDATE `campaign` SET `status`='0', `udar`='9', `kol`='3' WHERE `id_user`='".$user['id']."' LIMIT 1");
               }
               if($camp){
    if($camp['kol']>0){
        $metka='<span class="small green">[готов]</span>';
    }else{
        $metka='<span class="small grey">['._time($camp['limit']-time()).']</span>';
    }
               }else{
                   $metka=FALSE;
               }
    ?><li><a href='/campaign/'><img src='/images/icon/farm.png' alt='*'/> Поход <span style='float: right;'><?=$metka?></span></a></li>


<?

  }
  
  

?>
  
  </a></li>

<li><a href='/smith/' style='display: block;'><img src='/images/icon/smith.png' alt='*'/> Кузница<br><small><font color='#fff'>Руны, заточка, бонус</small></font></a></li>

  <li><a href='/lab/' style='display: block;'><img src='/images/icon/lab.png' alt='*'/> Лаборатория<br><small><font color='#fff'>Эффекты, элексиры, премиум</small></font></a></li>


  <li><a href='/clans/' style='display: block;'><img src='/images/icon/clan.png' alt='*'/> Кланы</a></li>

</div>
<div class='mini-line'></div>
<div class='menuList'>
  <li><a href='/user/'><img src='/images/icon/user.png' alt='*'/> Мой герой</a></li>
  <li><a href='/'><img src='/images/icon/arrow.png' alt='*'/> На главную</a></li>
</div>
<div class='block center' style='padding:8px 4px;white-space:normal;'>
  <img src='/images/icon/silver.png' alt='Серебро'/> <b><?=n_f($user['s'])?></b> <span class='grey'>серебра</span>
  &nbsp;|&nbsp;
  <img src='/images/icon/gold.png' alt='Золото'/> <b><?=n_f($user['g'])?></b> <span class='yellow'>золота</span>
</div>
</div>

<?

    if(isSet($_GET['exit'])) {
    
        setCookie('id', '');
  setCookie('password', '');
    
    header('location: /');
    
    }
    


    }
    else
    {


$login = _string($_POST['login']);
  $login = strToLower($login);

    $password = _string($_POST['password']);


    if($login && $password) {
    
    $q = mysql_query('SELECT * FROM `users` WHERE `login` = "'.$login.'" AND `password` = "'.$password.'" LIMIT 1');
 
 $user = mysql_fetch_array($q);
      
      if($user) {
    
    setCookie('id', $user['id'], time() + 86400, '/');
setCookie('password', $password, time() + 86400, '/');
    
         header('location: /');
 
      
      }
    
    }

$ref = _string(_num($_GET['ref']));

?>
<div><div class='main' style='word-wrap:break-word;'><span style='text-shadow:none;'></span><div class='center'><img src='/images/logo/bitva_titanov.png' alt='Битва титанов' height='40px'/><br/><img src='/images/town/hd/main.jpg' width='100%' alt=''/></div><div class='block_zero center'><h1>Сражайся вместе с нами</h1><span class='medium'>Впервые на мобильниках. Игра, о которой ходят легенды<br/>Теперь к легенде можешь прикоснуться и ты!</span><div class='mb10'></div><h1 class='yellow'>В игре уже <?=n_f(mysql_result(mysql_query('SELECT COUNT(*) FROM `users`'),0))?>  игроков!</h1></div><div class='mini-line' style='margin-top:5px;'></div><div class='block_zero center' style='padding-top:15px;'><div class='bigBtn'><a class='btn' href='/start/<?=$ref?>'><span class='end'><span class='label'><span class='green'>Начать свой путь</span></span></span></a></div></div><div class='separ'></div>
<?
if($_GET['sign_in'] == 1) {
?>
<div class='content' align='center'>
  <form action='?' method='post'>
    Имя персонажа:<br/>   <input name="login" value="" size="20" maxlength="255" class="text"><br/>
           Пароль:<br/>   <input name="password" value="" size="20" maxlength="255" type="password" class="text"><br>
<span class='btn'><span class='end'><input class='label' type='submit' value='Войти'>Войти</span></span>
</form></div>
<?
}
?>
<div class='block_zero center' style='padding:12px;'>
<?
if($_GET['sign_in'] != 1) {
?>
<a class='btn' href='/?sign_in=1'><span class='end'><span class='label'>Войти</span></span></a>
<?
}
?>
</div><div class='mini-line'></div><div class='block_zero'><div class='center'><img src='/images/icon/2hit.png' alt=''/> <span class='bold'>Об игре</span> <img src='/images/icon/2hit.png' alt=''/></div><ul>«Битва титанов» - захватывающая игра, для мобильных телефонов<br/>Сражения, приключения, общение, любовь - всё это, неотъемлемая часть нашего мира</ul></div></div>
<?

    }
    
include './system/f.php';

?>