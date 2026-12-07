<?php
function theme_options_color() {
	
	/*=================== Site Title & Tagline Color ===================*/
	$header_textcolor = get_theme_mod('header_textcolor', "000");
	$header_textcolor_dark_layout = get_theme_mod('header_textcolor_dark_layout', "#fff"); 
	
	$top_bar_header_background_color = get_theme_mod('top_bar_header_background_color','');
	$top_bar_header_color = get_theme_mod('top_bar_header_color','');

	/*=================== Subscribe Button Color ===================*/
	$menu_btn_color = get_theme_mod('menu_btn_color','');
	$menu_btn_hover_color = get_theme_mod('menu_btn_hover_color','');
	$menu_btn_text_color = get_theme_mod('menu_btn_text_color','');
	$menu_btn_text_hover_color = get_theme_mod('menu_btn_text_hover_color','');
	$menu_btn_border_color = get_theme_mod('menu_btn_border_color','');
	$menu_btn_border_hover_color = get_theme_mod('menu_btn_border_hover_color','');

	/*=================== Menus Color ===================*/
	$menu_area_bg_color = get_theme_mod('menu_area_bg_color');
	$menu_area_bg_hover_color = get_theme_mod('menu_area_bg_hover_color','');
	$menu_link_color = get_theme_mod('menu_link_color','');
	$menu_link_hover_color = get_theme_mod('menu_link_hover_color', '');
	$primary_menu_bg_color = get_theme_mod('primary_menu_bg_color', ''); 

	/*=================== Menus Dropdown Color ===================*/
	$menu_dropdown_bg_color = get_theme_mod('menu_dropdown_bg_color','#fff');
	$menu_dropdown_bg_hover_color = get_theme_mod('menu_dropdown_bg_hover_color','');
	$menu_dropdown_color = get_theme_mod('menu_dropdown_color','');
	$menu_dropdown_hover_color = get_theme_mod('menu_dropdown_hover_color','');

	/*=================== Breadeking News Color ===================*/
	$breaking_news_background_color = get_theme_mod('breaking_news_background_color');
	$breaking_news_color = get_theme_mod('breaking_news_color','');

	/*=================== Slider Overlay Color ===================*/
	$blogarise_slider_overlay_color = get_theme_mod('blogarise_slider_overlay_color','#00000099');
	$blogarise_slider_overlay_text_color = get_theme_mod('blogarise_slider_overlay_text_color','');
	$blogarise_slider_title_font_size = get_theme_mod('blogarise_slider_title_font_size');

	?>
<style type="text/css">
/*==================== Site title and tagline ====================*/
.site-title a, .site-description{
  color: #<?php echo esc_attr($header_textcolor); ?>;
}
body.dark .site-title a, body.dark .site-description{
  color: <?php echo esc_attr($header_textcolor_dark_layout); ?>;
}


/*==================== Top Bar color ====================*/
.bs-head-detail, .mg-latest-news .bn_title{
  background: <?php echo esc_attr($top_bar_header_background_color); ?>;
}

.bs-head-detail .top-date, .bs-head-detail
{
	color: <?php echo esc_attr($top_bar_header_color); ?>; 
}
/*==================== Menu color ====================*/
.navbar-wp
{
  background: <?php echo esc_attr($menu_area_bg_color); ?>;
}

.bs-default .navbar-wp .navbar-nav > li > a{
	background: <?php echo esc_attr($menu_area_bg_hover_color); ?>;
	color: <?php echo esc_attr($menu_link_color); ?>; 
}

.bs-default .navbar-wp .navbar-nav > li > a:hover{
	color: <?php echo esc_attr($menu_link_hover_color); ?>; 
}

.navbar-wp .dropdown-menu > li > a {
    background: <?php echo esc_attr($menu_dropdown_bg_color); ?>;
	color: <?php echo esc_attr($menu_dropdown_color); ?>;
}
.navbar-wp .dropdown-menu > li > a:hover, .navbar-wp .dropdown-menu > li > a:focus {
    background: <?php echo esc_attr($menu_dropdown_bg_hover_color); ?>;
	color: <?php echo esc_attr($menu_dropdown_hover_color); ?>;
}
.bs-headthree .navbar-wp, .navbar-wp .dropdown-menu > li > a:hover, .navbar-wp .dropdown-menu > li > a:focus, .bs-headthree .right-nav a, .bs-headthree .switch .slider::before {
    background: <?php echo esc_attr($primary_menu_bg_color); ?>;
}
/*=================== Subscribe Button Color ===================*/

	.desk-header .btn-subscribe{
	background: <?php echo esc_attr($menu_btn_color); ?>;
	color: <?php echo esc_attr($menu_btn_text_color); ?>;
	border-color: <?php echo esc_attr($menu_btn_border_color); ?>;
	}
	.desk-header .btn-subscribe:hover{
	background: <?php echo esc_attr($menu_btn_hover_color); ?>;
	color: <?php echo esc_attr($menu_btn_text_hover_color); ?>;
	border-color: <?php echo esc_attr($menu_btn_border_hover_color); ?>;
	}
/*=================== Breadeking News Color ===================*/
.bs-latest-news
{
	background: <?php echo esc_attr($breaking_news_background_color); ?>;
}

.bs-latest-news .bs-latest-news-slider a
{
	color: <?php echo esc_attr($breaking_news_color); ?>; 
}

/*=================== Slider Color ===================*/
.homemain .bs-slide.overlay:before{
	background-color: <?php echo esc_attr($blogarise_slider_overlay_color); ?>;
} 
.bs-slide .inner .title a
{
	color: <?php echo esc_attr($blogarise_slider_overlay_text_color); ?>;
}
/*==================== Footer color ====================*/
footer .bs-widget p, .site-branding-text .site-title-footer a, .site-branding-text .site-title-footer a:hover, .site-branding-text .site-description-footer, .site-branding-text .site-description-footer:hover, footer .bs-widget h6, footer .mg_contact_widget .bs-widget h6, footer .bs-widget ul li a{
	color: <?php echo esc_attr(get_theme_mod('blogarise_footer_text_color')); ?>;
}
footer .bs-footer-copyright{
	background: <?php echo esc_attr(get_theme_mod('blogarise_footer_copy_bg')); ?>;
}
footer .bs-footer-copyright p, footer .bs-footer-copyright a {
	color: <?php echo esc_attr(get_theme_mod('blogarise_footer_copy_text')); ?>;
}
@media (min-width:991px) {
	.bs-slide .inner .title{
		font-size: <?php echo esc_attr($blogarise_slider_title_font_size); ?>px;
	} 
}
</style>
<?php } 
function custom_typography_function() { ?>
<style>
	
	:root{
		--title-font: <?php echo esc_attr(get_theme_mod('site_title_fontfamily','Outfit')); ?>;
		--title-weight: <?php echo esc_attr(get_theme_mod('site_title_fontweight','700')); ?>;
		--menus-font: <?php echo esc_attr(get_theme_mod('blogarise_menu_fontfamily','Outfit')); ?>;
	}
	.site-branding-text p, .site-title a{
		font-weight: var(--title-weight);
		font-family: var(--title-font);
	}
	.navbar-wp .navbar-nav > li> a, .navbar-wp .dropdown-menu > li > a{
		font-family: var(--menus-font);
	}
</style>
<?php }

