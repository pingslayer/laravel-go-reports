#!/bin/bash
set -e

echo "=========================================="
echo "🧪 Go Engine Testing Pipeline"
echo "=========================================="

echo "=========================================="
echo "🧪 Go Engine Master Test Suite"
echo "=========================================="

# Setting the environment variables based on your previous local schema run
export TEST_REAL_DB=1
export TEST_DB_HOST=""
export TEST_DB_USER=""
export TEST_DB_PASS=""
export TEST_DB_NAME=""

# Executing ALL tests (Unit + Integration) located inside tests/
go test -v ./tests/...

echo -e "\n🎉 All tests passed successfully!"


echo -e "\n🎉 All tests passed successfully!"
