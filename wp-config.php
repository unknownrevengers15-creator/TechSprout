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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'techsprout' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'Vedika@DbPass' );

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
define( 'AUTH_KEY',         'w8gU,9[K&e,0h;JA@wyu9m=<N<`|izd#BX0:3,/QcbqJpwOiU]gv^^ce#(6rN8QP' );
define( 'SECURE_AUTH_KEY',  '==^3F[uspC1W3@|SK31Fj.;pFy,!9|`1I7#h^oL2Z@D.zMs5=RC3G#paD!<Wf`i*' );
define( 'LOGGED_IN_KEY',    '%p5fGc}aH;8q6e!^A>xDY;df:V<8nq?3wZi4nGzC,#k9kkNpH;-~G6Unv^P>(IiL' );
define( 'NONCE_KEY',        ']SZ#kLsmwA7qnH-lozEiK}EmNd*+5@Fnd9C zd816NGH|ZY&H%8B2?gT:Y@+k0+%' );
define( 'AUTH_SALT',        'pug.Yr2jA4j:B=N_KHp/,0L#DWKZj){khqqXfh@kWsLK?TdA[fDw@o|p@C{G_vUG' );
define( 'SECURE_AUTH_SALT', '#.{?wt2nxOG&JcJ-z#RO?e3.]%8k*0(;/x!RHGw#NGZDf`)7qP|sv{[r*p7km010' );
define( 'LOGGED_IN_SALT',   'XD*95]=-~qNN81P(E|*+]!!ypYcds}JW)#1LK@*$(e1zpS&CzNKv%5~Vp0NBiB`E' );
define( 'NONCE_SALT',       ';FgHHNE?qoX6(#=sQGey@YnDrrMoqS% fH>@:jgzD@QunvWah1#?p}DFC.P5Z~b|' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'ts_';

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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
