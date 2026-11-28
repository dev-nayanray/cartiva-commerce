<?php
/**
 * Ready-made landing page designs (fashion, gadgets, beauty, food), filled
 * in with the product's name, price, picture and description. They use
 * WordPress core blocks only, so they work with any block theme and stay
 * easy to edit.
 *
 * @package Cartiva_Commerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Landing page designs.
 */
class Cartiva_Commerce_Templates {

	/**
	 * Hook up.
	 */
	public static function init() {
		add_action( 'enqueue_block_assets', array( __CLASS__, 'styles' ) );
	}

	/**
	 * Designs: key => label, description.
	 *
	 * @return array
	 */
	public static function all() {
		return array(
			'simple'   => array( __( 'Simple', 'cartiva-commerce' ), __( 'Your theme\'s look, or the Cartiva theme\'s sections when it is active.', 'cartiva-commerce' ) ),
			'fashion'  => array( __( 'Fashion', 'cartiva-commerce' ), __( 'Clothes, shoes and bags: big picture, sizes and easy returns.', 'cartiva-commerce' ) ),
			'gadgets'  => array( __( 'Gadgets', 'cartiva-commerce' ), __( 'Electronics and tools: features, warranty and what is in the box.', 'cartiva-commerce' ) ),
			'beauty'   => array( __( 'Beauty', 'cartiva-commerce' ), __( 'Cosmetics and care: results, how to use and genuine products.', 'cartiva-commerce' ) ),
			'food'     => array( __( 'Food', 'cartiva-commerce' ), __( 'Food and groceries: freshness, packing and fast delivery.', 'cartiva-commerce' ) ),
		);
	}

