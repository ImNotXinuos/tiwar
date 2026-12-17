<?
list($msec, $sec) = explode(chr(32), microtime());

// Получаем актуальные данные игрока в самом конце страницы.
// Это не зависит от того, переиспользовал ли конкретный раздел переменную $user.
$footer_user = false;
if (!empty($footer_user_id)) {
    $footer_user = mysql_fetch_array(mysql_query('SELECT * FROM `users` WHERE `id` = "'.(int)$footer_user_id.'" LIMIT 1'));
}

$online = (int)mysql_result(mysql_query('SELECT COUNT(*) FROM `users` WHERE `online` > "'.(time() - 300).'"'), 0);

if ($footer_user)
{
?>
<div class='line'></div>
<div class='player menuList'>
  <li class='original' style='padding:5px 5px 3px;border:0;'>
    <span style='float:right;'><?=((int)$footer_user['save'] === 1 ? '<a href="/settings/">Настройки</a>':'<a href="/save/">Сохранить</a>')?></span>
    <img src='/images/icon/race/<?=$footer_user['r'].($footer_user['online'] > (time() - 300) ? '':'-off')?>.png' alt='*'/>
    <b><?=$footer_user['login']?></b>
  </li>
  <li style='border:0;padding:3px 0 5px;white-space:normal;'>
    <a class='inline' href='/user/'><img src='/images/icon/user.png' alt='*'/>Мой герой</a>
    <?php if (!empty($clan)) { ?><a class='inline' href='/clan/'><img src='/images/icon/clan.png' alt='*'/>Мой клан</a><?php } ?>
    <a class='inline' href='/'><img src='/images/icon/arrow.png' alt='*'/>На главную</a>
    <?php if ((int)$footer_user['access'] > 0) { ?><a class='inline' href='/adm/'><img src='/images/icon/arrow.png' alt='*'/>Админ-панель</a><?php } ?>
  </li>
</div>
<div class='center' style='padding:5px 0;'>
  <img src='/images/icon/level.png' alt='lvl'/> <?=((int)$footer_user['level'])?>
  | <img src='/images/icon/gold.png' alt='g'/> <?=number_format((int)$footer_user['g'],0,',',' ')?>
  | <img src='/images/icon/silver.png' alt='s'/> <?=number_format((int)$footer_user['s'],0,',',' ')?>
</div>
</div>
<div class='line'></div>
<br/>
<div align='center'>
  <a href='/forum/'>Форум</a> | <a href='/chat/'>Чат</a> | <a href='/rating/'>Рейтинг</a>
  <br/><span class='small grey'>ID игрока: <?=((int)$footer_user['id'])?></span>
  <br/><div class='mb10'></div>
  <span class='medium grey'><a class='grey' href='/common/'>Общее</a> | <a class='grey' href='http://tiwar.ru'>Overmobile</a></span><br/>
  <span class='small grey'><?=round((($sec+$msec)-$gtime),3)?> сек, <?=date('H:i:s')?> | <a href='/online'><font color='#999'>В игре: <?=n_f($online)?></font></a><br/>Битва титанов © 2015, 16+</span>
</div>
<?
}
else
{
?>
<br/><div class='center'><div class='mb10'></div><span class='medium grey'><a class='grey' href='/common/'>Общее</a> | <a class='grey' href='http://tiwar.ru'>Overmobile</a></span><br/>
<span class='small grey'><?=round((($sec+$msec)-$gtime),3)?> сек, <?=date('H:i:s')?> | Онлайн: <?=n_f($online)?><br/>Битва титанов © 2015, 16+</span></div><br/>
<?
}
?>
</body>
</html>
<?
if (ob_get_level() > 0) ob_end_flush();
?>