<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function e($txt) {
    return htmlspecialchars($txt);
}

function __($key) {
    global $LANG_ARRAY;
    return isset($LANG_ARRAY[$key]) ? $LANG_ARRAY[$key] : $key;
}

function loadUserConfig($conn) {
    global $LANG_ARRAY, $theme, $lang;
    
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $theme = 'light';
    $lang = 'tr';

    if($user_id && $conn) {
        $stmt = $conn->prepare("SELECT theme, language FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $pref = $stmt->fetch();
        if($pref) {
            $theme = $pref['theme'];
            $lang = $pref['language'];
        }
    }

    $langFile = "includes/lang_{$lang}.php";
    if(file_exists($langFile)) {
        $LANG_ARRAY = include $langFile;
    } else {
        $LANG_ARRAY = include "includes/lang_tr.php";
    }
}
?>
