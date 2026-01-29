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
define( 'DB_NAME', 'wdpressprojet' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'Mamadou14072004@' );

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
define( 'AUTH_KEY',         ' mTIW?~F*8>]P%url@=c;1~|-LPxRM!WD+>(1AULHoj?i`~M;4nVyqB<a*D^O.~Q' );
define( 'SECURE_AUTH_KEY',  '/&_9QjI0><r#^:RwRtQ+(/;{<qpW~x-2N4v>`Dom@2qc]JyOgUwxDMYe_dx X}LU' );
define( 'LOGGED_IN_KEY',    'c K!tSR%gh*7W1:J=$,q- Of7@u0-6U%IJ61/WW%KW1:{v4%<}F6hE0%)2d07p7O' );
define( 'NONCE_KEY',        'lxk~;(Ut:u7hBM*WRv}Tu]V)uc[?y_Z|W|#GDy F{CW(cPr^l`id^nA>fF4bjxea' );
define( 'AUTH_SALT',        'g[$]uWv@WroPnf24Xo9@p]=}i6z}EL;CksY AYR&/zghxB+I;6R]#]3W9HB-ZrVo' );
define( 'SECURE_AUTH_SALT', 'P uq[s_dtMR1m@Uv_(EO-0GTSjDa^*.99,.9k5|**w^o2h8850iy^ hNPGd Eb=(' );
define( 'LOGGED_IN_SALT',   'EOXSVir~6Mhs,Vj)xrdVJz6ZHt27>qc:z-9.faQ>~QS-HQaA}oJG0eD5w:?RVP}8' );
define( 'NONCE_SALT',       'jX<s01_.+:t^lhTI!1GdY}HXgerw)_UL]@V#w.?bDBW3WFaw`:D8Ng!%e;Pp`&Ia' );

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
