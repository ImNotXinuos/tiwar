<?php

/**
 * Модуль новостей БТ без говна
 * @author  ilovephp@spaces.ru
 * @license  public
 * @since  1.0
 * @link( @author, https://vk.com/elfi98)
 */

/**
 * Install
 * 
 * 1) Поместить код в файлы которые указаны в комментах
 * 2) Если всё правильно разместили, то перейти по адресу site.ru/?install_news
 * 3) Не забудьте выставить айди своего раздела с новостями в переменную @var $subNews
 * 4)  Заменить также файл forum.php на тот что находиться в архиве
 * 
 *  P.S @author AlexPriadko (elfi,eskrano)
 *  Заказать любые скрипты кроме скриптов к фм можете у меня в лс 
 *  @link( PM, vk.com/elfi98) 
 *  Всем бобра! Мод полностью бесплатный!
 * 
 */


/** следующий код поместить в самый низ /system/user.php **/


/**
 * Айди раздела в котором новости.
 * @var integer
 */
$subNews = 1;

/** end of /system/user.php **/


/**
 * Этот код поместить в индекс игры.
 */

/**index**/

/**
 * ИНСТАЛЯТОР ТИПА УДАЛИТЬ ПОСЛЕ УСТАНОВКИ
 */
if (isset($_GET['install_news']))
{
	if ($user['access'] >= '2')
	{
		if (!isset($user['news_read']))
		{
			mysql_query("ALTER TABLE `users` ADD `news_read` ENUM( '0', '1' ) NOT NULL DEFAULT '0'");
			?>
			<div class ="content"/>
				<center>
					Модуль новостей успешно установлен!
				</center>
			</div>
			<?
		} else {
			?>	
			<div class ="content"/>	
				<center>
					Модуль новостей уже был установлен ... 
				</center>
			</div>
			<?
		}
	}
}

/**
 * ИНСТАЛЯТОР ТИПА КОНЕЦ УДАЛИТЬ ПОСЛЕ УСТАНОВКИ
 */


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




