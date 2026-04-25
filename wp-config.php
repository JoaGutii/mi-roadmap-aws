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
define( 'DB_NAME', 'wordpress_db' );

/** Database username */
define( 'DB_USER', 'joaquin_user' );

/** Database password */
define( 'DB_PASSWORD', 'joaquin123' );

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
define( 'AUTH_KEY',         'I;uG<%;vvO_HU7j!wvH0)5X26b!WFJEpi.(-uqYuN2{ h*YRU~r6oTA}_!,/xXBB' );
define( 'SECURE_AUTH_KEY',  '*Hnj8.[tN!~s-d=L{yn~ZDFLJ-6t8)l</!*;d?i[L/GEIA<X@/z,xg;#zY38jI? ' );
define( 'LOGGED_IN_KEY',    '=4KMQ1(k!;s^xoZ#oFO|1z5]F;/MJ1?W|m%w)Kl-cg$)2W..juNUg0&|(`3VKK^_' );
define( 'NONCE_KEY',        'k=otvjtKK%3]*xH#@W=nK}cTPHqxY+P|;g1X(&uxz2HL_O:E:IWa7PlaP<9B/VZ}' );
define( 'AUTH_SALT',        'NT)m{BRsDUai8 ;OR]mo7iaD*]R%+i>fAhZZlndY&sU#B&#yc7`+t;=!at &6D<k' );
define( 'SECURE_AUTH_SALT', 'cvIy<n7V=.twWm~Iy}qDaAgZ-D4E)eh(,eUi$Gpu!ZYdYzF~Dc9na8,sS2.%4HLL' );
define( 'LOGGED_IN_SALT',   'H+L_rg2y*K00sWmX@*9cR6971/h$!n`?z#)=Hf>t/[.B=^/LR,+=L8`DjCsVNyv6' );
define( 'NONCE_SALT',       'E#z&4Z_PgggczhDUWN `9|-$+5!7`3!(K3]G8 t1p]uFa]lg@L/8*h(ge[a0>rwY' );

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
define('WP_MEMORY_LIMIT', '256M');

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
