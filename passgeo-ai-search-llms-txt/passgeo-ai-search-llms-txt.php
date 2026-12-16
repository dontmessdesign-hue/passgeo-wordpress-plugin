<?php
/**
 * Plugin Name:       PassGEO — AI Search, llms.txt & AI Crawler Manager
 * Plugin URI:        https://getpassgeo.com/wordpress-geo-plugin
 * Description:       Serve a spec-compliant /llms.txt, configure dual-policy AI crawler rules in robots.txt (allow ChatGPT Search & Perplexity, optionally block training scrapers), and output clean Organization Schema.org JSON-LD.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            PassGEO
 * Author URI:        https://getpassgeo.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       passgeo-ai-search-llms-txt
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PASSGEO_WP_VERSION', '1.0.0' );
define( 'PASSGEO_WP_OPTION_KEY', 'passgeo_ai_search_settings' );

function passgeo_wp_default_settings() {
	return array(
		'enable_llms_txt'     => 1,
		'custom_llms_txt'     => '',
		'enable_ai_robots'    => 1,
		'block_training_bots' => 1,
		'enable_org_schema'   => 1,
		'org_description'     => get_bloginfo( 'description' ),
		'same_as_urls'        => '',
	);
}

function passgeo_wp_get_settings() {
	$saved = get_option( PASSGEO_WP_OPTION_KEY, array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return wp_parse_args( $saved, passgeo_wp_default_settings() );
}

function passgeo_wp_register_rewrite() {
	add_rewrite_rule( '^llms\.txt$', 'index.php?passgeo_llms_txt=1', 'top' );
}
add_action( 'init', 'passgeo_wp_register_rewrite' );

function passgeo_wp_query_vars( $vars ) {
	$vars[] = 'passgeo_llms_txt';
	return $vars;
}
add_filter( 'query_vars', 'passgeo_wp_query_vars' );

function passgeo_wp_activate() {
	passgeo_wp_register_rewrite();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'passgeo_wp_activate' );

function passgeo_wp_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'passgeo_wp_deactivate' );

function passgeo_wp_generate_default_llms_txt() {
	$site_name = wp_strip_all_tags( get_bloginfo( 'name' ) );
	$tagline   = wp_strip_all_tags( get_bloginfo( 'description' ) );
	$home_url  = home_url( '/' );

	if ( '' === $tagline ) {
		$tagline = sprintf( 'Official website for %s.', $site_name );
	}

	$lines   = array();
	$lines[] = '# ' . $site_name;
	$lines[] = '';
	$lines[] = '> ' . $tagline;
	$lines[] = '';
	$lines[] = '## Key Pages';
	$lines[] = '';
	$lines[] = '- [Homepage](' . esc_url_raw( $home_url ) . ')';

	$pages = get_pages(
		array(
			'sort_column' => 'menu_order,post_title',
			'post_status' => 'publish',
			'number'      => 15,
		)
	);

	if ( is_array( $pages ) ) {
		foreach ( $pages as $page ) {
			$permalink = get_permalink( $page->ID );
			$title     = wp_strip_all_tags( get_the_title( $page->ID ) );
			if ( $permalink && $title && untrailingslashit( $permalink ) !== untrailingslashit( $home_url ) ) {
				$lines[] = '- [' . $title . '](' . esc_url_raw( $permalink ) . ')';
			}
		}
	}

	$recent_posts = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 10,
			'orderby'        => 'date',
			'order'          => 'DESC',
		)
	);

	if ( is_array( $recent_posts ) && ! empty( $recent_posts ) ) {
		$lines[] = '';
		$lines[] = '## Recent Articles';
		$lines[] = '';
		foreach ( $recent_posts as $post_item ) {
			$permalink = get_permalink( $post_item->ID );
			$title     = wp_strip_all_tags( get_the_title( $post_item->ID ) );
			if ( $permalink && $title ) {
				$lines[] = '- [' . $title . '](' . esc_url_raw( $permalink ) . ')';
			}
		}
	}

	$lines[] = '';
	$lines[] = '## Canonical Reference';
	$lines[] = '';
	$lines[] = '- Website: ' . esc_url_raw( $home_url );
	$lines[] = '- Sitemap: ' . esc_url_raw( home_url( '/wp-sitemap.xml' ) );
	$lines[] = '';

	return implode( "\n", $lines );
}

function passgeo_wp_serve_llms_txt() {
	$is_llms_query = (int) get_query_var( 'passgeo_llms_txt', 0 ) === 1;
	$request_path  = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) : '';
	$is_llms_path  = ( '/llms.txt' === $request_path );

	if ( ! $is_llms_query && ! $is_llms_path ) {
		return;
	}

	$settings = passgeo_wp_get_settings();
	if ( empty( $settings['enable_llms_txt'] ) ) {
		return;
	}

	$custom  = trim( (string) $settings['custom_llms_txt'] );
	$content = '' !== $custom ? $custom : passgeo_wp_generate_default_llms_txt();

	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'Cache-Control: public, max-age=3600' );
	header( 'X-Robots-Tag: noindex' );
	echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	exit;
}
add_action( 'template_redirect', 'passgeo_wp_serve_llms_txt', 1 );

function passgeo_wp_filter_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}

	$settings = passgeo_wp_get_settings();
	if ( empty( $settings['enable_ai_robots'] ) ) {
		return $output;
	}

	$rules   = array();
	$rules[] = '';
	$rules[] = '# PassGEO Dual-Policy AI Search Crawler Rules';
	$rules[] = '# Allow AI Search Citation & Live Retrieval Bots';

	$search_bots = array(
		'OAI-SearchBot',
		'ChatGPT-User',
		'PerplexityBot',
		'Perplexity-User',
		'Claude-SearchBot',
		'Claude-User',
		'Google-Extended',
		'Applebot-Extended',
	);

	foreach ( $search_bots as $bot ) {
		$rules[] = 'User-agent: ' . $bot;
		$rules[] = 'Allow: /';
	}

	if ( ! empty( $settings['block_training_bots'] ) ) {
		$rules[] = '';
		$rules[] = '# Block Unpaid Foundation Model Training Scrapers';
		$training_bots = array( 'GPTBot', 'ClaudeBot', 'CCBot', 'Bytespider' );
		foreach ( $training_bots as $bot ) {
			$rules[] = 'User-agent: ' . $bot;
			$rules[] = 'Disallow: /';
		}
	}

	$rules[] = '';
	return rtrim( $output ) . "\n" . implode( "\n", $rules );
}
add_filter( 'robots_txt', 'passgeo_wp_filter_robots_txt', 20, 2 );

function passgeo_wp_output_schema_jsonld() {
	$settings = passgeo_wp_get_settings();
	if ( empty( $settings['enable_org_schema'] ) ) {
		return;
	}

	$home_url    = home_url( '/' );
	$site_name   = wp_strip_all_tags( get_bloginfo( 'name' ) );
	$description = trim( (string) $settings['org_description'] );
	if ( '' === $description ) {
		$description = wp_strip_all_tags( get_bloginfo( 'description' ) );
	}

	$same_as  = array();
	$raw_urls = preg_split( '/\r\n|\r|\n/', (string) $settings['same_as_urls'] );
	if ( is_array( $raw_urls ) ) {
		foreach ( $raw_urls as $line ) {
			$clean = esc_url_raw( trim( $line ) );
			if ( '' !== $clean && 0 === strpos( $clean, 'http' ) ) {
				$same_as[] = $clean;
			}
		}
	}

	$org = array(
		'@type' => 'Organization',
		'@id'   => trailingslashit( $home_url ) . '#organization',
		'name'  => $site_name,
		'url'   => $home_url,
	);

	if ( '' !== $description ) {
		$org['description'] = $description;
	}
	if ( ! empty( $same_as ) ) {
		$org['sameAs'] = array_values( array_unique( $same_as ) );
	}

	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$org,
			array(
				'@type'     => 'WebSite',
				'@id'       => trailingslashit( $home_url ) . '#website',
				'url'       => $home_url,
				'name'      => $site_name,
				'publisher' => array(
					'@id' => trailingslashit( $home_url ) . '#organization',
				),
			),
		),
	);

	echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'passgeo_wp_output_schema_jsonld', 25 );

function passgeo_wp_sanitize_settings( $input ) {
	$input         = is_array( $input ) ? $input : array();
	$clean_same_as = array();
	if ( isset( $input['same_as_urls'] ) ) {
		$lines = preg_split( '/\r\n|\r|\n/', (string) $input['same_as_urls'] );
		if ( is_array( $lines ) ) {
			foreach ( $lines as $line ) {
				$url = esc_url_raw( trim( $line ) );
				if ( '' !== $url ) {
					$clean_same_as[] = $url;
				}
			}
		}
	}

	return array(
		'enable_llms_txt'     => ! empty( $input['enable_llms_txt'] ) ? 1 : 0,
		'custom_llms_txt'     => isset( $input['custom_llms_txt'] ) ? sanitize_textarea_field( $input['custom_llms_txt'] ) : '',
		'enable_ai_robots'    => ! empty( $input['enable_ai_robots'] ) ? 1 : 0,
		'block_training_bots' => ! empty( $input['block_training_bots'] ) ? 1 : 0,
		'enable_org_schema'   => ! empty( $input['enable_org_schema'] ) ? 1 : 0,
		'org_description'     => isset( $input['org_description'] ) ? sanitize_text_field( $input['org_description'] ) : '',
		'same_as_urls'        => implode( "\n", $clean_same_as ),
	);
}

function passgeo_wp_register_admin() {
	register_setting(
		'passgeo_wp_settings_group',
		PASSGEO_WP_OPTION_KEY,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'passgeo_wp_sanitize_settings',
		)
	);

	add_options_page(
		__( 'PassGEO AI Search & llms.txt', 'passgeo-ai-search-llms-txt' ),
		__( 'PassGEO AI Search', 'passgeo-ai-search-llms-txt' ),
		'manage_options',
		'passgeo-ai-search',
		'passgeo_wp_render_settings_page'
	);
}
add_action( 'admin_menu', 'passgeo_wp_register_admin' );

function passgeo_wp_plugin_action_links( $links ) {
	$url = admin_url( 'options-general.php?page=passgeo-ai-search' );
	array_unshift(
		$links,
		'<a href="' . esc_url( $url ) . '">' . esc_html__( 'Settings', 'passgeo-ai-search-llms-txt' ) . '</a>'
	);
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'passgeo_wp_plugin_action_links' );

function passgeo_wp_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$settings     = passgeo_wp_get_settings();
	$llms_url     = home_url( '/llms.txt' );
	$robots_url   = home_url( '/robots.txt' );
	$audit_url    = 'https://getpassgeo.com/?url=' . rawurlencode( home_url( '/' ) );
	$preview_llms = '' !== trim( (string) $settings['custom_llms_txt'] )
		? (string) $settings['custom_llms_txt']
		: passgeo_wp_generate_default_llms_txt();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'PassGEO — AI Search, /llms.txt & AI Crawler Manager', 'passgeo-ai-search-llms-txt' ); ?></h1>
		<p>
			<?php esc_html_e( 'Prepare your WordPress site for ChatGPT Search, Perplexity, and Claude without editing PHP theme files or slowing down your site.', 'passgeo-ai-search-llms-txt' ); ?>
		</p>

		<div style="background:#fff;border:1px solid #dcdcde;border-left:4px solid #4f46e5;padding:14px 18px;margin:16px 0;max-width:860px;">
			<strong><?php esc_html_e( 'Live Endpoints & Verification:', 'passgeo-ai-search-llms-txt' ); ?></strong>
			<p style="margin:6px 0 10px;">
				<a href="<?php echo esc_url( $llms_url ); ?>" target="_blank" rel="noopener noreferrer" class="button"><?php esc_html_e( 'View /llms.txt', 'passgeo-ai-search-llms-txt' ); ?></a>
				<a href="<?php echo esc_url( $robots_url ); ?>" target="_blank" rel="noopener noreferrer" class="button"><?php esc_html_e( 'View /robots.txt', 'passgeo-ai-search-llms-txt' ); ?></a>
				<a href="<?php echo esc_url( $audit_url ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary"><?php esc_html_e( 'Run Free 15s AI Search Audit on PassGEO', 'passgeo-ai-search-llms-txt' ); ?></a>
			</p>
			<p class="description" style="margin:0;">
				<?php esc_html_e( 'Need multi-page /llms-full.txt, FAQPage & Product @graph JSON-LD, or a white-label client PDF report? Run a free scan on getpassgeo.com (optional one-time fix kits, zero subscriptions).', 'passgeo-ai-search-llms-txt' ); ?>
			</p>
		</div>

		<form method="post" action="options.php" style="max-width:860px;">
			<?php settings_fields( 'passgeo_wp_settings_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Serve /llms.txt', 'passgeo-ai-search-llms-txt' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( PASSGEO_WP_OPTION_KEY ); ?>[enable_llms_txt]" value="1" <?php checked( 1, (int) $settings['enable_llms_txt'] ); ?> />
							<?php esc_html_e( 'Automatically serve plain-text Markdown at /llms.txt (prevents HTML soft-404 traps)', 'passgeo-ai-search-llms-txt' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="passgeo-custom-llms"><?php esc_html_e( 'Custom /llms.txt Override (Optional)', 'passgeo-ai-search-llms-txt' ); ?></label>
					</th>
					<td>
						<textarea id="passgeo-custom-llms" name="<?php echo esc_attr( PASSGEO_WP_OPTION_KEY ); ?>[custom_llms_txt]" rows="10" class="large-text code" placeholder="<?php esc_attr_e( 'Leave blank to auto-generate /llms.txt from your published WordPress pages and recent posts.', 'passgeo-ai-search-llms-txt' ); ?>"><?php echo esc_textarea( (string) $settings['custom_llms_txt'] ); ?></textarea>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Dual-Policy AI robots.txt', 'passgeo-ai-search-llms-txt' ); ?></th>
					<td>
						<label style="display:block;margin-bottom:8px;">
							<input type="checkbox" name="<?php echo esc_attr( PASSGEO_WP_OPTION_KEY ); ?>[enable_ai_robots]" value="1" <?php checked( 1, (int) $settings['enable_ai_robots'] ); ?> />
							<?php esc_html_e( 'Explicitly allow AI Search Citation bots (OAI-SearchBot, ChatGPT-User, PerplexityBot, Claude-SearchBot, Google-Extended)', 'passgeo-ai-search-llms-txt' ); ?>
						</label>
						<label style="display:block;">
							<input type="checkbox" name="<?php echo esc_attr( PASSGEO_WP_OPTION_KEY ); ?>[block_training_bots]" value="1" <?php checked( 1, (int) $settings['block_training_bots'] ); ?> />
							<?php esc_html_e( 'Block unpaid foundation model training scrapers (GPTBot, ClaudeBot, CCBot, Bytespider)', 'passgeo-ai-search-llms-txt' ); ?>
						</label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Organization Schema JSON-LD', 'passgeo-ai-search-llms-txt' ); ?></th>
					<td>
						<label style="display:block;margin-bottom:10px;">
							<input type="checkbox" name="<?php echo esc_attr( PASSGEO_WP_OPTION_KEY ); ?>[enable_org_schema]" value="1" <?php checked( 1, (int) $settings['enable_org_schema'] ); ?> />
							<?php esc_html_e( 'Output valid Organization + WebSite Schema.org JSON-LD in <head>', 'passgeo-ai-search-llms-txt' ); ?>
						</label>
						<p>
							<label for="passgeo-org-desc"><strong><?php esc_html_e( 'Concise Brand Summary (40–60 words recommended):', 'passgeo-ai-search-llms-txt' ); ?></strong></label><br />
							<input id="passgeo-org-desc" type="text" class="large-text" name="<?php echo esc_attr( PASSGEO_WP_OPTION_KEY ); ?>[org_description]" value="<?php echo esc_attr( (string) $settings['org_description'] ); ?>" />
						</p>
						<p>
							<label for="passgeo-same-as"><strong><?php esc_html_e( 'Official Entity Profiles (sameAs — one HTTPS URL per line):', 'passgeo-ai-search-llms-txt' ); ?></strong></label><br />
							<textarea id="passgeo-same-as" name="<?php echo esc_attr( PASSGEO_WP_OPTION_KEY ); ?>[same_as_urls]" rows="4" class="large-text code" placeholder="https://www.linkedin.com/company/yourbrand&#10;https://github.com/yourbrand"><?php echo esc_textarea( (string) $settings['same_as_urls'] ); ?></textarea>
						</p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Save PassGEO Settings', 'passgeo-ai-search-llms-txt' ) ); ?>
		</form>

		<div style="max-width:860px;margin-top:24px;">
			<h2><?php esc_html_e( 'Current /llms.txt Output Preview', 'passgeo-ai-search-llms-txt' ); ?></h2>
			<pre style="background:#0f172a;color:#e2e8f0;padding:16px;border-radius:8px;overflow:auto;max-height:320px;"><?php echo esc_html( $preview_llms ); ?></pre>
		</div>
	</div>
	<?php
}
