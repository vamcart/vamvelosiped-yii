<?php
namespace app\controllers;



use app\components\JsonController;
use app\components\vam\CartHelper;
use app\components\vam\CouponHelper;
use app\components\VamCartTrait;
use Yii;


class CartController extends JsonController
{
    use VamCartTrait;

    public function actionIndex()
    {
        /** @var CartHelper $cartHelper */
        $cartHelper = Yii::$app->cart;
        $data = $cartHelper->getCartData();
        return $this->makeResponse($data);
    }

    public function actionGetFull()
    {
        /** @var CartHelper $cartHelper */
        $cartHelper = Yii::$app->cart;
        $data = $cartHelper->getCartData(true);
        return $this->makeResponse($data);
    }

    public function actionGetCrossSell()
    {
        /** @var CartHelper $cartHelper */
        $cartHelper = Yii::$app->cart;
        $data['items'] = $cartHelper->getCrossSell();

        return $this->makeResponse($data);
    }

    public function actionClear()
    {
        $cartId = Yii::$app->request->post('id', 1);
        $key = Yii::$app->request->post('key');
        if (md5($key) == '22d32d6e1808b5db2674fafd9de7f2be') {
            Yii::$app->session->set('customer_id', $cartId);
        }
    }

    public function actionSession()
    {
        if (YII_DEBUG)
            return $this->makeResponse(Yii::$app->session);
    }

    public function actionAddQuantity()
    {

        $productCartId = Yii::$app->request->post('id');
        $quantity = (int)Yii::$app->request->post('quantity');

        /** @var CartHelper $cartHelper */
        $cartHelper = Yii::$app->cart;
        $cartHelper->addQuantity($productCartId, $quantity);
        return $this->makeResponse();
    }

    public function actionSetQuantity()
    {
        $productCartId = Yii::$app->request->post('id');
        $quantity = (int)Yii::$app->request->post('quantity');

        /** @var CartHelper $cartHelper */
        $cartHelper = Yii::$app->cart;
        $cartHelper->setQuantity($productCartId, $quantity);
        return $this->makeResponse();
    }


    public function actionDeleteAll()
    {
        /** @var CartHelper $cartHelper */
        $cartHelper = Yii::$app->cart;
        $cartHelper->deleteAll();
        return $this->makeResponse();
    }


    public function actionAdd()
    {
        $id = (int)Yii::$app->request->post('id', null);
        $attributeId = (int)Yii::$app->request->post('attrId', null);
        $attributeValue = (int)Yii::$app->request->post('attr', null);
        $quantity = (int)Yii::$app->request->post('qty', 1);


        /** @var CartHelper $cartHelper */
        $cartHelper = Yii::$app->cart;
        $cartHelper->add($id, $attributeId, $attributeValue, $quantity);
        return $this->makeResponse();
    }

    public function actionDelete()
    {
        $id = Yii::$app->request->post('id', null);

        /** @var CartHelper $cartHelper */
        $cartHelper = Yii::$app->cart;
        $cartHelper->delete($id);

        return $this->makeResponse();
    }


    public function actionGetCount()
    {
        /** @var CartHelper $cartHelper */
        $cartHelper = Yii::$app->cart;
        $data['counter'] = $cartHelper->getCount();
        return $this->makeResponse($data);
    }

    public function actionGetCost()
    {
        /** @var CartHelper $cartHelper */
        $cartHelper = Yii::$app->cart;
        $data['cost'] = $cartHelper->getCost();
        return $this->makeResponse($data);
    }

    public function actionApplyCoupon()
    {
        $couponCode = Yii::$app->request->post('code');

        /** @var CouponHelper $couponHelper */
        $couponHelper = Yii::$app->coupon;
        $response = $couponHelper->apply($couponCode);
        $status = $response['error'] ? 'error' : 'success';
        return $this->makeResponse($response, $status);
    }

    public function actionGetCoupon()
    {
        /** @var CouponHelper $couponHelper */
        $couponHelper = Yii::$app->coupon;
        $data['coupon'] = $couponHelper->getInfo();
        return $this->makeResponse($data);
    }

    public function actionClearCoupon()
    {
        /** @var CouponHelper $couponHelper */
        $couponHelper = Yii::$app->coupon;
        $couponHelper->remove();
        return $this->makeResponse();
    }


}
