#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")/.." && pwd)"
BUILDER_DIR="${ROOT_DIR}/android-builder"
APP_DIR="${ROOT_DIR}/android-app"
OUT_DIR="${APP_DIR}/build-output"

mkdir -p "${OUT_DIR}"

echo "[1/3] Building Docker Android Builder image..."
docker build -t doku-android-builder "${BUILDER_DIR}"

echo "[2/3] Compiling Android APK (assembleDebug)..."
docker run --rm \
  -v "${APP_DIR}:/workspace" \
  -v doku-gradle-cache:/root/.gradle \
  doku-android-builder \
  gradle assembleDebug --no-daemon

echo "[3/3] Copying APK to ${OUT_DIR}/doku-native-debug.apk..."
cp "${APP_DIR}/app/build/outputs/apk/debug/app-debug.apk" "${OUT_DIR}/doku-native-debug.apk"
ls -lh "${OUT_DIR}/doku-native-debug.apk"
