#!/bin/bash

echo "=========================================="
echo "🛑 Terminating Go Report Engine"
echo "=========================================="

# Try to kill by process name (portable across linux/macos)
pkill -f report-service-linux 2>/dev/null
pkill -f report-service-macos 2>/dev/null

# Clean up any potential orphaned processes using the default port (8081)
# (Using fuser -k is more aggressive if pkill fails)
if command -v fuser &> /dev/null
then
    echo "Checking for processes on port 8081..."
    fuser -k 8081/tcp 2>/dev/null
fi

echo "✅ Engine stopped successfully."
echo "=========================================="
