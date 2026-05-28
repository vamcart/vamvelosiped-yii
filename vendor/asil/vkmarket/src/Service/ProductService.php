<?php

namespace Asil\VkMarket\Service;

use Asil\VkMarket\Exception\VkException;
use Asil\VkMarket\Model\Photo;
use Asil\VkMarket\Model\Product;
use Asil\VkMarket\VkConnect;

class ProductService extends BaseService
{
    public function addProduct(Product $product, Photo $photo, $params=[])
    {
        $photoService = new PhotoService($this->connection);

        $arr = [
            'access_token'  => $this->connection->getAccessToken(),
            'owner_id'      => '-' . $this->connection->getGroupId(),
            'name'          => $product->getName(),
            'description'   => $product->getDescription(),
            'price'         => $product->getPrice(),
            'category_id'   => $product->getCategoryId(),
            'deleted'       => $product->getAvailability(),
            'main_photo_id' => $photoService->uploadMainPhoto($photo),
            'photo_ids'     => $photoService->uploadAdditionalPhotos($photo),
            'v'             => VkConnect::API_VERSION,
        ];

        $content = $this->connection->getRequest('market.add', $arr);
        $msg = "";
        if (isset($content['error'])) {
            $msg = $content['error']['error_msg']."\r\n";
            if (!empty($params) && isset($params['p_id'])) {
                $msg .= $params['p_id'].' : ';
            }
            if (!empty($params) && isset($params['image'])) {
                $msg .= $params['image'];
            }
            
        } else {
        	if (!empty($params) && isset($params['p_id'])) {
                $msg .= $params['p_id'].' : Success';
            }        	
        }

        $msg .= " || ".\Yii::$app->formatter->asDateTime(time())."\r\n";
        $this->logToFile($msg);
        $id = (int)$content['response']['market_item_id'];

        return $id;
    }

    public function logToFile($msg) 
    {  
        $filename = $_SERVER['DOCUMENT_ROOT'].'/v2/models/opspace/log.txt';
        // open file 
        $fd = fopen($filename, "a"); 
        // write string 
        fwrite($fd, $msg . "\n"); 
        // close file 
        fclose($fd); 
    } 

    public function editProduct(Product $product, Photo $photo = null)
    {
        $photoService = new PhotoService($this->connection);

        $arr = [
            'access_token'  => $this->connection->getAccessToken(),
            'owner_id'      => '-' . $this->connection->getGroupId(),
            'item_id'       => $product->getVkItemId(),
            'name'          => $product->getName(),
            'description'   => $product->getDescription(),
            'price'         => $product->getPrice(),
            'category_id'   => $product->getCategoryId(),
            'deleted'       => $product->getAvailability(),
            'v'             => VkConnect::API_VERSION,
            'main_photo_id' => ((!$photo || !sizeof($photo->getMainPhotoParams())) && $product->getVkItemMainPhotoId() !== null) ?
                $product->getVkItemMainPhotoId() : $photoService->uploadMainPhoto($photo),
            'photo_ids'     => ((!$photo || !sizeof($photo->getAdditionalPhotoParams())) && $product->getVkItemAdditionalPhotoIds() !== null) ?
                $product->getVkItemAdditionalPhotoIds() : $photoService->uploadAdditionalPhotos($photo),
        ];

        $content = $this->connection->getRequest('market.edit', $arr);
        if ($content['response']) {
            return true;
        } else {
            return null;    
        }        
    }

    public function deleteProduct($id)
    {
        $arr = [
            'access_token' => $this->connection->getAccessToken(),
            'owner_id' => '-' . $this->connection->getGroupId(),
            'item_id' => $id,
            'v' => VkConnect::API_VERSION,
        ];

        $content = $this->connection->getRequest('market.delete', $arr);

        return (boolean)$content['response'];
    }

