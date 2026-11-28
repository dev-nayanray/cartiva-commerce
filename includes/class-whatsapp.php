<?php
/**
 * Order on WhatsApp: a button under landing page order forms and on product
 * pages, and an optional floating chat button. The message already names
 * the product, so shoppers only press Send. Clicks are counted per landing
 * page for the report.
 *
 * @package Cartiva_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * WhatsApp ordering.
 */
class Cartiva_Commerce_WhatsApp {

	/**
	 * Hook up.
	 */
	public static function init() {
		add_filter( 'render_block_cartiva-commerce/order-form', array( __CLASS__, 'after_form' ), 10, 2 );
		add_action( 'woocommerce_after_add_to_cart_form', array( __CLASS__, 'product_button' ) );
		add_action( 'wp_footer', array( __CLASS__, 'floating' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'assets' ), 30 );
		add_action( 'wc_ajax_cartiva_commerce_wa_click', array( __CLASS__, 'ajax_click' ) );
	}

	/**
	 * The shop's WhatsApp number in international digits, or ''.
	 *
	 * @return string
	 */
	public static function number() {
		$country = function_exists( 'WC' ) && WC()->countries ? (string) WC()->countries->get_base_country() : 'BD';
		return cartiva_commerce_whatsapp_number( (string) cartiva_commerce_setting( 'wa_number' ), $country );
	}

	/**
	 * Is the feature on anywhere?
	 *
	 * @return bool
	 */
	public static function ready() {
		return '' !== self::number() && ( cartiva_commerce_setting( 'wa_landing' ) || cartiva_commerce_setting( 'wa_product' ) || cartiva_commerce_setting( 'wa_float' ) );
	}

	/**
	 * wa.me link with a ready message.
	 *
	 * @param string $product Product name ('' for a general question).
	 * @param string $price   Price text.
	 * @param string $url     Page address.
	 * @return string
	 */
	public static function link( $product, $price, $url ) {
		$text = (string) cartiva_commerce_setting( 'wa_text' );
		if ( '' === $product ) {
			/* translators: %s: page address. */
			$message = sprintf( __( 'Hello, I have a question: %s', 'cartiva-commerce' ), $url );
		} else {
			$text    = '' !== trim( $text ) ? $text : __( 'Hello, I want to order {product} ({price}). {url}', 'cartiva-commerce' );
			$message = strtr(
				$text,
				array(
					'{product}' => $product,
					'{price}'   => $price,
					'{url}'     => $url,
				)
			);
		}
		return 'https://wa.me/' . self::number() . '?text=' . rawurlencode( trim( preg_replace( '/\s+/u', ' ', $message ) ) );
	}

	/**
	 * Price of a product as plain text.
	 *
	 * @param WC_Product $product Product.
	 * @param float|null $price   Price to show instead of the product price.
	 * @return string
	 */
	public static function price_text( $product, $price = null ) {
		$amount = null === $price ? (float) wc_get_price_to_display( $product ) : (float) $price;
		return html_entity_decode( wp_strip_all_tags( wc_price( $amount ) ), ENT_QUOTES, 'UTF-8' );
	}

	/**
	 * The button.
	 *
	 * @param string $href    Link.
	 * @param int    $landing Landing page ID for click counting (0 for none).
	 * @param string $class   Extra class.
	 * @return string
	 */
	public static function button( $href, $landing = 0, $class = '' ) {
		$label = (string) cartiva_commerce_setting( 'wa_label' );
		$label = '' !== trim( $label ) ? $label : __( 'Order on WhatsApp', 'cartiva-commerce' );
		return '<p class="cartiva-wa ' . esc_attr( $class ) . '"><a class="cartiva-wa__button" href="' . esc_url( $href ) . '" target="_blank" rel="noopener"' . ( $landing ? ' data-cartiva-wa="' . esc_attr( (string) $landing ) . '"' : '' ) . '>'
			. self::icon() . '<span>' . esc_html( $label ) . '</span></a></p>';
	}

	/**
	 * A plain chat bubble icon.
	 *
	 * @return string
	 */
	public static function icon() {
		return '<svg class="cartiva-wa__icon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path fill="currentColor" d="M4 3h16a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H10l-5 4v-4H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm3 6.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Zm5 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Zm5 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z"/></svg>';
	}

