<?php
/**
 * --------------------------------------------------------------
 * File: mits_disable_checkout.php
 * Date: 05.12.2026
 * Time: 12:30
 *
 * Author: Hetfield
 * Copyright: (c) 2019-2026 - MerZ IT-SerVice
 * Web: https://www.merz-it-service.de
 * Contact: info@merz-it-service.de
 * --------------------------------------------------------------
 */

defined('_VALID_XTC') or die('Direct Access to this location is not allowed.');


class mits_disable_checkout
{
    public string $code = 'mits_disable_checkout';
    public string $name = 'MODULE_MITS_DISABLE_CHECKOUT';
    public string $version = '1.1.2';
    public $sort_order;
    public string $title;
    public string $description;
    public string $do_update = '';
    public bool $enabled;
    public array $properties = array();
    private $_check;

    public function __construct()
    {
        $this->sort_order = defined($this->name . '_SORT_ORDER') ? constant($this->name . '_SORT_ORDER') : 0;
        $this->enabled = defined($this->name . '_STATUS') && constant($this->name . '_STATUS') === 'true';
        if (defined($this->name . '_STATUS') && (!defined($this->name . '_VERSION')
            || constant($this->name . '_VERSION') !== $this->version
            || !defined($this->name . '_UPDATE_CHECK'))) {
            $this->do_update = defined($this->name . '_UPDATE_AVAILABLE_TITLE') ? constant($this->name . '_UPDATE_AVAILABLE_TITLE') : ' (Update required)';
        }
        $this->title = (defined($this->name . '_TITLE') ? constant($this->name . '_TITLE') : $this->code) . ' - v' . $this->version . $this->do_update;
        $this->description = '';
        if (!defined('RUN_MODE_ADMIN')) {
            return;
        }

        if ($this->do_update !== '') {
            $this->description .= '<div style="text-align:center;margin:12px 0">' . xtc_draw_form('mits_module_update_' . $this->code, FILENAME_MODULE_EXPORT, 'set=system&module=' . $this->code . '&action=update', 'post') . $this->moduleActionFields() . '<button type="submit" class="button but_green">' . constant($this->name . '_UPDATE_MODUL') . '</button></form></div>';
        }
        if (defined($this->name . '_DESCRIPTION')) {
            $this->description .= constant($this->name . '_DESCRIPTION') . '<hr style="margin:10px 0">';
        }
        if (!$this->enabled) {
            $confirm = html_entity_decode(strip_tags(constant($this->name . '_CONFIRM_DELETE_MODUL')), ENT_QUOTES | ENT_HTML5, get_default_charset());
            $this->description .= '<div style="text-align:center;margin:30px 0">' . xtc_draw_form('mits_module_delete_' . $this->code, FILENAME_MODULE_EXPORT, 'set=system&module=' . $this->code . '&action=custom', 'post', 'data-mits-confirm="' . $this->moduleActionEscape($confirm) . '" onsubmit="return confirm(this.getAttribute(\'data-mits-confirm\'));"') . $this->moduleActionFields() . '<button type="submit" class="button but_red">' . constant($this->name . '_DELETE_MODUL') . '</button></form></div>';
        }
        $this->properties['form_remove'] = xtc_draw_form('mits_module_remove_' . $this->code, FILENAME_MODULE_EXPORT, 'set=system&module=' . $this->code . '&action=removeconfirm', 'post') . $this->moduleActionFields();

        if (defined($this->name . '_UPDATE_CHECK') && constant($this->name . '_UPDATE_CHECK') === 'false') {
            $notice = '<div class="mits-update-notice mits-update-notice--disabled" style="display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap;padding:10px 12px;margin:8px 0;border:1px solid #d7dce0;border-left:4px solid #7a858e;background:#f7f8f9;color:#39444c">'
                . '<div><strong>' . constant($this->name . '_UPDATE_CHECK_DISABLED_TITLE') . '</strong>'
                . '<div style="margin-top:4px;font-size:11px;opacity:.78">' . constant($this->name . '_UPDATE_CHECK_DISABLED_DESC') . '</div></div></div>';
            $this->description = $notice . $this->description;
        } else {
            $file = DIR_FS_CATALOG . 'includes/external/mits_module_update_client/MitsModuleUpdateClient.php';
            if (is_file($file) && !is_link($file)) {
                require_once $file;
                if (class_exists('MitsModuleUpdateClient')) {
                    MitsModuleUpdateClient::integrate($this);
                }
            }
        }
    }

    /**
     * @param mixed $file
     * @return void
     */
    public function process($file = ''): void
    {
    }

    /**
     * @return array
     */
    public function display(): array
    {
        return array(
            'text' => $this->moduleActionFields() . '<br>' . xtc_button(BUTTON_SAVE) . '&nbsp;' .
                xtc_button_link(BUTTON_CANCEL, xtc_href_link(FILENAME_MODULE_EXPORT, 'set=system&module=' . $this->code))
        );
    }

