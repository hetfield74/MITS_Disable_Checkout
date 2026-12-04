<?php
/**
 * --------------------------------------------------------------
 * File: mits_disable_checkout.php
 * Date: 04.12.2026
 * Time: 20:33
 *
 * Author: Hetfield
 * Copyright: (c) 2019-2026 - MerZ IT-SerVice
 * Web: https://www.merz-it-service.de
 * Contact: info@merz-it-service.de
 * --------------------------------------------------------------
 */


if (mits_check_disable_checkout()) {
    $mitsDisableCheckoutCss = (defined('DIR_WS_BASE') ? DIR_WS_BASE : '') . 'includes/external/mits_disable_checkout/checkout.css?v=1';
    echo '<link rel="stylesheet" href="' . htmlspecialchars($mitsDisableCheckoutCss, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">';
    unset($mitsDisableCheckoutCss);
}
