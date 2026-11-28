<?php
/**
 * Custom WordPress Navigation Walkers for Desktop Dropdowns and Mobile Accordions
 *
 * Ensures WordPress Appearance -> Menus renders hierarchical dropdowns cleanly
 * across desktop and mobile navigation bars.
 *
 * @package JT_Collections
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'JT_Desktop_Nav_Walker' ) ) {
	class JT_Desktop_Nav_Walker extends Walker_Nav_Menu {
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$classes = ( 0 === $depth ) ? 'jt-dropdown-menu' : 'jt-dropdown-submenu';
			$output .= "\n{$indent}<ul class=\"{$classes}\" role=\"menu\">\n";
		}

		public function end_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$output .= "{$indent}</ul>\n";
		}

		public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
			$item   = $data_object;
			$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

			$classes   = empty( $item->classes ) ? array() : (array) $item->classes;
			$classes[] = 'jt-nav-item';
			if ( in_array( 'menu-item-has-children', $classes, true ) ) {
				$classes[] = 'has-dropdown';
			}
			if ( in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-ancestor', $classes, true ) ) {
				$classes[] = 'is-active';
			}

			$class_names = implode( ' ', array_filter( array_map( 'sanitize_html_class', array_unique( $classes ) ) ) );
			$output     .= $indent . '<li class="' . esc_attr( $class_names ) . '" role="none">';

			$atts = array(
				'title'  => ! empty( $item->attr_title ) ? $item->attr_title : '',
				'target' => ! empty( $item->target ) ? $item->target : '',
				'rel'    => ! empty( $item->xfn ) ? $item->xfn : '',
				'href'   => ! empty( $item->url ) ? $item->url : '#',
				'class'  => ( 0 === $depth ) ? 'jt-nav-link' : 'jt-dropdown-link',
				'role'   => 'menuitem',
			);

			if ( in_array( 'menu-item-has-children', $classes, true ) ) {
				$atts['aria-haspopup'] = 'true';
				$atts['aria-expanded'] = 'false';
			}

			$attributes = '';
			foreach ( $atts as $attr => $value ) {
				if ( '' !== $value ) {
					$val         = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
					$attributes .= ' ' . $attr . '="' . $val . '"';
				}
			}

			$title = apply_filters( 'the_title', $item->title, $item->ID );

			$item_output  = $args->before ?? '';
			$item_output .= '<a' . $attributes . '>';
			$item_output .= ( $args->link_before ?? '' ) . esc_html( $title ) . ( $args->link_after ?? '' );
			if ( 0 === $depth && in_array( 'menu-item-has-children', $classes, true ) ) {
				$item_output .= ' <svg class="jt-chevron" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>';
			}
			$item_output .= '</a>';
			$item_output .= $args->after ?? '';

			$output .= apply_filters( 'walker_nav_menu_start_el', $item_output, $item, $depth, $args );
		}

		public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
			$output .= "</li>\n";
		}
	}
}

if ( ! class_exists( 'JT_Mobile_Nav_Walker' ) ) {
	class JT_Mobile_Nav_Walker extends Walker_Nav_Menu {
		public function start_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$output .= "\n{$indent}<ul class=\"jt-mobile-submenu\" hidden>\n";
		}

		public function end_lvl( &$output, $depth = 0, $args = null ) {
			$indent  = str_repeat( "\t", $depth );
			$output .= "{$indent}</ul>\n";
		}

		public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
			$item   = $data_object;
			$indent = ( $depth ) ? str_repeat( "\t", $depth ) : '';

			$classes      = empty( $item->classes ) ? array() : (array) $item->classes;
			$has_children = in_array( 'menu-item-has-children', $classes, true );
			$classes[]    = 'jt-mobile-item';
			if ( $has_children ) {
				$classes[] = 'has-mobile-dropdown';
			}

			$class_names = implode( ' ', array_filter( array_map( 'sanitize_html_class', array_unique( $classes ) ) ) );
			$output     .= $indent . '<li class="' . esc_attr( $class_names ) . '">';

			$href  = ! empty( $item->url ) ? esc_url( $item->url ) : '#';
			$title = apply_filters( 'the_title', $item->title, $item->ID );

			$output .= '<div class="jt-mobile-row">';
			$output .= '<a href="' . $href . '" class="' . ( 0 === $depth ? 'jt-mobile-link' : 'jt-mobile-sublink' ) . '">' . esc_html( $title ) . '</a>';
			if ( $has_children ) {
				$output .= '<button type="button" class="jt-mobile-submenu-toggle" aria-expanded="false" aria-label="' . esc_attr( sprintf( __( 'Toggle %s submenu', 'jt-collections' ), $title ) ) . '">';
				$output .= '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 12 15 18 9"></polyline></svg>';
				$output .= '</button>';
			}
			$output .= '</div>';
		}

		public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
			$output .= "</li>\n";
		}
	}
}
