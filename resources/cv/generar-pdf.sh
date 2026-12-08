#!/usr/bin/env bash
# Regenera los PDF del CV desde su fuente HTML con Edge headless (Windows, Git Bash):
#   cv.html    -> cv.pdf     (español, /cv)
#   cv-en.html -> cv-en.pdf  (inglés,  /cv/en)
# Uso: bash resources/cv/generar-pdf.sh
set -euo pipefail

cd "$(dirname "$0")"
EDGE="${EDGE:-/c/Program Files (x86)/Microsoft/Edge/Application/msedge.exe}"

for nombre in cv cv-en; do
    "$EDGE" --headless=new --disable-gpu --no-pdf-header-footer --print-to-pdf-no-header \
        --print-to-pdf="$(cygpath -w "$PWD/$nombre.pdf")" \
        "file:///$(cygpath -m "$PWD/$nombre.html")" 2>/dev/null

    python -I -c "from pypdf import PdfReader; import sys; print(sys.argv[1], len(PdfReader(sys.argv[1]).pages), 'paginas')" "$nombre.pdf" 2>/dev/null \
        || ls -la "$nombre.pdf"
done
