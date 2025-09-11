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
define( 'DB_NAME', 'wp_iynlk' );

/** Database username */
define( 'DB_USER', 'wp_aswjz' );

/** Database password */
define( 'DB_PASSWORD', '3h&gHZQ!!y9V7YEz' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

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
define('AUTH_KEY', 'qaJ0f86#NLFU]HU@8J!6)9M!6Wsw1)!%E1svU%/2yf1K::zTp3tGfd0-o8#56uQ2');
define('SECURE_AUTH_KEY', 'cHCB(;Oak9/fO8C:y)91A!)R;:P9tl9UY/K*+6cYOA]U0ZS631h7Td11N7w5EjbS');
define('LOGGED_IN_KEY', ']8E3sc8A6*s52uT+U4mg7bRlLd|r)[2I4;IVmle2:Nr2pM+3#!8s+y0c3hQb1&N2');
define('NONCE_KEY', 'P4)@uDTUd1i|9e493D78F-|]sJnX#)8Q38KGCyvs_G/6]%(vIK&-B-tvXX0XTkR+');
define('AUTH_SALT', '#5@0kp!N~2P3mIZKvlO61E8+[#8BM&g5AvYU6eQ+C3[)7%_SOK1yd*Z&3Fjh3N|T');
define('SECURE_AUTH_SALT', 'p%(*16vY0X]7dvot-~5IjU3D[2y5!&QP4j(SlfF6I7m)e7qL4;WT/7H7d0)nwMX*');
define('LOGGED_IN_SALT', 'iwS9Pt*IKXs:9d:09e1D)z+I96m09I(og1PeplL~0zQ+EHh]2|bmw4QKl_7u4#5N');
define('NONCE_SALT', '/784ed6zq~3e9Oba1G]@lv6TDGuw084HP@5q_)*+t2d(H2)F*7MhY9:4;4bq60*b');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'arh5Mq_';


/* Add any custom values between this line and the "stop editing" line. */

define('WP_ALLOW_MULTISITE', true);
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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
