<?php

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u347670488_Kv1iz' );

/** Database username */
define( 'DB_USER', 'u347670488_po2U6' );

/** Database password */
define( 'DB_PASSWORD', 'Z1qq4a6aJF' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'a%,HXu2Rq(Sx2TpltElz5yMk{SmFJ?=r9{)uP88GGjO.qUKH, ts_MhNpjuaP1Yp' );
define( 'SECURE_AUTH_KEY',   'f(z$`U%Jk}`J|GIIHUn3bIIa&(76]3G+r+6wiJX6&Y )t>AK7@|V:$c;yrz,81s]' );
define( 'LOGGED_IN_KEY',     '3`P~R<bqOyFruCg`>;)/^TuiN/!h,Yc#o%+H[0#4t$M>xxtB4Tmrd2le/i,H{|/6' );
define( 'NONCE_KEY',         '3]hYxtCgPV<$:8lwrCc1aM]m2EuVxPg8$!8&XlGCPp.t/}vp4<8+wLI kM)!lWva' );
define( 'AUTH_SALT',         '+Oxr(/5,~VVHU]~AAsU66{7Kf,^oljI_jW}r0c -*%8O39dT:[%@>@RjA%_Iu2d8' );
define( 'SECURE_AUTH_SALT',  '}+01P*TCwWEYo,drlSSxA~wgPP[_zKPg#9B4=$2e20&IJ;DD3^hRp:z@zV,|;ysW' );
define( 'LOGGED_IN_SALT',    'T(ebjsvjS)seuB4k`Uxo+aLb;W5Q[J;zEOHJjeZ#1t?Rv3j,(Z<NIsx3w!3xR^3r' );
define( 'NONCE_SALT',        '16lw*rNV`]p*Xy-xgamqfU=e:w7|a%<LvS^yOKYEE8zfp)Jv]jp LfV*?/i!< @=' );
define( 'WP_CACHE_KEY_SALT', '3<+%&tQBUv;B#94}hJPyVC<XK+$em!{wK}IEAC-M`M&UB/q8f=&@pucBNsNP{_DI' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
