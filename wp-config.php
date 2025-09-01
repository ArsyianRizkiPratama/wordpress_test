<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'u302387697_SeEWc' );

/** Database username */
define( 'DB_USER', 'u302387697_XG7zX' );

/** Database password */
define( 'DB_PASSWORD', 'Q7lmd4IiSB' );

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
define( 'AUTH_KEY',          '?T{Ji_#))<7tjy);;t&ft@h9>:eK D>^.J^_]A+e_ZfRbj!LVE^4>~h-tx8#w.Zh' );
define( 'SECURE_AUTH_KEY',   'a}oZmMHRP/I$#%@u6Dpmv%QyDkMj[b-~/$etROr{tSUZyJ`q!ecV8Tu?e HoqkIt' );
define( 'LOGGED_IN_KEY',     '`!hY56V[p8PeiJHZ.?Iq;$1ZY(0flvjq5Rd#nk853.(2M%6I`0nU O.gHKTE}b0+' );
define( 'NONCE_KEY',         'YNN1b-AtE;pIJ8$B]Xv2l;*&X(Tdz$%gNQ%?@$5y=FF_~/r7E]J2:qx. 4.E4A!9' );
define( 'AUTH_SALT',         'LJ.Dch.^>{^_FI2=ty%_q1S4*:9.M{3-_`|$x4bxM5,ey1JGcc[)R|&&lT[{_KT6' );
define( 'SECURE_AUTH_SALT',  '5Sgc]i#t82zs-zYJiI9<vi>}):RDitfV!Vi]$iZxy]J1WuIq3Xvk@myDIZp)/6y+' );
define( 'LOGGED_IN_SALT',    ',MkTGPt](h@)b7yIWPnx&]>q|xm%BD^lKxXzV^b@[65Q&D:;<lz(1-;n5ZGbzl06' );
define( 'NONCE_SALT',        '%v1HF?E!XCzPLT)eaPms~Z8 S=a$S^pI>s;5q-hJX95Q6gW?+Eis21euU]3PO<qp' );
define( 'WP_CACHE_KEY_SALT', '@KfF T+}^{z;$);*R42h{f tO5&w,P0HAob^(I155b.!<D1}EokWn=NWax~4uN@Q' );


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
define( 'COOKIEHASH', '690869418b54a2a3022083d1eb37f69e' );
define( 'WP_AUTO_UPDATE_CORE', false );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
