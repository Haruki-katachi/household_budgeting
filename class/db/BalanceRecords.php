<?php
require_once(__DIR__ . '/Base.php');

class BalanceRecords extends Base
{
    #[Override]
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * 収支記録を登録する
     *
     * @param int $user_id
     * @param string $date
     * @param int $balance_flag
     * @param int $category_id(数値かnull)
     * @param int $amount
     * @param string $description
     * @return void
     */
    public function insert($user_id, $date, $balance_flag, $category_id, $amount, $description)
    {
        $sql = 'INSERT INTO balance_records (user_id, date, balance_flag, category_id, amount, description) VALUES (:user_id, :date, :balance_flag, :category_id, :amount, :description)';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':date', $date, PDO::PARAM_STR);
        $stmt->bindValue(':balance_flag', $balance_flag, PDO::PARAM_INT);

        if ($category_id == 0) {
            $stmt->bindValue(':category_id', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        }

        $stmt->bindValue(':amount', $amount, PDO::PARAM_INT);
        $stmt->bindValue(':description', $description, PDO::PARAM_STR);
        $stmt->execute();
    }

    /**
     * 指定したユーザーID・年月の収入の合計を返す
     *
     * @param int $user_id
     * @param int $year
     * @param int $month
     * @return int 指定したユーザーID・年月の収入の合計
     */
    public function selectMonthIncome($user_id, $year, $month)
    {
        $sql = 'SELECT SUM(amount) FROM balance_records WHERE user_id = :user_id AND balance_flag = 1 AND is_deleted = 0 AND date >= :start_date AND date <= :end_date';

        $start_date = sprintf('%04d-%02d-01', $year, $month);
        $end_date = date('Y-m-d', strtotime("last day of $start_date"));

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':start_date', $start_date, PDO::PARAM_STR);
        $stmt->bindValue(':end_date', $end_date, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * 指定したユーザーID・年月の支出の合計を返す
     *
     * @param int $user_id
     * @param int $year
     * @param int $month
     * @return int 指定したユーザーID・年月の支出の合計
     */
    public function selectMonthExpense($user_id, $year, $month)
    {
        $sql = 'SELECT SUM(amount) FROM balance_records WHERE user_id = :user_id AND balance_flag = 2 AND is_deleted = 0 AND date >= :start_date AND date <= :end_date';

        $start_date = sprintf('%04d-%02d-01', $year, $month);
        $end_date = date('Y-m-d', strtotime("last day of $start_date"));

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':start_date', $start_date, PDO::PARAM_STR);
        $stmt->bindValue(':end_date', $end_date, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * 指定のユーザーID・年の収入の合計を返す
     *
     * @param int $user_id
     * @param int $year
     * @return int 指定したユーザーID・年の収入の合計
     */
    public function selectYearIncome($user_id, $year)
    {
        $sql = 'SELECT SUM(amount) FROM balance_records WHERE user_id = :user_id AND is_deleted = 0 AND balance_flag = 1 AND date >= :start_date AND date <= :end_date';

        $start_date = "$year-01-01";
        $end_date = "$year-12-31";

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':start_date', $start_date, PDO::PARAM_STR);
        $stmt->bindValue(':end_date', $end_date, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * 指定したユーザーID・年の支出の合計を返す
     *
     * @param int $user_id
     * @param int $year
     * @return int 指定したユーザーID・年の支出の合計
     */
    public function selectYearExpense($user_id, $year)
    {
        $sql = 'SELECT SUM(amount) FROM balance_records WHERE user_id = :user_id AND is_deleted = 0 AND balance_flag = 2 AND date >= :start_date AND date <= :end_date';

        $start_date = "$year-01-01";
        $end_date = "$year-12-31";

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':start_date', $start_date, PDO::PARAM_STR);
        $stmt->bindValue(':end_date', $end_date, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * 指定したユーザーID・年月のカテゴリ毎の収入の合計を返す
     *
     * @param int $user_id
     * @param int $year
     * @param int $month
     * @return array 指定したユーザーID・年月のカテゴリ毎の支出の合計(カテゴリ名とそのカテゴリの金額合計のリスト)
     */
    public function selectMonthIncomeGroupByCategoryName($user_id, $year, $month)
    {
        $sql = 'SELECT categories.name AS category_name, SUM(amount) AS total_amount FROM balance_records '
            . 'LEFT JOIN categories ON balance_records.category_id = categories.id '
            . 'WHERE balance_records.user_id = :user_id AND balance_records.balance_flag = 1 AND '
            . 'is_deleted = 0 AND '
            . 'date >= :start_date AND date <= :end_date '
            . 'GROUP BY category_id '
            . 'ORDER BY category_id IS NULL, category_id ASC';

        $start_date = sprintf('%04d-%02d-01', $year, $month);
        $end_date = date('Y-m-d', strtotime("last day of $start_date"));

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':start_date', $start_date, PDO::PARAM_STR);
        $stmt->bindValue(':end_date', $end_date, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 指定したユーザーID・年月のカテゴリ毎の支出の合計を返す
     *
     * @param int $user_id
     * @param int $year
     * @param int $month
     * @return array 指定したユーザーID・年月のカテゴリ毎の支出の合計(カテゴリ名とそのカテゴリの合計金額)
     */
    public function selectMonthExpenseGroupByCategoryName($user_id, $year, $month)
    {
        $sql = 'SELECT categories.name AS category_name, SUM(amount) AS total_amount FROM balance_records '
            . 'LEFT JOIN categories ON balance_records.category_id = categories.id '
            . 'WHERE balance_records.user_id = :user_id AND balance_records.balance_flag = 2 AND '
            . 'is_deleted = 0 AND '
            . 'date >= :start_date AND date <= :end_date '
            . 'GROUP BY category_id '
            . 'ORDER BY category_id IS NULL, category_id ASC';

        $start_date = sprintf('%04d-%02d-01', $year, $month);
        $end_date = date('Y-m-d', strtotime("last day of $start_date"));

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':start_date', $start_date, PDO::PARAM_STR);
        $stmt->bindValue(':end_date', $end_date, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 指定したユーザーIDの収支記録のもっとも過去の日付を返す
     *
     * @param int $user_id
     * @return string 指定したユーザーIDの収支記録のもっとも過去の日付
     */
    public function selectOldDate($user_id)
    {
        $sql = 'SELECT date FROM balance_records WHERE user_id = :user_id AND is_deleted = 0 ORDER BY date ASC LIMIT 1';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn();
    }

    /**
     * 指定したユーザーID・年月の収支記録のリストを返す
     *
     * @param int $user_id
     * @param int $year
     * @param int $month
     * @return array 指定したユーザーID・年月の収支記録のリスト
     */
    public function selectRecordListByMonth($user_id, $year, $month)
    {
        $sql = 'SELECT balance_records.id, balance_records.date, balance_records.balance_flag, categories.name AS category_name, balance_records.amount '
            . 'FROM balance_records LEFT JOIN categories ON balance_records.category_id = categories.id '
            . 'WHERE balance_records.user_id = :user_id AND is_deleted = 0 AND '
            . 'date >= :start_date AND date <= :end_date '
            . 'ORDER BY date DESC, balance_records.id DESC';

        $start_date = sprintf('%04d-%02d-01', $year, $month);
        $end_date = date('Y-m-d', strtotime("last day of $start_date"));

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':start_date', $start_date, PDO::PARAM_STR);
        $stmt->bindValue(':end_date', $end_date, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 指定したユーザーID・年月の収支記録のリストをCSV用にして返す
     *
     * @param int $user_id
     * @param int $year
     * @param int $month
     * @return array 指定したユーザーID・年月の収支記録のリスト(CSV用)
     */
    public function selectRecordListCSVByMonth($user_id, $year, $month)
    {
        $sql = 'SELECT balance_records.date, CASE balance_records.balance_flag ' 
            . 'WHEN 1 THEN "収入" '
            . 'WHEN 2 THEN "支出" '
            . 'ELSE "エラー" '
            . 'END, '
            . 'COALESCE(categories.name, "その他") AS category_name, balance_records.amount '
            . 'FROM balance_records LEFT JOIN categories ON balance_records.category_id = categories.id '
            . 'WHERE balance_records.user_id = :user_id AND is_deleted = 0 AND '
            . 'date >= :start_date AND date <= :end_date '
            . 'ORDER BY date ASC, balance_records.id ASC';

        $start_date = sprintf('%04d-%02d-01', $year, $month);
        $end_date = date('Y-m-d', strtotime("last day of $start_date"));

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':start_date', $start_date, PDO::PARAM_STR);
        $stmt->bindValue(':end_date', $end_date, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 指定したIDの収支記録を返す
     *
     * @param int $id
     * @return array 指定したIDの収支記録
     */
    public function selectRecordById($id)
    {
        $sql = 'SELECT balance_records.id, balance_records.date, balance_records.balance_flag, balance_records.category_id, categories.name AS category_name, balance_records.amount, balance_records.description '
            . 'FROM balance_records LEFT JOIN categories ON balance_records.category_id = categories.id '
            . 'WHERE balance_records.id = :id';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * 指定したIDの収支記録が引数のuser_idと一致するかを返す
     *
     * @param int $id
     * @param int $user_id
     * @return bool 収支記録のuser_idと一致するならtrue、しないならfalse
     */
    public function checkUserIdById($id, $user_id)
    {
        $sql = 'SELECT user_id FROM balance_records WHERE id = :id';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $record_user_id = $stmt->fetchColumn();

        if ($record_user_id != $user_id) {
            return false;
        }

        return true;
    }

    /**
     * 指定したIDのis_deletedを更新する(論理削除)
     *
     * @param int $id
     * @return void
     */
    public function updateIsDeletedById($id)
    {
        $sql = 'UPDATE balance_records SET is_deleted = 1 WHERE id = :id';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    /**
     * 指定したIDの記録を更新する
     *
     * @param string $date 
     * @param int $balance_flag
     * @param int $category_id
     * @param int $amount
     * @param string $description
     * @param int $id
     * @return void
     */
    public function updateById($date, $balance_flag, $category_id, $amount, $description, $id)
    {
        $sql = 'UPDATE balance_records SET date = :date, balance_flag = :balance_flag, category_id = :category_id, amount = :amount, description = :description WHERE id = :id';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':date', $date, PDO::PARAM_STR);
        $stmt->bindValue(':balance_flag', $balance_flag, PDO::PARAM_INT);

        if ($category_id == 0) {
            $stmt->bindValue(':category_id', null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(':category_id', $category_id, PDO::PARAM_INT);
        }
        $stmt->bindValue(':amount', $amount, PDO::PARAM_INT);
        $stmt->bindValue(':description', $description, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

}
