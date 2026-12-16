<?php
require_once(__DIR__ . '/Base.php');

class Categories extends Base
{

    #[Override]
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * カテゴリデータを登録する
     *
     * @param int $user_id
     * @param int $balance_flag
     * @param string $name
     * @return void
     */
    public function insert($user_id, $balance_flag, $name)
    {   
        $sql = 'INSERT INTO categories (user_id, balance_flag, name) VALUES (:user_id, :balance_flag, :name)';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':balance_flag', $balance_flag, PDO::PARAM_INT);
        $stmt->bindValue(':name', $name, PDO::PARAM_STR);
        $stmt->execute();
    }

    /**
     * user_idとbalance_flagでカテゴリデータのリストを取得する
     *
     * @param int $user_id
     * @param int $balance_flag
     * @return カテゴリデータのリスト
     */
    public function selectAllByUserIdAndBalanceFlag($user_id, $balance_flag)
    {
        $sql = 'SELECT id, balance_flag, name FROM categories WHERE user_id = :user_id AND balance_flag = :balance_flag';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindValue(':balance_flag', $balance_flag, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * idのデータを削除(物理削除)する
     *
     * @param int $id
     * @return void
     */
    public function deleteById($id)
    {
        $sql = 'DELETE FROM categories WHERE id = :id';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }

    /**
     * idのデータのuser_idが一致するか確認する
     *
     * @param int $id
     * @param int $user_id
     * @return 一致したらtrue、一致しなかったらfalse
     */
    public function checkUserIdById($id, $user_id)
    {   //指定したIDのカテゴリデータのユーザーIDを取得
        $sql = 'SELECT user_id FROM categories WHERE id = :id;';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':id', $id,  PDO::PARAM_INT);
        $stmt->execute();

        $category_user_id = $stmt->fetchColumn();
        //引数で指定されたユーザーIDとカテゴリのユーザーIDが違うならfalse
        if ($category_user_id != $user_id) {
            return false;
        }

        return true;
    }

    /**
     * category_idで指定したカテゴリのuser_idとbalance_flagが一致するか確認する
     *
     * @param int $category_id
     * @param int $user_id
     * @param int $balance_flag
     * @return bool 一致するならtrue、一致しないならfalse
     */
    public function checkCategoryUserIdAndBalanceFlag($category_id, $user_id, $balance_flag)
    {
        $sql = 'SELECT user_id, balance_flag FROM categories WHERE id = :category_id;';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':category_id', $category_id,  PDO::PARAM_INT);
        $stmt->execute();

        $category = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$category || $category['user_id'] != $user_id || $category['balance_flag'] != $balance_flag) {
            return false;
        }

        return true;
    }
}
