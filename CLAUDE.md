# My Coach'in — refresh du site 2027

Site vitrine de **My Coach'in**, studio de coaching sportif à Rennaz (Chablais, Suisse).
Client : **Luca Morelli** (fondateur, seul coach). Développeur : **John — 6clicks**.
Refonte du site de 2019 (Elementor, une seule page à ancres) en **WordPress natif, thème bloc (FSE), sans constructeur de pages**.

Langue du site, du code commenté et des messages de commit : **français**.

## Objectifs

- Positionnement **premium** du studio.
- Prise de contact facile : WhatsApp, téléphone, formulaire court.
- Réservation directe via **SuperSaaS**.
- **Luca doit pouvoir modifier** textes, tarifs, photos et annonces sans casser la mise en page.
- Mobile d'abord, chargement rapide.

## Environnement

- Local : **Local by Flywheel** (WP-CLI via « Open site shell »).
- Production : **AlpHosting** (TiZoo Sàrl, Crissier), formule PERSO, cPanel, SSH inclus. Migration depuis Infomaniak.
- Versionnement : dépôt GitHub https://github.com/6clicks/mycoachin (branche `main`). **Racine du dépôt : `app/public/`** (dossier ouvert dans VS Code). Le `.gitignore` en liste blanche ne garde que `CLAUDE.md`, le thème et les plugins maison : ni cœur WP, ni `wp-config.php`, ni `uploads`, ni plugins tiers. Nouveau plugin maison → ajouter `!/wp-content/plugins/<nom>/` au `.gitignore`.
- Code à nous :
  - `wp-content/themes/mycoachin/` — thème bloc (theme.json, templates, parts, patterns)
  - `wp-content/plugins/image-a-gratter/` — effet « image à gratter » (voir plus bas)

## Arborescence (2 niveaux, décidé par John le 30.12.2026)

**Deux niveaux seulement** : pas de sous-pages pour Personal Training, Kids & Teens ni Nutrition. Leur détail est dans la page Coaching, une section chacun, avec une ancre.

Menu : **Accueil · Le studio · Coaching ▸ · Cours · Planning · Contact · Réserver** (desktop : 3 liens de chaque côté du logo ; « Cours » mène à la page des cours Small Group, décidé par John le 29.12.2026). Desktop le plus simple possible : « Cours » est un lien simple, sans menu déroulant. Mobile : menu plein écran en accordéon, Coaching et Cours se déplient (Coaching : ancres vers ses sections ; Cours : les 7 cours, chacun vers sa section de la page Cours).

**Pas de page Tarifs** (demande de Luca, 27.12.2026) : les prix sont dans les sections des prestations.

- **Accueil** : hero « image à gratter » + accroche, activités / coaching, section Nutripure, avis clients, séance découverte.
- **Le studio** : introduction, une section par étage (**rez : Small Groups ; étage : coaching personnalisé, espace nutrition Nutripure, vestiaires**), Luca, séance découverte. Ouvert en 2014, 300 m² sur deux niveaux. (**Lila et Diego n'apparaissent pas sur le site** ; on garde seulement leurs e-mails et leurs séances dans SuperSaaS. Pas de grille d'équipe, mais prévoir un pattern réutilisable si un coach arrive.)
- **Coaching** : une seule page, une section par prestation, avec ancre :
  - Personal Training (séance 60 min, forfaits PT, Duo Training)
  - Small Group (résumé, renvoie vers la page Cours)
  - Kids & Teens (**deux cours distincts** : Kids 8–14 ans, mercredi 13h30–14h15 ; Teens 14–18 ans, mercredi 17h30–18h15)
  - Nutrition et récupération (espace **Nutripure**)
  - (plus tard) Physiothérapie : section ajoutée seulement quand le partenariat est confirmé
