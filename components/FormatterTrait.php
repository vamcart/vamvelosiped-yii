<?php
/**
 * Created by PhpStorm.
 * User: x
 * Date: 10.07.16
 * Time: 9:30
 */

namespace app\components;



trait FormatterTrait
{
    protected function formatPrice($val)
    {
        return number_format(intval($val), 0, '', ' ');
    }
}