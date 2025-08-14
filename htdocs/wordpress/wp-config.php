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
define( 'DB_NAME', 'plumbing' );

/** Database username */
define( 'DB_USER', 'Administrator' );

/** Database password */
define( 'DB_PASSWORD', 'JAmc2025.' );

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
define( 'AUTH_KEY',         'N)5}/&}.Z>GG4b+;dbJ*M*!l8W $sO%OnZ[z?=L> V=6`6zrot;T$+B5`@&V=$l-' );
define( 'SECURE_AUTH_KEY',  'QPpR+#/9};nBO#yIFzV~*((wc:maJFPZ2*K5B-$wip&2W_<$S<0DdB|B{g9tvfR.' );
define( 'LOGGED_IN_KEY',    '7r_5A7Hl?$rCX1<hV!EQ:z*4v^4S}M,/!Dcu<<lKgP@x6S|;up|$V^TpX=]/l3 m' );
define( 'NONCE_KEY',        '#  k_t5>h|v8v-YARN!jhz8JU#Ah3{.Mf%wYko*G`^7c(J+lU;st{%sr!k@w>%6h' );
define( 'AUTH_SALT',        'a^QG8&).9 [lsj,6lbUQ6pa#XW>Wg{Qx%AX}bo*0$U 4!E(sW7o:|p:C7R}Dal67' );
define( 'SECURE_AUTH_SALT', 'yezG|fDgN`Y^8u3k/ZSk?f1nd__5EW/`{?#0v[(qF; hQhA9APqn~PP9c:Mk%Lgh' );
define( 'LOGGED_IN_SALT',   'To2(^Ml 1A1M;ENaWm }sG8=~U7Z@B&$AHy#(@40aJ+@aY6IEsmh&} Zo_r0e{Gc' );
define( 'NONCE_SALT',       'q:SeO%d3QZH}3A*9<+R *eqLrS9Jg!+5$=JKr}>Y>-0+>:mO_kL6;XxfW8ZMR#nF' );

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

//define('WP_ALLOW_REPAIR', true);

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
