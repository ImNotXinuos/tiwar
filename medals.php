<?php
include './system/common.php';
include './system/functions.php';
include './system/user.php';
require_once './system/medals.php';

if (!$user) {
    header('Location: /');
    exit;
}

$user_id = (int)$user['id'];
$progress = medal_get_progress($user_id);

// Migrate facts already present in the game data into trophy progress.
$cave_record = mysql_fetch_array(mysql_query('SELECT `id` FROM `cave` WHERE `user`="'.$user_id.'" LIMIT 1'));
if ($cave_record) {
    mysql_query('UPDATE `user_medals` SET `cave_visited`=1, `updated_at`="'.time().'" WHERE `user_id`="'.$user_id.'"');
}
if ((int)$user['save'] === 1) {
    mysql_query('UPDATE `user_medals` SET `hero_saved`=1, `updated_at`="'.time().'" WHERE `user_id`="'.$user_id.'"');
}
medal_refresh_award($user_id);
$progress = medal_get_progress($user_id);

$boss_wins = min(5, (int)$progress['boss_level5_wins']);
$cave_done = (int)$progress['cave_visited'] >= 1;
$saved_done = (int)$progress['hero_saved'] >= 1;
$completed_tasks = (($boss_wins >= 5) ? 1 : 0) + ($cave_done ? 1 : 0) + ($saved_done ? 1 : 0);
$awarded = (int)$progress['fighter_awarded'] === 1;
$clan_bonus = $awarded ? 5 : 0;
$parameter_bonus = $awarded ? 10 : 0;

$title = 'Трофеи';
include './system/h.php';

function medal_bar($value, $max) {
    $percent = $max > 0 ? (int)floor(($value / $max) * 100) : 0;
    if ($percent < 0) $percent = 0;
    if ($percent > 100) $percent = 100;
    return '<div class="stat_bar" style="margin:2px 0px 2px;"><div class="progress" style="width:'.$percent.'%"></div></div>';
}
?>

<div class="main">
    <div class="block_zero center blue">
        Собирай трофеи и становись сильнее<br>
        У Великого титана должны быть все трофеи!
    </div>
    <div class="mini-line"></div>

    <div class="center">
        <div class="block_zero">
            <img src="/images/medals/50x50/1.png" alt="Трофей бойца">
        </div>
        <div class="dot-line"></div>
        <div class="block_zero">
            <span class="blue bold">Трофей бойца</span><br>
            Выполнено заданий: <?php echo $completed_tasks; ?> из 3
            <?php if ($awarded) { ?><br><span class="dgreen">Трофей получен!</span><?php } ?>
        </div>
    </div>

    <div class="mini-line"></div>

    <div class="block_zero">
        <img src="/images/icon/quest.png" alt=""> <b class="dgreen">Победи босса 5 уровня</b><br>
        <span class="blue">Прогресс:</span> <?php echo $boss_wins; ?> из 5
        <?php echo medal_bar($boss_wins, 5); ?>
        <div class="mb10"></div>
        <div class="center">
            <a class="btn" href="/campaign/"><span class="end"><span class="label">Перейти к выполнению</span></span></a>
        </div>
    </div>

    <div class="dot-line"></div>

    <div class="block_zero">
        <img src="/images/icon/quest.png" alt=""> <b class="dgreen">Спустись в пещеру</b><br>
        <span class="blue">Прогресс:</span> <?php echo $cave_done ? '1 из 1' : '0 из 1'; ?>
        <?php echo medal_bar($cave_done ? 1 : 0, 1); ?>
        <div class="mb10"></div>
        <div class="center">
            <?php if (!$cave_done) { ?>
                <a class="btn" href="/cave/"><span class="end"><span class="label">Перейти к выполнению</span></span></a>
            <?php } else { ?>
                <span class="dgreen">Выполнено</span>
            <?php } ?>
        </div>
    </div>

    <div class="dot-line"></div>

    <div class="block_zero">
        <img src="/images/icon/quest.png" alt=""> <b class="dgreen">Сохрани персонажа</b><br>
        <span class="blue">Прогресс:</span> <?php echo $saved_done ? '1 из 1' : '0 из 1'; ?>
        <?php echo medal_bar($saved_done ? 1 : 0, 1); ?>
        <div class="mb10"></div>
        <div class="center">
            <?php if (!$saved_done) { ?>
                <a class="btn" href="/save/"><span class="end"><span class="label">Перейти к выполнению</span></span></a>
            <?php } else { ?>
                <span class="dgreen">Выполнено</span>
            <?php } ?>
        </div>
    </div>

    <div class="mini-line"></div>

    <div class="block_zero center">
        <span class="blue">Мои трофеи:</span>
        <div class="mb5"></div>
        <?php if ($awarded) { ?>
            <img src="/images/medals/50x50/1.png" alt="Трофей бойца"><br>
            <span class="dgreen">Трофей бойца</span>
        <?php } else { ?>
            Вы пока еще не заработали ни одного трофея.
        <?php } ?>
    </div>

    <div class="mini-line"></div>

    <div class="block_zero">
        <span class="blue">Бонус трофеев:</span><br>
        <span class="dgreen">+<?php echo $clan_bonus; ?>%</span> к клановому опыту<br>
        <span class="dgreen">+<?php echo $parameter_bonus; ?></span> ко всем параметрам
    </div>

    <div class="mini-line"></div>
    <ul class="hint">
        <li>За каждый полученный трофей вы получаете +5% к клановому опыту и +10 ко всем параметрам. Бонусы суммируются.</li>
    </ul>

    <div class="mini-line"></div>
    <div class="menuList">
        <li><a href="/sage/"><img src="/images/icon/arrow.png" alt="">Вернуться в хижину мудреца</a></li>
    </div>
</div>

<?php include './system/f.php'; ?>
