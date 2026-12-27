<?php
/**
 * Plugin Name:       Image à gratter
 * Description:       Ajoute le style « À gratter » au bloc Bannière : la photo s'affiche en noir et blanc et le visiteur la gratte pour révéler la couleur ou un duotone or, avec copeaux, carte « Gagné ! » et paillettes. Réglages dans Réglages › Image à gratter.
 * Version:           1.1.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            6clicks
 * Author URI:        https://6clicks.ch
 * License:           GPL-2.0-or-later
 * Text Domain:       image-a-gratter
 */

defined( 'ABSPATH' ) || exit;

define( 'SRH_VERSION', '1.1.0' );
define( 'SRH_FILE', __FILE__ );
define( 'SRH_URL', plugin_dir_url( __FILE__ ) );

const SRH_STYLE = 'a-gratter';

/* -------------------------------------------------------------------------
 * Réglages (comportement uniquement : l'image se règle dans la Bannière)
 * ---------------------------------------------------------------------- */

function srh_defaults() {
	return array(
		'reveal'       => 'duo',
		'win'          => 20,
		'reset'        => 5,
		'fade'         => 3,
		'size'         => 120,
		'flakes'       => 7,
		'gold'         => '#c4ae7d',
		'prize'        => 1,
		'glitter'      => 1,
		'prize_title'  => 'Gagné !',
		'prize_text'   => 'Votre séance d\'essai et votre bilan personnalisé sont offerts.',
		'prize_button' => 'Réserver ma séance',
		'prize_url'    => '',
		'hint_desktop' => 'Grattez la photo avec la souris',
		'hint_mobile'  => 'Grattez la photo du doigt',
	);
}

function srh_get_settings() {
	$saved = get_option( 'srh_settings', array() );
	return wp_parse_args( is_array( $saved ) ? array_intersect_key( $saved, srh_defaults() ) : array(), srh_defaults() );
}

function srh_clamp( $value, $min, $max, $float = false ) {
	$value = $float ? (float) $value : (int) $value;
	return max( $min, min( $max, $value ) );
}

function srh_sanitize( $input ) {
	$d   = srh_defaults();
	$in  = is_array( $input ) ? $input : array();
	$out = array();

	$out['reveal']       = in_array( $in['reveal'] ?? '', array( 'auto', 'duo', 'color' ), true ) ? $in['reveal'] : $d['reveal'];
	$out['win']          = srh_clamp( $in['win'] ?? $d['win'], 5, 95 );
	$out['reset']        = srh_clamp( $in['reset'] ?? $d['reset'], 2, 60 );
	$out['fade']         = srh_clamp( $in['fade'] ?? $d['fade'], 0.4, 8, true );
	$out['size']         = srh_clamp( $in['size'] ?? $d['size'], 40, 240 );
	$out['flakes']       = srh_clamp( $in['flakes'] ?? $d['flakes'], 0, 10 );
	$gold                = sanitize_hex_color( $in['gold'] ?? '' );
	$out['gold']         = $gold ? $gold : $d['gold'];
	$out['prize']        = empty( $in['prize'] ) ? 0 : 1;
	$out['glitter']      = empty( $in['glitter'] ) ? 0 : 1;
	$out['prize_title']  = sanitize_text_field( $in['prize_title'] ?? '' );
	$out['prize_text']   = sanitize_textarea_field( $in['prize_text'] ?? '' );
	$out['prize_button'] = sanitize_text_field( $in['prize_button'] ?? '' );
	$out['prize_url']    = esc_url_raw( $in['prize_url'] ?? '' );
	$out['hint_desktop'] = sanitize_text_field( $in['hint_desktop'] ?? '' );
	$out['hint_mobile']  = sanitize_text_field( $in['hint_mobile'] ?? '' );

	return $out;
}

add_action( 'admin_init', function () {
	register_setting(
		'srh',
		'srh_settings',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'srh_sanitize',
			'default'           => srh_defaults(),
		)
	);
} );

add_action( 'admin_menu', function () {
	add_options_page(
		__( 'Image à gratter', 'image-a-gratter' ),
		__( 'Image à gratter', 'image-a-gratter' ),
		'manage_options',
		'image-a-gratter',
		'srh_settings_page'
	);
} );

add_filter( 'plugin_action_links_' . plugin_basename( SRH_FILE ), function ( $links ) {
	array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=image-a-gratter' ) ) . '">' . esc_html__( 'Réglages', 'image-a-gratter' ) . '</a>' );
	return $links;
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'settings_page_image-a-gratter' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_style( 'srh-admin', SRH_URL . 'assets/admin.css', array(), SRH_VERSION );
	wp_enqueue_script( 'srh-admin', SRH_URL . 'assets/admin.js', array( 'jquery', 'wp-color-picker' ), SRH_VERSION, true );
} );

