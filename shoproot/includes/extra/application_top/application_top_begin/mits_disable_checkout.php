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


if (mits_check_disable_checkout() && mits_disable_checkout_legacy_express($_GET['action'] ?? null)) {
    unset($_GET['action'], $_REQUEST['action']);
}
