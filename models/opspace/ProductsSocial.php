<?php

namespace app\models\opspace;

use Yii;
use app\models\opspace\Config;
use app\models\Products;
use yii\helpers\BaseFileHelper;

use Asil\VkMarket\VkConnect;
use Asil\VkMarket\VkServiceDispatcher;
use Asil\VkMarket\Model\Photo;
use Asil\VkMarket\Model\Product;
use Asil\VkMarket\Model\Album;

class ProductsSocial extends \yii\db\ActiveRecord
{
    const STATUS_DEFAULT = 1;
    const STATUS_NOT_TODAY = 10;

    const ACTIVE_ENABLE = 1;
    const ACTIVE_DISABLE = 2;
    const DELETE_IN_VK = 3;

    static $albumCategories = [];

    public static function tableName()
    {
        return 'products_social';
    }

    public function rules()
    {
        return [
            [['product_id'], 'required'],
            [['product_id', 'status', 'vk_id', 'is_active', 'album_id'], 'integer'],
        ];
    }

    // Добавляем новые товары в БД;
    public static function addNewProducts()
    {
        $sql = "
            INSERT INTO products_social
                (products_social.product_id)
            SELECT p.products_id 
            FROM `products_social` s 
            RIGHT JOIN products p ON p.products_id = s.product_id 
            LEFT JOIN products_to_categories c ON c.products_id = p.products_id
            WHERE s.product_id IS NULL AND p.products_quantity >= ".Config::FILTER_MIN_QNTY." AND p.products_price > ".Config::FILTER_PRICE_MIN ." AND p.products_price < ".Config::FILTER_PRICE_MAX. " AND  c.categories_id NOT IN (".implode(',', Config::getCategories()).")";

        $connection = Yii::$app->getDb();
        $command = $connection->createCommand($sql);
        $command->execute();
        $connection->close();
    }

    // Проверка на изменение количества или стоимости (проставляем "нет в наличии")
    public static function deactivateProducts()
    {        
        $sqlSelect = "
            SELECT s.product_id
            FROM `products_social` s
            LEFT JOIN products p ON p.products_id = s.product_id"." AND s.is_active = ".self::ACTIVE_ENABLE." 
            LEFT JOIN products_to_categories c ON c.products_id = s.product_id  
            WHERE p.products_quantity < ".Config::FILTER_MIN_QNTY." OR p.products_price < ".Config::FILTER_PRICE_MIN." OR p.products_price > ".Config::FILTER_PRICE_MAX." OR c.categories_id IN (".implode(',', Config::getCategories()).")";


        $connection = Yii::$app->getDb();
        $command = $connection->createCommand($sqlSelect);
        $result = $command->queryAll();

        if ($result) {            
            $ids = self::getProductIds($result);
            if (empty($ids)) {
                return null;
            }

            $idsString = implode(',', $ids);
            $sqlUpdate = "
                UPDATE products_social s
                SET s.is_active = ".self::ACTIVE_DISABLE." 
                WHERE s.product_id IN (".$idsString.")";

            $command = $connection->createCommand($sqlUpdate);
            $result = $command->execute();

            $sqlUpdate2 = "
                UPDATE products_social s
                SET s.is_active = ".self::DELETE_IN_VK." 
                WHERE s.product_id IN (".$idsString.") AND s.vk_id > 0";

            $command = $connection->createCommand($sqlUpdate2);
            $result = $command->execute();

            // $sqlUpdate3 = "
            //     DELETE FROM products_social s
            //     WHERE s.is_active = ".self::ACTIVE_DISABLE." AND s.product_id IN (".$idsString.") AND s.vk_id = 0";

            // $command = $connection->createCommand($sqlUpdate3);
            // $result = $command->execute();
        }

        $connection->close();
    }

