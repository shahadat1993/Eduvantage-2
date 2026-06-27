#!/bin/bash
# Starts the Laravel dev server with upload limits large enough for video uploads.
# php artisan serve ignores public/.user.ini, so we pass php.ini overrides directly.

PORT="${1:-8001}"

echo "Starting Learnify on http://localhost:$PORT ..."
php -d upload_max_filesize=512M \
    -d post_max_size=520M \
    -d max_execution_time=300 \
    -d max_input_time=300 \
    -d memory_limit=512M \
    artisan serve --port="$PORT"
