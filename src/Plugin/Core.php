<?php
/**
 * Extension plugin core base.
 *
 * @package PopupMaker\ExtensionFramework
 */

namespace PopupMaker\ExtensionFramework\Plugin;

use PopupMaker\ExtensionFramework\Controllers\Assets;
use PopupMaker\ExtensionFramework\Services\License;

defined( 'ABSPATH' ) || exit;

/**
 * Base container for standalone Popup Maker extensions.
 */
abstract class Core extends \PopupMaker\Plugin\Extension {

	/**
	 * Constructor.
	 *
	 * @param array<string, mixed> $config Plugin config.
	 */
	public function __construct( $config ) {
		parent::__construct( $config );

		add_filter( 'pum_enabled_extensions', [ $this, 'register_extension' ] );
		add_filter( 'popup_maker/legacy_extension_catalog', [ $this, 'register_pro_feature_metadata' ] );
		add_action( 'init', [ $this, 'load_textdomain' ] );

		$this->get( 'license' )->init();
	}

	/**
	 * Register shared framework services.
	 *
	 * @return void
	 */
	public function register_services() {
		$this->set(
			'license',
			function () {
				return new License( $this );
			}
		);
	}

	/**
	 * Framework + extension controllers.
	 *
	 * @return array<string, \PopupMaker\Interfaces\Controller>
	 */
	protected function registered_controllers() {
		return array_merge(
			$this->framework_controllers(),
			$this->extension_controllers()
		);
	}

	/**
	 * Shared framework controllers.
	 *
	 * @return array<string, \PopupMaker\Interfaces\Controller>
	 */
	protected function framework_controllers() {
		return [
			'Assets' => new Assets( $this ),
		];
	}

	/**
	 * Extension-specific controllers.
	 *
	 * @return array<string, \PopupMaker\Interfaces\Controller>
	 */
	abstract protected function extension_controllers();

	/**
	 * Register extension with core.
	 *
	 * @param array<string, mixed> $extensions Extensions.
	 * @return array<string, mixed>
	 */
	public function register_extension( $extensions ) {
		$extensions[ $this->get( 'slug' ) ] = true;

		return $extensions;
	}

	/**
	 * Register local feature metadata for Core-owned Legacy to Pro guidance.
	 *
	 * The framework intentionally does not render offers. Core supplies the
	 * bundled backwards-compatibility catalog and remains the sole renderer and
	 * decision-maker. This registration only enhances Core's local identifiers
	 * when an updated extension is available.
	 *
	 * @param array<string,array<string,mixed>> $catalog Core catalog.
	 * @return array<string,array<string,mixed>>
	 */
	public function register_pro_feature_metadata( $catalog ) {
		if ( ! is_array( $catalog ) ) {
			$catalog = [];
		}

		if ( ! $this->offsetExists( 'pro_feature' ) || false === $this->get( 'pro_feature' ) ) {
			return $catalog;
		}

		$config       = (array) $this->get( 'pro_feature' );
		$slug         = sanitize_key( isset( $config['slug'] ) ? $config['slug'] : $this->get( 'slug' ) );
		$feature_name = isset( $config['feature_name'] )
			? trim( wp_strip_all_tags( (string) $config['feature_name'] ) )
			: trim( wp_strip_all_tags( (string) $this->get( 'name' ) ) );

		if ( '' === $slug || '' === $feature_name ) {
			return $catalog;
		}

		$record = isset( $catalog[ $slug ] ) && is_array( $catalog[ $slug ] )
			? $catalog[ $slug ]
			: [];

		$record['feature_name'] = $feature_name;
		$record['priority']     = isset( $config['priority'] )
			? (int) $config['priority']
			: (int) ( $record['priority'] ?? 50 );

		$arrays = [
			'plugin_basenames'   => array_merge(
				[ (string) $this->get( 'basename' ) ],
				(array) ( $config['plugin_basenames'] ?? [] )
			),
			'license_shortnames' => array_merge(
				[ $this->get_license_shortname( (string) $this->get( 'name' ) ) ],
				(array) ( $config['license_shortnames'] ?? [] )
			),
			'classes'            => (array) ( $config['classes'] ?? [] ),
			'constants'          => (array) ( $config['constants'] ?? [] ),
		];

		foreach ( $arrays as $key => $values ) {
			$record[ $key ] = array_values(
				array_unique(
					array_filter(
						array_merge( (array) ( $record[ $key ] ?? [] ), $values ),
						'is_string'
					)
				)
			);
		}

		$catalog[ $slug ] = $record;

		return $catalog;
	}

	/**
	 * Build the historical Core extension-license option prefix.
	 *
	 * @param string $item_name Extension/EDD item name.
	 * @return string
	 */
	private function get_license_shortname( $item_name ) {
		$normalized = preg_replace(
			'/[^a-zA-Z0-9_\s]/',
			'',
			str_replace( ' ', '_', strtolower( $item_name ) )
		);

		return 'popmake_' . (string) $normalized;
	}

	/**
	 * Load text domain.
	 *
	 * @return void
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			$this->get( 'text_domain' ),
			false,
			dirname( $this->get( 'basename' ) ) . '/languages'
		);
	}
}
