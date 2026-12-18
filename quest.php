<?php

/**
 * quest.php 
 * Задания
 *
 * @author edgemobile group, 2014
 */

include './system/common.php';
include './system/functions.php';
include './system/user.php';
    
if (!isset ($user)) {
    header('location: /');
    exit;
}

$title = 'Задания';
include './system/h.php';

$set = array (
    'max_active_q' => 10, // максимальное количество активных квестов 
    'time' => 3600 * 10   //  время обновления уже выполненых квестов (10 ч)
);


// Place
// 1 - Арена
// 2 - Задания
// 3 - Дуэли
// 4 - Поход
// 5 - Пещера
// 6 - Колизей
// 7 - Долина бессмертных



// Обновление неактивных квестов
$q = mysql_query ('select * from `user_q` WHERE (`user`="' . $user['id'] . '") AND (`complete`="1")');
if (mysql_num_rows ($q) < $set['max_active_q']) {
    $i = 0;
    while ($user_q = mysql_fetch_array ($q)) {
        
        if ($user_q['time']<time ()) {
            $i++;
            if ($i < 10) {
                mysql_query ('UPDATE `user_q` SET `complete`="0" WHERE (`user`="' . $user['id'] . '") AND (`q`="' . $user_q['q'] . '")');
            }
        }
        
    }

}




// Обновление новых квестов
$q = mysql_query ('select * from `user_q` WHERE (`user`="' . $user['id'] . '") AND (`complete`="0")');
if (mysql_num_rows ($q) < $set['max_active_q']) {
    // Обновление квестов
    $q = mysql_query ('select * from `quest`');
    
    $i = 0;
    while ($quest = mysql_fetch_array ($q)) {
        $q_ = mysql_query ('SELECT * FROM `user_q` WHERE (`user`="' . $user['id'] . '") AND (`q`="' . $quest['id'] . '")');
        if (mysql_num_rows ($q_)==0) {
            $i++;
            if ($i <10) {
                mysql_query ('INSERT INTO `user_q` (`user`, `q`) VALUES ("' . $user['id'] . '", "' . $quest['id'] . '")');
            }
        }
           
    }
    
}

echo '
<div class="main">
    <div class="block_zero center blue">
        Выполняй задания и получай отличную награду
    </div>
    <div class="mini-line"></div>
    <div class="block_zero center">
        <img src="https://tiwar.ru/images/town/hd/sage.jpg" width="100%" alt="Хижина мудреца">
    </div>
    <div class="mini-line"></div>
    <div class="menuList">
';
 
// Выполнение квеста
if (isset ($_GET['complete'])) {
    $_GET['complete'] = (int) $_GET['complete'];
    $q = mysql_query ('select * from `user_q` WHERE (`user`="' . $user['id'] . '") AND (`q`="' . $_GET['complete'] . '")');
    if (mysql_num_rows ($q)==0) {
        header ('location: /quest.php');
        exit;
    }
    $user_q = mysql_fetch_array ($q);
    if ($user_q['complete']==1) {
        header ('location: /quest.php');
        exit;
    }
    $q_ = mysql_query ('SELECT * FROM `quest` WHERE (`id`="' . $user_q['q'] . '")');
    $quest = mysql_fetch_array ($q_);
    
    if ($user_q['c']<$quest['c']) {
        header ('location: /quest.php');
        exit;
    }
    
    
    
    
    mysql_query ('UPDATE `user_q` SET `complete`="1", `time`="' . ( time () + $set['time'] ) . '" WHERE (`user`="' . $user['id'] . '") AND (`q`="' . $quest['id'] . '")');
    mysql_query ('UPDATE `users` SET `g`=`g`+' . (int)$quest['_gold'] . ', `plat`=`plat`+' . (int)$quest['_plat'] . ', `exp`=`exp`+' . (int)$quest['_exp'] . ' WHERE (`id`="' . (int)$user['id'] . '")');

    // Опыт за выполненное задание также идёт в клан и личный вклад участника.
    if (!empty($clan) && !empty($clan_memb) && (int)$quest['_exp'] > 0) {
        $quest_clan_exp = (int)$quest['_exp'];
        mysql_query ('UPDATE `clans` SET `exp`=`exp`+' . $quest_clan_exp . ' WHERE `id`="' . (int)$clan['id'] . '"');
        mysql_query ('UPDATE `clan_memb` SET `exp`=`exp`+' . $quest_clan_exp . ' WHERE `id`="' . (int)$clan_memb['id'] . '" AND `user`="' . (int)$user['id'] . '"');
    }






    // Place
    // 2 - Задания
    // Type
    // 0 - Выполнить любые задания в хижине мудреца
    $q = mysql_query ('select * from `user_q` WHERE (`user`="' . $user['id'] . '") AND (`complete`="0")');
    if (mysql_num_rows ($q) != 0) {
        
        while ($user_q = mysql_fetch_array ($q)) {
                
            // 
            $q_ = mysql_query ('SELECT * FROM `quest` WHERE (`id`="' . $user_q['q'] . '")');
            $quest = mysql_fetch_array ($q_);
            
            
            if ($quest['place']=='2') {
            
            
                if ($quest['type']=='0') {
                    mysql_query ('UPDATE `user_q` SET `c`=`c`+1 WHERE (`user`="' . $user['id'] . '") AND (`q`="' . $quest['id'] . '")');
                }            
                
            }

        }

    }


    header ('location: /quest.php');
    
}

