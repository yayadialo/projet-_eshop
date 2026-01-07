<?php $filepath = realpath(dirname(__FILE__));
include_once ($filepath.'/../Config/config.php'); ?>
<?php
Class Database {

    private static $dsn   = DSN;
    private static $user  = DB_USER;
    private static $pass   = DB_PASS;

    private static $instance = null;
    private $pdo;

    private function __construct()
    {
  try {
        $options =[
        PDO::MYSQL_ATTR_INIT_COMMAND =>"SET NAMES utf8",
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_STRINGIFY_FETCHES=>true
        ];
        $this->pdo = new PDO(self::$dsn, self::$user, self::$pass,$options);
        //$this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    }catch (PDOException $e) {
        exit($e->getMessage() );

    }
 }

    public static function getInstance()
   {
            if(!isset(self::$instance))
            {
                self::$instance = new Database();
            }
            return self::$instance->pdo;
   }



}
?>
