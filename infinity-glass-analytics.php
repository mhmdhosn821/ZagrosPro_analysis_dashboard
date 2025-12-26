<?php
/**
 * Plugin Name: Infinity Glass Analytics
 * Plugin URI: https://github.com/mhmdhosn821/ZagrosPro_analysis_dashboard
 * Description: A premium analytics dashboard with Glassmorphism UI, supporting Looker Studio and Microsoft Clarity with extreme optionality and stability.
 * Version: 1.0.0
 * Author: ZagrosPro
 * Author URI: https://github.com/mhmdhosn821
 * Text Domain: infinity-glass-analytics
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main Plugin Class
 */
class Infinity_Glass_Analytics {

	/**
	 * Constructor
	 */
	public function __construct() {
		// Admin hooks
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );

		// Frontend hooks
		add_shortcode( 'infinity_glass', array( $this, 'render_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_assets' ) );
	}

	/**
	 * Add admin menu page
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'Infinity Glass Analytics', 'infinity-glass-analytics' ),
			__( 'Glass Analytics', 'infinity-glass-analytics' ),
			'manage_options',
			'infinity-glass-analytics',
			array( $this, 'render_admin_page' ),
			'dashicons-chart-area',
			30
		);
	}

	/**
	 * Register plugin settings
	 */
	public function register_settings() {
		// Data Sources Settings
		register_setting( 'iga_data_sources', 'iga_general_url', array( 'sanitize_callback' => 'esc_url_raw' ) );
		register_setting( 'iga_data_sources', 'iga_general_tab_label', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => 'گزارش جامع' ) );
		register_setting( 'iga_data_sources', 'iga_live_url', array( 'sanitize_callback' => 'esc_url_raw' ) );
		register_setting( 'iga_data_sources', 'iga_live_tab_label', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => 'رصد زنده' ) );
		register_setting( 'iga_data_sources', 'iga_fallback_mode', array( 'sanitize_callback' => 'absint', 'default' => 0 ) );

		// Glass Physics Settings
		register_setting( 'iga_glass_physics', 'iga_glass_opacity', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => '0.8' ) );
		register_setting( 'iga_glass_physics', 'iga_glass_blur', array( 'sanitize_callback' => 'absint', 'default' => '20' ) );
		register_setting( 'iga_glass_physics', 'iga_glass_tint', array( 'sanitize_callback' => 'sanitize_hex_color', 'default' => '#ffffff' ) );
		register_setting( 'iga_glass_physics', 'iga_border_radius', array( 'sanitize_callback' => 'absint', 'default' => '20' ) );

		// Dimensions Settings
		register_setting( 'iga_dimensions', 'iga_dash_height', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => '85vh' ) );
		register_setting( 'iga_dimensions', 'iga_dash_width', array( 'sanitize_callback' => 'sanitize_text_field', 'default' => '100%' ) );
	}

	/**
	 * Enqueue admin assets
	 */
	public function enqueue_admin_assets( $hook ) {
		if ( 'toplevel_page_infinity-glass-analytics' !== $hook ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );
		wp_enqueue_script( 'wp-color-picker' );
	}

	/**
	 * Render admin settings page
	 */
	public function render_admin_page() {
		$active_tab = isset( $_GET['tab'] ) ? sanitize_key( $_GET['tab'] ) : 'data_sources';
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Infinity Glass Analytics', 'infinity-glass-analytics' ); ?></h1>
			
			<h2 class="nav-tab-wrapper">
				<a href="?page=infinity-glass-analytics&tab=data_sources" class="nav-tab <?php echo $active_tab === 'data_sources' ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Data Sources', 'infinity-glass-analytics' ); ?>
				</a>
				<a href="?page=infinity-glass-analytics&tab=glass_physics" class="nav-tab <?php echo $active_tab === 'glass_physics' ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Glass Physics', 'infinity-glass-analytics' ); ?>
				</a>
				<a href="?page=infinity-glass-analytics&tab=dimensions" class="nav-tab <?php echo $active_tab === 'dimensions' ? 'nav-tab-active' : ''; ?>">
					<?php esc_html_e( 'Dimensions', 'infinity-glass-analytics' ); ?>
				</a>
			</h2>

			<form method="post" action="options.php">
				<?php
				if ( $active_tab === 'data_sources' ) {
					settings_fields( 'iga_data_sources' );
					$this->render_data_sources_tab();
				} elseif ( $active_tab === 'glass_physics' ) {
					settings_fields( 'iga_glass_physics' );
					$this->render_glass_physics_tab();
				} elseif ( $active_tab === 'dimensions' ) {
					settings_fields( 'iga_dimensions' );
					$this->render_dimensions_tab();
				}
				submit_button();
				?>
			</form>
		</div>

		<style>
			.iga-admin-section {
				background: #fff;
				padding: 20px;
				margin: 20px 0;
				border-radius: 8px;
				box-shadow: 0 1px 3px rgba(0,0,0,0.1);
			}
			.iga-admin-field {
				margin-bottom: 20px;
			}
			.iga-admin-field label {
				display: block;
				font-weight: 600;
				margin-bottom: 5px;
			}
			.iga-admin-field input[type="text"],
			.iga-admin-field input[type="url"],
			.iga-admin-field input[type="number"] {
				width: 100%;
				max-width: 600px;
			}
			.iga-admin-field input[type="range"] {
				width: 100%;
				max-width: 400px;
			}
			.iga-range-value {
				display: inline-block;
				margin-left: 10px;
				font-weight: bold;
				color: #0073aa;
			}
		</style>

		<script>
		jQuery(document).ready(function($) {
			// Color picker
			$('.iga-color-picker').wpColorPicker();

			// Range slider live update
			$('input[type="range"]').on('input', function() {
				$(this).next('.iga-range-value').text($(this).val());
			});
		});
		</script>
		<?php
	}

	/**
	 * Render Data Sources tab
	 */
	private function render_data_sources_tab() {
		$general_url = get_option( 'iga_general_url', '' );
		$general_tab_label = get_option( 'iga_general_tab_label', 'گزارش جامع' );
		$live_url = get_option( 'iga_live_url', '' );
		$live_tab_label = get_option( 'iga_live_tab_label', 'رصد زنده' );
		$fallback_mode = get_option( 'iga_fallback_mode', 0 );
		?>
		<div class="iga-admin-section">
			<h2><?php esc_html_e( 'Data Sources Configuration', 'infinity-glass-analytics' ); ?></h2>
			
			<div class="iga-admin-field">
				<label for="iga_general_url"><?php esc_html_e( 'لینک امبد گزارش جامع / Looker Studio', 'infinity-glass-analytics' ); ?></label>
				<input type="url" id="iga_general_url" name="iga_general_url" value="<?php echo esc_attr( $general_url ); ?>" placeholder="https://..." />
			</div>

			<div class="iga-admin-field">
				<label for="iga_general_tab_label"><?php esc_html_e( 'General Tab Label', 'infinity-glass-analytics' ); ?></label>
				<input type="text" id="iga_general_tab_label" name="iga_general_tab_label" value="<?php echo esc_attr( $general_tab_label ); ?>" />
			</div>

			<div class="iga-admin-field">
				<label for="iga_live_url"><?php esc_html_e( 'لینک لایو / Microsoft Clarity', 'infinity-glass-analytics' ); ?></label>
				<input type="url" id="iga_live_url" name="iga_live_url" value="<?php echo esc_attr( $live_url ); ?>" placeholder="https://..." />
			</div>

			<div class="iga-admin-field">
				<label for="iga_live_tab_label"><?php esc_html_e( 'Live Tab Label', 'infinity-glass-analytics' ); ?></label>
				<input type="text" id="iga_live_tab_label" name="iga_live_tab_label" value="<?php echo esc_attr( $live_tab_label ); ?>" />
			</div>

			<div class="iga-admin-field">
				<label>
					<input type="checkbox" id="iga_fallback_mode" name="iga_fallback_mode" value="1" <?php checked( $fallback_mode, 1 ); ?> />
					<?php esc_html_e( 'نمایش دکمه جایگزین در صورت مسدود شدن آیفریم', 'infinity-glass-analytics' ); ?>
				</label>
			</div>
		</div>
		<?php
	}

	/**
	 * Render Glass Physics tab
	 */
	private function render_glass_physics_tab() {
		$glass_opacity = get_option( 'iga_glass_opacity', '0.8' );
		$glass_blur = get_option( 'iga_glass_blur', '20' );
		$glass_tint = get_option( 'iga_glass_tint', '#ffffff' );
		$border_radius = get_option( 'iga_border_radius', '20' );
		?>
		<div class="iga-admin-section">
			<h2><?php esc_html_e( 'Glass Physics & Visuals', 'infinity-glass-analytics' ); ?></h2>
			
			<div class="iga-admin-field">
				<label for="iga_glass_opacity"><?php esc_html_e( 'Glass Opacity', 'infinity-glass-analytics' ); ?></label>
				<input type="range" id="iga_glass_opacity" name="iga_glass_opacity" min="0.1" max="1.0" step="0.05" value="<?php echo esc_attr( $glass_opacity ); ?>" />
				<span class="iga-range-value"><?php echo esc_html( $glass_opacity ); ?></span>
			</div>

			<div class="iga-admin-field">
				<label for="iga_glass_blur"><?php esc_html_e( 'Glass Blur (px)', 'infinity-glass-analytics' ); ?></label>
				<input type="range" id="iga_glass_blur" name="iga_glass_blur" min="0" max="40" step="1" value="<?php echo esc_attr( $glass_blur ); ?>" />
				<span class="iga-range-value"><?php echo esc_html( $glass_blur ); ?>px</span>
			</div>

			<div class="iga-admin-field">
				<label for="iga_glass_tint"><?php esc_html_e( 'Glass Tint Color', 'infinity-glass-analytics' ); ?></label>
				<input type="text" id="iga_glass_tint" name="iga_glass_tint" value="<?php echo esc_attr( $glass_tint ); ?>" class="iga-color-picker" />
			</div>

			<div class="iga-admin-field">
				<label for="iga_border_radius"><?php esc_html_e( 'Border Radius (px)', 'infinity-glass-analytics' ); ?></label>
				<input type="number" id="iga_border_radius" name="iga_border_radius" min="0" max="50" value="<?php echo esc_attr( $border_radius ); ?>" />
			</div>
		</div>
		<?php
	}

	/**
	 * Render Dimensions tab
	 */
	private function render_dimensions_tab() {
		$dash_height = get_option( 'iga_dash_height', '85vh' );
		$dash_width = get_option( 'iga_dash_width', '100%' );
		?>
		<div class="iga-admin-section">
			<h2><?php esc_html_e( 'Dashboard Dimensions', 'infinity-glass-analytics' ); ?></h2>
			
			<div class="iga-admin-field">
				<label for="iga_dash_height"><?php esc_html_e( 'Dashboard Height', 'infinity-glass-analytics' ); ?></label>
				<input type="text" id="iga_dash_height" name="iga_dash_height" value="<?php echo esc_attr( $dash_height ); ?>" placeholder="85vh" />
				<p class="description"><?php esc_html_e( 'e.g., 85vh, 800px, 100%', 'infinity-glass-analytics' ); ?></p>
			</div>

			<div class="iga-admin-field">
				<label for="iga_dash_width"><?php esc_html_e( 'Dashboard Width', 'infinity-glass-analytics' ); ?></label>
				<input type="text" id="iga_dash_width" name="iga_dash_width" value="<?php echo esc_attr( $dash_width ); ?>" placeholder="100%" />
				<p class="description"><?php esc_html_e( 'e.g., 100%, 1200px, 90vw', 'infinity-glass-analytics' ); ?></p>
			</div>
		</div>
		<?php
	}

	/**
	 * Enqueue frontend assets
	 */
	public function enqueue_frontend_assets() {
		// Enqueue Vazir font from a reliable CDN
		wp_enqueue_style( 'vazir-font', 'https://cdn.jsdelivr.net/gh/rastikerdar/vazir-font@v30.1.0/dist/font-face.css', array(), '30.1.0' );
	}

	/**
	 * Render shortcode [infinity_glass]
	 */
	public function render_shortcode( $atts ) {
		$general_url = get_option( 'iga_general_url', '' );
		$general_tab_label = get_option( 'iga_general_tab_label', 'گزارش جامع' );
		$live_url = get_option( 'iga_live_url', '' );
		$live_tab_label = get_option( 'iga_live_tab_label', 'رصد زنده' );
		$fallback_mode = get_option( 'iga_fallback_mode', 0 );

		$glass_opacity = get_option( 'iga_glass_opacity', '0.8' );
		$glass_blur = get_option( 'iga_glass_blur', '20' );
		$glass_tint = get_option( 'iga_glass_tint', '#ffffff' );
		$border_radius = get_option( 'iga_border_radius', '20' );

		$dash_height = get_option( 'iga_dash_height', '85vh' );
		$dash_width = get_option( 'iga_dash_width', '100%' );

		// Convert hex to rgba
		$rgba_color = $this->hex2rgba( $glass_tint, $glass_opacity );

		// Check if URLs are empty
		if ( empty( $general_url ) && empty( $live_url ) ) {
			return $this->render_empty_state();
		}

		ob_start();
		?>
		<div class="infinity-glass-container" id="igaContainer">
			<style>
				:root {
					--iga-glass-bg: <?php echo esc_attr( $rgba_color ); ?>;
					--iga-glass-blur: <?php echo esc_attr( $glass_blur ); ?>px;
					--iga-border-radius: <?php echo esc_attr( $border_radius ); ?>px;
					--iga-dash-height: <?php echo esc_attr( $dash_height ); ?>;
					--iga-dash-width: <?php echo esc_attr( $dash_width ); ?>;
				}

				.infinity-glass-container {
					font-family: 'Vazir', 'Tahoma', sans-serif;
					direction: rtl;
					width: var(--iga-dash-width);
					max-width: 100%;
					margin: 0 auto;
					padding: 20px;
					box-sizing: border-box;
				}

				.iga-dashboard {
					background: var(--iga-glass-bg);
					backdrop-filter: blur(var(--iga-glass-blur));
					-webkit-backdrop-filter: blur(var(--iga-glass-blur));
					border-radius: var(--iga-border-radius);
					border: 1px solid rgba(255, 255, 255, 0.3);
					box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
					overflow: hidden;
					position: relative;
				}

				.iga-header {
					display: flex;
					justify-content: space-between;
					align-items: center;
					padding: 15px 20px;
					background: rgba(255, 255, 255, 0.1);
					border-bottom: 1px solid rgba(255, 255, 255, 0.2);
				}

				.iga-tabs {
					display: flex;
					gap: 10px;
					background: rgba(0, 0, 0, 0.1);
					padding: 5px;
					border-radius: 50px;
				}

				.iga-tab-btn {
					padding: 10px 25px;
					border: none;
					background: transparent;
					color: #333;
					font-family: 'Vazir', 'Tahoma', sans-serif;
					font-size: 14px;
					font-weight: 600;
					cursor: pointer;
					border-radius: 50px;
					transition: all 0.3s ease;
					white-space: nowrap;
				}

				.iga-tab-btn.active {
					background: rgba(255, 255, 255, 0.9);
					box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
				}

				.iga-tab-btn:hover {
					background: rgba(255, 255, 255, 0.7);
				}

				.iga-fullscreen-btn {
					padding: 10px 20px;
					border: none;
					background: rgba(255, 255, 255, 0.2);
					color: #333;
					font-family: 'Vazir', 'Tahoma', sans-serif;
					font-size: 14px;
					font-weight: 600;
					cursor: pointer;
					border-radius: 8px;
					transition: all 0.3s ease;
					backdrop-filter: blur(10px);
				}

				.iga-fullscreen-btn:hover {
					background: rgba(255, 255, 255, 0.4);
					transform: translateY(-2px);
				}

				.iga-content {
					height: var(--iga-dash-height);
					position: relative;
				}

				.iga-iframe-wrapper {
					display: none;
					width: 100%;
					height: 100%;
				}

				.iga-iframe-wrapper.active {
					display: block;
				}

				.iga-iframe {
					width: 100%;
					height: 100%;
					border: none;
				}

				.iga-fallback {
					display: none;
					padding: 20px;
					text-align: center;
				}

				.iga-fallback.active {
					display: block;
				}

				.iga-fallback-btn {
					display: inline-block;
					padding: 12px 30px;
					background: rgba(255, 255, 255, 0.9);
					color: #333;
					text-decoration: none;
					border-radius: 8px;
					font-family: 'Vazir', 'Tahoma', sans-serif;
					font-weight: 600;
					transition: all 0.3s ease;
					box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
				}

				.iga-fallback-btn:hover {
					transform: translateY(-2px);
					box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
				}

				.infinity-glass-container.fullscreen {
					position: fixed;
					top: 0;
					left: 0;
					right: 0;
					bottom: 0;
					width: 100vw;
					height: 100vh;
					z-index: 99999;
					padding: 0;
					margin: 0;
				}

				.infinity-glass-container.fullscreen .iga-dashboard {
					border-radius: 0;
					height: 100vh;
				}

				.infinity-glass-container.fullscreen .iga-content {
					height: calc(100vh - 60px);
				}
			</style>

			<div class="iga-dashboard">
				<div class="iga-header">
					<div class="iga-tabs">
						<?php if ( ! empty( $general_url ) ) : ?>
						<button class="iga-tab-btn active" data-tab="general">
							<?php echo esc_html( $general_tab_label ); ?>
						</button>
						<?php endif; ?>
						<?php if ( ! empty( $live_url ) ) : ?>
						<button class="iga-tab-btn" data-tab="live">
							<?php echo esc_html( $live_tab_label ); ?>
						</button>
						<?php endif; ?>
					</div>
					<button class="iga-fullscreen-btn" id="igaFullscreenBtn">
						<span class="fullscreen-icon">⛶</span> تمام صفحه
					</button>
				</div>

				<div class="iga-content">
					<?php if ( ! empty( $general_url ) ) : ?>
					<div class="iga-iframe-wrapper active" id="igaGeneralWrapper">
						<iframe 
							class="iga-iframe" 
							src="<?php echo esc_url( $general_url ); ?>"
							sandbox="allow-scripts allow-same-origin allow-popups allow-forms allow-popups-to-escape-sandbox"
							loading="lazy"
						></iframe>
						<?php if ( $fallback_mode ) : ?>
						<div class="iga-fallback">
							<a href="<?php echo esc_url( $general_url ); ?>" target="_blank" class="iga-fallback-btn">
								باز کردن در پنجره جدید
							</a>
						</div>
						<?php endif; ?>
					</div>
					<?php endif; ?>

					<?php if ( ! empty( $live_url ) ) : ?>
					<div class="iga-iframe-wrapper" id="igaLiveWrapper">
						<iframe 
							class="iga-iframe" 
							id="igaLiveIframe"
							data-src="<?php echo esc_url( $live_url ); ?>"
							sandbox="allow-scripts allow-same-origin allow-popups allow-forms allow-popups-to-escape-sandbox"
						></iframe>
						<?php if ( $fallback_mode ) : ?>
						<div class="iga-fallback">
							<a href="<?php echo esc_url( $live_url ); ?>" target="_blank" class="iga-fallback-btn">
								باز کردن در پنجره جدید
							</a>
						</div>
						<?php endif; ?>
					</div>
					<?php endif; ?>
				</div>
			</div>

			<script>
			(function() {
				const container = document.getElementById('igaContainer');
				const tabButtons = container.querySelectorAll('.iga-tab-btn');
				const generalWrapper = document.getElementById('igaGeneralWrapper');
				const liveWrapper = document.getElementById('igaLiveWrapper');
				const liveIframe = document.getElementById('igaLiveIframe');
				const fullscreenBtn = document.getElementById('igaFullscreenBtn');

				let liveLoaded = false;

				// Tab switching with lazy loading
				tabButtons.forEach(btn => {
					btn.addEventListener('click', function() {
						const targetTab = this.getAttribute('data-tab');

						// Update active button
						tabButtons.forEach(b => b.classList.remove('active'));
						this.classList.add('active');

						// Show/hide content
						if (targetTab === 'general' && generalWrapper) {
							generalWrapper.classList.add('active');
							if (liveWrapper) liveWrapper.classList.remove('active');
						} else if (targetTab === 'live' && liveWrapper) {
							liveWrapper.classList.add('active');
							if (generalWrapper) generalWrapper.classList.remove('active');

							// Lazy load live iframe
							if (!liveLoaded && liveIframe) {
								const dataSrc = liveIframe.getAttribute('data-src');
								if (dataSrc) {
									liveIframe.setAttribute('src', dataSrc);
									liveLoaded = true;
								}
							}
						}
					});
				});

				// Fullscreen toggle
				if (fullscreenBtn) {
					fullscreenBtn.addEventListener('click', function() {
						if (container.classList.contains('fullscreen')) {
							container.classList.remove('fullscreen');
							this.innerHTML = '<span class="fullscreen-icon">⛶</span> تمام صفحه';
						} else {
							container.classList.add('fullscreen');
							this.innerHTML = '<span class="fullscreen-icon">⛶</span> خروج از تمام صفحه';
						}
					});
				}

				// Fallback mode - show fallback button if iframe fails to load
				<?php if ( $fallback_mode ) : ?>
				const iframes = container.querySelectorAll('.iga-iframe');
				iframes.forEach(iframe => {
					iframe.addEventListener('error', function() {
						const wrapper = this.closest('.iga-iframe-wrapper');
						if (wrapper) {
							const fallback = wrapper.querySelector('.iga-fallback');
							if (fallback) {
								fallback.classList.add('active');
								this.style.display = 'none';
							}
						}
					});
				});
				<?php endif; ?>
			})();
			</script>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Render empty state when no URLs are configured
	 */
	private function render_empty_state() {
		$settings_url = admin_url( 'admin.php?page=infinity-glass-analytics' );
		ob_start();
		?>
		<div class="infinity-glass-empty-state">
			<style>
				.infinity-glass-empty-state {
					font-family: 'Vazir', 'Tahoma', sans-serif;
					direction: rtl;
					text-align: center;
					padding: 60px 20px;
					background: rgba(255, 255, 255, 0.7);
					backdrop-filter: blur(20px);
					-webkit-backdrop-filter: blur(20px);
					border-radius: 20px;
					border: 1px solid rgba(255, 255, 255, 0.3);
					box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
					max-width: 600px;
					margin: 40px auto;
				}

				.iga-empty-icon {
					font-size: 64px;
					margin-bottom: 20px;
					opacity: 0.5;
				}

				.iga-empty-title {
					font-size: 24px;
					font-weight: 600;
					margin-bottom: 15px;
					color: #333;
				}

				.iga-empty-text {
					font-size: 16px;
					color: #666;
					margin-bottom: 30px;
					line-height: 1.6;
				}

				.iga-empty-btn {
					display: inline-block;
					padding: 12px 30px;
					background: rgba(0, 123, 255, 0.9);
					color: #fff;
					text-decoration: none;
					border-radius: 8px;
					font-weight: 600;
					transition: all 0.3s ease;
					box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
				}

				.iga-empty-btn:hover {
					transform: translateY(-2px);
					box-shadow: 0 6px 16px rgba(0, 123, 255, 0.4);
					color: #fff;
				}
			</style>

			<div class="iga-empty-icon">📊</div>
			<h2 class="iga-empty-title">پنل تحلیلی شیشه‌ای نامحدود</h2>
			<p class="iga-empty-text">
				هنوز هیچ آدرس داشبوردی تنظیم نشده است.<br>
				لطفاً ابتدا به بخش تنظیمات رفته و لینک‌های Looker Studio یا Microsoft Clarity خود را اضافه کنید.
			</p>
			<a href="<?php echo esc_url( $settings_url ); ?>" class="iga-empty-btn">
				رفتن به تنظیمات
			</a>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Convert hex color to rgba
	 *
	 * @param string $hex Hex color code
	 * @param float $opacity Opacity value
	 * @return string RGBA color string
	 */
	private function hex2rgba( $hex, $opacity = 1.0 ) {
		$hex = str_replace( '#', '', $hex );

		if ( strlen( $hex ) === 3 ) {
			$r = hexdec( substr( $hex, 0, 1 ) . substr( $hex, 0, 1 ) );
			$g = hexdec( substr( $hex, 1, 1 ) . substr( $hex, 1, 1 ) );
			$b = hexdec( substr( $hex, 2, 1 ) . substr( $hex, 2, 1 ) );
		} else {
			$r = hexdec( substr( $hex, 0, 2 ) );
			$g = hexdec( substr( $hex, 2, 2 ) );
			$b = hexdec( substr( $hex, 4, 2 ) );
		}

		return "rgba($r, $g, $b, $opacity)";
	}
}

// Initialize the plugin
new Infinity_Glass_Analytics();