    // Проверка на изменение количества или стоимости (проставляем "есть в наличии")
    public static function activateProducts()
    {   
        $sqlSelect = "
            SELECT s.product_id
            FROM `products_social` s
            LEFT JOIN products p ON p.products_id = s.product_id AND (s.is_active = ".self::ACTIVE_DISABLE." OR s.is_active = ".self::DELETE_IN_VK.") 
            LEFT JOIN products_to_categories c ON c.products_id = s.product_id 
            WHERE p.products_quantity >= ".Config::FILTER_MIN_QNTY." AND p.products_price > ".Config::FILTER_PRICE_MIN." AND p.products_price <= ".Config::FILTER_PRICE_MAX." AND c.categories_id IN (".implode(',', Config::getCategories()).")";

        $connection = Yii::$app->getDb();
        $command = $connection->createCommand($sqlSelect);
        $result = $command->queryAll();

        if ($result) {            
            $ids = self::getProductIds($result);
            if (empty($ids)) {
                return false;
            }

            $idsString = implode(',', $ids);

            $sqlUpdate = "
                UPDATE products_social s
                SET s.is_active = ".self::ACTIVE_ENABLE." 
                WHERE s.product_id IN (".$idsString.")";
            $command = $connection->createCommand($sqlUpdate);
            $result = $command->execute();
        }

        $connection->close();
    }

    private static function getProductIds($array)
    {
        $result = [];
        for ($i=0; $i < count($array) ; $i++) { 
            $result[] = $array[$i]['product_id'];
        }
        return $result;
    }


    public static function updateVk()
    {
        $sql = "
            SELECT s.product_id, s.vk_id, d.products_name, d.products_description, p.products_page_url, p.products_image, p.products_price 
            FROM `products_social` s 
            LEFT JOIN products_description d ON d.products_id = s.product_id 
            LEFT JOIN products p ON p.products_id = s.product_id 
            WHERE s.is_active = ".self::ACTIVE_ENABLE." AND s.status = ".self::STATUS_DEFAULT." 
            LIMIT 2";

        $connection = Yii::$app->getDb();
        $command = $connection->createCommand($sql);
        $result = $command->queryAll();
        // print_r($result);die();
        if ($result) {
            foreach ($result as $product) {
                $vkID = $product['vk_id'];

                $sql = "";
                if ((bool)$vkID) {
                    self::updateProductInVk($product);
                    $sql = "UPDATE `products_social` s SET s.status = ".self::STATUS_NOT_TODAY.", s.is_active = ".self::ACTIVE_DISABLE." WHERE s.product_id = ".$product['product_id'];
                } else {
                    $createdVkId = self::addProductToVk($product);
                    if ((bool)$createdVkId) {
                        $vkID = $createdVkId;
                        $sql = "UPDATE `products_social` s SET s.vk_id = ".$vkID.", s.status = ".self::STATUS_NOT_TODAY." WHERE s.product_id = ".$product['product_id'];
                    } else {
                        $sql = "UPDATE `products_social` s SET s.status = ".self::STATUS_NOT_TODAY.", s.is_active = ".self::ACTIVE_DISABLE." WHERE s.product_id = ".$product['product_id'];
                    }
                }
                if ($sql) {
                    $command = $connection->createCommand($sql);
                    $command->execute();
                }

                if ($vkID) {
                    self::addToAlbum($vkID, $product['product_id']);
                }
            }
        }
    }

    public static function createDescription($array)
    {
        return Config::WEBSITE_URL . $array['products_page_url'] . '?utm_source=vk&utm_medium=cpc&utm_campaign=goods&utm_content=none&utm_term=none1' . PHP_EOL. strip_tags($array['products_description']);
    }

    public static function updateProductInVk($productArray)
    {
        $vkService = self::getVkInstance();

        $product = $vkService->getProductById($productArray['vk_id']);        
        $product->setName($productArray['products_name']);
        $product->setDescription(self::createDescription($productArray));
        $product->setCategoryId(Config::VK_CATEGORY);
        $product->setPrice((int)$productArray['products_price']);
          
        $photo = new Photo();
        $imagePath = self::getProductImage($productArray['products_image']);
        if ($imagePath) {
            $photo = new Photo();
            $photo->createMainPhoto($imagePath);
            $photo->createAdditionalPhoto(self::getAdditionalPhotos($productArray));
            return $vkService->editProduct($product, $photo);
        } else {
            return null;
        }        
    }    

