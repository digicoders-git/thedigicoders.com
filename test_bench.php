<?php
header('Content-Type: text/plain');
$start_time = microtime(true);
function mark($msg) {
    global $start_time;
    echo sprintf("[%.4fs] %s\n", microtime(true) - $start_time, $msg);
}

mark("1. Test script started");

// Step 1: Test MySQL directly
$m0 = microtime(true);
$mysqli = @new mysqli("localhost", "programmerkashya_thedigiuser", "iB2TC#[LW&ad", "programmerkashya_thedigicoders");
mark("2. MySQL connect (localhost): " . round(microtime(true) - $m0, 4) . "s");
if ($mysqli->connect_error) {
    mark("   MySQL Error: " . $mysqli->connect_error);
} else {
    $res = $mysqli->query("SELECT COUNT(*) as c FROM seo_pages");
    $row = $res ? $res->fetch_assoc() : null;
    mark("   Query OK! seo_pages count: " . ($row ? $row['c'] : 'none'));
    $mysqli->close();
}

// Step 2: Boot CodeIgniter environment without full controller
mark("3. Loading CodeIgniter bootstrap...");
ob_start();
define('ENVIRONMENT', 'production');
$system_path = 'system';
$application_folder = 'application';
define('BASEPATH', str_replace('\\', '/', realpath($system_path)) . '/');
define('APPPATH', realpath($application_folder) . DIRECTORY_SEPARATOR);
define('VIEWPATH', APPPATH . 'views' . DIRECTORY_SEPARATOR);
require_once(BASEPATH . 'core/Common.php');

mark("4. Common functions loaded");

// Step 3: Check CodeIgniter DB connection through CI driver
require_once(BASEPATH . 'database/DB.php');
$db = DB('default', TRUE);
mark("5. CodeIgniter DB() initialized");
$query = $db->query("SELECT 1 as test");
mark("6. CodeIgniter DB query executed: " . ($query ? "SUCCESS" : "FAILED"));

// Step 4: Check Session initialization
require_once(BASEPATH . 'core/Controller.php');
$CI = new CI_Controller();
mark("7. CI_Controller instantiated");

echo "\n----------------------------------------\n";
mark("FINAL: Total test execution completed");