	/**
	 * Words of a design.
	 *
	 * @param string $design Design.
	 * @param string $name   Product name.
	 * @return array headline, intro, benefits (3 title/text), trust (3), faq (3 q/a), order.
	 */
	public static function copy( $design, $name ) {
		$faq_cod = array( __( 'How do I pay?', 'cartiva-commerce' ), __( 'Pay in cash when the parcel reaches you. No advance payment is needed.', 'cartiva-commerce' ) );
		$faq_day = array( __( 'How long does delivery take?', 'cartiva-commerce' ), __( 'Usually 1-2 days inside Dhaka and 2-4 days outside Dhaka.', 'cartiva-commerce' ) );
		$order   = __( 'Order now, pay on delivery', 'cartiva-commerce' );
		$copy    = array(
			'fashion' => array(
				/* translators: %s: product name. */
				'headline' => sprintf( __( '%s: made to be worn and loved', 'cartiva-commerce' ), $name ),
				'intro'    => __( 'Soft fabric, a clean fit and colours that stay bright wash after wash.', 'cartiva-commerce' ),
				'benefits' => array(
					array( __( 'Comfortable all day', 'cartiva-commerce' ), __( 'Breathable material that feels good from morning to night.', 'cartiva-commerce' ) ),
					array( __( 'True to size', 'cartiva-commerce' ), __( 'Choose your usual size. Not sure? Ask us before you order.', 'cartiva-commerce' ) ),
					array( __( 'Easy exchange', 'cartiva-commerce' ), __( 'Wrong size? Exchange it within 3 days of delivery.', 'cartiva-commerce' ) ),
				),
				'trust'    => array( __( 'Cash on delivery all over Bangladesh', 'cartiva-commerce' ), __( 'Check the product before you pay', 'cartiva-commerce' ), __( 'Size exchange within 3 days', 'cartiva-commerce' ) ),
				'faq'      => array( $faq_cod, $faq_day, array( __( 'Can I exchange the size?', 'cartiva-commerce' ), __( 'Yes. Call us within 3 days of delivery and we will exchange it.', 'cartiva-commerce' ) ) ),
				'order'    => $order,
			),
			'gadgets' => array(
				/* translators: %s: product name. */
				'headline' => sprintf( __( '%s: smart, simple, built to last', 'cartiva-commerce' ), $name ),
				'intro'    => __( 'Everything you need in one compact device, ready to use out of the box.', 'cartiva-commerce' ),
				'benefits' => array(
					array( __( 'Strong performance', 'cartiva-commerce' ), __( 'Fast, reliable and easy to use every day.', 'cartiva-commerce' ) ),
					array( __( 'Long battery life', 'cartiva-commerce' ), __( 'Charge less, use more. Ideal for home, work and travel.', 'cartiva-commerce' ) ),
					array( __( 'Warranty included', 'cartiva-commerce' ), __( 'If something goes wrong, we repair or replace it.', 'cartiva-commerce' ) ),
				),
				'trust'    => array( __( 'Cash on delivery all over Bangladesh', 'cartiva-commerce' ), __( '100% original product', 'cartiva-commerce' ), __( 'Warranty support', 'cartiva-commerce' ) ),
				'faq'      => array( $faq_cod, $faq_day, array( __( 'Is there a warranty?', 'cartiva-commerce' ), __( 'Yes. Keep the box and the invoice, and call us if you need help.', 'cartiva-commerce' ) ) ),
				'order'    => $order,
			),
			'beauty'  => array(
				/* translators: %s: product name. */
				'headline' => sprintf( __( '%s: see the difference in days', 'cartiva-commerce' ), $name ),
				'intro'    => __( 'Gentle care for healthy, glowing skin and hair. Genuine product, sealed and fresh.', 'cartiva-commerce' ),
				'benefits' => array(
					array( __( 'Visible results', 'cartiva-commerce' ), __( 'Use it every day and notice the change.', 'cartiva-commerce' ) ),
					array( __( 'Gentle on skin', 'cartiva-commerce' ), __( 'Suitable for daily use. Test on a small area first.', 'cartiva-commerce' ) ),
					array( __( '100% genuine', 'cartiva-commerce' ), __( 'Sealed product from a trusted source, never repacked.', 'cartiva-commerce' ) ),
				),
				'trust'    => array( __( 'Cash on delivery all over Bangladesh', 'cartiva-commerce' ), __( 'Genuine, sealed product', 'cartiva-commerce' ), __( 'Friendly advice before you buy', 'cartiva-commerce' ) ),
				'faq'      => array( $faq_cod, $faq_day, array( __( 'How do I use it?', 'cartiva-commerce' ), __( 'Follow the steps on the pack. Message us if you want advice for your skin type.', 'cartiva-commerce' ) ) ),
				'order'    => $order,
			),
			'food'    => array(
				/* translators: %s: product name. */
				'headline' => sprintf( __( '%s: fresh, pure and delicious', 'cartiva-commerce' ), $name ),
				'intro'    => __( 'Carefully sourced, hygienically packed and delivered fresh to your door.', 'cartiva-commerce' ),
				'benefits' => array(
					array( __( 'Pure and natural', 'cartiva-commerce' ), __( 'No mixing, no shortcuts: only the real thing.', 'cartiva-commerce' ) ),
					array( __( 'Packed with care', 'cartiva-commerce' ), __( 'Sealed food-grade packing keeps it fresh on the way.', 'cartiva-commerce' ) ),
					array( __( 'Fast delivery', 'cartiva-commerce' ), __( 'Sent out quickly so it reaches you fresh.', 'cartiva-commerce' ) ),
				),
				'trust'    => array( __( 'Cash on delivery all over Bangladesh', 'cartiva-commerce' ), __( 'Hygienic, sealed packing', 'cartiva-commerce' ), __( 'Taste it before you pay the rider', 'cartiva-commerce' ) ),
				'faq'      => array( $faq_cod, $faq_day, array( __( 'How should I store it?', 'cartiva-commerce' ), __( 'Keep it in a cool, dry place and close the pack after use.', 'cartiva-commerce' ) ) ),
				'order'    => $order,
			),
		);
		return isset( $copy[ $design ] ) ? $copy[ $design ] : $copy['fashion'];
	}

	/*
	 * Block markup helpers. Each writes exactly what the block saves, so the
	 * editor opens the page without "unexpected content" warnings.
	 */

	/**
	 * Heading.
	 *
	 * @param string $text   Text.
	 * @param int    $level  Level.
	 * @param bool   $center Centered.
	 * @return string
	 */
	public static function heading( $text, $level = 2, $center = false ) {
		$attrs = array();
		if ( 2 !== $level ) {
			$attrs['level'] = $level;
		}
		if ( $center ) {
			$attrs['textAlign'] = 'center';
		}
		$class = 'wp-block-heading' . ( $center ? ' has-text-align-center' : '' );
		return '<!-- wp:heading' . self::attrs( $attrs ) . ' --><h' . $level . ' class="' . $class . '">' . esc_html( $text ) . '</h' . $level . '><!-- /wp:heading -->';
	}

