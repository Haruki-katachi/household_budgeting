<?php
class Security
{

    /**
     * CSRF対策のトークンを生成する
     *
     * @return string フォームに埋め込むトークン
     */
    public static function generateToken()
    {
        $token = bin2hex(openssl_random_pseudo_bytes(32));

        $_SESSION['token'] = $token;

        return $token;
    }

    /**
     * CSRF対策のトークンを検証する
     *
     * @param string $token
     * @return bool 成功ならtrue、失敗ならfalse
     */
    public static function validToken($token)
    {
        if (!isset($_SESSION['token']) || $_SESSION['token'] !== $token) {
            return false;
        }
        return true;
    }

    /**
     * サニタイズした文字列を返す
     *
     * @param string $str
     * @return string サニタイズした$str
     */
    public static function sanitize($str)
    {
        return htmlspecialchars($str, ENT_QUOTES);
    }
}
