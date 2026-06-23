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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */
/* SSL Settings */
define('FORCE_SSL_ADMIN', true);
/* Turn HTTPS 'on' if HTTP_X_FORWARDED_PROTO matches 'https' */
if (strpos($_SERVER['HTTP_X_FORWARDED_PROTO'], 'https') !== false) {
    $_SERVER['HTTPS'] = 'on';
}
// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', getenv('DB_NAME') );
/** Database username */
define( 'DB_USER', getenv('DB_USER') );
/** Database password */
define( 'DB_PASSWORD', getenv('DB_PASSWORD') );
/** Database hostname */
define( 'DB_HOST', getenv('DB_HOST') );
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
define('AUTH_KEY',         'hU4Io+@x:Sk7 ]C-FJ5<<&D=2]G1^&A)%(VzoC;fxakKFZb;=_hWH9V 1WgaB}+M');
define('SECURE_AUTH_KEY',  'yS:BXXmM;g8E89Q]@=y&l>7?mK+g&|RmCabZ}|!Y0y~6*$+3qB(U+z.aF2DE$+u&');
define('LOGGED_IN_KEY',    'N[]`#U/uJ{-M?P{(!7i`$Uarm1zy]:L#z,X9R*+{c0r`]y^Uo$XVjy$O#Y)33.,/');
define('NONCE_KEY',        'IGS?h.-{fz>sLMwzjxS^g@?aip|k9 ]).95afX+3-y?SehioW]$Z({qie CjEn?G');
define('AUTH_SALT',        'A<?+PL:Iuin2t=7[VhZ~#h;a|mAYK~`9hKG0*kW~(t_8OCum>r-@z|j*.K)uHy{[');
define('SECURE_AUTH_SALT', '4Z&*}=kSX||&{f?9$]^5:iDI*8EhqkGpT/8nmJ~G/+Mn%N@3]+Of>K5/,Cde~)Ad');
define('LOGGED_IN_SALT',   '!([*#0l-ZA}IAu}m2G+<^ZS+Ha+%uQi#L&4g@$-<bLWvEH9fqW0W):Gz<C|W;#+h');
define('NONCE_SALT',       '+|s;%e+2)_~19(5o{ds-ia(Lo@KAhYnEpuA}~?+$0,t/LO3mtZ06t2m2#Gp< zL7');
/**#@-*/
/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );
/* Add any custom values between this line and the "stop editing" line. */
/* That's all, stop editing! Happy publishing. */
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
# disable WP auto update
define( 'WP_AUTO_UPDATE_CORE', false);
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