    public function restoreProduct($id)
    {
        $arr = [
            'access_token' => $this->connection->getAccessToken(),
            'owner_id' => '-' . $this->connection->getGroupId(),
            'item_id' => $id,
            'v' => VkConnect::API_VERSION,
        ];

        $content = $this->connection->getRequest('market.restore', $arr);

        return (boolean)$content['response'];
    }

    public function getProductById($id)
    {
        $arr = [
            'access_token' => $this->connection->getAccessToken(),
            'item_ids' => '-' . $this->connection->getGroupId() . '_' . $id,
            'owner_id' => '-' . $this->connection->getGroupId(),
            'extended' => 1,
            'v' => VkConnect::API_VERSION,
        ];

        $content = $this->connection->getRequest('market.getById', $arr);

        $product = false;

        if (sizeof($content['response']['items'])) {
            if ($content['response']['items'][0]['id'] !== 0) {
                $product = new Product($content['response']['items'][0]['title'],
                    $content['response']['items'][0]['description'], $content['response']['items'][0]['category']['id'],
                    $content['response']['items'][0]['price']['amount'], $content['response']['items'][0]['availability']);

                $product->setVkItemId($content['response']['items'][0]['id']);

                if (sizeof($content['response']['items'][0]['photos'])) {
                    foreach ($content['response']['items'][0]['photos'] as $key => $vkPhoto) {
                        // если фото идёт первой в массиве, то это главное фото товара,
                        // иначе фото является дополнительным
                        if ($key === 0) {
                            $product->setVkItemMainPhotoId($vkPhoto['id']);
                        } else {
                            $product->setVkItemAdditionalPhotoIds($vkPhoto['id']);
                        }
                    }
                }

                // доп. поля товара
                if (isset($vkItem['likes']['user_likes'])) {
                    $product->setVkItemUserlikes($vkItem['likes']['user_likes']);
                }

                if (isset($vkItem['views_count'])) {
                    $product->setVkItemViewsCount($vkItem['views_count']);
                }
            }
        }

        return $product;
    }

    public function getProductsInAlbum($albumId, $count = 10, $offset = 0)
    {
        $arr = [
            'access_token' => $this->connection->getAccessToken(),
            'owner_id' => '-' . $this->connection->getGroupId(),
            'album_id' => $albumId,
            'count' => $count,
            'offset' => $offset,
            'extended' => 1,
            'v' => VkConnect::API_VERSION,
        ];

        $content = $this->connection->getRequest('market.get', $arr);

        $productsArr = [];

        if (sizeof($content['response']['items'])) {
            foreach ($content['response']['items'] as $item) {
                if ($item['id'] !== 0) {
                    $product = new Product($item['title'],
                        $item['description'], $item['category']['id'],
                        $item['price']['amount'], $item['availability']);

                    $product->setVkItemId($item['id']);

                    if (sizeof($item['photos'])) {
                        foreach ($item['photos'] as $key => $vkPhoto) {
                            // если фото идёт первой в массиве, то это главное фото товара,
                            // иначе фото является дополнительным
                            if ($key === 0) {
                                $product->setVkItemMainPhotoId($vkPhoto['id']);
                            } else {
                                $product->setVkItemAdditionalPhotoIds($vkPhoto['id']);
                            }
                        }
                    }

                    // доп. поля товара
                    if (isset($vkItem['likes']['user_likes'])) {
                        $product->setVkItemUserlikes($vkItem['likes']['user_likes']);
                    }

                    if (isset($vkItem['views_count'])) {
                        $product->setVkItemViewsCount($vkItem['views_count']);
                    }

                    $productsArr[] = $product;
                }
            }
        }

        return $productsArr;
    }

    public function getCategories($count = 100, $offset = '')
    {
        $arr = [
            'access_token' => $this->connection->getAccessToken(),
            'count' => $count,
            'offset' => $offset,
            'v' => VkConnect::API_VERSION,
        ];

        $content = $this->connection->getRequest('market.getCategories', $arr);
        return $content;
    }

}