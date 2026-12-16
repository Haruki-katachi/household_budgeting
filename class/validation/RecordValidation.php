<?php
require_once(__DIR__ . '/ValidationBase.php');
require_once(__DIR__ . '/ValidationUtil.php');
require_once(__DIR__ . '/../db/Categories.php');

class RecordValidation extends ValidationBase
{
    private $db;
    #[Override]
    public function __construct()
    {
        parent::__construct();
        $this->db = new Categories();
    }

    #[Override]
    public function valid()
    {   
        if (empty($this->post['date'])) {
            $this->errors['date'] = '日付を入力してください';
        } elseif (!ValidationUtil::validDate($this->post['date'])) {
            $this->errors['date'] = '有効な日付ではありません';
        } elseif (!ValidationUtil::validPastAndToday($this->post['date'])) {
            $this->errors['date'] = '未来の日付は入力できません';
        }

        if (!isset($this->post['balance_flag']) || $this->post['balance_flag'] === '') {
            $this->errors['balance_flag'] = '収入か支出かを選択してください';
        } elseif (!in_array($this->post['balance_flag'], ['1', '2'], true)) {
            $this->errors['balance_flag'] = '不正な操作です';
        }

        if (!isset($this->post['category_id']) || $this->post['category_id'] === '' ) {
            $this->errors['category_id'] = 'カテゴリを選択してください';
        } elseif ($this->post['category_id'] !== '0' &&
            isset($_SESSION['user']['id']) &&
            in_array($this->post['balance_flag'], ['1', '2'], true) &&
            !$this->db->checkCategoryUserIdAndBalanceFlag($this->post['category_id'], $_SESSION['user']['id'], $this->post['balance_flag'])) {
                $this->errors['category_id'] = '不正なカテゴリです';
        }

        if (empty($this->post['amount'])) {
            $this->errors['amount'] = '金額を入力してください';
        } elseif (!ValidationUtil::validPositiveInt($this->post['amount'])) {
            $this->errors['amount'] = '1以上の整数を入力してください';
        }
    }
}
