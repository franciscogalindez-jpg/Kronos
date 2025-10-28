<?php
class Session {
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }
    
    public static function exists($key) {
        return isset($_SESSION[$key]);
    }
    
    public static function remove($key) {
        unset($_SESSION[$key]);
    }
    
    public static function destroy() {
        session_destroy();
        $_SESSION = [];
    }
    
    public static function setFlash($key, $message) {
        $_SESSION['flash_' . $key] = $message;
    }
    
    public static function getFlash($key) {
        if (isset($_SESSION['flash_' . $key])) {
            $message = $_SESSION['flash_' . $key];
            unset($_SESSION['flash_' . $key]);
            return $message;
        }
        return null;
    }
}