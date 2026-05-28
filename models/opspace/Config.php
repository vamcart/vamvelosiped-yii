<?php 

// namespace common\models\opspace;
namespace app\models\opspace;

use Yii;

class Config
{

	// Настройки ====================================================
	// email: sbmd@ukr.net
	// skype: maksym7482
	const FILTER_PRICE_MIN = 50;
	const FILTER_PRICE_MAX = 10000000;    
	// Категории, котрые НЕ должны попасть вгруппу
	private static $categoriesId = [28];
	const FILTER_MIN_QNTY = 1;
	const VK_CATEGORY = 800; //Активный отдых
	const WEBSITE_URL = "https://vamvelosiped.ru/";
	// =============================================================


	private static $instance;
	
	private $appId = "6693513";
	private $appKeySecret = "CBQtAv6X3k5HLC3a3YTp";
	private $appKey = "a05fd174a05fd174a05fd17411a039f3fdaa05fa05fd174fbc2d440e92ed34fceeddbd6";

	private $code =  null;
	private $token = null;

	// For tests. Groups whos owner is sbmd@ukr.net
	// public $ownerId = 83381560; //UserId
	// public $groupId = 160962656; //GroupID 161656135;

	private $ownerId = 275751169; //UserId client
	private $groupId = 29603101; //GroupID PROD
	// private $groupId = 89888018; //GroupID TEST


	private function __construct(){}

	public static function getInstance()
	{
		if (self::$instance != null) {
			return self::$instance;
		} else {
			self::$instance = new Config();
			
			return self::$instance;
		}
	}

	public static function getCategories()
	{
		return self::$categoriesId;
	}

	public function getToken()
	{
		return $this->token;
	}

	public function setToken()
	{
		$sql = "SELECT token FROM products_social_token WHERE user_id = ".$this->getOwnerId();
		$connection = Yii::$app->getDb();
        $command = $connection->createCommand($sql);
        $tokenResult = $command->queryOne();
        $connection->close();
        if ($tokenResult) {
        	$this->token = $tokenResult['token'];
        }		
	}

	public function getOwnerId()
	{
		return $this->ownerId;
	}

	public function getGroupId()
	{
		return $this->groupId;
	}

	public static function ddd($value)
	{
		echo "<pre>";
		print_r($value);
		die();
	}

	public function saveCode($code)
	{
		$connection = Yii::$app->getDb();

		$sql = "SELECT * FROM products_social_token WHERE user_id = ".$this->getOwnerId();
        $command = $connection->createCommand($sql);
        $result = $command->queryOne();

        if ($result) {
        	$sql = "UPDATE products_social_token SET code = '".$code."' WHERE id = ".$result['id'];
			$connection = Yii::$app->getDb();
	        $command = $connection->createCommand($sql);
	        $command->execute();
        } else {
        	$sql = "INSERT INTO products_social_token (user_id, code) VALUES (".$this->getOwnerId().", '".$code."')";
			$connection = Yii::$app->getDb();
	        $command = $connection->createCommand($sql);
	        $command->execute();
        }

        $connection->close();
	}

	public function saveToken($token)
	{
		$sql = "UPDATE products_social_token SET token = '".$token."' WHERE user_id = ".$this->getOwnerId();
		$connection = Yii::$app->getDb();
        $command = $connection->createCommand($sql);
        $command->execute();
        $connection->close();
	}

}