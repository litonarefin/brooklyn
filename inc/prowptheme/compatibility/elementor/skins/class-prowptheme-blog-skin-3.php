<?php

/**
 * Skin for the ProWPTheme: Blog Element
 */

	class ProWPTheme_Brooklyn_Lite_Blog_Skin_3 extends Elementor\Skin_Base {
		
		public function __construct( Elementor\Widget_Base $parent ) {
			parent::__construct( $parent );
			add_action( 'elementor/element/brooklyn-lite-blog/section_style_content/after_section_start', [ $this, 'register_controls' ] );		
		}
     
		public function get_id() {
			return 'brooklyn_lite_blog_skin_3';
		}

		public function get_title() {
			return __( 'Style 4', 'brooklyn-lite' );
		}

		public function register_controls( $controls ) {

			//Cat
			$controls->add_control(
				'heading_s3_cat',
				[
					'label' => __( 'Category', 'brooklyn-lite' ),
					'type' => \Elementor\Controls_Manager::HEADING,
					'separator' => 'before',
					'condition' => [
						'_skin' => $this->get_id(),
					],					
				]
			);
			$controls->add_control(
				'cat_s3_color',
				[
					'label' => __( 'Color', 'brooklyn-lite' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => '',
					'global' => [
						'default' => \Elementor\Core\Kits\Documents\Tabs\Global_Colors::COLOR_ACCENT,
					],
					'selectors' => [
						'{{WRAPPER}} .brooklyn-lite-blog .first-cat' => 'color: {{VALUE}};',
						'{{WRAPPER}} .brooklyn-lite-blog .sol' => 'color: {{VALUE}};',
					],
					'condition' => [
						'_skin' => $this->get_id(),
					],
				]
			);		


			//Comments
			$controls->add_control(
				'heading_s3_comments',
				[
					'label' => __( 'Comments', 'brooklyn-lite' ),
					'type' => \Elementor\Controls_Manager::HEADING,
					'separator' => 'before',
					'condition' => [
						'_skin' => $this->get_id(),
					],					
				]
			);
			$controls->add_control(
				'comments_s3_color',
				[
					'label' => __( 'Color', 'brooklyn-lite' ),
					'type' => \Elementor\Controls_Manager::COLOR,
					'default' => '',
					'global' => [
						'default' => \Elementor\Core\Kits\Documents\Tabs\Global_Colors::COLOR_TEXT,
					],
					'selectors' => [
						'{{WRAPPER}} .brooklyn-lite-blog .comments-number' => 'color: {{VALUE}};',
					],
					'condition' => [
						'_skin' => $this->get_id(),
					],
				]
			);				
		}

		public function render() {
			$settings = $this->parent->get_settings();

		$cats = is_array( $settings['categories'] ) ? implode( ',', $settings['categories'] ) : $settings['categories'];

		$query = new \WP_Query( array(
			'posts_per_page'      => $settings['number'],
			'no_found_rows'       => true,
			'post_stairis'         => 'publish',
			'ignore_sticky_posts' => true,
			'cat' 			      => $cats
		) ); ?>

		<div class="brooklyn-lite-blog <?php echo $this->get_id(); ?>">
			<div class="row">	
			<?php if ( $query->have_posts() ) : ?>
				<?php while ( $query->have_posts() ) : $query->the_post(); ?>
					<div class="col-md-4 col-sm-6 col-xs-12">
						<div class="post-item">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium' ); ?>
							<?php endif; ?>					
							<div class="post-content">
								<?php brooklyn_lite_first_category(); ?>	
								<?php the_title( '<h3 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h3>' ); ?>
								<?php brooklyn_lite_posted_on(); ?>
								<span class="vert">&vert;</span>
								<?php brooklyn_lite_first_category(); ?>
							</div>	
						</div>				
					</div>
				<?php
				endwhile;
				wp_reset_postdata();
			endif; ?>
			</div>
		</div>	
		<?php
		}

	}

add_action( 'elementor/widget/brooklyn-lite-blog/skins_init', function( $widget ) {
   $widget->add_skin( new ProWPTheme_Brooklyn_Lite_Blog_Skin_3( $widget ) );
} );