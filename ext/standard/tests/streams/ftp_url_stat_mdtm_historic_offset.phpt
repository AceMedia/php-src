--TEST--
stat() on ftp:// does not depend on the offset of the local time zone
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip TZ names are not supported on Windows');
if (!is_file('/usr/share/zoneinfo/Europe/Moscow')) die('skip needs the system time zone database');
if (array_search('ftp',stream_get_wrappers()) === FALSE) die("skip ftp wrapper not available.");
if (!function_exists('pcntl_fork')) die("skip pcntl_fork() not available.");
?>
--ENV--
TZ=Europe/Moscow
--FILE--
<?php
require __DIR__ . "/../../../ftp/tests/server.inc";

// Moscow was four hours ahead of UTC in 2012 and is three hours ahead now.
echo gmdate('Y-m-d H:i:s', filemtime("ftp://localhost:$port/moscow")), "\n";
?>
--EXPECT--
2012-06-01 12:00:00
