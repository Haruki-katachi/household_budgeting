<?php
require_once(__DIR__ . '/Base.php');

class Users extends Base
{

    #[Override]
    public function __construct()
    {
        parent::__construct();
    }


    /**
     * すでに登録されていないかチェックして、されていなければパスワードを暗号化してINSERTする
     * 
     * @param string $email メールアドレス
     * @param string $password 平文のパスワード
     * @param string $name ニックネーム
     * @return bool 正常に登録できたらtrue、すでに登録されていたらfalse
     */
    public function insertUser($email, $password, $name)
    {
        //$emailと一致するデータの数を調べる
        $sql = 'SELECT COUNT(*) FROM users WHERE email = :email';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        $count = $stmt->fetchColumn();
        //すでに登録済みならfalse
        if ($count >= 1) {
            return false;
        }
        //パスワードを暗号化
        $encoded_password = password_hash($password, PASSWORD_DEFAULT);
        //INSERT処理
        $sql = 'INSERT INTO users (email, password, name) VALUES (:email, :password, :name)';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':password', $encoded_password, PDO::PARAM_STR);
        $stmt->bindValue(':name', $name, PDO::PARAM_STR);
        $stmt->execute();
        //trueを返して終了
        return true;
    }

    /**
     * emailでユーザーを取得してpassword認証が成功すればユーザー情報を返し失敗すればfalseを返す
     * ログイン処理用
     *
     * @param string $email
     * @param string $password 平文のパスワード
     * @return bool 認証成功でユーザー情報、ユーザー情報が見つからないか認証に失敗した場合はfalse
     */
    public function verifyUser($email, $password)
    {
        //$emailでデータを探す
        $sql = 'SELECT id, email, password, name FROM users WHERE email = :email AND is_deleted = 0';
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        $user = $stmt->fetch();
        //見つからなかったらfalse
        if ($user === false) {
            return false;
        }
        //パスワード認証
        if (password_verify($password, $user['password'])) {
            //認証成功ならパスワードを除いてユーザー情報を返す
            unset($user['password']);
            return $user;
        } else {
            return false;
        }
    }

    /**
     * idで暗号化したパスワードのみを取得しpassword(平文のパスワード)で認証して成功ならtrue、失敗ならfalseを返す
     *
     * @param int $id
     * @param string $password 平文のパスワード
     * @return bool 認証成功ならtrue、データが見つからないまたは認証失敗ならfalse
     */
    public function checkPassword($id, $password)
    {   //IDでパスワードのみ取得
        $sql = 'SELECT password FROM users WHERE id = :id';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $hash_password = $stmt->fetchColumn();
        //見つからなかったらfalse
        if ($hash_password === false) {
            return false;
        }
        //認証して結果を返す
        return password_verify($password, $hash_password);
    }

    /**
     * メールアドレスが既に登録されていないか確認してからidのデータを更新する
     *
     * @param string $email 更新したい内容
     * @param string $password 更新したい内容(暗号化処理を行うので平文でOK)
     * @param string $name 更新したい内容
     * @param int $id 更新先データのid
     * @return bool 更新成功ならtrue、失敗ならfalse
     */
    public function updateUser($email, $password, $name, $id)
    {   //指定したIDを除いたemailが一致したデータを探す
        $sql = 'SELECT COUNT(*) FROM users WHERE email = :email AND id != :id';

        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $count = $stmt->fetchColumn();
        //既にあるならfalse
        if ($count >= 1) {
            return false;
        }
        //パスワードが空か
        if (empty($password)) {
            //パスワードを除いたUPDATE文を用意
            $sql = 'UPDATE users SET email = :email, name = :name WHERE id = :id';
        } else {
            //パスワードを暗号化してUPDATE文を用意
            $encoded_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = 'UPDATE users SET email = :email, password = :password, name = :name WHERE id = :id';
        }
        $stmt = $this->dbh->prepare($sql);
        $stmt->bindValue(':email', $email, PDO::PARAM_STR);
        //パスワードが入力されているかでバインドするか否かを決める
        if (!empty($password)) {
            $stmt->bindValue(':password', $encoded_password, PDO::PARAM_STR);
        }
        $stmt->bindValue(':name', $name, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return true;
    }
}
