<?php
/**
 * Thème My Coach'in — fonctions.
 *
 * @package mycoachin
 */

defined( 'ABSPATH' ) || exit;

define( 'MYCOACHIN_VERSION', wp_get_theme()->get( 'Version' ) );

add_action( 'after_setup_theme', function () {
	add_editor_style( 'style.css' );
	remove_theme_support( 'core-block-patterns' );
} );

/* Feuille de style du thème (front). Les polices sont déclarées dans theme.json. */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'mycoachin', get_stylesheet_uri(), array(), MYCOACHIN_VERSION );
} );

/* Catégorie de patterns du studio. */
add_action( 'init', function () {
	register_block_pattern_category( 'mycoachin', array( 'label' => __( 'My Coach\'in', 'mycoachin' ) ) );

	/* Styles reprenant le cadre du logo. */
	register_block_style( 'core/group', array( 'name' => 'cadre-or', 'label' => __( 'Cadre doré', 'mycoachin' ) ) );
	register_block_style( 'core/image', array( 'name' => 'coins-or', 'label' => __( 'Coins dorés', 'mycoachin' ) ) );
	register_block_style( 'core/cover', array( 'name' => 'coins-or', 'label' => __( 'Coins dorés', 'mycoachin' ) ) );
} );

/* Les articles s'appellent « Nouveautés » dans l'admin. */
add_action( 'init', function () {
	$labels = get_post_type_object( 'post' )->labels;
	$labels->name          = __( 'Nouveautés', 'mycoachin' );
	$labels->singular_name = __( 'Nouveauté', 'mycoachin' );
	$labels->menu_name     = __( 'Nouveautés', 'mycoachin' );
	$labels->add_new_item  = __( 'Ajouter une nouveauté', 'mycoachin' );
	$labels->all_items     = __( 'Toutes les nouveautés', 'mycoachin' );
} );

/* Pas de commentaires sur un site vitrine. */
add_action( 'init', function () {
	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'page', 'comments' );
}, 100 );
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/* Allègement : pas d'emojis WordPress. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
