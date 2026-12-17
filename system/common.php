<?php
session_start();
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
ini_set('display_errors', '0');

/*
 * Legacy mysql_* compatibility layer backed by Neon PostgreSQL.
 * Configure DATABASE_URL in the hosting environment.
 */
if (!defined('MYSQL_ASSOC')) define('MYSQL_ASSOC', 1);
if (!defined('MYSQL_NUM')) define('MYSQL_NUM', 2);
if (!defined('MYSQL_BOTH')) define('MYSQL_BOTH', 3);

$GLOBALS['_legacy_pg_link'] = null;
$GLOBALS['_legacy_pg_error'] = '';
$GLOBALS['_legacy_pg_last_result'] = null;

if (!function_exists('_legacy_pg_connect')) {
    function _legacy_pg_connect() {
        if ($GLOBALS['_legacy_pg_link'] instanceof PDO) return $GLOBALS['_legacy_pg_link'];
        $url = getenv('DATABASE_URL');
        if (!$url) {
            $GLOBALS['_legacy_pg_error'] = 'DATABASE_URL is not configured';
            return false;
        }
        $parts = parse_url($url);
        if (!$parts || empty($parts['host']) || empty($parts['path'])) {
            $GLOBALS['_legacy_pg_error'] = 'DATABASE_URL is invalid';
            return false;
        }
        $dsn = 'pgsql:host=' . $parts['host'] .
            ';port=' . ($parts['port'] ?? 5432) .
            ';dbname=' . ltrim($parts['path'], '/') .
            ';sslmode=require';
        try {
            $pdo = new PDO($dsn, rawurldecode($parts['user'] ?? ''), rawurldecode($parts['pass'] ?? ''), [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_BOTH,
                PDO::ATTR_EMULATE_PREPARES => true,
                PDO::ATTR_STRINGIFY_FETCHES => true
            ]);
            $pdo->exec("SET client_encoding TO 'UTF8'");
            $GLOBALS['_legacy_pg_link'] = $pdo;
            return $pdo;
        } catch (Throwable $e) {
            $GLOBALS['_legacy_pg_error'] = $e->getMessage();
            return false;
        }
    }

    function _legacy_pg_translate($sql) {
        $out = '';
        $len = strlen($sql);
        for ($i = 0; $i < $len; $i++) {
            $c = $sql[$i];
            if ($c === '`') {
                $ident = '';
                $i++;
                while ($i < $len && $sql[$i] !== '`') $ident .= $sql[$i++];
                $out .= '"' . str_replace('"', '""', $ident) . '"';
                continue;
            }
            if ($c === "'") {
                $out .= "'";
                for ($i++; $i < $len; $i++) {
                    $v = $sql[$i];
                    if ($v === "\\" && $i + 1 < $len) {
                        $n = $sql[++$i];
                        if ($n === "'") $out .= "''";
                        elseif ($n === '"') $out .= '"';
                        elseif ($n === "\\") $out .= "\\";
                        elseif ($n === 'n') $out .= "\\n";
                        elseif ($n === 'r') $out .= "\\r";
                        elseif ($n === 't') $out .= "\\t";
                        else $out .= $n;
                        continue;
                    }
                    $out .= $v;
                    if ($v === "'") {
                        if (($sql[$i + 1] ?? '') === "'") { $out .= "'"; $i++; continue; }
                        break;
                    }
                }
                continue;
            }
            if ($c === '"') {
                $value = '';
                for ($i++; $i < $len; $i++) {
                    $v = $sql[$i];
                    if ($v === "\\" && $i + 1 < $len) {
                        $n = $sql[++$i];
                        if ($n === '"') $value .= '"';
                        elseif ($n === "'") $value .= "'";
                        elseif ($n === "\\") $value .= "\\";
                        elseif ($n === 'n') $value .= "\\n";
                        elseif ($n === 'r') $value .= "\\r";
                        elseif ($n === 't') $value .= "\\t";
                        else $value .= $n;
                        continue;
                    }
                    if ($v === '"') break;
                    $value .= $v;
                }
                $out .= "'" . str_replace("'", "''", $value) . "'";
                continue;
            }
            $out .= $c;
        }

        $sql = $out;
        $sql = preg_replace('/\bLIMIT\s+(\d+)\s*,\s*(\d+)/i', 'LIMIT $2 OFFSET $1', $sql);
        $sql = preg_replace('/\bIFNULL\s*\(/i', 'COALESCE(', $sql);
        $sql = preg_replace('/\bNOW\s*\(\s*\)/i', 'CURRENT_TIMESTAMP', $sql);
        $sql = preg_replace('/\bRAND\s*\(\s*\)/i', 'RANDOM()', $sql);
        $sql = preg_replace('/\bUNIX_TIMESTAMP\s*\(\s*\)/i', "EXTRACT(EPOCH FROM CURRENT_TIMESTAMP)::bigint", $sql);
        $sql = preg_replace('/\bUNIX_TIMESTAMP\s*\(([^()]*)\)/i', 'EXTRACT(EPOCH FROM $1)::bigint', $sql);
        $sql = preg_replace('/\bFROM_UNIXTIME\s*\(([^()]*)\)/i', 'TO_TIMESTAMP($1)', $sql);
        $sql = preg_replace('/\bSQL_CALC_FOUND_ROWS\s+/i', '', $sql);
        return $sql;
    }

    function mysql_connect($server = null, $username = null, $password = null, $new_link = false, $client_flags = 0) {
        return _legacy_pg_connect();
    }

    function mysql_select_db($database_name, $link_identifier = null) {
        return _legacy_pg_connect() !== false;
    }

    function mysql_query($query, $link_identifier = null) {
        $pdo = _legacy_pg_connect();
        if (!$pdo) return false;
        try {
            $translated = _legacy_pg_translate($query);
            $stmt = $pdo->query($translated);
            $GLOBALS['_legacy_pg_last_result'] = $stmt;
            $GLOBALS['_legacy_pg_error'] = '';
            return $stmt;
        } catch (Throwable $e) {
            $GLOBALS['_legacy_pg_error'] = $e->getMessage();
            error_log('Legacy PostgreSQL query failed: ' . $e->getMessage());
            return false;
        }
    }

    function mysql_fetch_array($result, $result_type = MYSQL_BOTH) {
        if (!$result instanceof PDOStatement) return false;
        $mode = $result_type === MYSQL_ASSOC ? PDO::FETCH_ASSOC : ($result_type === MYSQL_NUM ? PDO::FETCH_NUM : PDO::FETCH_BOTH);
        $row = $result->fetch($mode);
        return $row === false ? false : $row;
    }

    function mysql_fetch_assoc($result) {
        return $result instanceof PDOStatement ? (($row = $result->fetch(PDO::FETCH_ASSOC)) === false ? false : $row) : false;
    }

    function mysql_fetch_row($result) {
        return $result instanceof PDOStatement ? (($row = $result->fetch(PDO::FETCH_NUM)) === false ? false : $row) : false;
    }

    function mysql_num_rows($result) {
        if (!$result instanceof PDOStatement) return false;
        try { return $result->rowCount(); } catch (Throwable $e) { return 0; }
    }

    function mysql_result($result, $row, $field = 0) {
        if (!$result instanceof PDOStatement) return false;
        $rows = $result->fetchAll(PDO::FETCH_BOTH);
        if (!isset($rows[(int)$row])) return false;
        return $rows[(int)$row][$field] ?? false;
    }

    function mysql_insert_id($link_identifier = null) {
        $pdo = _legacy_pg_connect();
        if (!$pdo) return false;
        try { return $pdo->query('SELECT LASTVAL()')->fetchColumn(); }
        catch (Throwable $e) { return false; }
    }

    function mysql_affected_rows($link_identifier = null) {
        $r = $GLOBALS['_legacy_pg_last_result'] ?? null;
        return $r instanceof PDOStatement ? $r->rowCount() : false;
    }

    function mysql_escape_string($unescaped_string) {
        // Legacy pages commonly place escaped values inside double-quoted SQL literals.
        // The SQL translator converts those literals to PostgreSQL single-quoted strings.
        return addcslashes((string)$unescaped_string, "\\\\'\"");
    }

    function mysql_real_escape_string($unescaped_string, $link_identifier = null) {
        return mysql_escape_string($unescaped_string);
    }

    function mysql_error($link_identifier = null) {
        return $GLOBALS['_legacy_pg_error'] ?? '';
    }

    function mysql_close($link_identifier = null) {
        $GLOBALS['_legacy_pg_link'] = null;
        return true;
    }

    function mysql_data_seek($result, $row_number) {
        return false;
    }

    function mysql_free_result($result) {
        if ($result instanceof PDOStatement) { $result->closeCursor(); return true; }
        return false;
    }
}

$dbLink = mysql_connect();
if (!$dbLink) {
    error_log('Neon database connection failed: ' . mysql_error());
}
?>