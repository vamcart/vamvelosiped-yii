<?php
/**
 * Created by PhpStorm.
 * User: x
 * Date: 09.07.16
 * Time: 15:24
 */

namespace app\models;


use yii\base\Object;
use yz\shoppingcart\CartPositionInterface;
use yz\shoppingcart\CartPositionTrait;

/**
 * @property Products product
 * @property ProductsAttributes productAttribute
 * @property mixed absoluteUrl
 * @property mixed formattedPrice
 * @property mixed thumbnail
 * @property mixed description
 * @property mixed title
 * @property mixed formattedWeight
 */
class ProductsCartPosition extends Object implements CartPositionInterface
{
    use CartPositionTrait;

    public $productsId;
    public $optionValue;

    /**
     * @var Products
     */
    protected $_product;
    /**
     * @var ProductsAttributes
     */
    protected $_productAttribute;


    public function getId()
    {
        return md5(serialize([$this->productsId, $this->optionValue]));
    }


    public function getPrice()
    {
        $price = (float) $this->product->products_price;

        if ($productAttribute = $this->getProductAttribute()) {
            if ($productAttribute->price_prefix == '+') {
                $price += $productAttribute->options_values_price;
            } elseif ($productAttribute->price_prefix == '-') {
                $price -= $productAttribute->options_values_price;
            }
        }
        return $price;
    }

    public function getFormattedPrice()
    {
        return number_format(intval($this->getPrice()), 0, '', ' ');
    }

    public function getWeight()
    {
        $weight = $this->product->products_weight;

        if ($productAttribute = $this->productAttribute) {
            if ($productAttribute->weight_prefix == '+') {
                $weight += (int)$productAttribute->options_values_price;
            } elseif ($productAttribute->weight_prefix == '-') {
                $weight -= (int)$productAttribute->options_values_price;
            }
        }
        return $weight;
    }

    public function getFormattedWeight()
    {
        return \Yii::$app->formatter->asDecimal($this->getWeight(), 2);
    }

    public function getTitle()
    {
        return $this->product->description->products_name;
    }

    public function getDescription()
    {
        return $this->product->description->products_short_description;
    }

    public function getThumbnail()
    {
        return $this->product->thumbnail;
    }


    public function getAbsoluteUrl()
    {
        return $this->product->absoluteUrl;
    }


    /**
     * @return Products
     */
    public function getProduct()
    {
        if ($this->_product === null) {
            $this->_product = Products::findOne($this->productsId);
        }
        return $this->_product;
    }

    /**
     * @return ProductsAttributes
     */
    public function getProductAttribute()
    {
        if ($this->_productAttribute === null && $this->optionValue !== null) {
            $this->_productAttribute = $this->getProduct()->getProductsAttribute($this->optionValue)->one();
        }
        return $this->_productAttribute;
    }

}