	/**
	 * Button under a landing page's order form.
	 *
	 * @param string $html  Block output.
	 * @param array  $block Block.
	 * @return string
	 */
	public static function after_form( $html, $block = array() ) {
		$landing_id = cartiva_commerce_current_landing_id();
		if ( ! $landing_id || '' === $html || ! cartiva_commerce_setting( 'wa_landing' ) || '' === self::number() ) {
			return $html;
		}
		$offers = cartiva_commerce_landing_offers( cartiva_commerce_landing_config( $landing_id ) );
		if ( ! $offers ) {
			return $html;
		}
		$first   = $offers[0];
		$product = wc_get_product( $first['variation_id'] ? $first['variation_id'] : $first['product_id'] );
		if ( ! $product ) {
			return $html;
		}
		$qty   = max( 1, (int) $first['qty'] );
		$name  = wp_strip_all_tags( $product->get_name() ) . ( $qty > 1 ? ' x ' . $qty : '' );
		$price = self::price_text( $product, cartiva_commerce_discounted( (float) $product->get_price(), (float) $first['discount'] ) * $qty );
		$link  = self::link( $name, $price, (string) get_permalink( $landing_id ) );
		return $html . '<div class="cartiva-wa-or"><span>' . esc_html__( 'or', 'cartiva-commerce' ) . '</span></div>' . self::button( $link, $landing_id, 'cartiva-wa--form' );
	}

	/**
	 * Button on product pages.
	 */
	public static function product_button() {
		global $product;
		if ( ! cartiva_commerce_setting( 'wa_product' ) || '' === self::number() || ! $product instanceof WC_Product ) {
			return;
		}
		echo self::button( self::link( wp_strip_all_tags( $product->get_name() ), self::price_text( $product ), (string) get_permalink( $product->get_id() ) ), 0, 'cartiva-wa--product' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in button().
	}

	/**
	 * Floating chat button.
	 */
	public static function floating() {
		if ( is_admin() || ! cartiva_commerce_setting( 'wa_float' ) || '' === self::number() ) {
			return;
		}
		if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() ) ) {
			return;
		}
		$url     = home_url( add_query_arg( array() ) );
		$landing = cartiva_commerce_current_landing_id();
		echo '<a class="cartiva-wa-float" href="' . esc_url( self::link( '', '', $url ) ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr__( 'Chat with us on WhatsApp', 'cartiva-commerce' ) . '"' . ( $landing ? ' data-cartiva-wa="' . esc_attr( (string) $landing ) . '"' : '' ) . '>' . self::icon() . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Icon is a fixed string.
	}

	/**
	 * Styles and the click counter.
	 */
	public static function assets() {
		if ( is_admin() || ! self::ready() ) {
			return;
		}
		wp_enqueue_style( 'cartiva-commerce-whatsapp', CARTIVA_COMMERCE_URL . 'assets/css/whatsapp.css', array(), CARTIVA_COMMERCE_VERSION );
		if ( cartiva_commerce_current_landing_id() ) {
			wp_enqueue_script( 'cartiva-commerce-whatsapp', CARTIVA_COMMERCE_URL . 'assets/js/whatsapp.js', array(), CARTIVA_COMMERCE_VERSION, true );
			wp_localize_script( 'cartiva-commerce-whatsapp', 'cartivaWa', array( 'url' => WC_AJAX::get_endpoint( 'cartiva_commerce_wa_click' ) ) );
		}
	}

	/**
	 * Count a click (wc-ajax endpoint; sent as a beacon, no reply needed).
	 */
	public static function ajax_click() {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- A click counter; pages are cached for guests, so no nonce.
		$landing = isset( $_POST['landing'] ) ? absint( wp_unslash( $_POST['landing'] ) ) : 0;
		if ( $landing && cartiva_commerce_is_landing( $landing ) && ! cartiva_commerce_is_bot() ) {
			$key = 'cartiva_wa_' . md5( $landing . '|' . ( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ) );
			if ( ! get_transient( $key ) ) {
				// One click per visitor and page every 10 minutes.
				set_transient( $key, 1, 10 * MINUTE_IN_SECONDS );
				cartiva_commerce_count_visit( $landing, '_cartiva_wa' );
			}
		}
		wp_send_json_success();
	}
}
