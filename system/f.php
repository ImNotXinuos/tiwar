<?

list($msec, $sec) = explode(chr(32), microtime());

$online = mysql_num_rows(mysql_query('SELECT * FROM `users` WHERE `online` > \''.(time() - 300).\''));

if($user)
{
?>
<div class='line'></div>
<div class='foot'>
  <span style='float:right;'><?=($user['save'] == 1 ? '<a href="/settings/">Настройки</a>':'<a href="/save/">Сохранить</a>')?></span><img src='/images/icon/race/<?=$user['r'].($user['online'] > (time() - 300) ? '':'-off')?>.png' alt='*'/>
 <?=$user['login']?></b>
</div>
<br/>
<div align='center'>
  <a href='/forum/'>Форум</a> | <a href='/chat/'>Чат </a> | <a href='/rating/'>Рейтинг</a>
<br/><div class='mb10'></div><span class='medium grey'><a class='grey' href='/common/'>Общее</a> | <a class='grey' href='http://tiwar.ru'>Overmobile</a></span><br/>
        <span class='small grey'><?=round((($sec+$msec)-$gtime),3)?> сек,<!-- 100 --> <?=date('H:i:s')?> | <a href='/online'><font color='#999'>В игре: <?=n_f($online)?></a></font><br/>Битва титанов © 2015, 16+</span></div><span style='text-shadow:none;'></span></div>

<?php
}
else
{
?>
<br/><div class='center'><div class='mb10'></div><span class='medium grey'><a class='grey' href='/common/'>Общее</a> | <a class='grey' href='http://tiwar.ru'>Overmobile</a></span><br/>
        <span class='small grey'><?=round((($sec+$msec)-$gtime),3)?> сек,<!-- 100 --> <?=date('H:i:s')?> | Онлайн: <?=n_f($online)?><br/>Битва титанов © 2015, 16+</span></div><br/><span style='text-shadow:none;'></span></div>
<?php if($user) { ?>
<div class='line'></div>
<div class='main'>
<div class='menuList'>
  <li><a href='/user/'><img src='/images/icon/user.png' alt='*'/> Мой герой</a></li>
<?php if($clan) { ?><li><a href='/clan/'><img src='/images/icon/clan.png' alt='*'/> Мой клан</a></li><?php } ?>
</body>
</html>
<?php
}
?>

  <li><a href='/'><img src='/images/icon/arrow.png' alt='*'/> На главную</a></li>
<?php if((int)$user['access'] !== 0) { ?><li><a href='/adm/'><img src='/images/icon/arrow.png' alt='*'/> Админ-панель</a></li><?php } ?>
</div>
<div style='height:8px;'></div>
<div class='block center' style='padding:9px 4px;white-space:normal;margin-bottom:4px;'>
<img src='/images/icon/silver.png' width='16' height='16' alt='Серебро' style='vertical-align:middle;'/>
<b><?=number_format((int)$user['s'],0,',',' ')?></b> <span class='grey'>серебра</span>
&nbsp;|&nbsp;
<img src='/images/icon/gold.png' width='16' height='16' alt='Золото' style='vertical-align:middle;'/>
<b><?=number_format((int)$user['g'],0,',',' ')?></b> <span class='yellow'>золота</span>
</div>
</div>
<div class='line'></div>
<?php } ?>
</body></html>
<?php
ob_end_flush();
?>
