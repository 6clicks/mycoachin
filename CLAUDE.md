# My Coach'in — refresh du site 2027

Site vitrine de **My Coach'in**, studio de coaching sportif à Rennaz (Chablais, Suisse).
Client : **Luca Morelli** (fondateur, seul coach). Développeur : **John — 6clicks**.
Refonte du site de 2019 (Elementor, une seule page à ancres) en **WordPress natif, thème bloc (FSE), sans constructeur de pages**.

Langue du site, du code commenté et des messages de commit : **français**.

## Objectifs

- Positionnement **premium** du studio.
- Prise de contact facile : WhatsApp, téléphone, formulaire court.
- Réservation directe via **SuperSaaS**.
- **Luca doit pouvoir modifier** textes, tarifs, photos et nouveautés sans casser la mise en page.
- Mobile d'abord, chargement rapide.

## Environnement

- Local : **Local by Flywheel** (WP-CLI via « Open site shell »).
- Production : **AlpHosting** (TiZoo Sàrl, Crissier), formule PERSO, cPanel, SSH inclus. Migration depuis Infomaniak.
- Versionnement : dépôt GitHub https://github.com/6clicks/mycoachin (branche `main`). **Racine du dépôt : `app/public/`** (dossier ouvert dans VS Code). Le `.gitignore` en liste blanche ne garde que `CLAUDE.md`, le thème et les plugins maison : ni cœur WP, ni `wp-config.php`, ni `uploads`, ni plugins tiers. Nouveau plugin maison → ajouter `!/wp-content/plugins/<nom>/` au `.gitignore`.
- Code à nous :
  - `wp-content/themes/mycoachin/` — thème bloc (theme.json, templates, parts, patterns)
  - `wp-content/plugins/image-a-gratter/` — effet « image à gratter » (voir plus bas)

## Arborescence (13 pages)

Menu : **Accueil · Le studio · Coaching ▸ · Tarifs · Planning · Contact**

