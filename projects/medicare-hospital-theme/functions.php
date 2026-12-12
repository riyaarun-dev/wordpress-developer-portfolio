<?php
/**
 * MediCare Hospital theme bootstrap.
 *
 * @package MediCareHospital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MEDICARE_VERSION', '1.0.0' );
define( 'MEDICARE_DIR', get_template_directory() );
define( 'MEDICARE_URI', get_template_directory_uri() );

require_once MEDICARE_DIR . '/inc/theme-setup.php';
require_once MEDICARE_DIR . '/inc/post-types.php';
require_once MEDICARE_DIR . '/inc/acf-fields.php';
require_once MEDICARE_DIR . '/inc/customizer.php';
require_once MEDICARE_DIR . '/inc/template-functions.php';
