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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '1234' );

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
define( 'AUTH_KEY',         'y:8VU|,&?eJe93r-L@o3Nf%{$+U!(YoX?5p6P_)@3`A=&,nM<kqFv2vQxz0`vU*' );
define( 'SECURE_AUTH_KEY',  'W8t&<rI1Pu2.2k1u9j8&W}8~iI>q|E&k2>UJ6$G-a8np/>JN2r6kH]m3n>vP9O' );
define( 'LOGGED_IN_KEY',    'c[wK7f{HM;{K0sB!(>2=+cC:}!K)b,bY(N+_RJLqp6w^<nzFPQNx9@g0=8ItF<(' );
define( 'NONCE_KEY',        '&j~M5K~a.vWy3vZl+@gJ0K=uJx0H4D)VQ=!b#-C9C<K=~2d5Y^NHKz}^Mh{cH2|' );
define( 'AUTH_SALT',        '^X<iKx}tLW6`wL$z9}RJz2`nI%5TFLQm(WP3=e9_)YC9UF&k|9G<~+CaX,ER/5|' );
define( 'SECURE_AUTH_SALT', 'e5ZHhV+U,j/g2Ak8*yq8q~sE<]AYzCGfD5v&v8d;T0Vz~$d{UJqH/2;E-nqyFmW' );
define( 'LOGGED_IN_SALT',   'R6{sN]Nf5Fz,G8k+FsD1z>RI.D)_i6K;8KaKZg+^.&!@VPpn?~1}%Bvq-mUq<,' );
define( 'NONCE_SALT',       'F6.y[vVa_gCYJ7C?xW9p!@=KwF+LJ8+!QV_Hs+Kd`N2j4V<4S5#PGYx7d|{k{m>' );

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
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );

/* Increase PHP execution time */
set_time_limit( 300 );

/* Increase WordPress memory limits for template imports */
define( 'WP_MEMORY_LIMIT', '256M' );
define( 'WP_MAX_MEMORY_LIMIT', '512M' );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
