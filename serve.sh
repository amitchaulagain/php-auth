#!/bin/bash
php artisan serve --host=0.0.0.0 --port=8000 &
echo "   INFO  Server running on [http://170.64.143.1:8000]."
echo ""
echo "  Press Ctrl+C to stop the server"
wait