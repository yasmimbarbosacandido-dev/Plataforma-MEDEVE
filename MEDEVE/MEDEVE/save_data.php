<?php
$dir = 'data';
if (!is_dir($dir)) mkdir($dir, 0777, true);

file_put_contents($dir . '/contas.json', json_encode($GLOBALS['contas'] ?? []));
file_put_contents($dir . '/usuarios.json', json_encode($GLOBALS['usuarios'] ?? []));
?>


