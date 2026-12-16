<?php
class ValidationUtil
{
    /**
     * 文字列が指定の最大文字数より小さいかを検証
     * @param string $str 文字列
     * @param int $length 最大文字数
     * @return bool 最大文字数より小さいならtrue
     */
    public static function validMaxLength($str, $length)
    {
        if (mb_strlen($str) > $length) {
            return false;
        }
        return true;
    }

    /**
     * 文字列が指定の最小文字列以上かを検証
     * 
     * @param string $str 文字列
     * @param int $length 最小文字列
     * @return bool 最小文字列以上ならtrue
     */
    public static function validMinLength($str, $length)
    {

        if (mb_strlen($str) < $length) {
            return false;
        }
        return true;
    }

    /**
     * 強力なパスワードか検証する
     * 英大文字小文字数字をそれぞれ1文字以上含み、8文字以上であること
     * 
     * @param string $str パスワード
     * @return bool 強力なパスワードならtrue
     */
    public static function validPassword($str)
    {

        if (preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)\S{8,}$/', $str)) {
            return true;
        }
        return false;
    }

    /**
     * 有効な日付か検証する
     *
     * @param string $date
     * @return bool 有効ならtrue、無効ならfalse
     */
    public static function validDate($date)
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);

        return $d && $d->format('Y-m-d') === $date;
    }

    /**
     * 過去か今日の日付ならtrueを返す
     *
     * @param string $date
     * @return bool 過去か今日の日付ならtrue、未来の日付ならfalse
     */
    public static function validPastAndToday($date)
    {
        if (!self::validDate($date)) {
            return false;
        }

        $d = new DateTime($date);
        $today = new DateTime('today');

        return $d <= $today;
    }

    /**
     * 数値が正の整数か検証する
     *
     * @param int $int
     * @return bool 数値が1以上の整数ならtrue、違うならfalse
     */
    public static function validPositiveInt($int)
    {
        $options = ['options' => ['min_range' => 1]];

        if (filter_var($int, FILTER_VALIDATE_INT, $options) !== false) {
            return true;
        } else {
            return false;
        }
    }
}
