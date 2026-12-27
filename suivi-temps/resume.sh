#!/usr/bin/env bash
# Suivi du temps — regroupe activite.csv en blocs de travail dans sessions.csv.
# Un bloc = une session Claude Code, coupée dès qu'une pause dépasse PAUSE minutes (défaut 15).
# La durée ne compte que le temps actif (les pauses de plus de PAUSE minutes sont exclues).
# Les lots et descriptions déjà renseignés dans sessions.csv sont conservés d'une exécution à l'autre.
# Usage : bash suivi-temps/resume.sh [PAUSE]
here="$(cd "$(dirname "$0")" && pwd)"
dir="${CLAUDE_PROJECT_DIR:+$CLAUDE_PROJECT_DIR/suivi-temps}"; dir="${dir:-$here}"
pause="${1:-15}"
src="$dir/activite.csv"; out="$dir/sessions.csv"
[ -s "$src" ] || { echo "Aucune activité enregistrée pour l'instant."; exit 0; }
[ -f "$out" ] || printf 'Date;Début;Fin;Durée (h);Lot du devis;Tâche\n' > "$out"

sort -t';' -k4,4 -k1,1n "$src" | awk -F';' -v gap=$((pause * 60)) '
  NR == FNR { if (FNR > 1) { lot[$1 ";" $2] = $5; tache[$1 ";" $2] = $6 }; next }
  function flush() {
    if (sid != "" && act >= 60) {
      k = d0 ";" t0
      printf "%s;%s;%s;%.2f;%s;%s\n", d0, t0, t1, act / 3600, lot[k], (tache[k] != "" ? tache[k] : task)
    }
  }
  {
    if ($4 != sid || $1 - prev > gap) { flush(); sid = $4; d0 = $2; t0 = $3; act = 0; task = "" }
    else { act += $1 - prev }
    prev = $1; t1 = $3
    if (task == "" && $5 == "message" && $6 != "") task = $6
  }
  END { flush() }
' "$out" - | sort > "$out.tmp"

{ printf 'Date;Début;Fin;Durée (h);Lot du devis;Tâche\n'; cat "$out.tmp"; } > "$out"
rm -f "$out.tmp"
awk -F';' 'NR > 1 { n++; h += $4 } END { printf "%d bloc(s) de travail, %.2f h au total → %s\n", n, h, FILENAME }' "$out"
