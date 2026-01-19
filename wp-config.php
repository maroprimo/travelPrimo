<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'primo_travel' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '7EwAtloRX;)i?jE^qOGm{ #dcD7y} %?y54m#yIERao/7e4z$]D4${O!v-)L3e)p' );
define( 'SECURE_AUTH_KEY',  '&mJ`9CH%$O)qL@ML aq136hOcX3UkiJF8H}wB?S>g14G<{ch78`sQb>B1%c]e@_f' );
define( 'LOGGED_IN_KEY',    'llXncF;C4v0r@]/r,NctI=[#5*3WTKyf3W5u_h /wW2rKbAsExaK{gww:hB@fekD' );
define( 'NONCE_KEY',        '8S.{`tuPBfl~@dAYa<9B96<%l/qH%^a<$nPGJ)TD@>tKKX^W4zRN}(#>-=3^|sq4' );
define( 'AUTH_SALT',        'z<(_yV #E-X~&~NV,<V*]c!@a8;.CSRCLb5cDO%`-hzEX3)NMAVrO.wI*AapwHC9' );
define( 'SECURE_AUTH_SALT', '4H+JG8lJH<Crfd{U-]*|6pVW%IU$s7=r#Ra-j<)sHllzDSZ$#iwW:Z6K#Swl?rCh' );
define( 'LOGGED_IN_SALT',   'DG5w!WzwLA5Yu4C)1VxKV{Z#003Byizzdtxk;B_}rQV?(+n;_^w$BP(b9?ON6gS#' );
define( 'NONCE_SALT',       '*KVtf.z3b1Q_0ajJ>lz&<I=<[77n*,K^Pk,=QLjju#glq0t~e&.=lgr 8^z<1La-' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
