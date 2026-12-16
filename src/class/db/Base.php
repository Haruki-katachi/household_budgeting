<?php
class Base
{
    const DB_NAME = 'household_budgeting';
    const HOST = 'localhost';
    const USER = 'root';
    const PASSWORD = '';

    protected $dbh;

    /**
     * コンストラクタ
     */
    public function __construct()
    {
        $dsn = 'mysql:dbname=' . self::DB_NAME . ';host=' . self::HOST . ';charset=utf8mb4';
        $this->dbh = new PDO($dsn, self::USER, self::PASSWORD);
        $this->dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
}