    /**
     * @param array $values
     * @return string
     */
    public function validate_configuration(array $values): string
    {
        if (!$this->checkModuleAction()) {
            return constant($this->name . '_ACTION_INVALID');
        }
        foreach ($values as $key => $value) {
            if (!in_array($key, $this->keys(), true) || !in_array($value, array('true', 'false'), true)) {
                return constant($this->name . '_ACTION_INVALID');
            }
        }
        return '';
    }

    /**
     * @return bool
     */
    public function check(): bool
    {
        if ($this->_check === null) {
            $this->_check = $this->readConfig($this->name . '_STATUS') !== null;
        }
        return $this->_check;
    }

    /**
     * @return void
     */
    public function install(): void
    {
        $this->dbChanges();
    }

    /**
     * @return string|false
     */
    public function update(): string|false
    {
        if (!$this->checkModuleAction() || !$this->check()) {
            http_response_code(403);
            exit;
        }
        try {
            $this->dbChanges();
            return constant($this->name . '_UPDATE_FINISHED');
        } catch (Throwable $e) {
            global $messageStack;
            $messageStack->add_session(constant($this->name . '_ACTION_FAILED'), 'error');
            return false;
        }
    }

    /**
     * @return void
     */
    public function remove(): void
    {
        if (!$this->checkModuleAction()) {
            http_response_code(403);
            exit;
        }
        if (!$this->deleteConfiguration()) {
            global $messageStack;
            $messageStack->add_session(constant($this->name . '_ACTION_FAILED'), 'error');
        }
    }

    /**
     * @return void
     */
    public function custom(): void
    {
        global $messageStack;
        if ($this->enabled || !$this->checkModuleAction()) {
            http_response_code(403);
            exit;
        }
        try {
            $status = $this->readConfig($this->name . '_STATUS');
        } catch (Throwable $e) {
            $messageStack->add_session(constant($this->name . '_ACTION_FAILED'), 'error');
            return;
        }
        if ($status !== null && $status !== 'false') {
            http_response_code(403);
            exit;
        }
        try {
            $files = $this->removableFiles();
            if (!$this->deleteConfiguration()) {
                throw new RuntimeException('Configuration removal failed.');
            }
            foreach ($files as $file) {
                if (is_link($file) || !is_file($file) || realpath($file) !== $file || !@unlink($file)) {
                    throw new RuntimeException('Module file removal failed.');
                }
            }
            $messageStack->add_session(constant($this->name . '_DELETE_FINISHED'), 'success');
        } catch (Throwable $e) {
            $messageStack->add_session(constant($this->name . '_ACTION_FAILED'), 'error');
        }
    }

    /**
     * @return array
     */
    public function keys(): array
    {
        return array($this->name . '_STATUS', $this->name . '_ENABLE', $this->name . '_UPDATE_CHECK');
    }

    /**
     * @param string $key
     * @return ?string
     */
    private function readConfig(string $key): ?string
    {
        $query = xtc_db_query("SELECT configuration_value FROM " . TABLE_CONFIGURATION . " WHERE configuration_key = '" . xtc_db_input($key) . "'");
        if ($query === false || xtc_db_num_rows($query) === false || xtc_db_num_rows($query) > 1) {
            throw new RuntimeException('Module configuration read failed.');
        }
        if (xtc_db_num_rows($query) === 0) {
            return null;
        }
        $row = xtc_db_fetch_array($query);
        if (!is_array($row) || !isset($row['configuration_value'])) {
            throw new RuntimeException('Invalid module configuration.');
        }
        return (string)$row['configuration_value'];
    }

    /**
     * @return void
     */
    private function dbChanges(): void
    {
        $defaults = array(
            '_STATUS' => array('true', 1),
            '_ENABLE' => array('false', 2),
            '_UPDATE_CHECK' => array('true', 98),
            '_VERSION' => array($this->version, 99),
        );
        foreach ($defaults as $suffix => $definition) {
            $key = $this->name . $suffix;
            $stored = $this->readConfig($key);
            if ($stored === null) {
                $set = $suffix === '_VERSION' ? "NULL" : "'" . xtc_db_input("xtc_cfg_select_option(array('true', 'false'), ") . "'";
                if (xtc_db_query("INSERT INTO " . TABLE_CONFIGURATION . " (configuration_key, configuration_value, configuration_group_id, sort_order, set_function, date_added) VALUES ('" . xtc_db_input($key) . "', '" . xtc_db_input($definition[0]) . "', 6, " . $definition[1] . ", " . $set . ", NOW())") === false
                    || $this->readConfig($key) !== $definition[0]) {
                    throw new RuntimeException('Module configuration installation failed.');
                }
            } elseif ($suffix === '_VERSION' && $stored !== $this->version) {
                if (xtc_db_query("UPDATE " . TABLE_CONFIGURATION . " SET configuration_value = '" . xtc_db_input($this->version) . "' WHERE configuration_key = '" . xtc_db_input($key) . "'") === false
                    || $this->readConfig($key) !== $this->version) {
                    throw new RuntimeException('Module version update failed.');
                }
            }
        }
        $this->_check = null;
    }

