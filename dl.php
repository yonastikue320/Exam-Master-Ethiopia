<?php
$files = ['new' => 'exam-master-eth.apk', 'old' => 'exam-master-eth-older.apk'];
$counter = __DIR__ . '/data/count.txt';
$v = $_GET['v'] ?? '';
if (!is_string($v) || !isset($files[$v])) {
    header('Content-Type: text/plain');
    echo (int) @file_get_contents($counter);
    exit;
}
if ($f = @fopen($counter, 'c+')) {
    flock($f, LOCK_EX);
    $n = (int) stream_get_contents($f) + 1;
    ftruncate($f, 0);
    rewind($f);
    fwrite($f, (string) $n);
    fclose($f);
}
header('Location: ' . $files[$v]);
