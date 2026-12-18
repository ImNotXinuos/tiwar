<?php
include './system/common.php';
include './system/functions.php';
include './system/user.php';

if (!$user) {
    header('Location: /');
    exit;
}

$title = 'Трофеи';
include './system/h.php';
?>

<div class="main">
    <div class="title">Трофеи</div>
    <div class="line"></div>
    <div class="block_zero center">
        Раздел трофеев пока не подключён к базе данных этой версии игры.
        <br><br>
        Данные персонажа и прогресс заданий не затрагиваются.
    </div>
    <div class="mini-line"></div>
    <div class="menuList">
        <li><a href="/sage/"><img src="/images/icon/arrow.png" alt="">Вернуться в Хижину мудреца</a></li>
    </div>
</div>

<?php include './system/f.php'; ?>
