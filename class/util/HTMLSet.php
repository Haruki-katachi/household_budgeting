<?php
class HTMLSet {

    /**
     * 指定した開始年から終了年までのoptionタグを出力する
     * 指定した年をselectedにする
     *
     * @param int $start_year
     * @param int $end_year
     * @param int $selected_year
     * @return void
     */
    public static function selectOptionByYear($start_year, $end_year, $selected_year)
    {
        for($i = $start_year; $i <= $end_year; $i++) {
            if($i == $selected_year) {
                echo '<option value="' . $i . '" selected>' . $i . '年</option>';
            } else {
                echo '<option value="' . $i . '">' . $i . '年</option>';
            }
        }
    }

    /**
     * 1月から12月までのoptionタグを出力する
     * 指定した月をselectedにする
     *
     * @param [type] $selected_month
     * @return void
     */
    public static function selectOptionByMonth($selected_month)
    {
        for($i = 1; $i <= 12; $i++) {
            if($i == $selected_month) {
                echo '<option value="' . $i . '" selected>' . $i . '月</option>';
            } else {
                echo '<option value="' . $i . '">' . $i . '月</option>';
            }
        }
    }
}