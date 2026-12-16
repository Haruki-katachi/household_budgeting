<?php
require_once(__DIR__ . '/ValidationBase.php');
require_once(__DIR__ . '/ValidationUtil.php');

class CategoryAddValidation extends ValidationBase
{
    #[Override]
    public function __construct()
    {
        parent::__construct();
    }

    #[Override]
    public function valid()
    {
        if (empty($this->post['name'])) {
            $this->errors['name'] = 'カテゴリ名を入力してください';
        } elseif ($this->post['name'] == 'その他') {
            $this->errors['name'] = 'このカテゴリ名は仕様上使えません';
        } elseif (!ValidationUtil::validMaxLength($this->post['name'], 50)) {
            $this->errors['name'] = 'カテゴリ名は50文字以内で入力してください';
        }
    }
}