- **Accueil** : hero « image à gratter » + accroche, activités / coaching, section Nutripure, avis clients, séance découverte.
- **Le studio** : Luca, approche, les 2 espaces. (Lila et Diego sont partis : pas de grille d'équipe, mais prévoir un pattern réutilisable si un coach arrive.)
- **Coaching** (page d'ensemble) avec sous-pages :
  - Personal Training (séance 60 min, forfaits PT, Duo Training)
  - Small Group (HBX Round, Boxing, Move)
  - Kids & Teens
  - Nutrition et récupération (espace **Nutripure**)
  - (plus tard) Physiothérapie : page en brouillon, publiée seulement quand le partenariat est confirmé
- **Tarifs** · **Planning** (widget SuperSaaS) · **Contact** (WhatsApp, téléphone, formulaire, adresse, carte, accès)
- Hors menu : **Nouveautés** (articles natifs renommés, pas de blog lourd), **Confidentialité**, **Mentions légales**

Pied de page : logos partenaires secondaires **Julbo, Ortovox, Jardins de la santé (JASA)** · `© {année} My Coach'in` dynamique · « Réalisation 6clicks ».
**Herbalife est retiré.** Le **yoga (aérien) est retiré** partout, y compris dans les `<title>`.

## Tarifs 2027 (à confirmer par Luca avant publication)

| Offre | Tarif |
| --- | --- |
| Flexibilité — 5 séances | 175 CHF |
| Liberté — illimité mensuel | 300 CHF / mois |
| Engagement — illimité 12 mois | 250 CHF / mois |
| Personal Training — 60 min | 120 CHF |
| Kids & Teens — séance | 25 CHF |

Manquent encore : prix des forfaits PT et du Duo Training, durée de validité de la carte 5 séances, conditions d'engagement.
→ Les tarifs vivent dans **un seul pattern synchronisé** (modifiable à un endroit, affiché sur Tarifs et en résumé sur les pages Coaching).

## Direction artistique — « Noir mat et champagne »

- On garde le logo et l'identité : **cadre carré fin + lettres condensées en traits fins**. Le cadre doré fin sert de motif graphique (encadrés de chiffres, coins de photos).
- Palette (tokens `theme.json`) :
  - noir `#0E0E0E`, anthracite `#1A1A1A` (sections sombres)
  - blanc cassé `#F5F3EF` (sections de lecture : tarifs, contact)
  - gris `#8A8A8A` (texte secondaire)
  - **or `#C4AE7D`** (couleur du logo) : accents seulement, 5 à 10 % de la surface
  - or foncé `#8A7444` pour du **texte or sur fond clair** (l'or clair sur blanc ne passe pas le contraste, ~2:1)
- Typo : titres en linéale condensée légère, capitales espacées (piste : Barlow Condensed ou Oswald Light) ; texte en Inter ou Manrope. **Polices auto-hébergées** dans le thème (pas de Google Fonts en CDN : performance + nLPD).
- Boutons : principal = fond or / texte noir ; secondaire = contour or. Bouton WhatsApp en noir et or (pas le vert WhatsApp).
- Animations sobres (fondus légers). Le premium, c'est le calme.
- Photos : grandes, sombres et chaudes ; shooting à venir par **Sophie**. En attendant, photos provisoires (Instagram du studio, basse définition). Ne pas publier de photos de clients sans leur accord ; mineurs : accord des représentants légaux.
- **La direction artistique de la carte « Gagné ! » n'est pas encore figée** : garder son style simple et surchargeable.

## Choix techniques

- **Thème bloc** : `theme.json` pour couleurs, typo, espacements ; templates et parts en HTML de blocs ; **patterns verrouillés** (`templateLock`, `lock`) pour que Luca édite le contenu sans casser la structure.
- **En-tête par-dessus le hero sur l'accueil** : variante `parts/header-overlay.html` utilisée seulement dans `templates/front-page.html`, en `position:absolute`, avec `pointer-events:none` sur le conteneur et `pointer-events:auto` sur liens et boutons (on peut gratter sous le menu). Penser au décalage de la barre d'admin. Les autres pages gardent l'en-tête classique.
- **Minimum de plugins.** Pas d'Elementor, pas de constructeur.
- WhatsApp (`https://wa.me/41…`) et téléphone (`tel:`) : simples liens, sans plugin.
- SuperSaaS : widget intégré dans la page Planning ; tester l'affichage mobile.
- Avis Google : sélection manuelle dans un pattern (pas d'API). Flux Instagram : simple lien (flux automatique = option non retenue).
- SEO local (Rennaz, Villeneuve, Montreux, Chablais) : titres et descriptions par page, données structurées `LocalBusiness` / `SportsActivityLocation`, plan du site, **redirections 301** depuis les anciennes URL (ancres de la page unique, `/contact/`, pages yoga). Pas de pages quasi identiques « une par ville ».
- Mesure : Search Console + Matomo ou Plausible (sans bandeau lourd). Le pixel Facebook n'est gardé que si Luca fait de la pub Meta.
- Conformité **nLPD** (Suisse) : politique de confidentialité, mentions légales, consentement si nécessaire (carte chargée après consentement ou image cliquable).
- Performance : images WebP aux bonnes tailles, `fetchpriority="high"` sur le hero, vidéos courtes compressées, pas de JS inutile.
- Accessibilité : contrastes AA, focus visibles, cibles de 44 px, `prefers-reduced-motion` respecté.

## Plugin maison : `image-a-gratter` (v1.1)

Style **« À gratter »** sur le bloc **Bannière** (`core/cover`), plus un raccourci « Image à gratter » dans l'inserteur (variation de bloc).

- La photo s'affiche en noir et blanc (CSS). Le visiteur la gratte : un canvas révèle, à travers un masque, un **duotone noir et or** (par défaut), la couleur d'origine, ou le mode automatique (duotone si la photo est déjà en noir et blanc).
- Bords de grattage irréguliers, copeaux qui tombent.
- Sans geste pendant **5 s**, le grattage s'efface en fondu (**3 s**).
- À **20 %** gratté : carte « Gagné ! — séance d'essai et bilan personnalisé offerts » + explosion de paillettes d'or ; la photo repasse en noir et blanc. **La carte reste jusqu'au rechargement.**
- Image, point focal, assombrissement et hauteur : réglés dans la Bannière. Comportement : **Réglages › Image à gratter** (option `srh_settings`).
- Fichiers : `image-a-gratter.php` (réglages, `register_block_style`, filtre `render_block_core/cover`, shortcode `[image_a_gratter id="" hauteur=""]`), `assets/scratch-hero.js` (vanilla, boucle `requestAnimationFrame` qui s'arrête au repos), `assets/scratch-hero.css`, `assets/editor.js` / `editor.css`.
- Préfixe PHP / options : `srh_`. Classes CSS : `.srh`, `.srh__fx`, `.srh__glit`, `.srh__prize*`, `.srh__hint`. Variable : `--srh-gold`.
- Le duotone nécessite une image servie par le même domaine (médiathèque), sinon repli sur la couleur.
- Mobile : seul le grattage horizontal fonctionne (le défilement vertical reste prioritaire). Accepté : c'est un gimmick.

## Conventions de code

- PHP : standards WordPress, tout échappé à la sortie (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`), tout assaini à l'entrée, préfixes uniques, `defined( 'ABSPATH' ) || exit;`.
- JS : vanilla, sans dépendance ni build tant que possible ; scripts chargés seulement là où ils servent (`defer`).
- CSS : tokens `theme.json` (`var(--wp--preset--…)`) plutôt que des valeurs en dur.
- Ne jamais commiter `wp-config.php`, des dumps SQL, `uploads/` ou des identifiants. (L'ancienne install `_Local/` de 2019 contient un `wp-config` en clair : à ne pas versionner.)

## Calendrier

- Phase 1 (cible ~mi-février 2027) : structure, accueil, tarifs, réservation SuperSaaS, contact, avec photos provisoires.
- Phase 2 (jusqu'à mi-mars) : photos du shooting, clips courts, page physio, options.

## En attente côté client (Luca)

- Validation des textes ; prix des forfaits PT et du Duo ; conditions des offres.
- Accès SuperSaaS, numéro WhatsApp, 4 à 6 avis Google choisis.
- Logo et visuels Nutripure ; kit HBX (demandé à Planet Fitness, droits à vérifier).
- Accès au domaine et à Infomaniak ; décision e-mails (rester chez Infomaniak ou migrer) ; adresses lila@ et diego@ à rediriger ou supprimer.
- Pixel Facebook : pub Meta en cours ou non.
