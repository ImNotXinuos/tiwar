#!/bin/bash
set -u

php /var/www/html/bots/daemon.php &
BOT_PID=$!
echo "GAME_BOT_DAEMON: supervisor started pid=$BOT_PID"

apache2-foreground &
APACHE_PID=$!

trap 'kill "$BOT_PID" "$APACHE_PID" 2>/dev/null || true' TERM INT

set +e
wait -n "$BOT_PID" "$APACHE_PID"
STATUS=$?

kill "$BOT_PID" "$APACHE_PID" 2>/dev/null || true
wait "$BOT_PID" 2>/dev/null || true
wait "$APACHE_PID" 2>/dev/null || true

exit "$STATUS"
