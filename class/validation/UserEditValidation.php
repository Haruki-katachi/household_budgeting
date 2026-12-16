<?php

require_once(__DIR__ . '/ValidationBase.php');
require_once(__DIR__ . '/ValidationUtil.php');
require_once(__DIR__ . '/../db/Users.php');

class UserEditValidation extends ValidationBase
{
    private $db;

    #[Override]
    public function __construct()
    {
        parent::__construct();
        $this->db = new Users();
    }

    #[Override]
    public function valid()
    {
        if (!filter_var($this->post['email'], FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'メールアドレスが正しくありません';
        }

        if (!$this->db->checkPassword($_SESSION['user']['id'], $this->post['old_password'])) {
            $this->errors['old_password'] = 'パスワードが正しくありません';
        }

        if ($this->post['new_password'] !== null && $this->post['new_password'] !== '' && !ValidationUtil::validPassword($this->post['new_password'])) {
            $this->errors['new_password'] = 'パスワードは英小文字大文字数字それぞれ1文字以上含み8文字以上で入力してください';
        }

        if (empty($this->post['name'])) {
            $this->errors['name'] = 'ニックネームを入力してください';
        } elseif (!ValidationUtil::validMaxLength($this->post['name'], 50)) {
            $this->errors['name'] = 'ニックネームは50文字以下で入力してください';
        }
    }
}
