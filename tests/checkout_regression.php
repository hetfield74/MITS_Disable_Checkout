<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/shoproot/includes/extra/functions/mits_disable_checkout.php';

function check(bool $ok, string $message): void
{
    if (!$ok) throw new RuntimeException($message);
    echo 'PASS: ' . $message . PHP_EOL;
}

check(!mits_check_disable_checkout(), 'Uninstalled module does not block checkout');
define('MODULE_MITS_DISABLE_CHECKOUT_STATUS', 'true');
define('MODULE_MITS_DISABLE_CHECKOUT_ENABLE', 'true');
define('TABLE_ORDERS', 'orders');
check(mits_check_disable_checkout(), 'Enabled checkout block');

$GLOBALS['fixture_queries'] = 0;
$GLOBALS['fixture_result'] = array('payment_class' => 'paypal');
function xtc_db_query(string $sql)
{
    $GLOBALS['fixture_queries']++;
    if ($sql !== "SELECT payment_class FROM orders WHERE orders_id = '17' AND customers_id = '3' LIMIT 1") return false;
    return $GLOBALS['fixture_result'];
}
function xtc_db_num_rows($result): int { return is_array($result) && $result !== array() ? 1 : 0; }
function xtc_db_fetch_array($result): array { return $result; }

$session = array('tmp_oID' => '17', 'customer_id' => 3, 'payment' => 'paypal');
foreach (array('checkout_process.php', 'checkout_payment_iframe.php', 'paypalplus_redirect.php', 'paypalplus_comment.php') as $page) {
    check(mits_disable_checkout_existing_order('/shop/' . $page, $session), 'Existing owned order: ' . $page);
}
foreach (array('checkout_confirmation.php', 'checkout_shipping.php', 'checkout_payment.php', 'ajax.php', 'paypalwalletexpress.php') as $page) {
    $before = $GLOBALS['fixture_queries'];
    check(!mits_disable_checkout_existing_order($page, $session), 'No exception for ' . $page);
    check($GLOBALS['fixture_queries'] === $before, 'No query for new checkout page');
}
foreach (array(null, false, array(17), 0, -1, 1.5, '17e0', '17 OR 1=1', '99999999999999999999999') as $id) {
    $before = $GLOBALS['fixture_queries'];
    check(!mits_disable_checkout_existing_order('checkout_process.php', array_replace($session, array('tmp_oID'=>$id))), 'Invalid temporary order ID');
    check($GLOBALS['fixture_queries'] === $before, 'Invalid ID never reaches database');
}
check(!mits_disable_checkout_existing_order('checkout_process.php', array_replace($session, array('customer_id'=>4))), 'Foreign order rejected');
check(!mits_disable_checkout_existing_order('checkout_process.php', array_replace($session, array('payment'=>'paypalapplepay'))), 'Different selected payment rejected');
check(!mits_disable_checkout_existing_order('checkout_process.php', array_replace($session, array('tmp_oID'=>18))), 'Deleted order or query failure rejected');
check(!mits_disable_checkout_existing_order('checkout_process.php', array('wallet_express'=>true,'payment'=>'paypalapplepay')), 'Wallet flag without local order is not a return');
$GLOBALS['fixture_result'] = array();
check(!mits_disable_checkout_existing_order('checkout_process.php', $session), 'No matching database row rejected');

check(mits_disable_checkout_legacy_express('paypal_cart_checkout'), 'Legacy PayPal cart action');
check(mits_disable_checkout_legacy_express('paypal_cart_check!out'), 'Match core normalized cart action');
check(!mits_disable_checkout_legacy_express('add_product'), 'Normal product add remains available');
check(!mits_disable_checkout_legacy_express(array('paypal_cart_checkout')), 'Array action does not match');
foreach (array('create_paypal_order','klarna_express_payload') as $ext) {
    check(mits_disable_checkout_new_payment_request('/shop/ajax.php', array('ext'=>$ext)) === $ext, 'Block new payment endpoint ' . $ext);
}
check(mits_disable_checkout_new_payment_request('ajax.php', array('ext'=>'create_paypal_order!')) === 'create_paypal_order', 'Match core normalized extension');
foreach (array('patch_paypal_amount','set_paypal_contact','get_shipping_methods','check_paypal_order','get_paypal_data','set_paypal_instruments','mits_eu_garan_variant') as $ext) {
    check(mits_disable_checkout_new_payment_request('ajax.php', array('ext'=>$ext)) === null, 'Leave non-create endpoint untouched: ' . $ext);
}
check(mits_disable_checkout_new_payment_request('ajax.php', array('ext'=>array('create_paypal_order'))) === null, 'Invalid array extension not matched');
check(mits_disable_checkout_new_payment_request('paypalwalletexpress.php', array('ext'=>'create_paypal_order')) === null, 'Provider callback untouched');

$path = dirname(__DIR__) . '/shoproot/includes/extra/';
$_GET = $_REQUEST = array('action'=>'paypal_cart_check!out','ext'=>'create_paypal_order');
require $path . 'application_top/application_top_begin/mits_disable_checkout.php';
check(!isset($_GET['action'], $_REQUEST['action']) && $_GET['ext'] === 'create_paypal_order', 'Early hook removes legacy start only');
$_GET = $_REQUEST = array('action'=>'add_product');
require $path . 'application_top/application_top_begin/mits_disable_checkout.php';
check($_GET['action'] === 'add_product', 'Early hook preserves cart action');