	/**
	 * Paragraph.
	 *
	 * @param string $text   Text.
	 * @param bool   $center Centered.
	 * @param string $class  Extra class.
	 * @return string
	 */
	public static function paragraph( $text, $center = false, $class = '' ) {
		$attrs = array();
		$cls   = array();
		if ( $center ) {
			$attrs['align'] = 'center';
			$cls[]          = 'has-text-align-center';
		}
		if ( '' !== $class ) {
			$attrs['className'] = $class;
			$cls[]              = $class;
		}
		return '<!-- wp:paragraph' . self::attrs( $attrs ) . ' --><p' . ( $cls ? ' class="' . esc_attr( implode( ' ', $cls ) ) . '"' : '' ) . '>' . esc_html( $text ) . '</p><!-- /wp:paragraph -->';
	}

	/**
	 * Bullet list.
	 *
	 * @param string[] $items Items.
	 * @param string   $class Extra class.
	 * @return string
	 */
	public static function bullets( $items, $class = '' ) {
		$out = '<!-- wp:list' . self::attrs( '' !== $class ? array( 'className' => $class ) : array() ) . ' --><ul class="wp-block-list' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">';
		foreach ( $items as $item ) {
			$out .= '<!-- wp:list-item --><li>' . esc_html( $item ) . '</li><!-- /wp:list-item -->';
		}
		return $out . '</ul><!-- /wp:list -->';
	}

	/**
	 * Group.
	 *
	 * @param string $class Class.
	 * @param string $inner Inner blocks.
	 * @param bool   $full  Full width.
	 * @return string
	 */
	public static function group( $class, $inner, $full = false ) {
		$attrs = array();
		if ( $full ) {
			$attrs['align'] = 'full';
		}
		$attrs['className'] = $class;
		$attrs['layout']    = array( 'type' => 'constrained' );
		return '<!-- wp:group' . self::attrs( $attrs ) . ' --><div class="wp-block-group' . ( $full ? ' alignfull' : '' ) . ' ' . esc_attr( $class ) . '">' . $inner . '</div><!-- /wp:group -->';
	}

	/**
	 * Columns.
	 *
	 * @param string[] $columns Inner blocks of each column.
	 * @param string   $class   Extra class.
	 * @return string
	 */
	public static function columns( $columns, $class = '' ) {
		$out = '<!-- wp:columns' . self::attrs( '' !== $class ? array( 'className' => $class ) : array() ) . ' --><div class="wp-block-columns' . ( '' !== $class ? ' ' . esc_attr( $class ) : '' ) . '">';
		foreach ( $columns as $column ) {
			$out .= '<!-- wp:column --><div class="wp-block-column">' . $column . '</div><!-- /wp:column -->';
		}
		return $out . '</div><!-- /wp:columns -->';
	}

	/**
	 * Image from the media library.
	 *
	 * @param int $id Attachment ID.
	 * @return string
	 */
	public static function image( $id ) {
		$src = $id ? wp_get_attachment_image_url( $id, 'large' ) : '';
		if ( ! $src ) {
			return '';
		}
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
		return '<!-- wp:image {"id":' . (int) $id . ',"sizeSlug":"large","linkDestination":"none"} --><figure class="wp-block-image size-large"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . (int) $id . '"/></figure><!-- /wp:image -->';
	}

	/**
	 * A button that jumps to the order form.
	 *
	 * @param string $text Text.
	 * @return string
	 */
	public static function order_button( $text ) {
		return '<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"cartiva-tpl__cta"} --><div class="wp-block-button cartiva-tpl__cta"><a class="wp-block-button__link wp-element-button" href="#order">' . esc_html( $text ) . '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
	}

	/**
	 * Question and answer.
	 *
	 * @param string $question Question.
	 * @param string $answer   Answer.
	 * @return string
	 */
	public static function details( $question, $answer ) {
		return '<!-- wp:details --><details class="wp-block-details"><summary>' . esc_html( $question ) . '</summary>' . self::paragraph( $answer ) . '</details><!-- /wp:details -->';
	}

