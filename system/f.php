<?

list($msec, $sec) = explode(chr(32), microtime());

$online = mysql_num_rows(mysql_query('SELECT * FROM `users` WHERE `online` > \''.(time() - 300).\''));

if($user)
{
    // Read balances directly from the database so the footer never relies on a stale player array.
    $footer_user = mysql_fetch_array(mysql_query('SELECT `s`, `g`, `level` FROM `users` WHERE `id` = "'.(int)$user['id'].'" LIMIT 1'));
    if(!$footer_user) $footer_user = $user;
?>
<div class='line'></div>
<div class='main'>
<div class='menuList'>
  <li><a href='/user/'><img src='/images/icon/user.png' alt='*'/> Мой герой</a></li>
<?php
  if($clan) echo '<li><a href="/clan/"><img src="/images/icon/clan.png" alt="*"/> Мой клан</a></li>';
?>
  <li><a href='/'><img src='/images/icon/arrow.png' alt=''/> На главную</a></li>
<?php
  if($user['access'] != 0) echo '<li><a href="/adm/"><img src="/images/icon/arrow.png" alt="*"/> Админ-панель</a></li>';
?>
</div></div>
<div class='line'></div>
<div class='foot'>
  <span style='float:right;'><?=($user['save'] == 1 ? '<a href="/settings/">Настройки</a>':'<a href="/save/">Сохранить</a>')?></span><img src='/images/icon/race/<?=$user['r'].($user['online'] > (time() - 300) ? '':'-off')?>.png' alt='*'/>
 <?=$user['login']?></b>
  <div style='display:block!important;visibility:visible!important;opacity:1!important;text-align:center;padding:7px 2px 3px;color:#fff;font-size:13px;font-weight:bold;background:#201b1b;border-top:1px solid #5c5853;margin-top:5px;'>
    <span style='white-space:nowrap;'><img src='/images/icon/level.png' alt='Уровень'/> Уровень: <?=n_f($footer_user['level'] ?? $user['level'] ?? 0)?></span>
    <span style='display:inline-block;margin:0 7px;color:#777;'>|</span>
    <span style='white-space:nowrap;'><img src='/images/icon/silver.png' alt='Серебро'/> Серебро: <?=n_f($footer_user['s'] ?? $user['s'] ?? 0)?></span>
    <span style='display:inline-block;margin:0 7px;color:#777;'>|</span>
    <span style='white-space:nowrap;'><img src='/images/icon/gold.png' alt='Золото'/> Золото: <?=n_f($footer_user['g'] ?? $user['g'] ?? 0)?></span>
  </div>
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
</body>
</html>
<?php
}
?>
</body></html>
<?php
ob_end_flush();
?>
