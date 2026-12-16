<?php

require_once(__DIR__ . '/ValidationBase.php');
require_once(__DIR__ . '/ValidationUtil.php');

class UserRegisterValidation extends ValidationBase
{
    #[Override]
    public function __construct()
    {
        parent::__construct();
    }

    #[Override]
    public function valid()
    {
        if (!filter_var($this->post['email'], FILTER_VALIDATE_EMAIL)) {
            $this->errors['email'] = 'メールアドレスが正しくありません';
        }

        if (empty($this->post['name'])) {
            $this->errors['name'] = 'ニックネームを入力してください';
        } elseif (!ValidationUtil::validMaxLength($this->post['name'], 50)) {
            $this->errors['name'] = 'ニックネームは50文字以下で入力してください';
        }

        if (empty($this->post['password'])) {
            $this->errors['password'] = 'パスワードを入力してください';
        } elseif (!ValidationUtil::validPassword($this->post['password'])) {
            $this->errors['password'] = 'パスワードは英小文字大文字数字それぞれ1文字以上含み8文字以上で入力してください';
        }
    }
}
