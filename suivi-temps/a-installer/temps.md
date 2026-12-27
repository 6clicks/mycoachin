---
description: Récapitulatif du temps passé sur le projet, avec le lot du devis pour chaque bloc de travail
---

1. Lance `bash suivi-temps/resume.sh` et lis `suivi-temps/sessions.csv`.
2. Pour chaque ligne dont la colonne « Lot du devis » est vide, choisis le lot d'après la tâche et ce que tu sais du travail fait ce jour-là (historique git, fichiers modifiés). Lots possibles, écrits exactement ainsi :
   - 1. Cadrage et graphisme
   - 2. Thème WordPress
   - 3. Intégration des contenus
   - 4. Intégrations
   - 5. SEO local et mesure
   - 6. Conformité nLPD
   - 7. Hébergement et mise en ligne
   - Hors devis
   Si tu hésites, demande-moi plutôt que de deviner.
3. Remplace aussi la tâche par une description courte et claire de ce qui a été fait (une ligne, sans point-virgule).
4. Réécris `suivi-temps/sessions.csv` avec ces colonnes remplies, sans toucher aux dates, heures ni durées.
5. Affiche les nouveaux blocs dans un tableau, puis le total d'heures par lot.
6. Ne modifie et ne supprime jamais `suivi-temps/activite.csv`.

Rappel : seul le temps passé avec Claude est capté. Le reste (graphisme, échanges avec Luca, tests à la main) s'ajoute directement dans le tableur « My Coach'in — Suivi du temps ».
