<?
include './system/common.php';
include './system/functions.php';
include './system/user.php';

if (!$user) {
    header('location: /');
    exit;
}

$title = 'Карьера';
include './system/h.php';

echo '<div class="main"><div class="block_zero">';

$players = mysql_query('SELECT * FROM `users` ORDER BY (`str`+`vit`+`agi`+`def`) DESC, `id` ASC');
$ranking = array();
$position = 0;
while ($row = mysql_fetch_array($players)) {
    $ranking[] = $row;
    if ((int)$row['id'] === (int)$user['id']) $position = count($ranking);
}
$total = count($ranking);
if ($position < 1) $position = $total + 1;

$start = max(0, $position - 5);
$shown = array_slice($ranking, $start, 5);
$action = isset($_GET['action']) ? $_GET['action'] : '';
$attackView = ($action === 'attack');
$takeView = ($action === 'take');
$chapter = ($attackView || $takeView) ? 2 : 1;
$attempts = 0;
$token = mt_rand(10000000, 99999999);

if ($attackView) {
    echo '<div class="block_outer center boss-level-message"><img src="https://tiwar.ru/images/icon/2hit.png" alt=""> <span class="dgreen bold">Поздравляем!</span> <img src="https://tiwar.ru/images/icon/2hit.png" alt=""><div class="separ"></div>Ты получил <span class="dgreen">3</span> уровень!<br><span class="blue">Награда:</span> <img src="https://tiwar.ru/images/icon/gold.png" alt=""> 15 золота</div>';
    echo '<div class="center block_light"><h2 class="dgreen bold"><img src="https://tiwar.ru/images/icon/2hit.png" alt=""> Победа! <img src="https://tiwar.ru/images/icon/2hit.png" alt=""></h2><div class="separ"></div>Ты занял 1 место<div class="separ"></div><span class="blue">Награда:</span> <img src="https://tiwar.ru/images/icon/silver.png" alt=""> 10\'000\'000 серебра <span class="nwr"><img src="https://tiwar.ru/images/icon/exp.png" alt="exp"> 140 опыта</span><div class="mb5"></div><span class="yellow">Глава 2 открыта!</span></div>';
}
if ($takeView) {
    echo '<div class="center block_light"><h2 class="dgreen bold"><img src="https://tiwar.ru/images/icon/crys/1.png" alt=""> 3 из 3 вымпелов открыты! <img src="https://tiwar.ru/images/icon/crys/1.png" alt=""></h2><div class="separ"></div><span class="blue">Награда:</span> <span class="nwr"><img src="https://tiwar.ru/images/icon/exp.png" alt="exp"> 220 опыта</span></div>';
}

echo '<div class="mini-line"></div>';
echo '<div class="center blue mt5">Займи 1 место в турнире, чтобы открыть новую главу!</div>';
echo '<div class="frame mt5"><div class="wr1"><div class="wr2"><div class="wr3"><div class="wr4"><div class="wr5"><div class="wr6"><div class="wr7">';
echo '<div class="f_ttl yellow"><div class="fl">Глава '.(int)$chapter.'</div>&nbsp;</div>';
echo '<div class="f_pic_l"><div class="f_pic_r"><div class="f_sep"><div class="swr1"><div class="swr2 cntr p_sep">';
echo '<div class="yellow mb5">Ты на '.(int)$position.' месте</div>';
echo '<a href="/career/attack/?r='.$token.'" class="nbtn1 b_red w130p"><span class="lbl glow">Атаковать '.$attempts.'/5</span></a>';
echo '<table class="tlist sep mb5"><tbody><tr class="grey"><td class="nwr">Место</td><td class="w100">Имя</td><td class="nwr">Мощь</td></tr>';
foreach ($shown as $index => $entry) {
    $entryRank = $start + $index + 1;
    $entryPower = (int)$entry['str'] + (int)$entry['vit'] + (int)$entry['agi'] + (int)$entry['def'];
    $isCurrent = ((int)$entry['id'] === (int)$user['id']);
    $entryRace = max(0, min(5, (int)$entry['r']));
    $entryLogin = htmlspecialchars($entry['login'], ENT_QUOTES, 'UTF-8');
    echo '<tr'.($isCurrent ? ' class="green"' : '').'><td class="nwr">'.(int)$entryRank.'</td><td class="w100"><img src="https://tiwar.ru/images/icon/race/'.$entryRace.'.png" alt=""> '.$entryLogin.'</td><td class="nwr"><img src="https://tiwar.ru/images/icon/2hit.png" alt=""> '.number_format($entryPower, 0, ',', "'").'</td></tr>';
}
echo '</tbody></table>';
echo '</div></div></div></div></div></div></div></div></div></div>';

if ($attackView || $takeView) {
    echo '<div class="frame mt5"><div class="wr1"><div class="wr2"><div class="wr3"><div class="wr4"><div class="wr5"><div class="wr6"><div class="wr7 cntr p_sep"><div class="blue">Ежедневная награда</div>Новая награда через:<span class="nwr orange"><img src="https://tiwar.ru/images/icon/clock.png" alt="">3 ч 44 мин</span></span></div></div></div></div></div></div></div></div>';
    echo '<div class="pennants">';
    if ($takeView) {
        echo '<div class="w33 ib vat"><div class="pennon p_green"><div class="p_open"><div class="p_ttl">Ресурсы</div><div class="p_ico"><img src="https://tiwar.ru/images/res/8.png" width="35" height="35" alt=""></div><div class="p_text">2</div></div></div></div>';
        echo '<div class="w33 ib vat"><div class="pennon p_red"><div class="p_open"><div class="p_ttl line2">Звездная пыль</div><div class="p_ico"><img src="https://tiwar.ru/images/icon/dust-big.png" width="35" height="35" alt=""></div><div class="p_text">3</div></div></div></div>';
        echo '<div class="w33 ib vat"><div class="pennon p_blue"><div class="p_open"><div class="p_ttl">Опыт</div><div class="p_ico"><img src="https://tiwar.ru/images/icon/exp-big.png" width="35" height="35" alt=""></div><div class="p_text">220</div></div></div></div>';
    } else {
        echo '<div class="w33 ib vat"><div class="pennon p_green"><div class="p_close"><div class="p_ttl">Ресурсы</div></div></div></div>';
        echo '<div class="w33 ib vat"><div class="pennon p_red"><div class="p_close"><div class="p_ttl line2">Звездная пыль</div></div></div></div>';
    }
    if (!$takeView) {
        echo '<div class="w33 ib vat"><div class="pennon p_blue"><div class="p_close"><div class="p_ttl">Опыт</div></div></div></div>';
        echo '<div class="mt5 cntr"><a href="/career/take/?r='.$token.'" class="nbtn1 b_green2 w150p"><span class="lbl glow">Забрать награду</span></a></div>';
    }
    echo '</div>';
}

echo '<div class="mini-line"></div>';
echo '<ul class="hint"><li>Чем выше глава, тем больше награда!</li><li>Ежедневная награда выдается в случайном порядке и обновляется в 10:00 мск</li><li>1 из 3 ежедневных наград бесплатная, остальные за золото</li><li>Заняв 1 место в турнире, ты сможешь забрать всю награду бесплатно!</li></ul>';
echo '</div><div class="line"></div><div class="player menuList"><li><a href="/user/"><img src="https://tiwar.ru/images/icon/main/user.png" alt="">Мой герой</a></li><li class="noBorder"><a href="/"><img src="https://tiwar.ru/images/icon/main/index.png" alt="">На главную</a></li></div></div>';
include './system/f.php';
?>