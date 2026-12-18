<?php
include './system/common.php';
include './system/functions.php';
include './system/user.php';

if (!$user) {
    header('Location: /');
    exit;
}

$title = 'Хижина мудреца';
include './system/h.php';
?>

<div class="main">
    <div class="block_zero center blue">
        Выполняй задания, собирай трофеи и реликвии
    </div>
    <div class="mini-line"></div>
    <div class="block_zero center" style="padding:14px 5px;">
        <div class="title">Хижина мудреца</div>
        <span class="small grey">Место испытаний, наград и достижений героя</span>
    </div>
    <div class="mini-line"></div>
    <div class="menuList">
        <li>
            <a href="/quest/">
                <img src="/images/icon/quest.png" alt="">
                Задания <span class="green">(+)</span><br>
                <span class="white small">Выполняй задания, получай хорошую награду</span>
            </a>
        </li>
        <li>
            <a href="/medals/">
                <img src="/images/icon/quest.png" alt="">
                Трофеи<br>
                <span class="white small">Получи все трофеи и стань легендарным титаном</span>
            </a>
        </li>
    </div>
</div>

<?php include './system/f.php'; ?>
