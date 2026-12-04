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


if (mits_check_disable_checkout() && defined('RUN_MODE_AJAX') && RUN_MODE_AJAX) {
    $mitsDisableCheckoutExtension = mits_disable_checkout_new_payment_request((string)($PHP_SELF ?? ''), $_REQUEST);
    if ($mitsDisableCheckoutExtension !== null) {
        header('Content-Type: application/json');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');
        echo $mitsDisableCheckoutExtension === 'klarna_express_payload'
            ? '{"ok":false,"error":"unavailable"}'
            : 'false';
        exit;
    }
}
