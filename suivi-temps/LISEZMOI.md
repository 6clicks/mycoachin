# Suivi du temps

Le temps passé avec Claude Code dans VS Code est enregistré automatiquement.

- `log.sh` : appelé par les hooks de Claude Code. À chaque message envoyé et à chaque fin de réponse, il ajoute une ligne à `activite.csv` (date, heure, session, début du message).
- `resume.sh` : regroupe `activite.csv` en blocs de travail dans `sessions.csv`. Une pause de plus de 15 minutes ouvre un nouveau bloc et n'est pas comptée.
- Commande `/temps` dans Claude Code : lance le résumé, propose le lot du devis et une description pour chaque bloc, puis affiche le total par lot.
- Les lignes de `sessions.csv` se reportent dans le tableur « My Coach'in — Suivi du temps » (claude.ai), onglet Journal.

Seul le temps passé avec Claude est capté. Le reste (graphisme, échanges avec Luca, tests à la main) s'ajoute à la main dans le tableur.

## Installation (une fois)

Depuis la racine du projet (`app/public/`) :

```bash
mkdir -p .claude/commands
cp suivi-temps/a-installer/settings.json .claude/settings.json
cp suivi-temps/a-installer/temps.md .claude/commands/temps.md
```

Puis redémarrer Claude Code dans VS Code. Les hooks s'appliquent dès la session suivante (Claude Code peut demander de les approuver la première fois : `/hooks` pour les voir).

Ne pas modifier ni supprimer `activite.csv` : c'est la source brute.
