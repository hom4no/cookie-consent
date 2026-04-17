<?php
/**
 * Plugin Name: Cookie Consent
 * Description: Integrace CookieConsent v3 (Orest Bida)
 * Version: 1.0.0
 * Author: designee.cz
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function wp_cookie_consent_get_settings() {
	$page_id = (int) get_option( 'wp_cookie_consent_policy_page_id', 0 );

	return array(
		'policyUrl'    => $page_id ? get_permalink( $page_id ) : '',
		'contactEmail' => get_option( 'wp_cookie_consent_contact_email', 'info@example.com' ),
	);
}

function wp_cookie_consent_darken_color( $hex, $percent = 10 ) {
	$hex = ltrim( $hex, '#' );

	if ( strlen( $hex ) === 3 ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( strlen( $hex ) !== 6 || ! ctype_xdigit( $hex ) ) {
		return '#' . $hex;
	}

	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );

	$factor = max( 0, 1 - ( $percent / 100 ) );
	$r = max( 0, min( 255, (int) round( $r * $factor ) ) );
	$g = max( 0, min( 255, (int) round( $g * $factor ) ) );
	$b = max( 0, min( 255, (int) round( $b * $factor ) ) );

	return sprintf( '#%02x%02x%02x', $r, $g, $b );
}

function wp_cookie_consent_scripts() {
	$plugin_url = plugin_dir_url( __FILE__ );
	$plugin_ver = '1.0.0';

	wp_enqueue_style(
		'wp-cookie-consent-css',
		$plugin_url . 'assets/cookieconsent.css',
		array(),
		$plugin_ver
	);

	wp_enqueue_style(
		'wp-cookie-consent-custom-css',
		$plugin_url . 'assets/style.css',
		array( 'wp-cookie-consent-css' ),
		$plugin_ver
	);

	$primary_color = get_option( 'wp_cookie_consent_primary_color', '#1766B1' );
	$primary_hover = wp_cookie_consent_darken_color( $primary_color, 12 );

	$inline_css = sprintf(
		':root { --cc-btn-primary-bg: %s !important; --cc-btn-primary-hover-bg: %s !important; }',
		esc_html( $primary_color ),
		esc_html( $primary_hover )
	);

	wp_add_inline_style( 'wp-cookie-consent-custom-css', $inline_css );

	wp_register_script(
		'wp-cookie-consent-config',
		$plugin_url . 'assets/cookieconsent-config.js',
		array(),
		$plugin_ver,
		true
	);

	wp_localize_script(
		'wp-cookie-consent-config',
		'wpCookieConsentSettings',
		wp_cookie_consent_get_settings()
	);

	wp_enqueue_script( 'wp-cookie-consent-config' );
}
add_action( 'wp_enqueue_scripts', 'wp_cookie_consent_scripts' );

function wp_cookie_consent_set_module_type( $tag, $handle, $src ) {
	if ( 'wp-cookie-consent-config' === $handle ) {
		return '<script type="module" src="' . esc_url( $src ) . '"></script>';
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'wp_cookie_consent_set_module_type', 10, 3 );

function wp_cookie_consent_policy_shortcode() {
    ob_start();
    include plugin_dir_path( __FILE__ ) . 'includes/cookie-policy-content.php';
    return ob_get_clean();
}
add_shortcode( 'cookie_policy', 'wp_cookie_consent_policy_shortcode' );

function wp_cookie_consent_register_settings() {
	register_setting(
		'wp_cookie_consent_settings',
		'wp_cookie_consent_policy_page_id',
		array(
			'type'              => 'integer',
			'sanitize_callback' => 'absint',
			'default'           => 0,
		)
	);

	register_setting(
		'wp_cookie_consent_settings',
		'wp_cookie_consent_contact_email',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_email',
			'default'           => 'info@example.com',
		)
	);

	register_setting(
		'wp_cookie_consent_settings',
		'wp_cookie_consent_primary_color',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_hex_color',
			'default'           => '#1766B1',
		)
	);

	register_setting(
		'wp_cookie_consent_settings',
		'wp_cookie_consent_company_ico',
		array(
			'type'              => 'string',
			'sanitize_callback' => function ( $value ) {
				return preg_replace( '/\D/', '', (string) $value );
			},
			'default'           => '',
		)
	);

	register_setting(
		'wp_cookie_consent_settings',
		'wp_cookie_consent_company_dic',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);

	register_setting(
		'wp_cookie_consent_settings',
		'wp_cookie_consent_company_name',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);

	register_setting(
		'wp_cookie_consent_settings',
		'wp_cookie_consent_company_address',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);

	register_setting(
		'wp_cookie_consent_settings',
		'wp_cookie_consent_company_phone',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => '',
		)
	);

	add_settings_section(
		'wp_cookie_consent_main',
		__( 'Odkazy v nastavení cookies', 'wp-cookie-consent' ),
		function () {
			echo '<p>' . esc_html__( 'Tyto hodnoty se zobrazí v modálním okně s podrobným nastavením cookies.', 'wp-cookie-consent' ) . '</p>';
		},
		'wp_cookie_consent_settings'
	);

	add_settings_section(
		'wp_cookie_consent_appearance',
		__( 'Vzhled', 'wp-cookie-consent' ),
		function () {
			echo '<p>' . esc_html__( 'Nastavení vzhledu banneru.', 'wp-cookie-consent' ) . '</p>';
		},
		'wp_cookie_consent_settings'
	);

	add_settings_section(
		'wp_cookie_consent_company',
		__( 'Kontaktní údaje firmy', 'wp-cookie-consent' ),
		function () {
			echo '<p>' . esc_html__( 'Údaje zobrazené v sekci „Kontaktní údaje" na stránce se zásadami cookies (shortcode [cookie_policy]).', 'wp-cookie-consent' ) . '</p>';
		},
		'wp_cookie_consent_settings'
	);

	add_settings_field(
		'wp_cookie_consent_primary_color',
		__( 'Primární barva', 'wp-cookie-consent' ),
		function () {
			$value = get_option( 'wp_cookie_consent_primary_color', '#1766B1' );
			printf(
				'<input type="color" name="wp_cookie_consent_primary_color" value="%s" /><p class="description">%s</p>',
				esc_attr( $value ),
				esc_html__( 'Barva hlavního tlačítka „Přijmout vše".', 'wp-cookie-consent' )
			);
		},
		'wp_cookie_consent_settings',
		'wp_cookie_consent_appearance'
	);

	add_settings_field(
		'wp_cookie_consent_policy_page_id',
		__( 'Stránka se zásadami cookies', 'wp-cookie-consent' ),
		function () {
			wp_dropdown_pages(
				array(
					'name'              => 'wp_cookie_consent_policy_page_id',
					'selected'          => (int) get_option( 'wp_cookie_consent_policy_page_id', 0 ),
					'show_option_none'  => __( '— Vyberte stránku —', 'wp-cookie-consent' ),
					'option_none_value' => 0,
				)
			);
			echo '<p class="description">' . esc_html__( 'Stránka, na kterou odkazuje text „Zásady cookies" v nastavení.', 'wp-cookie-consent' ) . '</p>';
		},
		'wp_cookie_consent_settings',
		'wp_cookie_consent_main'
	);

	add_settings_field(
		'wp_cookie_consent_contact_email',
		__( 'Kontaktní e-mail', 'wp-cookie-consent' ),
		function () {
			$value = get_option( 'wp_cookie_consent_contact_email', 'info@example.com' );
			printf(
				'<input type="email" name="wp_cookie_consent_contact_email" value="%s" class="regular-text" /><p class="description">%s</p>',
				esc_attr( $value ),
				esc_html__( 'E-mail zobrazený v sekci „Více informací" a v kontaktech na stránce zásad.', 'wp-cookie-consent' )
			);
		},
		'wp_cookie_consent_settings',
		'wp_cookie_consent_main'
	);

	add_settings_field(
		'wp_cookie_consent_company_ico',
		__( 'IČO', 'wp-cookie-consent' ),
		function () {
			$value = get_option( 'wp_cookie_consent_company_ico', '' );
			printf(
				'<input type="text" id="wp-cookie-consent-ico" name="wp_cookie_consent_company_ico" value="%s" class="regular-text" style="max-width: 160px;" inputmode="numeric" pattern="\d*" />
				<button type="button" class="button" id="wp-cookie-consent-ares-lookup">%s</button>
				<span id="wp-cookie-consent-ares-status" style="margin-left: 10px;"></span>
				<p class="description">%s</p>',
				esc_attr( $value ),
				esc_html__( 'Načíst z ARES', 'wp-cookie-consent' ),
				esc_html__( 'Po vyplnění IČO klikni na „Načíst z ARES" — pole Název a Adresa se vyplní automaticky.', 'wp-cookie-consent' )
			);
		},
		'wp_cookie_consent_settings',
		'wp_cookie_consent_company'
	);

	add_settings_field(
		'wp_cookie_consent_company_dic',
		__( 'DIČ', 'wp-cookie-consent' ),
		function () {
			$value = get_option( 'wp_cookie_consent_company_dic', '' );
			printf(
				'<input type="text" id="wp-cookie-consent-company-dic" name="wp_cookie_consent_company_dic" value="%s" class="regular-text" style="max-width: 200px;" />
				<p class="description">%s</p>',
				esc_attr( $value ),
				esc_html__( 'Vyplní se automaticky z ARES, pokud je firma plátce DPH.', 'wp-cookie-consent' )
			);
		},
		'wp_cookie_consent_settings',
		'wp_cookie_consent_company'
	);

	add_settings_field(
		'wp_cookie_consent_company_name',
		__( 'Název společnosti', 'wp-cookie-consent' ),
		function () {
			$value = get_option( 'wp_cookie_consent_company_name', '' );
			printf(
				'<input type="text" id="wp-cookie-consent-company-name" name="wp_cookie_consent_company_name" value="%s" class="regular-text" />',
				esc_attr( $value )
			);
		},
		'wp_cookie_consent_settings',
		'wp_cookie_consent_company'
	);

	add_settings_field(
		'wp_cookie_consent_company_address',
		__( 'Adresa', 'wp-cookie-consent' ),
		function () {
			$value = get_option( 'wp_cookie_consent_company_address', '' );
			printf(
				'<input type="text" id="wp-cookie-consent-company-address" name="wp_cookie_consent_company_address" value="%s" class="regular-text" /><p class="description">%s</p>',
				esc_attr( $value ),
				esc_html__( 'Např. „Ulice 123, 110 00 Praha".', 'wp-cookie-consent' )
			);
		},
		'wp_cookie_consent_settings',
		'wp_cookie_consent_company'
	);

	add_settings_field(
		'wp_cookie_consent_company_phone',
		__( 'Telefon', 'wp-cookie-consent' ),
		function () {
			$value = get_option( 'wp_cookie_consent_company_phone', '' );
			printf(
				'<input type="text" name="wp_cookie_consent_company_phone" value="%s" class="regular-text" />',
				esc_attr( $value )
			);
		},
		'wp_cookie_consent_settings',
		'wp_cookie_consent_company'
	);
}
add_action( 'admin_init', 'wp_cookie_consent_register_settings' );

function wp_cookie_consent_admin_assets( $hook ) {
	if ( 'settings_page_wp_cookie_consent_settings' !== $hook ) {
		return;
	}

	wp_enqueue_script(
		'wp-cookie-consent-admin',
		plugin_dir_url( __FILE__ ) . 'assets/admin.js',
		array(),
		'1.0.0',
		true
	);

	wp_localize_script(
		'wp-cookie-consent-admin',
		'wpCookieConsentAdmin',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'wp_cookie_consent_ares' ),
			'i18n'    => array(
				'loading'    => __( 'Načítám…', 'wp-cookie-consent' ),
				'success'    => __( 'Načteno z ARES.', 'wp-cookie-consent' ),
				'emptyIco'   => __( 'Zadej IČO.', 'wp-cookie-consent' ),
				'notFound'   => __( 'Subjekt nenalezen.', 'wp-cookie-consent' ),
				'error'      => __( 'Chyba při volání ARES.', 'wp-cookie-consent' ),
			),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'wp_cookie_consent_admin_assets' );

function wp_cookie_consent_ares_lookup() {
	check_ajax_referer( 'wp_cookie_consent_ares', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Nedostatečná oprávnění.', 'wp-cookie-consent' ) ), 403 );
	}

	$ico = isset( $_POST['ico'] ) ? preg_replace( '/\D/', '', (string) wp_unslash( $_POST['ico'] ) ) : '';

	if ( strlen( $ico ) < 1 ) {
		wp_send_json_error( array( 'message' => __( 'Zadej IČO.', 'wp-cookie-consent' ) ), 400 );
	}

	$ico = str_pad( $ico, 8, '0', STR_PAD_LEFT );

	$response = wp_remote_get(
		'https://ares.gov.cz/ekonomicke-subjekty-v-be/rest/ekonomicke-subjekty/' . rawurlencode( $ico ),
		array( 'timeout' => 10 )
	);

	if ( is_wp_error( $response ) ) {
		wp_send_json_error( array( 'message' => $response->get_error_message() ), 502 );
	}

	$code = wp_remote_retrieve_response_code( $response );
	if ( 404 === $code ) {
		wp_send_json_error( array( 'message' => __( 'Subjekt nenalezen.', 'wp-cookie-consent' ) ), 404 );
	}

	if ( 200 !== $code ) {
		wp_send_json_error( array( 'message' => __( 'Chyba při volání ARES.', 'wp-cookie-consent' ) ), 502 );
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) ) {
		wp_send_json_error( array( 'message' => __( 'Neplatná odpověď ARES.', 'wp-cookie-consent' ) ), 502 );
	}

	wp_send_json_success(
		array(
			'name'    => isset( $body['obchodniJmeno'] ) ? (string) $body['obchodniJmeno'] : '',
			'address' => isset( $body['sidlo']['textovaAdresa'] ) ? (string) $body['sidlo']['textovaAdresa'] : '',
			'dic'     => isset( $body['dic'] ) ? (string) $body['dic'] : '',
		)
	);
}
add_action( 'wp_ajax_wp_cookie_consent_ares_lookup', 'wp_cookie_consent_ares_lookup' );

function wp_cookie_consent_register_menu() {
	add_options_page(
		__( 'Cookie Consent', 'wp-cookie-consent' ),
		__( 'Cookie Consent', 'wp-cookie-consent' ),
		'manage_options',
		'wp_cookie_consent_settings',
		'wp_cookie_consent_render_settings_page'
	);
}
add_action( 'admin_menu', 'wp_cookie_consent_register_menu' );

function wp_cookie_consent_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<div class="notice notice-info inline" style="margin: 20px 0; padding: 12px 16px;">
			<p style="margin: 0 0 6px;"><strong><?php esc_html_e( 'Shortcode pro stránku se zásadami cookies', 'wp-cookie-consent' ); ?></strong></p>
			<p style="margin: 0 0 10px;"><?php esc_html_e( 'Vložte tento shortcode na stránku, kde chcete zobrazit zásady cookies:', 'wp-cookie-consent' ); ?></p>
			<input
				type="text"
				readonly
				value="[cookie_policy]"
				onclick="this.select();"
				style="font-family: monospace; padding: 6px 10px; width: 220px;"
			/>
		</div>

		<form action="options.php" method="post">
			<?php
			settings_fields( 'wp_cookie_consent_settings' );
			do_settings_sections( 'wp_cookie_consent_settings' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
