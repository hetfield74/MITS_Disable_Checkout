<?php
/**
 * --------------------------------------------------------------
 * File: mits_disable_checkout.php
 * Date: 15.09.2019
 * Time: 15:53
 *
 * Author: Hetfield
 * Copyright: (c) 2019 - MerZ IT-SerVice
 * Web: https://www.merz-it-service.de
 * Contact: info@merz-it-service.de
 * --------------------------------------------------------------
 */

if (mits_check_disable_checkout()
    && !mits_disable_checkout_existing_order((string)($PHP_SELF ?? ''), $_SESSION)) {
    xtc_redirect(xtc_href_link(FILENAME_SHOPPING_CART));
}