function blogarise_customize_options() {

    // Initialize string
    $blogarise_custom_css = '';
	
	$all_defaults = blogarise_get_default_theme_options();
	
	$rangeValue = array(

		'.site-logo a.navbar-brand' => array(
			array( 'key' => 'side_main_logo_width', 'property' => 'width' ),
		),
		'footer .footer-logo img' => array(
			array( 'key' => 'blogarise_footer_logo_width', 'property' => 'width' ),
			array( 'key' => 'blogarise_footer_logo_height', 'property' => 'height' ),
		),
	);
		
	foreach ( $rangeValue as $selector => $properties ) {
		foreach ( $properties as $setting ) {
			$key         = $setting['key'];
			$property    = $setting['property'];

			$current_val = blogarise_get_option( $key );
			$default_val = isset( $all_defaults[$key] ) ? $all_defaults[$key] : array();
			$media_query = isset( $setting['media_query'] ) ? $setting['media_query'] : true;

			$blogarise_custom_css .= blogarise_range_css( $selector, $default_val, $current_val, $property, $media_query );
		}
	}

	$blogarise_footer_widget_background = get_theme_mod( 'blogarise_footer_widget_background' );
	$blogarise_footer_overlay_color     = get_theme_mod( 'blogarise_footer_overlay_color' );

	if( ! empty($blogarise_footer_widget_background)) {
		$blogarise_custom_css .= 'footer.footer.back-img {	background-image: url("' . esc_url($blogarise_footer_widget_background) . '");}';
		$blogarise_custom_css .= 'footer.footer .overlay { background: #0f1012bf; }';
	}
	if( ! empty($blogarise_footer_overlay_color)) {
		$blogarise_custom_css .= 'footer.footer .overlay {	background:' . esc_attr($blogarise_footer_overlay_color) . ';}';
	}

    if ( ! empty( $blogarise_custom_css ) ) {
        wp_add_inline_style( 'blogarise-style', $blogarise_custom_css );
    }
}
