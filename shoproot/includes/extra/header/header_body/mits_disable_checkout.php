<?php
/**
 * --------------------------------------------------------------
 * File: mits_disable_checkout.php
 * Date: 15.09.2019
 * Time: 17:21
 *
 * Author: Hetfield
 * Copyright: (c) 2019 - MerZ IT-SerVice
 * Web: https://www.merz-it-service.de
 * Contact: info@merz-it-service.de
 * --------------------------------------------------------------
 */

if (mits_check_disable_checkout() && basename((string)($PHP_SELF ?? '')) === FILENAME_SHOPPING_CART) {
    $smarty->assign('BUTTON_CHECKOUT', '');
    foreach (array('BUTTON_PAYPAL', 'BUTTON_KLARNA', 'BUTTON_CHECKOUT_EXPRESS', 'ACTIVATE_EXPRESS_LINK') as $mitsDisableCheckoutVariable) {
        $smarty->clear_assign($mitsDisableCheckoutVariable);
    }
    unset($mitsDisableCheckoutVariable);
}
