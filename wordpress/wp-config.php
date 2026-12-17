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
define( 'DB_NAME', 'tripmate_landing' );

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
define( 'AUTH_KEY',         'R O.x)rmeAG;ReMgJa_[d#a|Hl~J?<$;k(/uHZ@(|#l lmMMg]]YEr/iw4)2+1SV' );
define( 'SECURE_AUTH_KEY',  '>fa2tB{8El$K#irrje-,e0<2],y7*piJ8lfkFb}`Org,Dy:KIEx&mQ=^g! k&SrO' );
define( 'LOGGED_IN_KEY',    'V<|]A^>dV@dTF~hTya +I4y#`YS9aOAS<PA^m).xMbqRpi<em&KgmgRI;1$Y&* 7' );
define( 'NONCE_KEY',        'le6wc_yo#W0b@r{kgWj%; de8P2Ab@P`yoZDSJtA6KRq(vs>i~Kq,.-_fv.iCCK6' );
define( 'AUTH_SALT',        '$yh6hm1D6%yxt-pv&fzUT;Z_.9m(?JmO35|8He{TSbz%k>5)55U[=j`#Cu;R!n{U' );
define( 'SECURE_AUTH_SALT', 'Gj-3WZ(5Lt5q(3wqSQZ%pFyfO1+*G*4luk#jS7s&KdCM]tjC!?T40Z`C+j7a;@,S' );
define( 'LOGGED_IN_SALT',   '^dB5P%|~ uz!AK/KHinQW2<oK$>d+vsQwTsX^ZI&lYm9AwN{7Mp/flM562[yxmuc' );
define( 'NONCE_SALT',       'j,;5w9O2mEi3qGwrNjD,J)Ve;2 `WTKC9{1I(;(A7s4M]-Xg=L jkS)*D[sy!*E|' );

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
