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
    if ((int)$row['id'] === (int)$user['id']) {
        $position = count($ranking);
    }
}
$total = count($ranking);
if ($position < 1) $position = $total + 1;

// Show up to two positions above and below the current player, matching the original career screen.
$start = max(0, $position - 3);
$shown = array_slice($ranking, $start, 5);
$attackView = (isset($_GET['action']) && $_GET['action'] === 'attack');
$attempts = $attackView ? 2 : 0;

echo '<div class="center blue mt5">Займи 1 место в турнире, чтобы открыть новую главу!</div>';
echo '<div class="frame mt5"><div class="wr1"><div class="wr2"><div class="wr3"><div class="wr4"><div class="wr5"><div class="wr6"><div class="wr7">';
echo '<div class="f_ttl yellow"><div class="fl">Глава 1</div>&nbsp;</div>';
echo '<div class="f_pic_l"><div class="f_pic_r"><div class="f_sep"><div class="swr1"><div class="swr2 cntr p_sep">';
echo '<div class="yellow mb5">Ты на '.(int)$position.' месте</div>';
echo '<a href="/career/attack/?r='.mt_rand(10000000, 99999999).'" class="nbtn1 b_red w130p"><span class="lbl glow">Атаковать '.$attempts.'/5</span></a>';
echo '<table class="tlist sep mb5"><tbody><tr class="grey"><td class="nwr">Место</td><td class="w100">Имя</td><td class="nwr">Мощь</td></tr>';
foreach ($shown as $index => $entry) {
    $entryRank = $start + $index + 1;
    $entryPower = (int)$entry['str'] + (int)$entry['vit'] + (int)$entry['agi'] + (int)$entry['def'];
    $isCurrent = ((int)$entry['id'] === (int)$user['id']);
    $race = max(0, min(5, (int)$entry['r']));
    $login = htmlspecialchars($entry['login'], ENT_QUOTES, 'UTF-8');
    echo '<tr'.($isCurrent ? ' class="green"' : '').'><td class="nwr">'.(int)$entryRank.'</td><td class="w100"><img src="https://tiwar.ru/images/icon/race/'.$race.'.png" alt=""> '.$login.'</td><td class="nwr"><img src="https://tiwar.ru/images/icon/2hit.png" alt=""> '.number_format($entryPower, 0, ',', "'").'</td></tr>';
}
echo '</tbody></table>';
echo '</div></div></div></div></div></div></div></div></div></div>';
echo '<div class="mini-line"></div>';
echo '<ul class="hint"><li>Чем выше глава, тем больше награда!</li><li>Ежедневная награда выдается в случайном порядке и обновляется в 10:00 мск</li><li>1 из 3 ежедневных наград бесплатная, остальные за золото</li><li>Заняв 1 место в турнире, ты сможешь забрать всю награду бесплатно!</li></ul>';
echo '</div><div class="line"></div><div class="player menuList"><li><a href="/user/"><img src="https://tiwar.ru/images/icon/main/user.png" alt="">Мой герой</a></li><li class="noBorder"><a href="/"><img src="https://tiwar.ru/images/icon/main/index.png" alt="">На главную</a></li></div></div>';
include './system/f.php';
?>