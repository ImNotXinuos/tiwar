#!/bin/sh
set -eu

# Run the game-bot scheduler in the background while Apache serves the game.
php /var/www/html/bots/daemon.php >/proc/1/fd/1 2>&1 &

exec apache2-foreground
