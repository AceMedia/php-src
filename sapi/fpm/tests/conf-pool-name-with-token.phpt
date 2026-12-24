--TEST--
FPM: A pool name that contains $pool does not hang the configuration parser
--SKIPIF--
<?php include "skipif.inc"; ?>
--FILE--
<?php

require_once "tester.inc";

$cfg = <<<'EOT'
[global]
error_log = {{FILE:LOG}}
[a$pool]
listen = {{ADDR}}
pm = static
pm.max_children = 1
env[TWICE] = $pool-$pool
EOT;

$tester = new FPM\Tester($cfg);
$tester->testConfig(dumpConfig: true, printOutput: true);

?>
Done
--EXPECTF--
%A	env[TWICE] = a$pool-a$pool
%ADone
--CLEAN--
<?php
require_once "tester.inc";
FPM\Tester::clean();
?>
