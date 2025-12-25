<?php
/**
 *
 * @link              https://github.com/ugore-school/wp-plugin
 * @since             1.0.0
 * @package           Ugore
 *
 * @wordpress-plugin
 * Plugin Name:       ГБОУ ООШ пос. Угорье
 * Plugin URI:        https://github.com/ugore-school/wp-plugin
 * Description:       Плагин для сайта школы ГБОУ ООШ пос. Угорье
 * Version:           1.0.0
 * Author:            ProjectSoft
 * Author URI:        https://github.com/ProjectSoft-STUDIONIONS/
 * License:           GPL-3.0
 * License URI:       http://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain:       ugore
 * Domain Path:       /languages
 */

if ( ! defined( 'WPINC' ) ) {
	die;
}

define( 'UGORE_VERSION', '1.0.0' );
define( 'UGORE_NAME' , dirname(plugin_basename(__FILE__)));
function activate_ugore() {
	// Ugore_Activator::activate();
}

function deactivate_ugore() {
	// Ugore_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_ugore' );
register_deactivation_hook( __FILE__, 'deactivate_ugore' );



/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */

if ( ! function_exists( 'twentyfourteen_posted_on' ) ) :
	/**
	 * Print HTML with meta information for the current post-date/time and author.
	 *
	 * @since Twenty Fourteen 1.0
	 */
	function twentyfourteen_posted_on() {
		if ( is_sticky() && is_home() && ! is_paged() ) {
			echo '<span class="featured-post">' . __( 'Sticky', 'twentyfourteen' ) . '</span>';
		}

		// Set up and print post meta information.
		printf(
			'<span class="entry-date"><a href="%1$s" rel="bookmark"><time class="entry-date" datetime="%2$s">%3$s</time></a></span>',
			esc_url( get_permalink() ),
			esc_attr( get_the_date( 'c' ) ),
			esc_html( get_the_date() )
		);
	}
endif;

function site_name() {
	return get_bloginfo( 'name' );
}

function wpschool_insert_header() {
?>
		<!--link rel="icon" type="image/x-icon" href="/favicon.ico">
		<link rel="icon" type="image/svg+xml" href="/favicon.svg">
		<link rel="manifest" href="/site.webmanifest"-->
<?php
}

function run_ugore() {
	function ugore_admin_footer () {
		$site_title = get_bloginfo( 'name' );
		$footer_text = array(
			'GitHub:&nbsp;<a href="https://github.com/ugore-school" target="_blank">https://github.com/ugore-school</a>',
			'Поддержка:&nbsp;<a href="https://t.me/ProjectSoft" target="_blank">ProjectSoft</a> aka Чернышёв Андрей',
			'Тел.:&nbsp;<a href="tel:+79376445464" target="_blank">+7(937)644-54-64</a>',
			'Email:&nbsp;<a href="mailto:projectsoft2009@yandex.ru?subject=Проблемы с сайтом ' . site_name() . '">projectsoft2009@yandex.ru</a>'
		);
		return implode( ' 🛠 ', $footer_text);
	}
	 
	add_filter('admin_footer_text', 'ugore_admin_footer');
	//
	remove_action( 'do_feed_rdf',  'do_feed_rdf',  10, 1 );
	remove_action( 'do_feed_rss',  'do_feed_rss',  10, 1 );
	// remove_action( 'do_feed_rss2', 'do_feed_rss2', 10, 1 );
	remove_action( 'do_feed_atom', 'do_feed_atom', 10, 1 );
	
	//add_filter('get_site_icon_url', function() {
	//	return false;
	//});
	
	//
	add_action( 'wp', function(){
		//add_filter( 'the_content_feed', 'wp_staticize_emoji' );

		remove_action('wp_head', 'parent_post_rel_link', 10, 0); // prev link
		remove_action('wp_head', 'start_post_rel_link', 10, 0); // start link
		remove_action('wp_head', 'wp_generator');
		remove_action('wp_head', 'feed_links_extra', 3);
		// remove_action('wp_head', 'feed_links', 2);
		remove_action('wp_head', 'rsd_link');

		remove_action('wp_head', 'wlwmanifest_link');
		remove_action('wp_head', 'index_rel_link');
		remove_action('wp_head', 'adjacent_posts_rel_link', 10, 0);
		remove_action('wp_head', 'wp_oembed_add_discovery_links');

		remove_action('wp_head', 'rel_canonical');
		remove_action('wp_head', 'rest_output_link_wp_head');

		// Emoji
		remove_action('wp_print_styles',              'print_emoji_styles');
		remove_action('admin_print_styles',           'print_emoji_styles');
		remove_action('admin_print_scripts',          'print_emoji_detection_script');
		remove_action('wp_head',                      'print_emoji_detection_script');
		remove_action('enqueue_embed_scripts',        'wp_enqueue_emoji_styles');
		remove_action('wp_enqueue_scripts',           'wp_enqueue_emoji_styles');
		// remove_action('template_redirect',            'rest_output_link_header', 11, 0);
		remove_filter('wp_mail',                      'wp_staticize_emoji_for_email');
		remove_filter('the_content_feed',             'wp_staticize_emoji');
		remove_filter('comment_text_rss',             'wp_staticize_emoji');
	});

	add_action( 'wp_head', 'wpschool_insert_header', 1 );
	add_action( 'admin_head', 'wpschool_insert_header', 1 );
	//
	require_once(dirname(__FILE__) . '/Video.php');
	// require_once(dirname(__FILE__) . '/WpRunClass.php');
	require_once(dirname(__FILE__) . '/RegisterStyleScript.php');
	require_once(dirname(__FILE__) . '/YandexFormCode.php');
	require_once(dirname(__FILE__) . '/GalleryShortCode.php');
	require_once(dirname(__FILE__) . '/VideoShortCode.php');
	require_once(dirname(__FILE__) . '/WpEmbededRun.php');
	require_once(dirname(__FILE__) . '/WpBashBoardWidgets.php');
	
}

// Add custom stylesheet to TinyMCE editor
if ( ! function_exists('tdav_css') ) {
    function tdav_css($wp) {
    $wp .= ',' . get_bloginfo('stylesheet_directory') . '/editor-style.css';
        return $wp;
    }
}
add_filter( 'mce_css', 'tdav_css' );

run_ugore();

// Собственный RSS
// add_action('init', 'customRSS');
// function customRSS(){
// 	add_feed('rssfeed', 'customRSSFunc');
// }
// function customRSSFunc(){
// 	// load_template( dirname( __FILE__ ) . '/rss.php' );
// 	include(dirname( __FILE__ ) . '/rss.php');
// }
