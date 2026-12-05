<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') exit(1);
ob_start();
$mode = $argv[1] ?? 'normal';
$csrf = ($argv[2] ?? 'true') === 'true';
$charset = $argv[3] ?? 'UTF-8';
$language = $argv[4] ?? 'german';
if (!in_array($charset, ['UTF-8','ISO-8859-15','ISO-8859-1'], true)
    || !in_array($language,['german','english'],true)) throw new RuntimeException('Invalid fixture mode.');
$source = dirname(__DIR__).'/shoproot/';
$root = sys_get_temp_dir().'/mits_dc_'.bin2hex(random_bytes(12)).'/';
mkdir($root.'renamed-admin/includes/modules/system/',0700,true);
register_shutdown_function(static function () use ($root): void {
    foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $entry) {
        if ($entry->isDir() && !$entry->isLink()) @rmdir($entry->getPathname());
        else @unlink($entry->getPathname());
    }
    @rmdir($root);
});
define('_VALID_XTC',true);
define('RUN_MODE_ADMIN',true);
define('DIR_FS_CATALOG',$root);
define('DIR_ADMIN','renamed-admin/');
define('DIR_WS_IMAGES','images/');
define('FILENAME_MODULE_EXPORT','module_export.php');
define('TABLE_CONFIGURATION','configuration');
define('CSRF_TOKEN_SYSTEM',$csrf ? 'true':'false');
define('BUTTON_SAVE','Save');
define('BUTTON_CANCEL','Cancel');
define('MODULE_MITS_DISABLE_CHECKOUT_STATUS',$mode==='active'?'true':'false');
define('MODULE_MITS_DISABLE_CHECKOUT_VERSION','1.1.1');
define('MODULE_MITS_DISABLE_CHECKOUT_ENABLE','true');
if ($mode !== 'online' && $mode !== 'migration') define('MODULE_MITS_DISABLE_CHECKOUT_UPDATE_CHECK','false');
$_SESSION=['CSRFName'=>'core_token','CSRFToken'=>'fixture-core-token'];
$_SERVER['REQUEST_METHOD']='GET';
$_POST=[];
$prefix='MODULE_MITS_DISABLE_CHECKOUT';
$stored=[$prefix.'_STATUS'=>MODULE_MITS_DISABLE_CHECKOUT_STATUS,$prefix.'_ENABLE'=>'true',$prefix.'_VERSION'=>'1.1.1','MODULE_OTHER_STATUS'=>'true'];
if ($mode!=='migration') $stored[$prefix.'_UPDATE_CHECK']='false';
$writes=0;
function check(bool $valid,string $message): void
{
    if (!$valid) throw new RuntimeException($message);
    echo 'PASS: '.$message.PHP_EOL;
}
set_error_handler(static function (int $severity,string $message,string $file,int $line): bool {
    if (error_reporting() & $severity) throw new ErrorException($message,0,$severity,$file,$line);
    return false;
});
final class FixtureRows {
    public function __construct(public array $rows) {}
}
final class FixtureMessages {
    public array $messages=[];
    public function add_session($message,$level='error'): void { $this->messages[]=[$message,$level]; }
}
$messageStack=new FixtureMessages();
function xtc_db_input($s): string {return addslashes((string)$s);}
function xtc_db_num_rows($r): int|false {return $r instanceof FixtureRows ? count($r->rows):false;}
function xtc_db_fetch_array($r): array|false {return array_shift($r->rows)??false;}
function xtc_db_query(string $sql): FixtureRows|bool
{
    global $stored,$writes;
    if (preg_match("/^SELECT configuration_value FROM configuration WHERE configuration_key = '([A-Z_]+)'$/D",$sql,$m))
        return new FixtureRows(array_key_exists($m[1],$stored)?[['configuration_value'=>$stored[$m[1]]]]:[]);
    if (preg_match("/^INSERT INTO configuration .* VALUES \('([A-Z_]+)', '([^']*)',/D",$sql,$m)) {
        if (array_key_exists($m[1],$stored)) throw new RuntimeException('Duplicate config insert');
        $writes++;
        $stored[$m[1]]=$m[2];
        return true;
    }
    if (preg_match("/^UPDATE configuration SET configuration_value = '([^']*)' WHERE configuration_key = '([A-Z_]+)'$/D",$sql,$m)) {
        $writes++;
        $stored[$m[2]]=$m[1];
        return true;
    }
    if (preg_match('/^DELETE FROM configuration WHERE configuration_key IN \((.+)\)$/D',$sql,$m)) {
        $writes++;
        foreach (explode(', ',$m[1]) as $key) unset($stored[trim($key,"'")]);
        return true;
    }
    throw new RuntimeException('Unexpected fixture SQL: '.$sql);
}
function get_default_charset(): string {return $GLOBALS['charset'];}
function encode_htmlspecialchars($value,$flags=ENT_COMPAT): string {return htmlspecialchars($value,$flags,get_default_charset());}
function xtc_href_link($file,$params=''): string {return $file.'?'.$params;}
function xtc_draw_form($name,$file,$params='',$method='post',$extra=''): string {
    return '<form method="'.$method.'" action="'.htmlspecialchars(xtc_href_link($file,$params),ENT_QUOTES,'UTF-8').'" '.$extra.'>'
        .(CSRF_TOKEN_SYSTEM==='true'?'<input type="hidden" name="core_token" value="fixture-core-token">':'');
}
function xtc_button($label): string {return '<button>'.$label.'</button>';}
function xtc_button_link($label,$url): string {return '<a href="'.$url.'">'.$label.'</a>';}
function putFixture(string $relative,string $content): void {
    $file=DIR_FS_CATALOG.$relative;
    if (!is_dir(dirname($file))) mkdir(dirname($file),0700,true);
    file_put_contents($file,$content);
}
$client='includes/external/mits_module_update_client/MitsModuleUpdateClient.php';
putFixture($client,'<?php class MitsModuleUpdateClient { public static int $calls=0; public static function integrate($module): array { self::$calls++; return []; }}');
putFixture('renamed-admin/images/merz-it-service.png','shared logo');
$own='includes/external/mits_disable_checkout/checkout.css';
putFixture($own,'fixture css');
putFixture('includes/extra/functions/mits_disable_checkout.php','<?php');
$module='renamed-admin/includes/modules/system/mits_disable_checkout.php';
putFixture($module,file_get_contents($source.'admin/includes/modules/system/mits_disable_checkout.php'));
require $source.'lang/'.$language.'/modules/system/mits_disable_checkout.php';
require $root.$module;
$instance=new mits_disable_checkout();
check($writes===0,'Constructor does not persist configuration');
check(str_contains($instance->title,'v1.1.2') && str_contains($instance->title,'#ff6'),'Local update displayed');
check(str_contains($instance->description,'button but_green'),'Standard update button');
check(!str_contains($instance->description,'btnbox')&&!str_contains($instance->description,'btn_box'),'No width-limited module buttons');
check(str_contains($instance->description,'button but_red')===($mode!=='active'),'Red button only for disabled module');
check(str_contains($instance->properties['form_remove'],'mits_module_action_csrf'),'Native remove form includes own token');
if ($mode==='online' || $mode==='migration') {
    check(class_exists('MitsModuleUpdateClient',false)&&MitsModuleUpdateClient::$calls===1,'Existing default online behavior retained');
} else {
    check(!class_exists('MitsModuleUpdateClient',false),'Disabled check does not load client');
    check(str_contains($instance->description,'mits-update-notice--disabled'),'Disabled notice visible');
}
$token=$_SESSION['MITS_MODULE_ACTION_CSRF_MITS_DISABLE_CHECKOUT'];
check(is_string($token)&&preg_match('/\A[a-f0-9]{64}\z/D',$token)===1,'Module-specific random token');
check($instance->validate_configuration([$prefix.'_ENABLE'=>'false'])!=='','GET configuration validation denied');
$_SERVER['REQUEST_METHOD']='POST';
$_POST=['mits_module_action_csrf'=>$token];
if ($csrf) $_POST['core_token']='fixture-core-token';
check($instance->validate_configuration([$prefix.'_ENABLE'=>'false'])==='','Valid configuration accepted by supported core validation hook');
check($instance->validate_configuration(['MODULE_OTHER_STATUS'=>'false'])!=='','Foreign configuration key rejected by hook');
check($instance->validate_configuration([$prefix.'_ENABLE'=>['true']])!=='','Array config value rejected');
check($instance->validate_configuration([$prefix.'_ENABLE'=>'invalid'])!=='','Unknown config value rejected');

