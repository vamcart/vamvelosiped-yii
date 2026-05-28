<?php

namespace app\models;

use Yii;
use yii\base\Exception;
use yii\helpers\BaseFileHelper;
use yz\shoppingcart\CartPositionInterface;
use yz\shoppingcart\CartPositionProviderInterface;
use yz\shoppingcart\CartPositionTrait;

/**
 * This is the model class for table "products".
 *
 * @property integer $products_id
 * @property string $products_ean
 * @property integer $products_quantity
 * @property integer $products_quantity_min
 * @property integer $products_quantity_max
 * @property integer $products_shippingtime
 * @property string $products_model
 * @property integer $group_permission_0
 * @property integer $group_permission_1
 * @property integer $group_permission_2
 * @property integer $group_permission_3
 * @property integer $products_sort
 * @property string $products_image
 * @property string $products_image_description
 * @property float $products_price
 * @property string $products_discount_allowed
 * @property string $products_date_added
 * @property string $products_last_modified
 * @property string $products_date_available
 * @property string $products_weight
 * @property string $products_volume_tmp
 * @property integer $products_status
 * @property integer $products_tax_class_id
 * @property string $product_template
 * @property string $options_template
 * @property integer $manufacturers_id
 * @property integer $products_ordered
 * @property integer $products_fsk18
 * @property integer $products_vpe
 * @property integer $products_vpe_status
 * @property string $products_vpe_value
 * @property integer $products_startpage
 * @property integer $products_startpage_sort
 * @property integer $products_to_xml
 * @property string $yml_bid
 * @property string $yml_cbid
 * @property string $products_page_url
 * @property integer $group_permission_4
 *
 * @property ProductsDescription $description
 * @property string imageUrl
 * @property string thumbnailUrl
 * @property mixed formattedPrice
 * @property string absoluteUrl
 * @property ProductsAttributes[] productsAttributes
 * @property ProductsAttributes productsAttribute
 */
class Products extends \yii\db\ActiveRecord implements CartPositionProviderInterface
{

    protected $imgPath = '/images/product_images/popup_images/';
    protected $thumbPath = '/images/product_images/thumbnail_images/';
    protected $noImagePath = '/images/product_images/noimage.gif';


    public static function dispatchCartId($id) {
        if (strpos($id, '{')) {
            $matches = [];
            preg_match('/^(\d+){?(\d+)?}?(\d+)?/m', $id, $matches);
            $pid = (int)$matches[1];
            $attrValue = (int)$matches[3];
        } else {
            $pid = $id;
            $attrValue = null;
        }
        return ['pid' => $pid, 'attrValue' => $attrValue];
    }

    public function getCartPosition($params = [])
    {
        return \Yii::createObject([
            'class' => 'app\models\ProductsCartPosition',
            'productsId' => $this->products_id,
            'optionValue' => $params['optionValue'],
        ]);
    }

    public function getThumbnailUrl()
    {
        $imageUrl = $this->thumbPath . $this->products_image;
        $file = BaseFileHelper::normalizePath(Yii::getAlias('@vamBasePath') . $imageUrl);
        if (!is_file($file)) {
            $imageUrl = $this->noImagePath;
        }
        return $imageUrl;
    }

    public function getImageUrl()
    {
        $imageUrl = $this->imgPath . $this->products_image;
        $file = BaseFileHelper::normalizePath(Yii::getAlias('@vamBasePath') . $imageUrl);
        if (!is_file($file)) {
            $imageUrl = $this->noImagePath;
        }
        return $imageUrl;
    }

    public function getDescription()
    {
        return $this->hasOne(ProductsDescription::className(), ['products_id' => 'products_id']);
    }

    public function getProductsAttributes()
    {
        return $this->hasMany(ProductsAttributes::className(), ['products_id' => 'products_id']);
    }

    public function getProductsAttribute($optionValue)
    {
        return $this->hasOne(ProductsAttributes::className(), ['products_id' => 'products_id'])
            ->where('options_values_id = :options_values_id', [':options_values_id' => $optionValue])
            ->limit(1);
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'products';
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['products_quantity', 'products_quantity_min', 'products_quantity_max', 'products_shippingtime', 'group_permission_0', 'group_permission_1', 'group_permission_2', 'group_permission_3', 'products_price', 'products_date_added', 'products_status', 'products_tax_class_id', 'products_vpe', 'products_vpe_value', 'group_permission_4'], 'required'],
            [['products_quantity', 'products_quantity_min', 'products_quantity_max', 'products_shippingtime', 'group_permission_0', 'group_permission_1', 'group_permission_2', 'group_permission_3', 'products_sort', 'products_status', 'products_tax_class_id', 'manufacturers_id', 'products_ordered', 'products_fsk18', 'products_vpe', 'products_vpe_status', 'products_startpage', 'products_startpage_sort', 'products_to_xml', 'group_permission_4'], 'integer'],
            [['products_image_description'], 'string'],
            [['products_price', 'products_discount_allowed', 'products_weight', 'products_volume_tmp', 'products_vpe_value'], 'number'],
            [['products_date_added', 'products_last_modified', 'products_date_available'], 'safe'],
            [['products_ean', 'products_model', 'products_image', 'products_page_url'], 'string', 'max' => 255],
            [['product_template', 'options_template'], 'string', 'max' => 64],
            [['yml_bid', 'yml_cbid'], 'string', 'max' => 4],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'products_id' => 'Products ID',
            'products_ean' => 'Products Ean',
            'products_quantity' => 'Products Quantity',
            'products_quantity_min' => 'Products Quantity Min',
            'products_quantity_max' => 'Products Quantity Max',
            'products_shippingtime' => 'Products Shippingtime',
            'products_model' => 'Products Model',
            'group_permission_0' => 'Group Permission 0',
            'group_permission_1' => 'Group Permission 1',
            'group_permission_2' => 'Group Permission 2',
            'group_permission_3' => 'Group Permission 3',
            'products_sort' => 'Products Sort',
            'products_image' => 'Products Image',
            'products_image_description' => 'Products Image Description',
            'products_price' => 'Products Price',
            'products_discount_allowed' => 'Products Discount Allowed',
            'products_date_added' => 'Products Date Added',
            'products_last_modified' => 'Products Last Modified',
            'products_date_available' => 'Products Date Available',
            'products_weight' => 'Products Weight',
            'products_volume_tmp' => 'Products Volume Tmp',
            'products_status' => 'Products Status',
            'products_tax_class_id' => 'Products Tax Class ID',
            'product_template' => 'Product Template',
            'options_template' => 'Options Template',
            'manufacturers_id' => 'Manufacturers ID',
            'products_ordered' => 'Products Ordered',
            'products_fsk18' => 'Products Fsk18',
            'products_vpe' => 'Products Vpe',
            'products_vpe_status' => 'Products Vpe Status',
            'products_vpe_value' => 'Products Vpe Value',
            'products_startpage' => 'Products Startpage',
            'products_startpage_sort' => 'Products Startpage Sort',
            'products_to_xml' => 'Products To Xml',
            'yml_bid' => 'Yml Bid',
            'yml_cbid' => 'Yml Cbid',
            'products_page_url' => 'Products Page Url',
            'group_permission_4' => 'Group Permission 4',
        ];
    }

    /**
     * @return string
     */
    public function getFormattedPrice()
    {
        return number_format(intval($this->products_price), 0, '', ' ');
    }

    /**
     * @return string
     */
    public function getAbsoluteUrl()
    {
        return '/' . $this->products_page_url;
    }


}
