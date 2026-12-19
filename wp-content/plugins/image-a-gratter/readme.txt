=== Image à gratter ===
Contributors: 6clicks
Requires at least: 6.4
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later

Style « À gratter » pour le bloc Bannière : la photo s'affiche en noir et blanc et le visiteur la gratte
pour révéler la couleur ou un duotone or.

== Utilisation ==

1. Dans l'éditeur, insérez « Image à gratter » (une Bannière déjà réglée : pleine largeur, 100 vh,
   titre, texte et bouton), ou choisissez le style « À gratter » sur n'importe quelle Bannière.
2. Photo, point focal, assombrissement, hauteur et contenu se règlent dans la Bannière, comme d'habitude.
3. Réglages › Image à gratter : révélation (duotone / automatique / couleur), couleur or, largeur du
   grattage, copeaux, délai et durée du retour au noir et blanc, carte « Gagné ! » et paillettes.

Shortcode de secours : [image_a_gratter id="123" hauteur="100"]Contenu[/image_a_gratter]

== Comportement ==

* La carte « Gagné ! » reste affichée jusqu'au rechargement de la page ; la photo repasse alors en noir et blanc.
* Le bouton de la carte n'apparaît que si un lien est renseigné.
* Les liens et boutons posés sur la Bannière restent cliquables ; on peut gratter par-dessus le texte.
* « Réduire les animations » activé : la photo s'affiche simplement en couleur, sans effet.
* Bannière avec vidéo ou fond fixe : le style est ignoré, la Bannière s'affiche normalement.
* Scripts chargés uniquement sur les pages qui utilisent le style.
* Plugin désactivé : la Bannière redevient une Bannière normale, rien n'est cassé dans le contenu.

== Personnaliser le style ==

Variable CSS --srh-gold sur .srh ; classes .srh__prize, .srh__prize-title, .srh__prize-text,
.srh__prize-btn, .srh__hint.

Le duotone a besoin que la photo soit servie depuis le même domaine que le site
(médiathèque WordPress). Depuis un CDN externe, le grattage révèle la couleur d'origine.

== Menu par-dessus l'image ==

À gérer dans le thème : une variante d'en-tête (ex. parts/header-overlay.html) utilisée dans
front-page.html, en position absolue au-dessus de la Bannière, avec pointer-events:none sur
le conteneur et pointer-events:auto sur les liens pour pouvoir gratter sous le menu.

== Changelog ==

= 1.1.0 =
* Le bloc maison devient un style du bloc Bannière (core/cover) + un raccourci dans l'inserteur.
* Image, point focal, assombrissement et hauteur se règlent dans la Bannière.
* Respect du point focal pendant le grattage.

= 1.0.0 =
* Première version.
