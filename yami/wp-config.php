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
define( 'DB_NAME', 'yami' );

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
define( 'AUTH_KEY',         '&l,ciTEr7*EO$R)hw&fVa@cmJFtgCNf|V*Doj5:G_*/f5:k7anCPa,c|}$Q&5z^O' );
define( 'SECURE_AUTH_KEY',  'c2F2Jmb}z+B/T!E`#tS.@;K<=I:@;0a6%Iq1s48_Hiv$7XG7#fP1fZFMlCxou4GV' );
define( 'LOGGED_IN_KEY',    'z]*NP7Pz+a9S>^Gj!K{l|i!yNpl>{YaMK5509Gev7^24{}OFxc$?XYaHXuF2n,^7' );
define( 'NONCE_KEY',        'U~nVO@*-R?O)b;re=+2Im5[q)cw&A^syQ60%}H!L7H?Cv!?_]9tv?5ILbO7.gS4w' );
define( 'AUTH_SALT',        ',eX%l>2UYvP[)z:*^w7M$v@G`47kA>Pb0FRxvZzr_V?W<Iwc!%1RDD|2r#ofQ,=S' );
define( 'SECURE_AUTH_SALT', '!$|y  2~k)Rdh6,XifT>>agN2u86&JHd 1/<Yrr]H)ZizHLEDJBmBPJ`ha<RC04t' );
define( 'LOGGED_IN_SALT',   'fS6Hz[g!9w69`[W4,=vgG|2,4 *(;zz6CXfv2nB.l`&.L~KEqH>rTZ3e0_o7[:Bl' );
define( 'NONCE_SALT',       'MmqgfWI8,QG>0Zzp?ZT+Pg&RT]ue_r mVS3y wM`6HMj]@@Pdi0MV;Q6(?d#__o ' );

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
