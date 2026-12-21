#!/bin/sh
# Show points where the vertical offset between reference and local changes (by more than 3px).
node tests/visual/textdiff.mjs "$1" "$2" --all | grep -E '^(ok|DIFF|MISSING)' | awk '{ d=0; if (match($0, /y:-?[0-9]+→-?[0-9]+/)) { s=substr($0,RSTART+2,RLENGTH-2); split(s,a,"→"); d=a[2]-a[1] } if (d-last>3 || last-d>3) print NR": d="d"  "substr($0,1,160); last=d }'
