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

define('MULTISITE', true);
define('SUBDOMAIN_INSTALL', false);
define('DOMAIN_CURRENT_SITE', 'localhost');
define('PATH_CURRENT_SITE', '/Wp3/');
define('SITE_ID_CURRENT_SITE', 1);
define('BLOG_ID_CURRENT_SITE', 1);


/** Multisite theme */
define('WP_ALLOW_MULTISITE', true);

/** The name of the database for WordPress */
define( 'DB_NAME', 'db3' );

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
define( 'AUTH_KEY',         'eS5_^;DbNeao 9sn~E{*Tj[meb1[mWZL)i)se_u^j,eyl2^RZj+}][(>={+p=n_:' );
define( 'SECURE_AUTH_KEY',  'Mstd|}.Q=-qRA.Gq_HZoYto7Y0+>3y?0@e>WsLi5B[^mFEqWFwe#TY+l~p4)@p0z' );
define( 'LOGGED_IN_KEY',    '=yV4ybe@*Z&X=$?y~2uo]FnmY[NJuO)Uh8bp8P+N=TLa]54))%yV*i9G.{ouPn1D' );
define( 'NONCE_KEY',        'R)z*v0`qD3AblIpY+ pfN=1%jSWpKpz3:t*3FD(=>oK[5#4$tE.Nk[t*B|%(d%)t' );
define( 'AUTH_SALT',        '}r|@xH^=$!@)}l_75<6M/`E!)E;<)BA9;p3n9~$|b1()n._J$yym1(/e.E7*[!Ko' );
define( 'SECURE_AUTH_SALT', 'zHy^3b8:;f7w>vsiP6e4myQTBRP0M6>&N}x+3cTFxMy[rkmj8oags9_jkAuNPrUM' );
define( 'LOGGED_IN_SALT',   'Q/=ya7&z-~6J|Mtv%#AM8;j.~M$yt$Uy/k,U*;Fx<?ox9QVKBaxVjc1tXR?0i<hu' );
define( 'NONCE_SALT',       'ojAwOro}qPC4siQXx)6bgbb65-o{xn, %*n42.y*G:z)};^#PwPX=y,ix^zH9.R*' );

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
