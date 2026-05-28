<?php
/**
 * Created by PhpStorm.
 * User: x
 * Date: 10.07.16
 * Time: 16:02
 */

namespace app\components;


trait VamCartTrait
{
	public function hasDiscount($productsID){
		$pos = strpos($productsID, "{");
		if ($pos !=false){
			$productsID = substr($productsID, 0,$pos);
		}
		
		$checkQuery = vam_db_query("SELECT * FROM  ".TABLE_SPECIALS." WHERE  `products_id` =".$productsID);
					$numRows = vam_db_num_rows($checkQuery);
		
					if ($numRows>0){
						return true;
					} else return false;
	}
		
    function vam_collect_posts($couponCode)
    {
        global $coupon_no, $REMOTE_ADDR, $vamPrice, $cc_id;global $order;
        $msg = null;
        $errorMsg = null;
        if (!$REMOTE_ADDR) $REMOTE_ADDR = $_SERVER['REMOTE_ADDR'];
        if ($couponCode) {
            $gv_query = vam_db_query("select coupon_id, coupon_amount, coupon_type, coupon_minimum_order,uses_per_coupon, uses_per_user, restrict_to_products,restrict_to_categories from " . TABLE_COUPONS . " where coupon_code='" . $couponCode . "' and coupon_active='Y'");
            $gv_result = vam_db_fetch_array($gv_query);

            if (vam_db_num_rows($gv_query) != 0) {
                $redeem_query = vam_db_query("select * from " . TABLE_COUPON_REDEEM_TRACK . " where coupon_id = '" . $gv_result['coupon_id'] . "'");
                if ((vam_db_num_rows($redeem_query) != 0) && ($gv_result['coupon_type'] == 'G')) {
                    $errorMsg = ERROR_NO_INVALID_REDEEM_GV;
                    return [
                        'message' => $msg,
                        'error' => !empty($errorMsg),
                        'errorMessage' => $errorMsg,
                    ];
                }
            } else {
                $errorMsg = ERROR_NO_INVALID_REDEEM_GV;
                return [
                    'message' => $msg,
                    'error' => !empty($errorMsg),
                    'errorMessage' => $errorMsg,
                ];
            }


            // GIFT CODE G START
            if ($gv_result['coupon_type'] == 'G') {

                $gv_amount = $gv_result['coupon_amount'];
                // Things to set
                // ip address of claimant
                // customer id of claimant
                // date
                // redemption flag
                // now update customer account with gv_amount
                $gv_amount_query = vam_db_query("select amount from " . TABLE_COUPON_GV_CUSTOMER . " where customer_id = '" . $_SESSION['customer_id'] . "'");
                $customer_gv = false;
                $total_gv_amount = $gv_amount;
                if ($gv_amount_result = vam_db_fetch_array($gv_amount_query)) {
                    $total_gv_amount = $gv_amount_result['amount'] + $gv_amount;
                    $customer_gv = true;
                }
                $gv_update = vam_db_query("update " . TABLE_COUPONS . " set coupon_active = 'N' where coupon_id = '" . $gv_result['coupon_id'] . "'");
                $gv_redeem = vam_db_query("insert into  " . TABLE_COUPON_REDEEM_TRACK . " (coupon_id, customer_id, redeem_date, redeem_ip) values ('" . $gv_result['coupon_id'] . "', '" . $_SESSION['customer_id'] . "', now(),'" . $REMOTE_ADDR . "')");
                if ($customer_gv) {
                    // already has gv_amount so update
                    $gv_update = vam_db_query("update " . TABLE_COUPON_GV_CUSTOMER . " set amount = '" . $total_gv_amount . "' where customer_id = '" . $_SESSION['customer_id'] . "'");
                } else {
                    // no gv_amount so insert
                    $gv_insert = vam_db_query("insert into " . TABLE_COUPON_GV_CUSTOMER . " (customer_id, amount) values ('" . $_SESSION['customer_id'] . "', '" . $total_gv_amount . "')");
                }
                $msg = REDEEMED_AMOUNT . $vamPrice->Format($gv_amount, true, 0, true);
                return [
                    'message' => $msg,
                    'error' => !empty($errorMsg),
                    'errorMessage' => $errorMsg,
                ];


            } else {
                if (vam_db_num_rows($gv_query) == 0) {
                    $errorMsg = ERROR_NO_INVALID_REDEEM_COUPON;
                    return [
                        'message' => $msg,
                        'error' => !empty($errorMsg),
                        'errorMessage' => $errorMsg,
                    ];
                }
                $date_query = vam_db_query("select coupon_start_date from " . TABLE_COUPONS . " where coupon_start_date <= now() and coupon_code='" . $couponCode . "'");
                if (vam_db_num_rows($date_query) == 0) {
                    $errorMsg = ERROR_INVALID_STARTDATE_COUPON;
                    return [
                        'message' => $msg,
                        'error' => !empty($errorMsg),
                        'errorMessage' => $errorMsg,
                    ];
                }
                $date_query = vam_db_query("select coupon_expire_date from " . TABLE_COUPONS . " where coupon_expire_date >= now() and coupon_code='" . $couponCode . "'");
                if (vam_db_num_rows($date_query) == 0) {
                    $errorMsg = ERROR_INVALID_FINISDATE_COUPON;
                    return [
                        'message' => $msg,
                        'error' => !empty($errorMsg),
                        'errorMessage' => $errorMsg,
                    ];
                }

                $coupon_count = vam_db_query("select coupon_id from " . TABLE_COUPON_REDEEM_TRACK . " where coupon_id = '" . $gv_result['coupon_id'] . "'");
                $coupon_count_customer = vam_db_query("select coupon_id from " . TABLE_COUPON_REDEEM_TRACK . " where coupon_id = '" . $gv_result['coupon_id'] . "' and customer_id = '" . $_SESSION['customer_id'] . "'");
                if (vam_db_num_rows($coupon_count) >= $gv_result['uses_per_coupon'] && $gv_result['uses_per_coupon'] > 0) {
                    $errorMsg = ERROR_INVALID_USES_COUPON . $gv_result['uses_per_coupon'] . TIMES;
                    return [
                        'message' => $msg,
                        'error' => !empty($errorMsg),
                        'errorMessage' => $errorMsg,
                    ];
                }

                if (vam_db_num_rows($coupon_count_customer) >= $gv_result['uses_per_user'] && $gv_result['uses_per_user'] > 0) {
                    $errorMsg = ERROR_INVALID_USES_USER_COUPON . $gv_result['uses_per_user'] . TIMES;
                    return [
                        'message' => $msg,
                        'error' => !empty($errorMsg),
                        'errorMessage' => $errorMsg,
                    ];
                }
                if ($gv_result['coupon_type'] == 'S') {
                    $coupon_amount = $order->info['shipping_cost'];
                } else {
                    $coupon_amount = $gv_result['coupon_amount'] . ' ';
                }
                if ($gv_result['coupon_type'] == 'P') $coupon_amount = $gv_result['coupon_amount'] . '% ';
                if ($gv_result['coupon_minimum_order'] > 0) $coupon_amount .= 'on orders greater than ' . $gv_result['coupon_minimum_order'];
                if (!vam_session_is_registered('cc_id')) vam_session_register('cc_id'); //Fred - this was commented out before
                $_SESSION['cc_id'] = $gv_result['coupon_id']; //Fred ADDED, set the global and session variable
                $_SESSION['dk_cc_code'] = $couponCode;
                

				$query = vam_db_query("select sumWithDiscounts from ".TABLE_COUPONS." where coupon_id = '".$_SESSION['cc_id']."'");
				$qResult = vam_db_fetch_array($query);
				
				$discount=false;
				if ($qResult['sumWithDiscounts']=='0'){
						for ($i=0; $i<sizeof($order->products); $i++) {
							if ($this->hasDiscount($order->products[$i]['id'])==true){
								$discount=true;
								break;
							}
										
									
						}	
				}
				if ($discount==true){
					$msg = REDEEMED_COUPON. " В вашем заказе имеются товары со скидкой, на них действие купона не распространяется.";
				}  else	$msg = REDEEMED_COUPON;				
				
				
                //$msg = REDEEMED_COUPON;
                return [
                    'message' => $msg,
                    'error' => !empty($errorMsg),
                    'errorMessage' => $errorMsg,
                ];
            }
        } else {
            $errorMsg = ERROR_NO_REDEEM_CODE;
            return [
                'message' => $msg,
                'error' => !empty($errorMsg),
                'errorMessage' => $errorMsg,
            ];
        }
//        return [
//            'message' => $msg,
//            'error' => !empty($errorMsg),
//            'errorMessage' => $errorMsg,
//        ];
//        if ($_POST['submit_redeem_x'] && $gv_result['coupon_type'] == 'G') vam_redirect(vam_href_link(FILENAME_SHOPPING_CART, 'info_message=' . urlencode(ERROR_NO_REDEEM_CODE), 'SSL'));
// BOF gift_extended
//        if (!empty($_GET['action']) && $_GET['action'] == 'check_gift') vam_redirect(vam_href_link(FILENAME_SHOPPING_CART, 'info_message=' . urlencode(ERROR_NO_REDEEM_CODE), 'SSL'));
// EOF gift_extended
    }

