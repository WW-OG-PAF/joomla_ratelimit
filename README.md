# joomla_ratelimit - Zugriffsbegrenzung zur Webseite

Das Skript ratelimit.php begrenzt die Zugriffe auf die Webseite auf 5 pro Sekunde.
Es wird ein gleitendes Zeitfenster verwendet. Die Zugriffe werden
in der Datei tmp/access_log.txt gespeichert.

Die Datei muss möglichst früh in index.php integriert werden.

require_once 'ratelimit.php';