    public static function addProductToVk($productArray)
    {
        $vkService = self::getVkInstance();
        $product = new Product($productArray['products_name'], self::createDescription($productArray), Config::VK_CATEGORY, (int)$productArray['products_price']);
        $imagePath = self::getProductImage($productArray['products_image']);

        if ($imagePath) {
            $photo = new Photo();
            $photo->createMainPhoto($imagePath);
            $photo->createAdditionalPhoto(self::getAdditionalPhotos($productArray));

            return $vkService->addProduct($product, $photo, ['image'=>$imagePath, 'p_id'=>$productArray['product_id']]);
        } else {
            return null;
        }
    }   

    public static function setForUpdate()
    {
        $sqlUpdate = "UPDATE products_social s SET s.is_active = ".self::ACTIVE_ENABLE.", s.status = ".self::STATUS_DEFAULT;
        $connection = Yii::$app->getDb();
        $command = $connection->createCommand($sqlUpdate);
        $result = $command->execute();
    }

    public static function getProductImage($imageName)
    {
        $product = new Products();
        $imageUrl = '/images/product_images/popup_images/' . $imageName;
        $file = BaseFileHelper::normalizePath(Yii::getAlias('@vamBasePath') . $imageUrl);
        if (is_file($file)) {
            return $file;
        } else {
            return null;
        }
    }

    public static function getAdditionalPhotos($productArray)
    {
        $connection = Yii::$app->getDb();        
        $sql = "SELECT image_name FROM products_images WHERE products_id = ".$productArray['product_id'];        
        $command = $connection->createCommand($sql);
        $result = $command->queryAll();

        $images = [];

        if ($result) {
            foreach ($result as $image) {
                $file = self::getProductImage($image['image_name']);
                if ($file && count($images) < 4) {
                    $images[] = $file;
                }
            }
        }

        return $images;
    }

    public static function addToAlbum($productVkId, $productId)
    {
        $albums = self::getAlbumsArray($productId);
        if ($albums) {
            $vkService = self::getVkInstance();
            $vkService->addProductToAlbum($albums, $productVkId);    
        }        
    }

    public function getAlbumsArray($productId)
    {
        if (empty(self::$albumCategories)) {
            $sql = "
                SELECT p.product_id, pc.category_id, pc.album_id 
                FROM `products_social` p 
                LEFT JOIN products_to_categories c ON c.products_id = p.product_id 
                LEFT JOIN products_social_categories pc ON pc.category_id = c.categories_id 
                WHERE p.status = ".self::STATUS_DEFAULT." AND p.is_active = ".self::ACTIVE_ENABLE;

            $connection = Yii::$app->getDb();
            $command = $connection->createCommand($sql);
            $result = $command->queryAll();            

            $albums = [];

            if ($result) {
                foreach ($result as $row) {
                    $albums[$row['product_id']][] = $row['album_id'];
                }
            }
            self::$albumCategories = $albums;
        }

        return isset(self::$albumCategories[$productId]) ? self::$albumCategories[$productId] : [];
    }

    public static function deleteAllProducts()
    {
        $connection = Yii::$app->getDb();
        $command = $connection->createCommand("SELECT c.product_id, c.vk_id FROM products_social c WHERE c.vk_id > 0 LIMIT 5");
        $result = $command->queryAll();
        if ($result) {
            $vkService = self::getVkInstance();
            foreach ($result as $p) {
                $sql = "DELETE FROM products_social WHERE products_social.product_id = ".$p['product_id'];
                $command = $connection->createCommand($sql);
                $command->execute();
                $vkService->deleteProduct($p['vk_id']);
            }
        } else {
            $sql = "DELETE FROM products_social WHERE vk_id = 0";
            $command = $connection->createCommand($sql);
            $command->execute();
        }
    }

