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
define( 'DB_NAME', 'loft' );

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
define( 'AUTH_KEY',         'Ze,~Bx_ui<f^p<VF5U]!j:7M&&_1ru2j!eYENRnqLrn|u}D.ISfC`-J&ivpwH;Ph' );
define( 'SECURE_AUTH_KEY',  'Kk@4n`4o~u?vI?>JY4I:1`h$.YP}t&?v}|Gb-*vp&m5|[L m-5jCHb>4U%u9mkq/' );
define( 'LOGGED_IN_KEY',    '`drqPhk)4=BU0Ka~^`mL`e0RTD|g.!0eaGU#EOIN!$SGvLYS[*,2;8#voza~U|W[' );
define( 'NONCE_KEY',        'A{]|4dU!=`#+n`c*_9DfXL*i{G0RNL<zwEKTUpMpIJxa_d6xZ8>-UiSg`#4vK9.I' );
define( 'AUTH_SALT',        'w=%30%^HXmUnRvx<_jLtPLO}zqKVdFB5l]`7n%@Tm>mP@^GQfZCx(}R?AvSdRj<Q' );
define( 'SECURE_AUTH_SALT', '8+!M78=M{V/x8/Dg*+|@4GEpE2VCB+Cx?P]:X4bsu~v*nafv}BqV~mWp63wLC=&l' );
define( 'LOGGED_IN_SALT',   '$ $=e(]}x>1Vpq[u.Bp1~?uz!>C+dm(rdJggU95t/3k l^{M<iL(@iIF}]}sn:#h' );
define( 'NONCE_SALT',       ',CPoQ$| 6zjD8IKD;70a[X@(@R2V1xSHNoEL]LdgSS_0fL+q-9r8Tg?UqX7~1uuk' );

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
