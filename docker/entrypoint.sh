#!/bin/bash

set -e

# Run npm install and build
echo "Installing npm dependencies..."
npm install

echo "Building assets with Vite..."
npm run build

# Start the original entrypoint
exec "$@"
