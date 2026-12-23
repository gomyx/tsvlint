<?php
require __DIR__ . '/../src/Linter.php';
use TsvLint\Linter;
$l = new Linter(['id' => ['type' => 'int', 'required' => true], 'state' => ['enum' => ['open', 'closed']]]);
$e = $l->lintString("id\tstate\n1\topen\nx\tclosed\n3\tlost\n4\n");
$ok = count($e) === 3 && str_starts_with($e[0], 'line 3') && str_starts_with($e[2], 'line 5');
echo $ok ? "ok\n" : "FAIL\n" . implode("\n", $e) . "\n"; exit($ok ? 0 : 1);
