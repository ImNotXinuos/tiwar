<?php
// Keep the game-bot scheduler alive beside Apache in the Render container.
$interval = 15;
error_log('GAME_BOT_DAEMON: started; interval='.$interval.'s');
while (true) {
    $command = 'timeout 60 '.escapeshellarg(PHP_BINARY).' '.escapeshellarg(__DIR__.'/worker.php').' 2>&1';
    $output = array();
    $status = 0;
    exec($command, $output, $status);
    error_log('GAME_BOT_DAEMON: worker exit='.$status.' '.implode(' ', $output));
    sleep($interval);
}
