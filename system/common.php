<?php

session_start();
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', '0');

/*
 * Compatibility layer for this legacy game.
 * The original mysql_* extension was removed from PHP 7.
 * These wrappers preserve the old API while using mysqli.
 */
$GLOBALS['_legacy_mysql_link'] = null;
$GLOBALS['_legacy_mysql_error'] = '';

if (!function_exists('mysql_connect')) {
    function mysql_connect($server = null, $username = null, $password = null, $new_link = false, $client_flags = 0) {
        $host = getenv('DB_HOST') ?: ($server ?: 'localhost');
        $user = getenv('DB_USERNAME');
        $pass = getenv('DB_PASSWORD');

        if ($user === false || $user === '') $user = $username ?? '';
        if ($pass === false) $pass = $password ?? '';

        mysqli_report(MYSQLI_REPORT_OFF);
        $link = @mysqli_connect($host, $user, $pass);
        if (!$link) {
            $GLOBALS['_legacy_mysql_error'] = mysqli_connect_error();
            return false;
        }
        $GLOBALS['_legacy_mysql_link'] = $link;
        return $link;
    }

    function mysql_select_db($database_name, $link_identifier = null) {
        $link = $link_identifier ?: ($GLOBALS['_legacy_mysql_link'] ?? null);
        $database = getenv('DB_DATABASE') ?: $database_name;
        if (!$link || !$database || !@mysqli_select_db($link, $database)) {
            $GLOBALS['_legacy_mysql_error'] = $link ? mysqli_error($link) : 'Database connection is not configured';
            return false;
        }
        return true;
    }

    function mysql_query($query, $link_identifier = null) {
        $link = $link_identifier ?: ($GLOBALS['_legacy_mysql_link'] ?? null);
        if (!$link) {
            $GLOBALS['_legacy_mysql_error'] = 'Database connection is not configured. Set DB_HOST, DB_DATABASE, DB_USERNAME and DB_PASSWORD in Render.';
            return false;
        }
        $result = @mysqli_query($link, $query);
        if ($result === false) $GLOBALS['_legacy_mysql_error'] = mysqli_error($link);
        return $result;
    }

    function mysql_fetch_array($result, $result_type = MYSQLI_BOTH) {
        if (!$result instanceof mysqli_result) return false;
        return mysqli_fetch_array($result, $result_type);
    }

    function mysql_fetch_assoc($result) {
        if (!$result instanceof mysqli_result) return false;
        return mysqli_fetch_assoc($result);
    }

    function mysql_fetch_row($result) {
        if (!$result instanceof mysqli_result) return false;
        return mysqli_fetch_row($result);
    }

    function mysql_num_rows($result) {
        return $result instanceof mysqli_result ? mysqli_num_rows($result) : false;
    }

    function mysql_result($result, $row, $field = 0) {
        if (!$result instanceof mysqli_result || !mysqli_data_seek($result, (int)$row)) return false;
        $data = mysqli_fetch_array($result, MYSQLI_BOTH);
        if ($data === false) return false;
        return $data[$field] ?? false;
    }

    function mysql_insert_id($link_identifier = null) {
        $link = $link_identifier ?: ($GLOBALS['_legacy_mysql_link'] ?? null);
        return $link ? mysqli_insert_id($link) : false;
    }

    function mysql_affected_rows($link_identifier = null) {
        $link = $link_identifier ?: ($GLOBALS['_legacy_mysql_link'] ?? null);
        return $link ? mysqli_affected_rows($link) : false;
    }

    function mysql_escape_string($unescaped_string) {
        $link = $GLOBALS['_legacy_mysql_link'] ?? null;
        return $link ? mysqli_real_escape_string($link, $unescaped_string) : addslashes($unescaped_string);
    }

    function mysql_real_escape_string($unescaped_string, $link_identifier = null) {
        $link = $link_identifier ?: ($GLOBALS['_legacy_mysql_link'] ?? null);
        return $link ? mysqli_real_escape_string($link, $unescaped_string) : addslashes($unescaped_string);
    }

    function mysql_error($link_identifier = null) {
        $link = $link_identifier ?: ($GLOBALS['_legacy_mysql_link'] ?? null);
        return $link ? mysqli_error($link) : ($GLOBALS['_legacy_mysql_error'] ?? '');
    }

    function mysql_close($link_identifier = null) {
        $link = $link_identifier ?: ($GLOBALS['_legacy_mysql_link'] ?? null);
        if (!$link) return false;
        $closed = mysqli_close($link);
        if ($link === ($GLOBALS['_legacy_mysql_link'] ?? null)) $GLOBALS['_legacy_mysql_link'] = null;
        return $closed;
    }

    function mysql_data_seek($result, $row_number) {
        return $result instanceof mysqli_result ? mysqli_data_seek($result, (int)$row_number) : false;
    }

    function mysql_free_result($result) {
        if (!$result instanceof mysqli_result) return false;
        mysqli_free_result($result);
        return true;
    }
}

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbUser = getenv('DB_USERNAME');
$dbPass = getenv('DB_PASSWORD');
$dbName = getenv('DB_DATABASE');

if ($dbUser !== false && $dbUser !== '' && $dbName !== false && $dbName !== '') {
    $dbLink = mysql_connect($dbHost, $dbUser, $dbPass === false ? '' : $dbPass);
    if ($dbLink) {
        mysql_select_db($dbName, $dbLink);
        if ($GLOBALS['_legacy_mysql_link']) {
            mysqli_set_charset($GLOBALS['_legacy_mysql_link'], 'utf8');
        }
    }
}
?>