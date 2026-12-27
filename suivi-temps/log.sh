#!/usr/bin/env bash
# Suivi du temps — appelé par les hooks Claude Code (.claude/settings.json, voir suivi-temps/LISEZMOI.md).
# Ajoute une ligne à activite.csv : epoch;date;heure;session;evenement;texte
# Ne bloque jamais et n'affiche rien (une sortie serait ajoutée au contexte de Claude).
evt="${1:-evenement}"
dir="${CLAUDE_PROJECT_DIR:-$(pwd)}/suivi-temps"
mkdir -p "$dir" 2>/dev/null
input="$(cat 2>/dev/null)"
sid="$(printf '%s' "$input" | sed -n 's/.*"session_id"[[:space:]]*:[[:space:]]*"\([^"]*\)".*/\1/p' | head -n 1 | cut -c1-40)"
txt=""
if [ "$evt" = "message" ]; then
  txt="$(printf '%s' "$input" | tr '\n\r' '  ' \
    | sed -n 's/.*"prompt"[[:space:]]*:[[:space:]]*"\(.*\)/\1/p' \
    | sed 's/\\n/ /g; s/\\"/ /g; s/\\\\/ /g; s/".*//' \
    | tr ';' ',' | cut -c1-120)"
fi
printf '%s;%s;%s;%s;%s;%s\n' "$(date +%s)" "$(date +%Y-%m-%d)" "$(date +%H:%M)" "${sid:-inconnue}" "$evt" "$txt" >> "$dir/activite.csv" 2>/dev/null
exit 0
