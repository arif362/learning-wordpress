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
define( 'AUTH_KEY',          'HR/%TAKQlo3LJA|#P>hqr0ZP}/q8Zl IoZ$@N7gIQ=tqTFy3bNO+;@->wUawY:u2' );
define( 'SECURE_AUTH_KEY',   'wjC}n=*Gj;a}fU*Pe_=ed}m!Ds{xRi2x%#-^_<USPK<Ub}[]VpXLtxkz%dnB2sUq' );
define( 'LOGGED_IN_KEY',     'GOIITuh3ICTXZI&~PS(h`5</9S[CRQ^KJriE%]Y|tmA{c%:JNuYR3ZQec19lYn~<' );
define( 'NONCE_KEY',         'mF6{_O7;gX>hq#j$rz*:BdEha:Nknk?,Lmo!ZMkhF qY_{?:ViV3EEEUr{cf3@{i' );
define( 'AUTH_SALT',         '>#Q{pm~4,ftaNl^0#nsjUSnVHocm7,x)nk(@Og@<e{e~:xU/,0kpmR>}M/i|!msr' );
define( 'SECURE_AUTH_SALT',  '/sFB8f>=J*exmAqn=yZ+Mj)?b1eqGWS.uRW9Q`#i~_7HdF-GkPX3s-S+[>mY$eb=' );
define( 'LOGGED_IN_SALT',    '*@HsMMOAB7d)T~ACPt~&cttK$y`g1@Cv5db#x)O~o-SIp3tQOts!ANfEaJ6cc8)!' );
define( 'NONCE_SALT',        'JWC1Wu<NXjUk`-z8`g)ZdtpqYyIL@c(6+,V6eaWWu7H7=WhrW_f+(ic}-98GE{Ds' );
define( 'WP_CACHE_KEY_SALT', 'UO)2Vf4k{nB<$6F$odI9%1$PUpJ=DkQK8vVvAR9NQ`(F4G)/~&ODmY?%hXOO!>W=' );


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
