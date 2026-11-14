<?php
header('Content-Type: text/plain');
$t0 = microtime(true);
function t($msg) {
    global $t0;
    echo sprintf("[%.4fs] %s\n", microtime(true) - $t0, $msg);
    flush();
}

t("1. Booting CodeIgniter for profiling...");

// Define CI environment
define('ENVIRONMENT', 'production');
$system_path = 'system';
$application_folder = 'application';
define('BASEPATH', str_replace('\\', '/', realpath($system_path)) . '/');
define('APPPATH', realpath($application_folder) . DIRECTORY_SEPARATOR);
define('VIEWPATH', APPPATH . 'views' . DIRECTORY_SEPARATOR);

require_once(BASEPATH . 'core/Common.php');

// Global config
$CFG =& load_class('Config', 'core');
$UNI =& load_class('Utf8', 'core');
$URI =& load_class('URI', 'core');
$RTR =& load_class('Router', 'core', isset($routing) ? $routing : NULL);
$OUT =& load_class('Output', 'core');
$SEC =& load_class('Security', 'core');
$IN  =& load_class('Input', 'core');
$LANG =& load_class('Lang', 'core');

require_once(BASEPATH . 'core/Controller.php');
function &get_instance() {
    return CI_Controller::get_instance();
}

t("2. Core classes loaded. Instantiating MY_Controller / Home...");

require_once(APPPATH . 'core/MY_Controller.php');
require_once(APPPATH . 'controllers/Home.php');

$m0 = microtime(true);
$home = new Home();
t("3. Home controller __construct() completed in " . round(microtime(true) - $m0, 4) . "s");

$m1 = microtime(true);
// Call queries of index()
$data = array();
$data['userdata'] = $home->db->order_by('id', 'desc')->get_where('review', array('status' => 'true'), 10)->result();
t("4. review query: " . round(microtime(true) - $m1, 4) . "s");

$m2 = microtime(true);
$data['sliderdata'] = $home->db->order_by('id', 'desc')->get_where('slider', array('status' => 'true'))->result();
t("5. slider query: " . round(microtime(true) - $m2, 4) . "s");

$m3 = microtime(true);
$data['blogs'] = $home->db->where('status', 'true')->get('blog')->result();
t("6. blog query: " . round(microtime(true) - $m3, 4) . "s");

$m4 = microtime(true);
$home->load->view('Home/Index', $data, TRUE);
t("7. View Home/Index rendered in " . round(microtime(true) - $m4, 4) . "s");

t("FINAL: Full page simulation completed in " . round(microtime(true) - $t0, 4) . "s");