function srh_field_range( $key, $label, $min, $max, $step, $unit, $help, $s ) {
	$id = 'srh-' . $key;
	?>
	<tr>
		<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<input type="range" id="<?php echo esc_attr( $id ); ?>" name="srh_settings[<?php echo esc_attr( $key ); ?>]" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" step="<?php echo esc_attr( $step ); ?>" value="<?php echo esc_attr( $s[ $key ] ); ?>" class="srh-range" data-unit="<?php echo esc_attr( $unit ); ?>">
			<output for="<?php echo esc_attr( $id ); ?>" class="srh-out"><?php echo esc_html( $s[ $key ] . $unit ); ?></output>
			<?php if ( $help ) : ?><p class="description"><?php echo esc_html( $help ); ?></p><?php endif; ?>
		</td>
	</tr>
	<?php
}

function srh_field_text( $key, $label, $s, $type = 'text', $help = '' ) {
	$id = 'srh-' . $key;
	?>
	<tr>
		<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<?php if ( 'textarea' === $type ) : ?>
				<textarea id="<?php echo esc_attr( $id ); ?>" name="srh_settings[<?php echo esc_attr( $key ); ?>]" rows="2" class="large-text"><?php echo esc_textarea( $s[ $key ] ); ?></textarea>
			<?php else : ?>
				<input type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $id ); ?>" name="srh_settings[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $s[ $key ] ); ?>" class="regular-text">
			<?php endif; ?>
			<?php if ( $help ) : ?><p class="description"><?php echo esc_html( $help ); ?></p><?php endif; ?>
		</td>
	</tr>
	<?php
}

