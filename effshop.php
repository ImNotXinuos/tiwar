<?
include './system/common.php';
include './system/functions.php';
include './system/user.php';

if (!$user) {
    header('location: /');
    exit;
}

$action = isset($_GET['action']) ? (string)$_GET['action'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$title = 'Усиление персонажа';
include './system/h.php';

$asset = 'https://tiwar.ru/images/';
?>
<div class='main' style='word-wrap:break-word;'>
  <div class='center'>
    <div class='block_zero'>
      <span class='blue'>Мощные усиления персонажа - сила, опыт, награда!</span>
    </div>
    <div class='dot-line'></div>
    <?
    if ($action === 'blessing' || $action === 'effect') {
        echo "<div class='block_zero center'>";
        echo "<span class='blue'>Покупка усиления</span><br/>";
        echo "<span class='grey'>Механика покупки этого усиления ещё не подключена. Золото не списывается.</span>";
        echo "<div class='separ'></div><a class='btn' href='/effshop/'><span class='end'><span class='label'>Вернуться к усилениям</span></span></a>";
        echo "</div><div class='mini-line'></div>";
    } else {
    ?>
    <div class='block_zero'>
      <img src='https://tiwar.ru/images/icon/premium.png' alt=''/>
      <span class='bold blue'>Благословение</span>
      <img src='https://tiwar.ru/images/icon/premium.png' alt=''/><br/>
      <img src='https://tiwar.ru/images/icon/sumstat.png' alt=''/>
      <span class='dgreen'>+1'052</span> к сумме параметров<br/>
      <img src='https://tiwar.ru/images/icon/exp.png' alt=''/>
      <span class='dgreen'>+25%</span> к опыту
      <div class='separ'></div>
      <a class='btn' href='/effshop/blessing/?r=38229798'><span class='end'><span class='label'>Купить за <img src='https://tiwar.ru/images/icon/gold.png' alt=''/>100 золота</span></span></a><br/>
      <span class='grey'>Время действия - 3 дня</span>
    </div>
    <div class='mini-line'></div>
    <div class='block_zero'>
      <div class='l-shine mr5'><img src='https://tiwar.ru/images/effects/10.png' alt='' style='margin-right:3px;float:left;'/></div>
      <img src='https://tiwar.ru/images/icon/equip.png' alt='' class='mr5'/> <b>Основное усиление</b><br/>
      <span class='small'><span class='dgreen'>+25%</span> к опыту.<br/>При поражении, получать <span class='dgreen'>75%</span> от опыта и серебра<br/><div style='clear:both;'></div></span>
      <div class='mb10'></div>
      <div class='center'><a class='btn' href='/effshop/10/?r=38229798'><span class='end'><span class='label'>Купить за <img src='https://tiwar.ru/images/icon/gold.png' alt=''/>25 золота</span></span></a><br/></div>
    </div>
    <div class='dot-line'></div>
    <div class='block_zero'>
      <div class='l-shine mr5'><img src='https://tiwar.ru/images/effects/11.png' alt='' style='margin-right:3px;float:left;'/></div>
      <img src='https://tiwar.ru/images/icon/equip.png' alt='' class='mr5'/> <b>Боевое усиление</b><br/>
      <span class='small'><span class='dgreen'>+524</span> к сумме параметров<br/><span class='dgreen'>+25%</span> к опыту<br/><div style='clear:both;'></div></span>
      <div class='mb10'></div>
      <div class='center'><a class='btn' href='/effshop/11/?r=38229798'><span class='end'><span class='label'>Купить за <img src='https://tiwar.ru/images/icon/gold.png' alt=''/>25 золота</span></span></a><br/></div>
    </div>
    <div class='dot-line'></div>
    <div class='block_zero'>
      <div class='l-shine mr5'><img src='https://tiwar.ru/images/effects/12.png' alt='' style='margin-right:3px;float:left;'/></div>
      <img src='https://tiwar.ru/images/icon/equip.png' alt='' class='mr5'/> <b>Добывающее усиление</b><br/>
      <span class='small'><span class='dgreen'>-25%</span> к времени поиска и добычи в пещере.<br/><span class='dgreen'>+25%</span> к опыту<br/><div style='clear:both;'></div></span>
      <div class='mb10'></div>
      <div class='center'><a class='btn' href='/effshop/12/?r=38229798'><span class='end'><span class='label'>Купить за <img src='https://tiwar.ru/images/icon/gold.png' alt=''/>25 золота</span></span></a><br/></div>
    </div>
    <div class='mini-line'></div>
    <ul class='hint'>
      <li>Все усиления действуют 24 часа</li>
      <li>При повторной покупке усиления, время складывается</li>
    </ul>
    <?
    }
    ?>
    <div class='mini-line'></div>
    <div class='menuList'><li><a href='/lab/'><img src='https://tiwar.ru/images/icon/arrow.png' alt=''/>Вернуться в лабораторию</a></li></div>
  </div>
</div>
<?
include './system/f.php';
?>