if ($mode==='live-active') {
    $stored[$prefix.'_STATUS']='true';
}
if ($mode==='denied-get'||$mode==='denied-token'||$mode==='denied-core'||$mode==='active'||$mode==='live-active') {
    $method=$argv[5]??'custom';
    if ($mode==='denied-get') $_SERVER['REQUEST_METHOD']='GET';
    if ($mode==='denied-token') $_POST['mits_module_action_csrf']=['invalid'];
    if ($mode==='denied-core') unset($_POST['core_token']);
    register_shutdown_function(static function () use ($mode,$method,$root,$module): void {
        check(http_response_code()===403,'Denied action returned 403: '.$mode.' / '.$method);
        check($GLOBALS['writes']===0,'Denied action made no database writes');
    });
    $instance->$method();
    throw new RuntimeException('Forbidden action returned instead of exiting');
}
if ($mode==='symlink') {
    unlink($root.$own);
    putFixture('external-target.css','keep');
    symlink($root.'external-target.css',$root.$own);
    $instance->custom();
    check($writes===0&&is_link($root.$own)&&file_get_contents($root.'external-target.css')==='keep','Symlink refuses removal before database changes');
    check(end($messageStack->messages)[1]==='error','Removal refusal reported');
    exit(0);
}
check($instance->update()!==false,'Valid local update');
check($stored[$prefix.'_ENABLE']==='true'&&$stored[$prefix.'_STATUS']==='false','Existing settings preserved');
check($stored[$prefix.'_VERSION']==='1.1.2','Version saved only by update');
check($stored[$prefix.'_UPDATE_CHECK']===($mode==='migration'?'true':'false'),'Update check default/migration preserved');
$before=$writes;
check($instance->update()!==false&&$writes===$before,'Repeated update is idempotent');
if ($mode==='remove') {
    $instance->remove();
    check(count($stored)===1&&$stored['MODULE_OTHER_STATUS']==='true','Normal removal deletes only own configuration');
    check(is_file($root.$module),'Normal removal keeps module files');
} else {
    $instance->custom();
    check(count($stored)===1&&$stored['MODULE_OTHER_STATUS']==='true','Full removal deletes only own configuration');
    check(!file_exists($root.$module)&&!file_exists($root.$own),'Own module files removed');
    check(is_file($root.$client)&&is_file($root.'renamed-admin/images/merz-it-service.png'),'Shared client and logo retained');
    check(end($messageStack->messages)[1]==='success','Full removal reported');
}
