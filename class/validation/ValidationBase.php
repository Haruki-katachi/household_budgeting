<?php
abstract class ValidationBase
{

    protected array $post;
    protected array $errors;

    /**
     * コンストラクタ
     */
    public function __construct()
    {
        $this->post = $_POST;
        $this->errors = [];
    }

    /**
     * バリデーションを行う
     *
     * @return void
     */
    public abstract function valid();

    /**
     * エラー文の配列を返す
     *
     * @return array エラー文配列
     */
    public function getErrors()
    {
        return $this->errors;
    }
}