	/**
	 * Block comment attributes.
	 *
	 * @param array $attrs Attributes.
	 * @return string
	 */
	private static function attrs( $attrs ) {
		return $attrs ? ' ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) : '';
	}

	/**
	 * Page content of a design for a product.
	 *
	 * @param string          $design  Design key.
	 * @param WC_Product|null $product Product.
	 * @return string Block markup.
	 */
	public static function content( $design, $product ) {
		$designs = self::all();
		if ( 'simple' === $design || ! isset( $designs[ $design ] ) || ! $product ) {
			return Cartiva_Commerce_Landing::default_content();
		}
		$name  = wp_strip_all_tags( $product->get_name() );
		$copy  = self::copy( $design, $name );
		$about = trim( wp_strip_all_tags( (string) $product->get_short_description() ) );
		$about = '' !== $about ? $about : $copy['intro'];
		$price = html_entity_decode( wp_strip_all_tags( wc_price( (float) wc_get_price_to_display( $product ) ) ), ENT_QUOTES, 'UTF-8' );
		$image = self::image( (int) $product->get_image_id() );

		$text_column = self::heading( $copy['headline'], 1 )
			. self::paragraph( $about, false, 'cartiva-tpl__lead' )
			/* translators: %s: price. */
			. self::paragraph( sprintf( __( 'Price: %s', 'cartiva-commerce' ), $price ), false, 'cartiva-tpl__price' )
			. self::bullets( $copy['trust'], 'cartiva-tpl__checks' )
			. self::order_button( $copy['order'] );
		$hero = '' !== $image ? self::columns( array( $image, $text_column ), 'cartiva-tpl__hero-columns' ) : $text_column;

		$benefits = array();
		foreach ( $copy['benefits'] as $benefit ) {
			$benefits[] = self::heading( $benefit[0], 3 ) . self::paragraph( $benefit[1] );
		}
		$faq = '';
		foreach ( $copy['faq'] as $item ) {
			$faq .= self::details( $item[0], $item[1] );
		}

		$parts   = array();
		$parts[] = self::group( 'cartiva-tpl__hero', $hero, true );
		$parts[] = '<!-- wp:cartiva-commerce/countdown /-->';
		$parts[] = self::group(
			'cartiva-tpl__section',
			/* translators: %s: product name. */
			self::heading( sprintf( __( 'Why you will love %s', 'cartiva-commerce' ), $name ), 2, true ) . self::columns( $benefits, 'cartiva-tpl__cards' )
		);
		$parts[] = self::group(
			'cartiva-tpl__section cartiva-tpl__steps',
			self::heading( __( 'How to order', 'cartiva-commerce' ), 2, true )
			. self::columns(
				array(
					self::paragraph( __( '1. Fill in your name, phone and address below.', 'cartiva-commerce' ), true ),
					self::paragraph( __( '2. We call you to confirm the order.', 'cartiva-commerce' ), true ),
					self::paragraph( __( '3. Pay in cash when the parcel arrives.', 'cartiva-commerce' ), true ),
				)
			)
		);
		$parts[] = self::group( 'cartiva-tpl__section cartiva-tpl__order', self::heading( $copy['order'], 2, true ) . '<!-- wp:cartiva-commerce/order-form /-->' );
		$parts[] = self::group( 'cartiva-tpl__section cartiva-tpl__faq', self::heading( __( 'Questions', 'cartiva-commerce' ), 2, true ) . $faq );

		return self::group( 'cartiva-tpl cartiva-tpl--' . $design, implode( '', $parts ), true );
	}

	/**
	 * Design styles, on landing pages and in the editor.
	 */
	public static function styles() {
		$editor = is_admin();
		if ( ! $editor && ! cartiva_commerce_current_landing_id() ) {
			return;
		}
		if ( $editor ) {
			$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
			if ( ! $screen || CARTIVA_COMMERCE_LANDING !== $screen->post_type ) {
				return;
			}
		}
		wp_enqueue_style( 'cartiva-commerce-templates', CARTIVA_COMMERCE_URL . 'assets/css/templates.css', array(), CARTIVA_COMMERCE_VERSION );
	}
}
