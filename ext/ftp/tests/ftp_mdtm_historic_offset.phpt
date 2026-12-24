--TEST--
ftp_mdtm() does not depend on the offset of the local time zone
--EXTENSIONS--
ftp
pcntl
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip TZ names are not supported on Windows');
if (!is_file('/usr/share/zoneinfo/Europe/Moscow')) die('skip needs the system time zone database');
?>
--ENV--
TZ=Europe/Moscow
--FILE--
<?php
require 'server.inc';

$ftp = ftp_connect('127.0.0.1', $port);
ftp_login($ftp, 'user', 'pass');

// Moscow was four hours ahead of UTC in 2012 and is three hours ahead now.
echo gmdate('Y-m-d H:i:s', ftp_mdtm($ftp, 'moscow')), "\n";
?>
--EXPECT--
2012-06-01 12:00:00