    function getCrossSellsCart()
    {
        global $vamPrice;

        $products = \Yii::$app->cart->cart->get_products();

        $cross_sell_data = [];
        foreach ($products AS $product_id_in_cart) {
            $cs_groups = "SELECT products_xsell_grp_name_id FROM " . TABLE_PRODUCTS_XSELL . " WHERE products_id = '" . intval($product_id_in_cart['id']) . "' GROUP BY products_xsell_grp_name_id";
            $cs_groups = vamDBquery($cs_groups);
            if (vam_db_num_rows($cs_groups, true) > 0) {
                while ($cross_sells = vam_db_fetch_array($cs_groups, true)) {

                    $fsk_lock = '';
                    if ($_SESSION['customers_status']['customers_fsk18_display'] == '0') {
                        $fsk_lock = ' and p.products_fsk18!=1';
                    }
                    $group_check = "";
                    if (GROUP_CHECK == 'true') {
                        $group_check = " and p.group_permission_" . $_SESSION['customers_status']['customers_status_id'] . "=1 ";
                    }

                    $cross_query = "select p.products_fsk18,
                                                             p.products_tax_class_id,
                                                                                                 p.products_id,
                                                                                                 p.products_image,
                                                                                                 p.products_quantity,
                                                                                                 pd.products_name,
                                                                        pd.products_short_description,
                                                                                                 p.products_fsk18,p.products_price,p.products_vpe,
                                                                                        p.products_vpe_status,
                                                                                        p.products_vpe_value,
                                                                                                 xp.sort_order from " . TABLE_PRODUCTS_XSELL . " xp, " . TABLE_PRODUCTS . " p, " . TABLE_PRODUCTS_DESCRIPTION . " pd
                                                                                            where xp.products_id = '" . intval($product_id_in_cart['id']) . "' and xp.xsell_id = p.products_id " . $fsk_lock . $group_check . "
                                                                                            and p.products_id = pd.products_id and xp.products_xsell_grp_name_id='" . $cross_sells['products_xsell_grp_name_id'] . "'
                                                                                            and pd.language_id = '" . $_SESSION['languages_id'] . "'
                                                                                            and p.products_status = '1'
                                                                                            and p.products_quantity > 0
                                                                                            order by xp.sort_order asc";

                    $cross_query = vamDBquery($cross_query);
                    if (vam_db_num_rows($cross_query, true) > 0) {

                        while ($xsell = vam_db_fetch_array($cross_query, true)) {
                            $cross_sell_data[] = $this->buildDataArray($xsell);
                        }
                    }

                }
            }

        }
        return $cross_sell_data;
    }

