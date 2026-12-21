#!/usr/bin/env bash
# Runs on the VPS as the `deploy` user after rsync. Its only sudo right is
# running artisan as the app user (see /etc/sudoers.d/deploy-surrohub).
set -euo pipefail

artisan() {
    sudo -n -u surrohub /usr/bin/php /var/www/surrohub/artisan "$@"
}

artisan package:discover --ansi
artisan migrate --force --ansi
artisan optimize --ansi