- **Cours** (page Small Group) : 7 cours en 2027 : HBX Round, HBX Boxing, HBX Move, HBX Fusion, Circuit Training, Athletiks, Athletiks Force (Round et Fusion sont deux cours différents). **Aerial Circus et Vélo Club Vevey existent mais n'apparaissent que dans le planning** (pas de section pour le vélo pour l'instant, décidé par John le 31.12.2026).
- **Planning** (planning SuperSaaS `SMALL_GROUP_TRAINING` : **tous ses cours sont affichés**, y compris Aerial Circus, Vélo Club Vevey et ceux de Lila et Diego, qui terminent en juin 2027, mais **sans nom de coach** : retirer « (LUCA) », « (LILA) », « (DIEGO) » des intitulés — décidé par John le 31.12.2026 ; l'agenda PT reste interne) et **Contact** (WhatsApp, téléphone, formulaire, adresse, carte, accès) : **pas de maquette de page à part** (décidé par John le 30.12.2026). Un seul pattern par contenu, affiché en modale depuis le menu (volet sur mobile), et en page à l'URL directe (`/contact/`, `/planning/`) avec l'en-tête et le pied de page habituels : anciens liens et redirections 301, SEO local, lien partageable. Même principe pour l'itinéraire.
- Hors menu : **Confidentialité**, **Mentions légales**.
- **Pas de blog ni de page Nouveautés** (décidé par John le 30.12.2026) : les annonces passent par une **section Annonce sur l'accueil, juste avant Luca**, que Luca active ou désactive (plugin maison `annonce`, voir plus bas). Pas de modale à l'arrivée.

Pied de page : **Julbo, Ortovox, Jardins de la santé (JASA)** = produits en vente au studio, très secondaires (petite mention « En vente au studio », pas de mise en avant) · `© {année} My Coach'in` dynamique · « Réalisation 6clicks ».
**Herbalife est retiré.** Le **yoga (aérien) est retiré** partout, y compris dans les `<title>`.

## Tarifs 2027 (2e formulaire de Luca, 27.12.2026)

**Seuls les prix de ce tableau sont publiés**, chacun dans la section de sa prestation :

| Prestation | Prix mis en avant | Précision visible à côté | Pattern |
| --- | --- | --- | --- |
| Personal Training | Dès 120 CHF / séance | 60 min, individuel ; séance à l'unité : 130 CHF ; forfait de 10 : 1'200 CHF ; autres forfaits sur demande | `mycoachin/tarif-personal-training` |
| Small Group | 35 CHF / séance | carte de 5 : 175 CHF, valable 3 mois | `mycoachin/tarif-small-group` |
| Kids & Teens | 25 CHF / séance | carte de 10 : 250 CHF | `mycoachin/tarif-kids-teens` |

**Small Group et Kids & Teens : pas de séance à l'unité**, uniquement par carte. Le prix de la carte doit donc être bien visible à côté du prix par séance.

**Ne jamais publier** (ni page, ni conditions générales, ni données structurées) les prix de Liberté, Engagement, des forfaits PT de 5, 20 et 40 séances et du Duo Training : bouton « Demander nos formules » : ouvre la modale Contact avec un message prérempli selon la prestation.
→ Transformer chaque pattern en pattern synchronisé, pour que Luca modifie un prix à un seul endroit.
Conditions détaillées : `contenus/conditions-generales.md`.

## Slogan

« Entraînez-vous autrement. » — sous-titre : « Un coaching personnalisé. Des résultats durables. Une expérience humaine. »
« Repousser vos limites » est abandonné. Expérience de Luca : « plus de 20 ans ».

## Maquette Figma de l'accueil

Lien, sections (nœuds Figma) et **liste des corrections à faire** : `contenus/maquette-accueil.md`. À lire avant d'intégrer l'accueil. En cas d'écart, la maquette fait foi pour le design, ce fichier et `contenus/textes-site.md` pour les prix et les contenus.

## Direction artistique — « Noir mat et champagne »

- On garde le logo et l'identité : **cadre carré fin + lettres condensées en traits fins**. Le cadre doré fin sert de motif graphique (encadrés de chiffres, coins de photos).
- Palette (tokens `theme.json`) :
  - noir `#0E0E0E`, anthracite `#1A1A1A` (sections sombres)
  - blanc cassé `#F5F3EF` (sections de lecture : contact, textes légaux)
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
- WhatsApp (`https://wa.me/41794736286`) et téléphone (`tel:+41794736286`) : simples liens, sans plugin.
- SuperSaaS : compte `Mycoachin`, planning `SMALL_GROUP_TRAINING` (https://www.supersaas.fr/schedule/Mycoachin/SMALL_GROUP_TRAINING) ; widget intégré dans la page Planning ; tester l'affichage mobile.
- Séance découverte : sur rendez-vous, donc le bouton mène vers WhatsApp ou Contact, pas vers Planning.
- Carte (page Contact) : image du plan hébergée sur le site, lien Google Maps, bouton « Calculer mon itinéraire », infos parking.
- Avis Google : sélection manuelle dans un pattern (pas d'API), prénom + initiale, avec accord, et bouton « Voir tous nos avis Google ». Flux Instagram : simple lien (flux automatique = option non retenue).
- SEO local (Rennaz, Villeneuve, Montreux ; Riviera et Chablais, de Vevey à Saint-Maurice) : titres et descriptions par page, données structurées `LocalBusiness` / `SportsActivityLocation`, plan du site, **redirections 301** depuis les anciennes URL (ancres de la page unique, `/contact/`, pages yoga). Pas de pages quasi identiques « une par ville ».
- Mesure : Search Console + Matomo ou Plausible (sans bandeau lourd). Pixel Meta : prévu mais **désactivé** ; à activer avec les campagnes 2027, uniquement après consentement du visiteur.
- Conformité **nLPD** (Suisse) : politique de confidentialité, mentions légales, consentement si nécessaire (la carte est une image cliquable : pas de consentement).
- Performance : images WebP aux bonnes tailles, `fetchpriority="high"` sur le hero, vidéos courtes compressées, pas de JS inutile.
- Accessibilité : contrastes AA, focus visibles, cibles de 44 px, `prefers-reduced-motion` respecté.

## Plugin maison : `annonce` (à créer)

Section « Annonce » de l'accueil, placée juste avant la section Luca. Décidé par John le 30.12.2026.

- Contenu : petit titre (« Annonce » par défaut), titre, texte court (2–3 lignes), image facultative, bouton facultatif (libellé + lien).
- Case « Afficher l'annonce » + **date de fin facultative** : passé cette date, l'annonce disparaît seule. Désactivée ou expirée : rien n'est rendu (pas de section vide).
- Édition simple pour Luca, sans toucher au template : écran **Réglages › Annonce** (ou bloc dynamique `mycoachin/annonce` placé dans `templates/front-page.html`, qui lit ces réglages).
- Rendu côté serveur (bloc dynamique), pas de JS. Style via les tokens `theme.json`, variante sombre de la DA.
- Plus tard, si besoin : option « bandeau » (fine ligne au-dessus du menu) qui reprend le même contenu.
- Penser à ajouter `!/wp-content/plugins/annonce/` au `.gitignore`.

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

## Suivi du temps

- Le temps passé avec Claude Code est enregistré automatiquement par des hooks (`.claude/settings.json`) dans `suivi-temps/activite.csv`. Ne jamais modifier ni supprimer ce fichier.
- `/temps` (ou `bash suivi-temps/resume.sh`) regroupe l'activité en blocs de travail dans `suivi-temps/sessions.csv` (pause de plus de 15 min = nouveau bloc, non comptée), avec le lot du devis et une description par bloc.
- Lots du devis (42 h prévues, écrits exactement ainsi) : `1. Cadrage et graphisme` (10 h) · `2. Thème WordPress` (10 h) · `3. Intégration des contenus` (10 h) · `4. Intégrations` (4 h) · `5. SEO local et mesure` (2 h) · `6. Conformité nLPD` (3 h) · `7. Hébergement et mise en ligne` (3 h) · `Hors devis`. L'effet « image à gratter » et son plugin sont hors devis.
- Les blocs se reportent dans le tableur claude.ai « My Coach'in — Suivi du temps » (onglet Journal), qui fait le total par lot. Quand un lot approche de ses heures prévues, me le signaler.

## Calendrier

- Phase 1 (cible ~mi-février 2027) : structure, accueil, prestations avec prix, réservation SuperSaaS, contact, avec photos provisoires.
- Phase 2 (jusqu'à mi-mars) : photos du shooting, clips courts, page physio, options.

## En attente côté client (Luca)

À clarifier :
- Taille des Small Groups : le site annonce « 6 personnes au maximum », SuperSaaS ouvre 10 places dans la plupart des cours.
- Parrainage annoncé dans SuperSaaS (une séance ou un T-shirt offert) : toujours valable, et à mettre sur le site ?

À recevoir :
- Clé API SuperSaaS (réponse vide dans le formulaire ; formule payante). Jamais dans Git.
- Validation des textes HBX Boxing, Circuit Training, Athletiks et Athletiks Force (proposés d'après les descriptions SuperSaaS, dans `contenus/textes-site.md`).
- Visuels Nutripure (logos reçus le 27.12.2026, dans `assets/images/nutripure/`) ; kit HBX (indiqué « Envoyé », réception et droits à vérifier).
- Validation des 6 avis Google proposés par John, et accord des personnes.

Demandes de Luca pour la suite (2e formulaire, périmètre à définir) :
- Pages ponctuelles pour les campagnes publicitaires et les offres découverte.
- Rubrique évolutive pour les partenaires et collaborations professionnelles.
- Certification QualiCert, si elle est obtenue.
- Prestations santé : physiothérapie, réathlétisation, longévité.

Réglé :
- 31.12.2026 : les cours restent les mêmes en 2027, Vélo Club Vevey compris.
- 31.12.2026 : **pas de TVA** (non assujetti). Carte de 10 Kids & Teens : valable jusqu'à la fin de l'année scolaire, avec souplesse au cas par cas selon l'enfant (service premium).
- 31.12.2026 : abonnés Small Group, pénalité de 35 CHF dès le 2e manquement sur 30 jours glissants. **Uniquement dans les conditions générales**, pas ailleurs sur le site.
- 20.12.2026 : accès au domaine et à Infomaniak reçus ; logo d'origine reçu ; **les e-mails migrent avec le site chez AlpHosting**.
- 27.12.2026 : adresses lila@ et diego@ à **recréer chez AlpHosting** et garder actives. Dès le 01.06.2027 : accès coupés, redirection vers luca@mycoachin.ch et réponse automatique ; suppression vers le 01.12.2027.
- 27.12.2026 (2e formulaire) : slogan, « plus de 20 ans », liste des cours, prix, séances uniquement par carte, textes HBX Round / Fusion / Move, accès et parking, lien SuperSaaS, IDE CHE-255.932.316 (raison individuelle Luca Morelli).
- 27.12.2026 : WhatsApp = numéro de téléphone ; offre de bienvenue = séance découverte et bilan offerts.
