<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // POST requests are always allowed
    return;
}

$logfile = 'tmp/access_log.txt';
$maxRequests = 5;
$window = 1.0; // Sekunden
$now = microtime(true);

if (!file_exists($logfile)) {
    touch($logfile);
}

$fp = fopen($logfile, 'c+');
if (flock($fp, LOCK_EX)) {
    $lines = [];
    while (($line = fgets($fp)) !== false) {
        $timestamp = (float)trim($line);
        if ($now - $timestamp <= $window) {
            $lines[] = $timestamp;
        }
    }

    // Datei auf gültige Einträge kürzen
    ftruncate($fp, 0);
    rewind($fp);
    foreach ($lines as $ts) {
        fwrite($fp, $ts . PHP_EOL);
    }

    if (count($lines) >= $maxRequests) {
        flock($fp, LOCK_UN);
        fclose($fp);
        header('HTTP/1.1 429 Too Many Requests');
        header('Retry-After: 2');
        echo "<html><head><meta http-equiv='refresh' content='2'></head>";
        echo "<body><p>Zu viele gleichzeitige Anfragen. Neuer Versuch in 2 Sekunden...</p></body></html>";
		//echo "<html><head></head>";
        //echo "<body><p>Zu viele gleichzeitige Anfragen.</p></body></html>";
        exit;
    }

    // Zugriff protokollieren
    fwrite($fp, $now . PHP_EOL);
    flock($fp, LOCK_UN);
    fclose($fp);
} else {
    header('HTTP/1.1 500 Internal Server Error');
    echo "Fehler beim Zugriff auf die Logdatei.";
    exit;
}
