<?php
// The web service runs this lightweight scheduler beside Apache.
// Render's free web service sleeps when idle; the scheduler resumes with the app.
$interval = 15;
while (true) {
    $command = escapeshellarg(PHP_BINARY).' '.escapeshellarg(__DIR__.'/worker.php').' 2>&1';
    $output = array();
    $status = 0;
    exec($command, $output, $status);
    if ($status !== 0) {
        error_log('GAME_BOT_DAEMON: worker exit '.$status.' '.implode(' ', $output));
    }
    sleep($interval);
}
