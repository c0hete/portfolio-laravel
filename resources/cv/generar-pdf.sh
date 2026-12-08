#!/usr/bin/env bash
# Regenera resources/cv/cv.pdf desde cv.html con Edge headless (Windows, Git Bash).
# Uso: bash resources/cv/generar-pdf.sh
set -euo pipefail

cd "$(dirname "$0")"
EDGE="${EDGE:-/c/Program Files (x86)/Microsoft/Edge/Application/msedge.exe}"

"$EDGE" --headless=new --disable-gpu --no-pdf-header-footer --print-to-pdf-no-header \
    --print-to-pdf="$(cygpath -w "$PWD/cv.pdf")" \
    "file:///$(cygpath -m "$PWD/cv.html")" 2>/dev/null

python -I -c "from pypdf import PdfReader; import sys; print('cv.pdf:', len(PdfReader(sys.argv[1]).pages), 'paginas')" cv.pdf 2>/dev/null \
    || ls -la cv.pdf