    /**
     * @return bool
     */
    private function deleteConfiguration(): bool
    {
        $keys = array_merge($this->keys(), array($this->name . '_VERSION', $this->name . '_SORT_ORDER'));
        if (xtc_db_query("DELETE FROM " . TABLE_CONFIGURATION . " WHERE configuration_key IN ('" . implode("', '", array_map('xtc_db_input', $keys)) . "')") === false) {
            return false;
        }
        foreach ($keys as $key) {
            if ($this->readConfig($key) !== null) {
                return false;
            }
        }
        $this->_check = null;
        return true;
    }

    /**
     * @return array
     */
    private function removableFiles(): array
    {
        $root = realpath(DIR_FS_CATALOG);
        if ($root === false) {
            throw new RuntimeException('Invalid shop root.');
        }
        $paths = array(
            'includes/external/mits_disable_checkout/checkout.css',
            'includes/extra/application_top/application_top_begin/mits_disable_checkout.php',
            'includes/extra/application_top/application_top_end/mits_disable_checkout.php',
            'includes/extra/checkout/checkout_requirements/mits_disable_checkout.php',
            'includes/extra/functions/mits_disable_checkout.php',
            'includes/extra/header/header_body/mits_disable_checkout.php',
            'includes/extra/header/header_head/mits_disable_checkout.php',
            'includes/extra/modules/product_info_end/x_mits_disable_checkout.php',
            'includes/extra/shopping_cart/cart_requirements/mits_disable_checkout.php',
            'lang/german/extra/mits_disable_checkout.php',
            'lang/german/modules/system/mits_disable_checkout.php',
            'lang/english/extra/mits_disable_checkout.php',
            'lang/english/modules/system/mits_disable_checkout.php',
        );
        $files = array();
        foreach ($paths as $relative) {
            $file = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
            if (!file_exists($file) && !is_link($file)) {
                continue;
            }
            if (is_link($file) || !is_file($file) || realpath($file) !== $file) {
                throw new RuntimeException('Invalid module removal path.');
            }
            $files[] = $file;
        }
        $moduleFile = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, rtrim(DIR_ADMIN, '/\\') . '/includes/modules/system/' . $this->code . '.php');
        if (is_link($moduleFile) || !is_file($moduleFile) || realpath($moduleFile) !== $moduleFile || $moduleFile !== __FILE__) {
            throw new RuntimeException('Invalid system module path.');
        }
        $files[] = $moduleFile;
        return $files;
    }

    /**
     * @return string
     */
    private function moduleActionToken(): string
    {
        $key = 'MITS_MODULE_ACTION_CSRF_' . strtoupper($this->code);
        if (!isset($_SESSION[$key]) || !is_string($_SESSION[$key])
            || preg_match('/\A[a-f0-9]{64}\z/', $_SESSION[$key]) !== 1) {
            $_SESSION[$key] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$key];
    }

    /**
     * @return string
     */
    private function moduleActionFields(): string
    {
        return '<input type="hidden" name="mits_module_action_csrf" value="' . $this->moduleActionToken() . '">';
    }

    /**
     * @return bool
     */
    private function checkModuleAction(): bool
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            return false;
        }
        $key = 'MITS_MODULE_ACTION_CSRF_' . strtoupper($this->code);
        $expectedModuleToken = $_SESSION[$key] ?? null;
        $token = $_POST['mits_module_action_csrf'] ?? null;
        if (!is_string($expectedModuleToken) || preg_match('/\A[a-f0-9]{64}\z/', $expectedModuleToken) !== 1
            || !is_string($token) || !hash_equals($expectedModuleToken, $token)) {
            return false;
        }
        if (defined('CSRF_TOKEN_SYSTEM') && CSRF_TOKEN_SYSTEM === 'true') {
            $name = $_SESSION['CSRFName'] ?? null;
            $expected = $_SESSION['CSRFToken'] ?? null;
            $posted = is_string($name) ? ($_POST[$name] ?? null) : null;
            if (!is_string($name) || $name === '' || !is_string($expected) || $expected === '' || !is_string($posted)
                || !hash_equals($expected, $posted)) {
                return false;
            }
            return !function_exists('admin_form_posted') || admin_form_posted();
        }
        return true;
    }

    /**
     * @param string $value
     * @return string
     */
    private function moduleActionEscape(string $value): string
    {
        return encode_htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE);
    }
}
