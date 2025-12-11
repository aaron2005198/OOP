
<?php
session_start();

define('USERS_FILE', __DIR__ . '/users.json');
define('RES_FILE', __DIR__  . '/reservations.json');

function load_json($path) {
    if (!file_exists($path)) {
        @file_put_contents($path, json_encode([]), LOCK_EX);
    }
    $json = @file_get_contents($path);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

function save_json($path, $data) {
    $tmp = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    $fp = fopen($path, 'c+');
    if (!$fp) return false;
    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }
    ftruncate($fp, 0);
    rewind($fp);
    $res = fwrite($fp, $tmp) !== false;
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $res;
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function flash($msg) {
    $_SESSION['_flash'] = $msg;
}
function get_flash() {
    if (!empty($_SESSION['_flash'])) {
        $m = $_SESSION['_flash'];
        unset($_SESSION['_flash']);
        return $m;
    }
    return null;
}

function current_user() {
    return $_SESSION['user'] ?? null;
}