<?php
/**
 * Trophy progress helpers.
 * The user_medals table is managed by the deployment migration.
 */
if (!function_exists('medal_ensure_record')) {
    function medal_ensure_record($user_id) {
        $user_id = (int)$user_id;
        if ($user_id <= 0) return false;
        return mysql_query('INSERT INTO `user_medals` (`user_id`, `created_at`, `updated_at`) VALUES ("'.$user_id.'", "'.time().'", "'.time().'") ON CONFLICT (`user_id`) DO NOTHING');
    }

    function medal_get_progress($user_id) {
        medal_ensure_record($user_id);
        return mysql_fetch_array(mysql_query('SELECT * FROM `user_medals` WHERE `user_id`="'.(int)$user_id.'" LIMIT 1'));
    }

    function medal_mark_cave($user_id) {
        medal_ensure_record($user_id);
        mysql_query('UPDATE `user_medals` SET `cave_visited`=1, `updated_at`="'.time().'" WHERE `user_id`="'.(int)$user_id.'"');
        medal_refresh_award($user_id);
    }

    function medal_mark_saved($user_id) {
        medal_ensure_record($user_id);
        mysql_query('UPDATE `user_medals` SET `hero_saved`=1, `updated_at`="'.time().'" WHERE `user_id`="'.(int)$user_id.'"');
        medal_refresh_award($user_id);
    }

    // Call only from the verified boss victory handler, passing the actual defeated boss level.
    function medal_add_boss_victory($user_id, $boss_level) {
        if ((int)$boss_level !== 5) return;
        medal_ensure_record($user_id);
        mysql_query('UPDATE `user_medals` SET `boss_level5_wins`=LEAST(5, `boss_level5_wins`+1), `updated_at`="'.time().'" WHERE `user_id`="'.(int)$user_id.'"');
        medal_refresh_award($user_id);
    }

    function medal_refresh_award($user_id) {
        $progress = medal_get_progress($user_id);
        if ($progress && (int)$progress['boss_level5_wins'] >= 5 && (int)$progress['cave_visited'] >= 1 && (int)$progress['hero_saved'] >= 1 && (int)$progress['fighter_awarded'] !== 1) {
            mysql_query('UPDATE `user_medals` SET `fighter_awarded`=1, `updated_at`="'.time().'" WHERE `user_id`="'.(int)$user_id.'" AND `fighter_awarded`=0');
        }
    }

    function medal_clan_exp_amount($user_id, $base_exp) {
        $progress = medal_get_progress($user_id);
        $base_exp = (int)$base_exp;
        return ($progress && (int)$progress['fighter_awarded'] === 1) ? (int)floor($base_exp * 1.05) : $base_exp;
    }
}
?>