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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'PgL+%jc)-<x61FY3=Rb]dwNIuTWT&oBhSG#f8TYk#M}qa^>xvgc]97)UDQEyPX9*' );
define( 'SECURE_AUTH_KEY',   '$?BlEfS4F-)p0u_qEXMFmQ/P+0?U|BMg91Mdt+d#?4XF}:]l<=A2uWlQ5-#!x+vT' );
define( 'LOGGED_IN_KEY',     '4/Cqhh~7TAx/]8@ qR$.dm?@l@h`uD5q+S:}R!DsD2N><ufl)Vj(/wf^;9[&5$/W' );
define( 'NONCE_KEY',         '1q_Ig&Nve-XB$KU({UJdVRNs$:5][0s{|b!v~YX~yOHuT#mC*emu`zZI-/0,E[h&' );
define( 'AUTH_SALT',         'pAizPg3op@-[7,`fL3KPu$e0Cq- BSf=TMa)[2y+eiT%>&q3W2-q#@Uq9u,}01lN' );
define( 'SECURE_AUTH_SALT',  '8;C:iFD@lxmCk(j]]{o=7WW ex8a{}h,&5+x>Ei96g_?LARj<m0fr=ipQ,(TI6^6' );
define( 'LOGGED_IN_SALT',    'G#/G7nFJy+#0gfxQXlW=XoBDCJ*j}su(B{aiI9pSU5~n;!KT:dzMs$d=BuDb;B(R' );
define( 'NONCE_SALT',        'C%[crx(!,bpAS^Eiy/?JVFBd%;etBkr(SAr:8Bp*6R+!pv,FKkti1+{X>o&rgH9g' );
define( 'WP_CACHE_KEY_SALT', 'NVSffpaUJKSHCWT5>!v`6!R#mJ{]W[}[SouW,{{&iLJAhEIqgH1B^,*EI:NjqGH_' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
