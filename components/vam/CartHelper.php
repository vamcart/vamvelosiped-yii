<?php
/**
 * Created by PhpStorm.
 * User: x
 * Date: 27.07.16
 * Time: 19:12
 */

namespace app\components\vam;


use app\components\FormatterTrait;
use app\components\SessionTrait;
use app\components\VamCartTrait;
use app\models\Products;
use app\models\ProductsAttributes;
use Yii;
use yii\base\Component;
use yii\web\NotFoundHttpException;

/**
 *
 * @property \shoppingCart|null $cart This property is read-only.
 *
 */
class CartHelper extends Component
{
    use SessionTrait;
    use FormatterTrait;
    use VamCartTrait;

    protected $cart;
    protected $crossSell;

    public function init()
    {
        $this->loadFromSession();
        $this->crossSell = $this->_params['crossSell'];
        $this->loadCart();
    }

    protected function loadCart()
    {
        $session = Yii::$app->session;
        $cart = $session->get('cart');
        if (!is_object($cart)) {
            $cart = new \shoppingCart();
            $session->set('cart', $cart);
        }

        $this->cart = $cart;
    }

    public function getCart()
    {
        return $this->cart;
    }


    public function getCartData($full = false)
    {
        $cart = $this->cart;
        $positions = $cart->get_products();
        $quantity = 0;
        $items = [];
        foreach ($positions as $key => $position) {
            $id = $position['id'];
            $pid = Products::dispatchCartId($id)['pid'];
            $attrValue = Products::dispatchCartId($id)['attrValue'];

            /** @var Products $positionModel */
            $positionModel = Products::findOne($pid);
            if (!$positionModel) {

                throw new NotFoundHttpException("product w/ id: $pid not found");
            }

            $attrDesc = null;
            /** @var ProductsAttributes $positionAttribute */
            $positionAttribute = $positionModel->getProductsAttribute($attrValue)->one();
            if ($positionAttribute) {
                $attrDesc = $positionAttribute->optionValue->products_options_values_name;
                if ($positionAttribute->options_values_price != 0) {
                    $attrDesc .= " ({$positionAttribute->price_prefix} " . $this->formatPrice($positionAttribute->options_values_price) . ")";
                }
                $attrDesc .= " ({$positionAttribute->attributes_model})";
            }

			$query = vam_db_fetch_array(vam_db_query("select shipping_status_name from  shipping_status where shipping_status_id	=".$positionModel->products_shippingtime ));
			
			if ($query['shipping_status_name']!='')
				$shipping_status_name="Срок сборки заказаа: ".$query['shipping_status_name'];
			//echo "select shipping_status_name from shipping_status where shipping_status_id	=".$positionModel->products_shippingtime;
			
			if ($positionModel->products_quantity<$position['quantity']){
				$star=STOCK_MARK_PRODUCT_OUT_OF_STOCK;
				
			} else $star="";
			
            $item = [
                'id' => $id,
                'pid' => $positionModel->products_id,
                'title' => $positionModel->description->products_name,
                'desc' => $positionModel->description->products_short_description,
                'attrDesc' => $attrDesc,
                'thumb' => $positionModel->thumbnailUrl,
                'price' => $this->formatPrice($position['final_price']),
                'qty' => $position['quantity'],
                'url' => $positionModel->absoluteUrl,
				'products_quantity' =>$star,
				'shipping_time' => $shipping_status_name//$positionModel->products_shippingtime
            ];

            if ($full) {
                $item = array_merge($item, [
                    'code' => $position['model'],
                    'img' => $positionModel->imageUrl,
                    'origPrice' => $this->formatPrice($positionModel->products_price),
                    'weight' => $position['weight'],
                ]);
            }

            $items[] = $item;
            $quantity += $position['quantity'];
        }


        $subtotal = $cart->show_total();

        /** @var CouponHelper $couponHelper */
        $couponHelper = Yii::$app->coupon;
        $couponInfo = $couponHelper->getInfo();

        $discount = $couponHelper->getDiscount();
        $total = $subtotal - $discount;

        $data = [
            'total' => $this->formatPrice($total),
            'subtotal' => $this->formatPrice($subtotal),
            'counter' => $quantity,
            'items' => $items,
            'couponId' => $couponInfo,
        ];
        return $data;
    }

    public function afterChange()
    {
        $this->loadCrossSell();
    }

    public function add($id, $attributeId, $attributeValue, $quantity)
    {
        $cart = $this->cart;
        /** @var Products $product */
        $product = Products::findOne($id);
        if (!$product) {
            throw new NotFoundHttpException();
        }
        $attributes = null;
        if ($attributeId)
            $attributes = [$attributeId => $attributeValue];

        $productCartId = \vam_get_uprid($id, $attributes);
        if (!$cart->in_cart($productCartId)) {
            $cart->add_cart($id, $quantity, $attributes);
        } else {
            $q = $cart->get_quantity($productCartId);
            $cart->update_quantity($productCartId, $q + $quantity);
        }
        $this->afterChange();
    }

    public function delete($id)
    {
        $cart = $this->cart;
        if (!$cart->in_cart($id)) {
            throw new NotFoundHttpException;
        }
        $cart->remove($id);
        $this->afterChange();
    }

    public function deleteAll()
    {
        $this->cart->cleanup();
    }

    public function getCount()
    {
        $cart = $this->cart;
        $positions = $cart->get_products();
        $quantity = 0;
        foreach ($positions as $key => $position) {
            $quantity += $position['quantity'];
        }
        return $quantity;
    }

    public function getCost()
    {
        $total = $this->cart->show_total();
        return $this->formatPrice($total);
    }

    public function addQuantity($id, $quantity)
    {
        $cart = $this->cart;
        if (!$cart->in_cart($id)) {
            throw new NotFoundHttpException;
        } else {
            $q = $cart->get_quantity($id);
            $cart->update_quantity($id, $q + $quantity);
        }
    }

    public function setQuantity($id, $quantity)
    {
        $cart = $this->cart;
        if (!$cart->in_cart($id)) {
            throw new NotFoundHttpException;
        } else {
            $cart->update_quantity($id, $quantity);
        }
    }


    public function getCrossSell()
    {
        return $this->crossSell;
    }

    public function loadCrossSell()
    {
        $products = $this->getCrossSellsCart();

        if (empty($products)) {
            return null;
        }

        $items = [];
        foreach ($products as $product) {
            /** @var Products $productModel */
            $productModel = Products::findOne($product['PRODUCTS_ID']);
            if (!$productModel) {
                throw new NotFoundHttpException;
            }

            $price = $product["HAVE_SKIDKA"] ? $product['PRODUCTS_V_DISCOUNT'] : $product['PRODUCTS_PRICE_PLAIN'];
            $items[] = [
                'id' => $productModel->products_id,
                'title' => $productModel->description->products_name,
                'desc' => $productModel->description->products_short_description,
                'thumb' => $productModel->thumbnailUrl,
                'price' => $this->formatPrice($price),
                'url' => $productModel->absoluteUrl,
                'img' => $productModel->imageUrl,
                'origPrice' => $this->formatPrice($productModel->products_price),
            ];

        }
        $this->crossSell = $items;
        $this->_params['crossSell'] = $this->crossSell;
        $this->saveToSession();
    }


}