    public static function deleteVkProducts()
    {
        $connection = Yii::$app->getDb();
        $command = $connection->createCommand("SELECT c.product_id, c.vk_id FROM products_social c WHERE c.vk_id > 0 AND c.is_active = ".self::DELETE_IN_VK." LIMIT 1");
        $result = $command->queryAll();
        if ($result) {
            $vkService = self::getVkInstance();
            foreach ($result as $p) {
                $vkService->deleteProduct($p['vk_id']);
                $sql = "DELETE FROM products_social WHERE products_social.product_id = ".$p['product_id'];
                $command = $connection->createCommand($sql);
                $command->execute();
            }
        }
    }

    // ================  Albums

    public static function addAlbumsToVk()
    {
        $sql = "
            SELECT c.category_id, d.categories_name as name, d.categories_description as description, cc.categories_image as image
            FROM products_social_categories c
            LEFT JOIN categories_description d ON c.category_id = d.categories_id
            LEFT JOIN categories cc ON c.category_id = cc.categories_id
            WHERE c.album_id = 0
        ";

        $connection = Yii::$app->getDb();
        $command = $connection->createCommand($sql);
        $result = $command->queryAll();
        if ($result) {
            $vkService = self::getVkInstance();
            foreach ($result as $category) {
                $album = new Album($category['name']);
                $photo = new Photo();
                $path = $_SERVER['DOCUMENT_ROOT'].'/images/categories/'.$category['image'];

                if (file_exists($path)) {
                    $photo->createAlbumPhoto($path);
                }
                $id = $vkService->addAlbum($album, $photo);
                if ($id) {
                    $sql = "UPDATE products_social_categories c SET c.album_id = ".$id." WHERE c.category_id = ".$category['category_id'];
                    $command = $connection->createCommand($sql);
                    $result = $command->execute();
                }
            }
        } else {
            die('no new cats');
        }
    }

    public static function setAlbums()
    {
        $connection = Yii::$app->getDb();
        $command = $connection->createCommand("SELECT products_social_categories.category_id FROM products_social_categories");
        $result = $command->queryAll();

        $ids = [];
        if ($result) {
            foreach ($result as $catId) {
                $ids[] = $catId['category_id'];
            }
        }

        $noNeedInCategories = array_merge($ids, Config::getCategories());

        $sql = "
            INSERT INTO products_social_categories (products_social_categories.category_id) 
            SELECT c.categories_id as category_id
            FROM categories c
            WHERE c.categories_id NOT IN (". implode(",", $noNeedInCategories).")";

        $connection = Yii::$app->getDb();
        $command = $connection->createCommand($sql);
        $result = $command->execute();
    }

    // Удаление только тех, которые есть в таблице (добавлены по крону)
    public static function deleteAlbums()
    {
        $connection = Yii::$app->getDb();
        $command = $connection->createCommand("SELECT * FROM products_social_categories WHERE album_id > 0 LIMIT 5");
        $albums = $command->queryAll();

        if ($albums) {
            $vkService = self::getVkInstance();            
            foreach ($albums as $album) {
                $vkService->deleteAlbum($album['album_id']);
                $sql = "UPDATE products_social_categories SET album_id = 0 WHERE id = ".$album['id'];
                $command = $connection->createCommand($sql);
                $command->execute();
            }
        } else {
            $sql = "TRUNCATE TABLE products_social_categories";
            $command = $connection->createCommand($sql);
            $command->execute();
        }
    }
    // Удаление вобще всех альбомов, которые есть в группе.
    public static function deleteAllAlbums()
    {
        $vkService = self::getVkInstance();
        $albums = $vkService->getAlbums();
        if ($albums) {
            foreach ($albums as $album) {
                $vkService->deleteAlbum($album->getAlbumId());
            }     
        } else {
            $connection = Yii::$app->getDb();
            $sql = "TRUNCATE TABLE products_social_categories";
            $command = $connection->createCommand($sql);
            $command->execute();    
        }
    }


    // =================

     private static function getVkInstance()
    {
        $config = Config::getInstance();
        $config->setToken();

        $accessToken = $config->getToken();
        $ownerId = $config->getOwnerId(); 
        $groupId = $config->getGroupId();
        $connect = new VkConnect($accessToken, $groupId, $ownerId);
        $vkService = new VkServiceDispatcher($connect);
        return $vkService;
    }

}