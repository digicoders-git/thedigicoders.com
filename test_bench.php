<?php
header('Content-Type: text/plain');
$start_time = microtime(true);
function mark($msg) {
    global $start_time;
    echo sprintf("[%.4fs] %s\n", microtime(true) - $start_time, $msg);
    flush();
}

mark("1. Test started");

// Step 1: Test MySQL connection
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

// Step 2: Test internal curl to homepage
mark("3. Testing internal curl to https://127.0.0.1/ with Host header");
$ch = curl_init("https://127.0.0.1/");
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Host: thedigicoders.com']);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 35);
$c_start = microtime(true);
$res = curl_exec($ch);
$c_time = microtime(true) - $c_start;
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err = curl_error($ch);
curl_close($ch);

mark("4. Internal curl completed in " . round($c_time, 4) . "s (HTTP Code: $http_code)");
if ($err) {
    mark("   Curl error: " . $err);
} else {
    mark("   Response size: " . strlen($res) . " bytes");
    // Look for execution time comment in response
    if (preg_match('/<!-- PAGE EXECUTION TIME: (.*?) -->/', $res, $match)) {
        mark("   Found server header: " . $match[0]);
    }
}

mark("FINAL: Benchmark finished");
