<?php
/**
 * --------------------------------------------------------------
 * File: x_mits_disable_checkout.php
 * Date: 16.09.2019
 * Time: 08:57
 *
 * Author: Hetfield
 * Copyright: (c) 2019 - MerZ IT-SerVice
 * Web: https://www.merz-it-service.de
 * Contact: info@merz-it-service.de
 * --------------------------------------------------------------
 */

if (mits_check_disable_checkout()) {
    foreach (array('ADD_CART_BUTTON_PAYPAL', 'PAYPAL_INSTALLMENT', 'ADD_CART_BUTTON_EXPRESS', 'ADD_CART_BUTTON_KLARNA', 'BUTTON_KLARNA') as $mitsDisableCheckoutVariable) {
        $info_smarty->clear_assign($mitsDisableCheckoutVariable);
    }
    unset($mitsDisableCheckoutVariable);
}
