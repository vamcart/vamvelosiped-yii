<?php
/**
 * Created by PhpStorm.
 * User: x
 * Date: 27.07.16
 * Time: 19:14
 */

namespace app\components\vam;


use app\components\VamCartTrait;
use app\components\FormatterTrait;
use ot_coupon;
use Yii;
use yii\base\Component;

require_once(DIR_WS_MODULES . 'order_total/ot_coupon.php');

/**
 *
 * @property ot_coupon|null $coupon This property is read-only.
 *
 */
class CouponHelper extends Component
{

    use VamCartTrait;
    use FormatterTrait;

    protected $coupon;
    public $id;
    public $code;

    public function init()
    {
        $this->loadCoupon();
    }

    protected function loadCoupon()
    {
        $session = Yii::$app->session;
        $this->id = $session->get('cc_id');
        $this->code = $session->get('dk_cc_code');


        $GLOBALS['order'] = Yii::$app->order->getOrder();
        $GLOBALS['vamPrice'] = Yii::$app->price->getPrice();
        $this->coupon = new ot_coupon();
    }

    public function getCoupon()
    {
        return $this->coupon;
    }

    public function getCode() {
        if(!$this->code) {
            $this->code = $this->coupon->coupon_code;
        }
        return $this->code;
    }

    public function getDiscount()
    {
        if (!$this->id) {
            return false;
        }
        $discount = 0;
        $coupon = $this->coupon;
        $coupon->process();
        if (!empty($coupon->output[0]['value'])) {
            $discount = $coupon->output[0]['value'];
        }
        return $discount;
    }

    public function getAppliedCode()
    {
        if (!$this->id) {
            return false;
        }
        return $this->getCode();
    }

    public function getInfo()
    {
        if (!$this->id) {
            return false;
        }
        $res = $this->vam_collect_posts($this->code);
        $discount = $this->getDiscount();
        $res['id'] = $this->id;
        $res['code'] = $this->getCode();
        $res['discount'] = $this->formatPrice($discount);
        return $res;
    }

    public function apply($couponCode)
    {
        $response = $this->vam_collect_posts($couponCode);
        return $response;
    }

    public function remove()
    {
        Yii::$app->session->remove('cc_id');
        Yii::$app->session->remove('dk_cc_code');
    }


}