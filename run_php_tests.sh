#!/bin/bash

echo "=========================================="
echo "🧪 Running Laravel Package PHP Tests"
echo "=========================================="

./vendor/bin/phpunit tests

if [ $? -eq 0 ]; then
    echo ""
    echo "✅ All PHP tests passed!"
    echo "=========================================="
else
    echo ""
    echo "❌ Some PHP tests failed."
    echo "=========================================="
    exit 1
fi
