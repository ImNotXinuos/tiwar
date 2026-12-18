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
  
  $title = 'Лаборатория';    
  
  include './system/h.php';
?>
<div class='main' style='word-wrap:break-word;'>
  <div class='center'>
    <div class='block_zero'>
      <img src='https://tiwar.ru/images/town/hd/lab2.jpg' width='100%' alt=''/>
    </div>
    <div class='dot-line'></div>
    <div class='block_zero'>
      <span class='blue'>В лаборатории можно усилить своего персонажа</span>
    </div>
  </div>
  <div class='mini-line'></div>
  <div class='menuList'>
    <li>
      <a href='/effshop/' style='display:block;'>
        <img src='/images/icon/equip.png' alt=''/>Усиление персонажа<br/>
        <span class='white small'>Увеличение силы, опыта и награды</span>
      </a>
    </li>
    <li>
      <a href='/lab/alchemy/' style='display:block;'>
        <img src='/images/icon/alchemy.png' alt=''/>Эликсиры<br/>
        <span class='grey small'>Доступно с <img src='/images/icon/level.png' alt='' style='padding:0px'/> 5 уровня</span>
      </a>
    </li>
    <li>
      <a href='/coliseum/merchant/' style='display:block;'>
        <img src='/images/icon/equip.png' alt=''/>Камень и трава<br/>
        <span class='grey small'>Доступно с <img src='/images/icon/level.png' alt='' style='padding:0px'/> 5 уровня</span>
      </a>
    </li>
  </div>
</div>
<?
include './system/f.php';
  break;
  case 'alchemy':

$title = 'Эликсиры';
include './system/h.php';

echo "<div class='main' style='word-wrap:break-word;'>";

if ((int)$user['level'] < 5) {
    echo "<div class='block_zero center'>";
    echo "Для доступа в <img src='https://tiwar.ru/images/icon/alchemy.png' alt=''> Алхимию требуется <img src='https://tiwar.ru/images/icon/level.png' alt=''> 5 уровень персонажа<br/>";
    echo "Ваш уровень: <img src='https://tiwar.ru/images/icon/level.png' alt=''> ".(int)$user['level']."<br/>";
    echo "<div class='separ'></div>";
    echo "Уровень можно прокачать в битве с <img src='https://tiwar.ru/images/icon/arena.png' alt=''> <span class='yellow'>Боссом</span>";
    echo "<div class='mb10'></div>";
    echo "<a class='btn' href='/bossfight/'><span class='end'><span class='label'>Перейти на босса</span></span></a>";
    echo "</div>";
} else {
    echo "<div class='block_zero center'>";
    echo "<span class='blue'>Алхимия</span><br/>";
    echo "<span class='grey'>Раздел открыт. Для восстановления списка эликсиров нужна следующая часть оригинальной страницы.</span>";
    echo "</div>";
}

echo "</div>";
include './system/f.php';
break;

  case 'wiz':

$title = 'Колдун';

include './system/h.php';

if($_GET['potion'] == true) {
    
  if($user['g'] < 15) $errors[] = 'Не хватает <img src=\'/images/icon/gold.png\' alt=\'*\'/> '.(15 - $user['g']).' золота<div class=\'separ\'></div><a href=\'/trade/\'>Купить</a>';

  if($errors) {

    echo '<div class=\'block\' align=\'center\'>';
    
    foreach($errors as $error) {
      
      echo $error.'<br/>';
      
    }
  
    echo '</div>
<div class=\'mini-line\'></div>';

  }
  else
  {


    $potion_bought = mysql_query('UPDATE users SET g = g - 15, hp = '.((int)$user['vit'] * 2).', mp = '.(int)$user['mana'].' WHERE id = '.(int)$user['id'].' AND g >= 15');
    if(!$potion_bought || mysql_affected_rows() < 1) {
      header('location: /lab/wiz/');
      exit;
    }

    $referal = _string($_GET['referal']);
    
    if($referal) {
    
      header('location: '.$referal);

    }
    else
    {
    
      header('location: /lab/wiz/');
    
    }
  
  }

}

echo '<div class=\'main\'>
<div class=\'block_zero\' align=\'center\'>
  <img src=\'/images/town/wizard.png\' alt=\'*\'/>
</div>
<div class=\'mini-line\'></div>
<div class=\'block_zero center\'>
  <table cellpadding=\'0\' cellspacing=\'0\'>
  <tr>
  <td><img src=\'/images/alchemy/potion.png\' alt=\'*\'/></td>
  <td valign=\'top\' style=\'padding-left: 5px;\'><b>Настойка бодрости</b><br/>
  <small><small>+100% маны и жизни</small></small></td>
  </tr></table>
  <div class=\'separ\'></div>
  <div align=\'center\'>
    <a class=\'btn\' href=\'/lab/wiz/?potion=true\'><span class=\'end\'><span class=\'label\'>Купить</a></span></span><br/>
    <font color=\'#909090\'>Цена: <img src=\'/images/icon/gold.png\' alt=\'*\'/> 15 золота</font>
  </div></div>
</div>';

include './system/f.php';
       break;
  case 'premium':

$title = 'Благославение';

include './system/h.php';

if($_GET['buy'] == true) {
  
  if($premium) $errors[] = 'Вы уже активировали благославение';
  
  if($user['g'] < 500) $errors[] = 'Не хватает <img src=\'/images/icon/gold.png\' alt=\'*\'/> '.(500 - $user['g']).' золота<div class=\'separ\'></div><a href=\'/trade/\'>Купить</a>';
  
  if($errors) {
    
    echo '<div class=\'block\' align=\'center\'>';
    
    foreach($errors as $error) {
      
      echo $error.'<br/>';
      
    }
  
    echo '</div>
<div class=\'mini-line\'></div>';
  
  }
  else
  {

    mysql_query('UPDATE `users` SET `g` = `g` - 500 WHERE `id` = \''.$user['id'].'\'');
      
    mysql_query('INSERT INTO `premium` (`user`,
                                        `time`) VALUES ("'.$user['id'].'",
                                            "'.(time() + (86400 * 14)).'")');   

    mysql_query('UPDATE `users` SET `str` = `str` + 200,
                                    `vit` = `vit` + 200,
                                    `agi` = `agi` + 200,
                                    `def` = `def` + 200 WHERE `id` = \''.$user['id'].'\'');

    header('location: /lab/premium/');
  
  }

}

echo '<div class=\'main\'>
<div class=\'block_zero\' align=\'center\'>
  <img src=\'/images/town/prem-'.($premium ? 'on':'off').'.png\' alt=\'*\'/></li>
</div>
<div class=\'mini-line\'></div>
<div class=\'block_zero center\'>
<font color=\'#90c090\'>+200</font> ко всем параметрам<br/>
  <font color=\'#90c090\'>+25%</font> к опыту<br/>
  Время поиска и добычи ресурсов на <font color=\'#90c090\'>10%</font> меньше<br> '.($premium ? 'Осталось: '._time($premium['time'] - time()):'<a class=\'btn\' href=\'/lab/premium/?buy=true\'><span class=\'end\'><span class=\'label\'>Купить</a></span></span><br/>
  <font color=\'#909090\'>Цена: <img src=\'/images/icon/gold.png\' alt=\'*\'/> 500 золота</font>').'</li>
</div></div>';

include './system/f.php';
       break;

}

?>