    function vam_get_cross_sell_name($cross_sell_group, $language_id = '')
    {

        if (!$language_id)
            $language_id = $_SESSION['languages_id'];
        $cross_sell_query = vam_db_query("select groupname from " . TABLE_PRODUCTS_XSELL_GROUPS . " where products_xsell_grp_name_id = '" . $cross_sell_group . "' and language_id = '" . $language_id . "'");
        $cross_sell = vam_db_fetch_array($cross_sell_query);

        return $cross_sell['groupname'];
    }

    function buildDataArray(&$array, $image = 'thumbnail')
    {
        global $vamPrice, $main;
        if (is_array($array)) {

            $tax_rate = $vamPrice->TAX[$array['products_tax_class_id']];

            $products_price = $vamPrice->GetPrice($array['products_id'], $format = true, 1, $array['products_tax_class_id'], $array['products_price'], 1);

            if ($_SESSION['customers_status']['customers_status_show_price'] != '0') {
                if ($_SESSION['customers_status']['customers_fsk18'] == '1') {
                    if ($array['products_fsk18'] == '0') {
                        $buy_now = $this->getBuyNowButton($array['products_id'], $array['products_name']);
                        $buy_now_new = $this->getBuyNowButtonNew($array['products_id'], $array['products_name']);
                    }
                } else {
                    $buy_now = $this->getBuyNowButton($array['products_id'], $array['products_name']);
                    $buy_now_new = $this->getBuyNowButtonNew($array['products_id'], $array['products_name']);
                }
            }


            $shipping_status_name = $main->getShippingStatusName($array['products_shippingtime']);
            $shipping_status_image = $main->getShippingStatusImage($array['products_shippingtime']);

            $extra_fields_query = vamDBquery("
                      SELECT pef.products_extra_fields_status as status, pef.products_extra_fields_name as name, ptf.products_extra_fields_value as value
                      FROM " . TABLE_PRODUCTS_EXTRA_FIELDS . " pef
             LEFT JOIN  " . TABLE_PRODUCTS_TO_PRODUCTS_EXTRA_FIELDS . " ptf
            ON ptf.products_extra_fields_id=pef.products_extra_fields_id
            WHERE ptf.products_id=" . (int)$array['products_id'] . " and ptf.products_extra_fields_value<>'' and (pef.languages_id='0' or pef.languages_id='" . $_SESSION['languages_id'] . "')
            ORDER BY products_extra_fields_order");

            while ($extra_fields = vam_db_fetch_array($extra_fields_query, true)) {
                if (!$extra_fields['status'])  // show only enabled extra field
                    continue;

                $extra_fields_data[] = array(
                    'NAME' => $extra_fields['name'],
                    'VALUE' => $extra_fields['value']
                );

            }

            return array('PRODUCTS_NAME' => vam_parse_input_field_data($array['products_name'], array('"' => '&quot;')),
                'PRODUCTS_MODEL' => $array['products_model'],
                'PRODUCTS_EAN' => $array['products_ean'],
                'PRODUCTS_QUANTITY' => $array['products_quantity'],
                'COUNT' => $array['ID'],
                'EXTRA_FIELDS' => $extra_fields_data,
                'PRODUCTS_ID' => $array['products_id'],
                'PRODUCTS_VPE' => $this->getVPEtext($array, $products_price['plain']),
                'PRODUCTS_IMAGE' => $this->productImage($array['products_image'], $image),
                'PRODUCTS_LINK' => vam_href_link(FILENAME_PRODUCT_INFO, vam_product_link($array['products_id'], $array['products_name'])),
                'PRODUCTS_PRICE' => $products_price['formated'],
                'PRODUCTS_PRICE_PLAIN' => $products_price['plain'],

//tkachenko
                'PRODUCTS_V_DISCOUNT' => $vamPrice->VDiscount($array['products_id'], "priceDiscount"),
                'PRODUCTS_V_DISCOUNT_MP' => $vamPrice->VDiscount($array['products_id'], "priceDiscountMainPage"),

// shaklov
                'HAVE_SKIDKA' => $vamPrice->GetHaveSkidka($array['products_id']),
                'PRODUCTS_TAX_INFO' => $main->getTaxInfo($tax_rate),
                'PRODUCTS_SHIPPING_LINK' => $main->getShippingLink(),
                'PRODUCTS_BUTTON_BUY_NOW' => $buy_now,
                'PRODUCTS_BUTTON_BUY_NOW_NEW' => $buy_now_new,
                'PRODUCTS_SHIPPING_NAME' => $shipping_status_name,
                'PRODUCTS_SHIPPING_IMAGE' => $shipping_status_image,
                'PRODUCTS_DESCRIPTION' => $array['products_description'],
                'PRODUCTS_EXPIRES' => $array['expires_date'],
                'PRODUCTS_CATEGORY_URL' => $array['cat_url'],
                'PRODUCTS_SHORT_DESCRIPTION' => $array['products_short_description'],
                'PRODUCTS_FSK18' => $array['products_fsk18']);


        }

    }

    // beta
    function getBuyNowButton($id, $name)
    {
        global $PHP_SELF;
        $vam_get_all_get_params_return = (basename($PHP_SELF) == 'product_info.php') ? preg_replace('/products_id=\d+&/', '', vam_get_all_get_params(array('action'))) : vam_get_all_get_params(array('action'));
        if (AJAX_CART == 'true' && !vam_has_product_attributes($id)) {
            $link = '<a class="button" href="' . vam_href_link(basename($PHP_SELF), 'action=buy_now&BUYproducts_id=' . $id . '&' . $vam_get_all_get_params_return, 'NONSSL') . '" onclick="doBuyNow(\'' . $id . '\',\'1\'); return false;">' . vam_image_button('buy.png', TEXT_BUY_BUTTON) . '</a>';
        } else {
            $link = '<a class="button" href="' . vam_href_link(basename($PHP_SELF), 'action=buy_now&BUYproducts_id=' . $id . '&' . $vam_get_all_get_params_return, 'NONSSL') . '">' . vam_image_button('buy.png', TEXT_BUY_BUTTON) . '</a>';
        }

        return $link;
    }

    // beta
    function getBuyNowButtonNew($id, $name)
    {
        global $PHP_SELF;
        $vam_get_all_get_params_return = (basename($PHP_SELF) == 'product_info.php') ? preg_replace('/products_id=\d+&/', '', vam_get_all_get_params(array('action'))) : vam_get_all_get_params(array('action'));
        if (AJAX_CART == 'true' && !vam_has_product_attributes($id)) {
//            $link = '<a class="exclusive btn_add_cart" href="' . vam_href_link(basename($PHP_SELF), 'action=buy_now&BUYproducts_id=' . $id . '&' . $vam_get_all_get_params_return, 'NONSSL') . '" onclick="doBuyNow(\'' . $id . '\',\'1\'); return false;"><span>' . TEXT_BUY_BUTTON . '</span></a>';
            $link = '<button class="dk-button__store" href="#" data-pid="' . $id . '">' . TEXT_BUY_BUTTON . '</button>';
        } else {
            $link = '<a class="exclusive btn_add_cart" href="' . vam_href_link(basename($PHP_SELF), 'action=buy_now&BUYproducts_id=' . $id . '&' . $vam_get_all_get_params_return, 'NONSSL') . '"><span>' . TEXT_BUY_BUTTON . '</span></a>';
        }

        return $link;
    }

    function getVPEtext($product, $price)
    {
        global $vamPrice;

        require_once(DIR_FS_INC . 'vam_get_vpe_name.inc.php');

        if (!is_array($product))
            $product = $this->data;

        if ($product['products_vpe_status'] == 1 && $product['products_vpe_value'] != 0.0 && $price > 0) {
            return $vamPrice->Format($price * (1 / $product['products_vpe_value']), true) . TXT_PER . vam_get_vpe_name($product['products_vpe']);
        }

        return;

    }

    function productImage($name, $type)
    {
        $standardImage = '../noimage.gif';
        switch ($type) {
            case 'info' :
                $path = DIR_WS_INFO_IMAGES;
                break;
            case 'thumbnail' :
                $path = DIR_WS_THUMBNAIL_IMAGES;
                break;
            case 'popup' :
                $path = DIR_WS_POPUP_IMAGES;
                break;
        }

        if ($name == '') {

            return $path . $standardImage;
        } else {
            // check if image exists
            if (!file_exists($path . $name)) {

                $name = $standardImage;
            }
            return $path . $name;
        }
    }
}