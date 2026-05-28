<?php
namespace app\controllers;

use Yii;
use yii\web\Controller;
use app\models\opspace\ProductsSocial;
use app\models\opspace\Config;

class OpspaceController extends Controller
{
        
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    public function actionCallback()
    {
        $url = Config::WEBSITE_URL;
        echo '<a href="https://oauth.vk.com/authorize?client_id=6346671&display=page&redirect_uri='.$url.'api.php/opspace/callback&scope=groups,market,photos,offline&response_type=code&v=5.71">Save token</a>'.PHP_EOL;
        if (isset($_GET['code']) && !isset($_GET['client_secret'])) {
            $c = Config::getInstance();
            $c->saveCode(trim($_GET['code']));

            $x = file_get_contents("https://oauth.vk.com/access_token?client_id=6346671&client_secret=Q4BNk9kxt5sI2bZeUclY&redirect_uri=".$url."api.php/opspace/callback&code=".trim($_GET['code']));

            $data = json_decode($x,1);
            if (isset($data['access_token'])) {
                $c->saveToken($data['access_token']);
            }
            
            print_r("Data saved");die();
        }

    }

    public function actionIndex()
    {
        // Сразу ошибка.
        // print_r('asd');die();
        $connection = Yii::$app->getDb();
        if ($connection) {
            die('CONNECTION IS OK');
        }
        // print_r($connection);die();
    }

    public function actionVkProducts()
    {
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'activate':
                    // 1 раз в день
                    ProductsSocial::activateProducts();
                    ProductsSocial::deactivateProducts();
                    ProductsSocial::addNewProducts();
                    break;
                case 'update-vk':
                    // каждые 5 мин
                    ProductsSocial::updateVk();
                    break;
                case 'reset':
                    // 1 раз в 3 дня
                    // ProductsSocial::setForUpdate();
                    break;
                case 'delete-vk':
                    // ProductsSocial::deleteAllProducts();
                    ProductsSocial::deleteVkProducts();
                    break;
                
            }
        }
    }
    
    public function actionAlbums()
    {
        if (isset($_GET['action'])) {
            switch ($_GET['action']) {
                case 'set':
                    ProductsSocial::setAlbums();
                    ProductsSocial::addAlbumsToVk();
                    break;
                case 'delete':
                    ProdutsSocial::deleteAlbums();
                    break;
                // Удаляет все альбомы в группе
                case 'delete-hard':
                    ProductsSocial::deleteAllAlbums();
                    break;
            }
        }
    }

    public function actionLog()
    {
        $handle = @fopen($_SERVER['DOCUMENT_ROOT']."/v2/models/opspace/log.txt", "r");
        if ($handle) {
            while (($buffer = fgets($handle, 4096)) !== false) {
                echo $buffer."<br>";
            }
            if (!feof($handle)) {
                echo "Ошибка: fgets() неожиданно потерпел неудачу\n";
            }
            fclose($handle);
        }
        die();
    }
}