// Список активных квестов
$q = mysql_query ('select * from `user_q` WHERE (`user`="' . $user['id'] . '") AND (`complete`="0")');
if (mysql_num_rows ($q) == 0) {
    
    echo '
    <li>Нет активных квестов.</li>
    ';
    
}
else {

    while ($user_q = mysql_fetch_array ($q)) {
            
        // 
        $q_ = mysql_query ('SELECT * FROM `quest` WHERE (`id`="' . $user_q['q'] . '")');
        $quest = mysql_fetch_array ($q_);
        
        echo '
        <li>
            <b style="color:#90c090;">' . $quest['title'] . '</b><br/>
            <span style="font-size:12px;">' . $quest['description'] . '</span><br/>
            <span style="color:#90b0c0;">Прогресс:</span> ' . ($user_q['c'] == $quest['c'] ? '<span style="color:#30c030;">Задание выполнено!</span>':$user_q['c'] . ' из ' . $quest['c'] ). '<br/>
            <span style="color:#90b0c0;">Награда:</span> ' . ($quest['_gold'] != 0 ? ' <img src="/images/icon/gold.png" alt=""/> ' . $quest['_gold'] . ' золота' : '') . ($quest['_plat'] != 0 ? ' <img src="/images/icon/silver.png" alt=""/> ' . $quest['_plat'] . ' серебра' : '') . ($quest['_exp'] != 0 ? ' <img src="/images/icon/exp.png" alt=""/> ' . $quest['_exp'] . ' опыта' : '') . '
        <div style="text-align:center;">';
        
        if ($user_q['c']==$quest['c']) {
        
            echo '<a class="btn inline" href="/quest/?complete=' . (int)$quest['id'] . '"><span class="end"><span class="label">Завершить задание</span></span></a>';
        
        }
        else {
            switch ($quest['place']) {
                case 1:
                    $self = 'arena';
                break;
                case 2:
                    $self = 'quest';
                break;
                case 3:
                    $self = 'duel';
                break;
                case 4:
                    $self = 'farm';
                break;
                case 5:
                    $self = 'cave';
                break;
                case 6:
                    $self = 'coliseum';
                break;
                case 7:
                    $self = 'undying';
                break;
            }
            echo '<a class="btn inline" href="/' . $self . '/"><span class="end"><span class="label">Перейти к выполнению</span></span></a>';
        
        }
        
        echo '
            </div>
        </li>
        ';

    }

}



// Список активных квестов
$q = mysql_query ('select * from `user_q` WHERE (`user`="' . $user['id'] . '") AND (`complete`="1")');
if (mysql_num_rows ($q) != 0) {

    while ($user_q = mysql_fetch_array ($q)) {
            
        // 
        $q_ = mysql_query ('SELECT * FROM `quest` WHERE (`id`="' . $user_q['q'] . '")');
        $quest = mysql_fetch_array ($q_);
        
        $t_wait = ceil ( ( $user_q['time']-time () ) / 3600);
        
        echo '
        <li>
            <span style="color:grey;"><b>' . $quest['title'] . '</b><br/>
            <span style="font-size:12px;">
            <span style="font-size:12px;">' . $quest['description'] . '</span><br/>
            Будет доступно через: ' . ( $t_wait < 1 ? $t_wait . ' мин' : $t_wait . ' час(а/ов)' ) . '</span></span>
        </li>
        ';

    }

}

echo "\n    </div>\n</div>\n";

include './system/f.php';