function srh_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$s = srh_get_settings();
	?>
	<div class="wrap srh-admin">
		<h1><?php esc_html_e( 'Image à gratter', 'image-a-gratter' ); ?></h1>
		<div class="srh-howto">
			<p><strong><?php esc_html_e( 'Utilisation', 'image-a-gratter' ); ?></strong></p>
			<ol>
				<li><?php esc_html_e( 'Dans l\'éditeur, insérez le bloc « Image à gratter » (une Bannière déjà réglée), ou choisissez le style « À gratter » sur n\'importe quel bloc Bannière.', 'image-a-gratter' ); ?></li>
				<li><?php esc_html_e( 'Choisissez la photo, le point focal, l\'assombrissement et la hauteur dans la Bannière, comme d\'habitude.', 'image-a-gratter' ); ?></li>
				<li><?php esc_html_e( 'Réglez ici le comportement du grattage, valable pour tout le site.', 'image-a-gratter' ); ?></li>
			</ol>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'srh' ); ?>

			<h2><?php esc_html_e( 'Révélation', 'image-a-gratter' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="srh-reveal"><?php esc_html_e( 'Ce que le grattage révèle', 'image-a-gratter' ); ?></label></th>
					<td>
						<select id="srh-reveal" name="srh_settings[reveal]">
							<option value="duo" <?php selected( $s['reveal'], 'duo' ); ?>><?php esc_html_e( 'Duotone noir et or', 'image-a-gratter' ); ?></option>
							<option value="auto" <?php selected( $s['reveal'], 'auto' ); ?>><?php esc_html_e( 'Automatique : couleur, ou duotone si la photo est en noir et blanc', 'image-a-gratter' ); ?></option>
							<option value="color" <?php selected( $s['reveal'], 'color' ); ?>><?php esc_html_e( 'Couleur d\'origine', 'image-a-gratter' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="srh-gold"><?php esc_html_e( 'Couleur or', 'image-a-gratter' ); ?></label></th>
					<td><input type="text" id="srh-gold" name="srh_settings[gold]" value="<?php echo esc_attr( $s['gold'] ); ?>" class="srh-color" data-default-color="#c4ae7d">
					<p class="description"><?php esc_html_e( 'Utilisée pour le duotone, la carte, les copeaux et les paillettes.', 'image-a-gratter' ); ?></p></td>
				</tr>
			</table>

			<h2><?php esc_html_e( 'Grattage', 'image-a-gratter' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				srh_field_range( 'size', __( 'Largeur du grattage', 'image-a-gratter' ), 40, 240, 5, ' px', '', $s );
				srh_field_range( 'flakes', __( 'Copeaux', 'image-a-gratter' ), 0, 10, 1, ' / 10', __( '0 = aucun copeau.', 'image-a-gratter' ), $s );
				srh_field_range( 'reset', __( 'Le grattage s\'efface après', 'image-a-gratter' ), 2, 60, 1, ' s', __( 'Temps sans gratter avant le retour au noir et blanc.', 'image-a-gratter' ), $s );
				srh_field_range( 'fade', __( 'Durée du retour au noir et blanc', 'image-a-gratter' ), 0.4, 8, 0.1, ' s', '', $s );
				srh_field_text( 'hint_desktop', __( 'Indication (ordinateur)', 'image-a-gratter' ), $s, 'text', __( 'Laisser vide pour ne rien afficher.', 'image-a-gratter' ) );
				srh_field_text( 'hint_mobile', __( 'Indication (mobile)', 'image-a-gratter' ), $s );
				?>
			</table>

			<h2><?php esc_html_e( 'Carte « Gagné ! »', 'image-a-gratter' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Activer', 'image-a-gratter' ); ?></th>
					<td>
						<label><input type="checkbox" name="srh_settings[prize]" value="1" <?php checked( $s['prize'], 1 ); ?>> <?php esc_html_e( 'Afficher la carte quand assez de surface est grattée', 'image-a-gratter' ); ?></label><br>
						<label><input type="checkbox" name="srh_settings[glitter]" value="1" <?php checked( $s['glitter'], 1 ); ?>> <?php esc_html_e( 'Explosion de paillettes d\'or à l\'apparition', 'image-a-gratter' ); ?></label>
						<p class="description"><?php esc_html_e( 'La carte reste affichée jusqu\'au rechargement de la page. La photo repasse en noir et blanc quand elle apparaît.', 'image-a-gratter' ); ?></p>
					</td>
				</tr>
				<?php
				srh_field_range( 'win', __( 'Surface à gratter', 'image-a-gratter' ), 5, 95, 1, ' %', '', $s );
				srh_field_text( 'prize_title', __( 'Titre', 'image-a-gratter' ), $s );
				srh_field_text( 'prize_text', __( 'Texte', 'image-a-gratter' ), $s, 'textarea' );
				srh_field_text( 'prize_button', __( 'Texte du bouton', 'image-a-gratter' ), $s );
				srh_field_text( 'prize_url', __( 'Lien du bouton', 'image-a-gratter' ), $s, 'url', __( 'Par exemple la page Contact ou un lien WhatsApp (séance découverte sur rendez-vous).', 'image-a-gratter' ) );
				?>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * Éditeur : style « À gratter » sur la Bannière + raccourci dans l'inserteur
 * ---------------------------------------------------------------------- */

add_action( 'init', function () {
	register_block_style(
		'core/cover',
		array(
			'name'  => SRH_STYLE,
			'label' => __( 'À gratter', 'image-a-gratter' ),
		)
	);
} );

add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_script( 'srh-editor', SRH_URL . 'assets/editor.js', array( 'wp-blocks', 'wp-dom-ready' ), SRH_VERSION, true );
} );

/* Aperçu noir et blanc dans l'éditeur (iframe comprise). */
add_action( 'enqueue_block_assets', function () {
	if ( is_admin() ) {
		wp_enqueue_style( 'srh-editor', SRH_URL . 'assets/editor.css', array(), SRH_VERSION );
	}
} );

/* -------------------------------------------------------------------------
 * Front
 * ---------------------------------------------------------------------- */

add_action( 'wp_enqueue_scripts', function () {
	wp_register_style( 'srh', SRH_URL . 'assets/scratch-hero.css', array(), SRH_VERSION );
	wp_register_script( 'srh', SRH_URL . 'assets/scratch-hero.js', array(), SRH_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
} );

function srh_config() {
	$s = srh_get_settings();
	return array(
		'reveal'  => $s['reveal'],
		'win'     => (int) $s['win'],
		'reset'   => (int) $s['reset'],
		'fade'    => (float) $s['fade'],
		'size'    => (int) $s['size'],
		'flakes'  => (int) $s['flakes'],
		'gold'    => $s['gold'],
		'prize'   => (bool) $s['prize'],
		'glitter' => (bool) $s['glitter'],
	);
}

/* Canvas, carte et indication ajoutés dans la Bannière. */
function srh_extras() {
	$s = srh_get_settings();
	ob_start();
	if ( $s['prize'] ) :
		?>
		<div class="srh__prize" role="status" aria-live="polite">
			<?php if ( $s['prize_title'] ) : ?><p class="srh__prize-title"><?php echo esc_html( $s['prize_title'] ); ?></p><?php endif; ?>
			<?php if ( $s['prize_text'] ) : ?><p class="srh__prize-text"><?php echo esc_html( $s['prize_text'] ); ?></p><?php endif; ?>
			<?php if ( $s['prize_button'] && $s['prize_url'] ) : ?><a class="srh__prize-btn" href="<?php echo esc_url( $s['prize_url'] ); ?>"><?php echo esc_html( $s['prize_button'] ); ?></a><?php endif; ?>
		</div>
		<?php
	endif;
	if ( $s['hint_desktop'] ) :
		?>
		<p class="srh__hint" data-mobile="<?php echo esc_attr( $s['hint_mobile'] ); ?>"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 20c3 0 4-2 4-4l9-9 3 3-9 9c-2 0-4 1-4 4"/><path d="M14 6l4 4"/></svg><span><?php echo esc_html( $s['hint_desktop'] ); ?></span></p>
		<?php
	endif;
	return ob_get_clean();
}

function srh_has_style( $block ) {
	$class = $block['attrs']['className'] ?? '';
	return (bool) preg_match( '/(^|\s)is-style-' . SRH_STYLE . '(\s|$)/', $class );
}

add_filter( 'render_block_core/cover', function ( $html, $block ) {
	if ( ! srh_has_style( $block ) ) {
		return $html;
	}
	/* Pas d'image <img> (vidéo, fond fixe) : on laisse la Bannière telle quelle. */
	if ( false === strpos( $html, 'wp-block-cover__image-background' ) || ! empty( $block['attrs']['hasParallax'] ) ) {
		return $html;
	}

	wp_enqueue_style( 'srh' );
	wp_enqueue_script( 'srh' );

	$s = srh_get_settings();
	$p = new WP_HTML_Tag_Processor( $html );
	if ( $p->next_tag() ) {
		$p->add_class( 'srh' );
		$p->set_attribute( 'data-srh', wp_json_encode( srh_config() ) );
		$style = (string) $p->get_attribute( 'style' );
		$p->set_attribute( 'style', ltrim( rtrim( $style, '; ' ) . ';--srh-gold:' . $s['gold'], ';' ) );
	}
	$html = $p->get_updated_html();

	/* Canvas juste après l'image : au-dessus d'elle, sous l'assombrissement. */
	$html = preg_replace(
		'/(<img[^>]*wp-block-cover__image-background[^>]*>)/',
		'$1<canvas class="srh__fx" aria-hidden="true"></canvas>',
		$html,
		1
	);

	/* Paillettes, carte et indication avant la fermeture de la Bannière. */
	$extras = '<canvas class="srh__glit" aria-hidden="true"></canvas>' . srh_extras();
	$pos    = strrpos( $html, '</div>' );
	if ( false !== $pos ) {
		$html = substr_replace( $html, $extras . '</div>', $pos, 6 );
	}

	return $html;
}, 10, 2 );

/*
 * Shortcode de secours, hors éditeur de blocs :
 * [image_a_gratter id="123" hauteur="100"]Contenu par-dessus[/image_a_gratter]
 */
add_shortcode( 'image_a_gratter', function ( $atts, $content = '' ) {
	$a  = shortcode_atts( array( 'id' => 0, 'hauteur' => 100 ), $atts, 'image_a_gratter' );
	$id = absint( $a['id'] );
	if ( ! $id || ! wp_attachment_is_image( $id ) ) {
		return current_user_can( 'edit_posts' ) ? '<p>' . esc_html__( 'Image à gratter : indiquez l\'identifiant de la photo, par exemple [image_a_gratter id="123"].', 'image-a-gratter' ) . '</p>' : '';
	}
	$s   = srh_get_settings();
	$img = wp_get_attachment_image( $id, 'full', false, array( 'class' => 'wp-block-cover__image-background', 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ) );

	wp_enqueue_style( 'srh' );
	wp_enqueue_script( 'srh' );

	return sprintf(
		'<div class="srh srh--shortcode alignfull" style="%1$s" data-srh="%2$s"><span class="srh__shade" aria-hidden="true"></span>%3$s<canvas class="srh__fx" aria-hidden="true"></canvas><div class="wp-block-cover__inner-container">%4$s</div><canvas class="srh__glit" aria-hidden="true"></canvas>%5$s</div>',
		esc_attr( sprintf( 'min-height:%dvh;--srh-gold:%s', srh_clamp( $a['hauteur'], 20, 100 ), $s['gold'] ) ),
		esc_attr( wp_json_encode( srh_config() ) ),
		$img,
		do_shortcode( wpautop( (string) $content ) ),
		srh_extras()
	);
} );
