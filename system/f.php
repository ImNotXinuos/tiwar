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
<div class='main'>
  <div class='foot' style='padding:5px 5px 0;margin:0;'>
    <span style='float:right;'><?=((int)$footer_user['save'] === 1 ? '<a href="/settings/">Настройки</a>':'<a href="/save/">Сохранить</a>')?></span>
    <img src='/images/icon/race/<?=$footer_user['r'].($footer_user['online'] > (time() - 300) ? '':'-off')?>.png' alt='*'/>
    <b><?=$footer_user['login']?></b>
  </div>
  <div class='menuList'>
    <li><a href='/user/' style='padding-top:0;'><img src='/images/icon/user.png' alt='*'/> Мой герой</a></li>
    <?php if (!empty($clan)) { ?><li><a href='/clan/'><img src='/images/icon/clan.png' alt='*'/> Мой клан</a></li><?php } ?>
    <li><a href='/'><img src='/images/icon/arrow.png' alt='*'/> На главную</a></li>
    <?php if ((int)$footer_user['access'] > 0) { ?><li><a href='/adm/'><img src='/images/icon/arrow.png' alt='*'/> Админ-панель</a></li><?php } ?>
  </div>
  <div style='height:8px;'></div>
  <div class='block center' style='padding:9px 4px;white-space:normal;margin-bottom:4px;'>
    <img src='/images/icon/silver.png' width='16' height='16' alt='Серебро' style='vertical-align:middle;'/>
    <span style='font-size:14px;font-weight:400;'><?=number_format((int)$footer_user['s'],0,',',' ')?></span> <span class='grey'>серебра</span>
    &nbsp;|&nbsp;
    <img src='/images/icon/gold.png' width='16' height='16' alt='Золото' style='vertical-align:middle;'/>
    <span style='font-size:14px;font-weight:400;'><?=number_format((int)$footer_user['g'],0,',',' ')?></span> <span class='yellow'>золота</span>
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