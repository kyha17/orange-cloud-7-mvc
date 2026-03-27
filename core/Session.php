<?php

class Session
{

    public static function setSession($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    public static function getSession($key)
    {
        return $_SESSION[$key] ?? null;
    }

    public static function removeSession($key)
    {
        unset($_SESSION[$key]);
    }

    // public static function flash($key, $value = null) {
    //     if ($value !== null) {
    //         $_SESSION['flash_' . $key] = $value;
    //     } else {
    //         $val = $_SESSION['flash_' . $key] ?? null;
    //         unset($_SESSION['flash_' . $key]);
    //         return $val;
    //     }
    // }

    public static function setFlashSession($key, $value)
    {
        $_SESSION['flash_' . $key] = $value;
    }

    public static function getFlashSession($key)
    {
        $key = 'flash_' . $key;

        if (!isset($_SESSION[$key])) {
            return null;
        }

        $value = $_SESSION[$key];
        unset($_SESSION[$key]);

        return $value;
    }
}
