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
define( 'DB_NAME', 'kio_erb' );

/** Database username */
define( 'DB_USER', 'kio_erb' );

/** Database password */
define( 'DB_PASSWORD', '3;IGYLFC*A!/qPeJ' );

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
define( 'AUTH_KEY',         '8dV+kBWPnr_8Aum>d09X+JcicnJu6@^8BZSD?PFBc0L^Rdq}9}CLfL,:%l39`,Z-' );
define( 'SECURE_AUTH_KEY',  '3?4FonV~3+Mt)XBC1_<F=aI^=7zLI1@z<g~9e,0*kbnNe>]Di5`h~+)a;^t_#;O(' );
define( 'LOGGED_IN_KEY',    '^~_ZKv5m,GnE,A?`Sw%hASDXmq(Jsi&=[n?KfwEFEB7-Q0J3vy(QzNY%wAT*^5^b' );
define( 'NONCE_KEY',        'a,J,!WnwT7<`w=GSf4`,#x?pFJ08;N).~e=Xf) qW35$SCWHxu/lT_QG*bHnM}Y]' );
define( 'AUTH_SALT',        '(]&)Uli}|PbnQym@VU%!%sTB[ws6M(IAJ*Ijb*%^8Jwa)^=T=}7NbfuSUe94yWE.' );
define( 'SECURE_AUTH_SALT', 'z5+pc/qFs x@qR7j=CO8iO|l+u3+Zn*Ho-Ho0wvFzQ]N^Kv)1K8A7U]QmUCFvmmM' );
define( 'LOGGED_IN_SALT',   'T,f?k=~#Cuv]((a|LdP=[Dr?t(F5wna#H3v)#udGdB_nTV.Fx$1=p}A2,}+l}]p#' );
define( 'NONCE_SALT',       'ATO-o@0qim`<S7mPRkG,/O#Pkxc6sFLq=~|DQmRCRL)g!Eh5U~(@YUC:ccz)HM]<' );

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
