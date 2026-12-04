<?php
/**
 * --------------------------------------------------------------
 * File: mits_disable_checkout.php
 * Date: 04.12.2026
 * Time: 16:14
 *
 * Author: Hetfield
 * Copyright: (c) 2019-2026 - MerZ IT-SerVice
 * Web: https://www.merz-it-service.de
 * Contact: info@merz-it-service.de
 * --------------------------------------------------------------
 */


/**
 * @return bool
 */
function mits_check_disable_checkout(): bool
{
    return defined('MODULE_MITS_DISABLE_CHECKOUT_STATUS')
        && MODULE_MITS_DISABLE_CHECKOUT_STATUS === 'true'
        && defined('MODULE_MITS_DISABLE_CHECKOUT_ENABLE')
        && MODULE_MITS_DISABLE_CHECKOUT_ENABLE === 'true';
}

/**
 * @param mixed $value
 * @return int
 */
function mits_disable_checkout_id($value): int
{
    if (!is_int($value) && !is_string($value)) {
        return 0;
    }
    $id = filter_var($value, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
    return $id === false ? 0 : $id;
}

/**
 * @param string $page
 * @param array $session
 * @return bool
 */
function mits_disable_checkout_existing_order(string $page, array $session): bool
{
    if (!in_array(basename($page), array('checkout_process.php', 'checkout_payment_iframe.php', 'paypalplus_redirect.php', 'paypalplus_comment.php'), true)) {
        return false;
    }

    $orderId = mits_disable_checkout_id($session['tmp_oID'] ?? null);
    $customerId = mits_disable_checkout_id($session['customer_id'] ?? null);
    $payment = $session['payment'] ?? null;

    if ($orderId < 1 || $customerId < 1 || !is_string($payment) || $payment === ''
        || !defined('TABLE_ORDERS')) {
        return false;
    }

    try {
        $query = xtc_db_query("SELECT payment_class FROM " . TABLE_ORDERS
            . " WHERE orders_id = '" . $orderId . "' AND customers_id = '" . $customerId . "' LIMIT 1");
        if ($query === false || xtc_db_num_rows($query) !== 1) {
            return false;
        }
        $row = xtc_db_fetch_array($query);
        return is_array($row) && ($row['payment_class'] ?? null) === $payment;
    } catch (Throwable $e) {
        error_log('[MITS Disable Checkout] Existing order validation failed.');
        return false;
    }
}

/**
 * @param mixed $action
 * @return bool
 */
function mits_disable_checkout_legacy_express($action): bool
{
    return is_string($action)
        && preg_replace('/[^0-9a-zA-Z_-]/', '', $action) === 'paypal_cart_checkout';
}

/**
 * @param string $page
 * @param array $request
 * @return ?string
 */
function mits_disable_checkout_new_payment_request(string $page, array $request): ?string
{
    if (basename($page) !== 'ajax.php' || !isset($request['ext']) || !is_string($request['ext'])) {
        return null;
    }
    $extension = preg_replace('/[^a-z0-9._]/i', '', $request['ext']);
    return in_array($extension, array('create_paypal_order', 'klarna_express_payload'), true) ? $extension : null;
}
