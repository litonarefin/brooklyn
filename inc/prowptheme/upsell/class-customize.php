<?php
/**
 * Singleton class for handling the theme's customizer integration.
 *
 * @since  1.0.0
 * @access public
 */
final class ProWPTheme_Customize_Upsell {

	/**
	 * Returns the instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return object
	 */
	public static function get_instance() {

		static $instance = null;

		if ( is_null( $instance ) ) {
			$instance = new self;
			$instance->setup_actions();
		}

		return $instance;
	}

	/**
	 * Constructor method.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function __construct() {}

	/**
	 * Sets up initial actions.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function setup_actions() {

		// Register panels, sections, settings, controls, and partials.
		add_action( 'customize_register', array( $this, 'sections' ) );

		// Register scripts and styles for the controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_control_scripts' ), 0 );
	}

	/**
	 * Sets up the customizer sections.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  object  $manager
	 * @return void
	 */
	public function sections( $manager ) {

		// Load custom sections.
		require_once( trailingslashit( get_template_directory() ) . 'inc/prowptheme/upsell/section-pro.php' );

		// Register custom section types.
		$manager->register_section_type( 'ProWPTheme_Customize_Upsell_Section_Pro' );

		// Register sections.
		$manager->add_section(
			new ProWPTheme_Customize_Upsell_Section_Pro(
				$manager,
				'brooklyn_lite_upsell',
				array(
					'title'    => esc_html__( 'Brooklyn Pro', 'brooklyn-lite' ),
					'pro_text' => esc_html__( 'Upgrade Pro',  'brooklyn-lite' ),
					'pro_url'  => 'https://master-addons.com/wp-themes/brooklyn/?utm_source=theme_customizer&utm_medium=brooklyn_lite_customizer&utm_campaign=Brooklyn',
					'priority'  => 1,
				)
			)
		);
	}

	/**
	 * Loads theme customizer CSS.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enqueue_control_scripts() {

		wp_enqueue_script( 'brooklyn-lite-upsell-customize-controls', trailingslashit( get_template_directory_uri() ) . 'inc/prowptheme/upsell/customize-controls.js', array( 'customize-controls' ) );

		wp_enqueue_style( 'brooklyn-lite-upsell-customize-controls', trailingslashit( get_template_directory_uri() ) . 'inc/prowptheme/upsell/customize-controls.css' );
	}
}

// Doing this customizer thang!
ProWPTheme_Customize_Upsell::get_instance();