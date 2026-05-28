<?php
/**
 * Created by PhpStorm.
 * User: x
 * Date: 27.07.16
 * Time: 19:14
 */

namespace app\components\vam;


use app\components\FormatterTrait;
use Yii;
use yii\base\Component;

/**
 *
 * @property \vamPrice|null $price This property is read-only.
 *
 */
class PriceHelper extends Component
{
    use FormatterTrait;

    protected $price;

    public function init()
    {
        $this->loadPrice();
    }

    protected function loadPrice()
    {
        $session = Yii::$app->session;
        $price = new \vamPrice($session['currency'], $session['customers_status']['customers_status_id'], $session['customer_id'] ? $session['customer_id'] : "");
        $this->price = $price;
    }

    public function getPrice()
    {
        return $this->price;
    }

}