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
define ( 'DB_NAME', 'iura' );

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
define( 'AUTH_KEY',         'Xyt3s=E/XqJ*bW?nXI]mDzxFRxKUX.eWa7=%,&y>b;-`h_3K7Q]9IWkob%3zzzBV' );
define( 'SECURE_AUTH_KEY',  'PLM+!r*BE#S4=fi<3H-xdf8goCvD:!=Xm(mlJr)jTW^@?#mkB4Yz|qfILKaiJ1jX' );
define( 'LOGGED_IN_KEY',    'bE!m+e,uoY5d5Cw /TRLL G!YP] t8O9Y-/S1EX2CxLx$pm[^{^RFlvH{N=/0l(=' );
define( 'NONCE_KEY',        't%<4uqb.fsLZJhmDq=n{`w<MH2R).C}2EVqz?,C>IEvvvjOTlQP|.tL<y/XhTGJG' );
define( 'AUTH_SALT',        '~J;9!8lhRPX6hf LKpI1a- #fXa$2ymO`UrJocZ{LWB1#^2Q4lwTHb(V)Eby<ANO' );
define( 'SECURE_AUTH_SALT', 'eJ1m:P<qs8(r4Tw(a:EZ}_KN(Cfj&W.Q<H>g2=L bA3*ctD@L6(e3J4aqB&OVEtb' );
define( 'LOGGED_IN_SALT',   ' (^=jAOrA-zP<)GA,%VZ-4}bT6t v.;XtPWu:+&uSfK]9rETJv%osIm4%07BIoNd' );
define( 'NONCE_SALT',       'u_K-$RcY;-j0JYZVtm&PBtv2&KhPL]l,`(:#}SFY1|HwACL$pp1n]y;9#j<~3VW`' );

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
define( 'WP_DEBUG', true );
define('DISALLOW_FILE_EDIT', true);

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
