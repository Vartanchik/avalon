<?php

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'agrou_avalondb' );

/** MySQL database username */
define( 'DB_USER', 'agrou_avalondb' );

/** MySQL database password */
define( 'DB_PASSWORD', '9hUfV%#25p' );

/** MySQL hostname */
define( 'DB_HOST', 'agrou.mysql.tools' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '(iGMh}3!ujX5/r1.7&T72:mU|g-18&n_g1 4yg5?XZ&E%4~#a^0SW]QU%`yia774' );
define( 'SECURE_AUTH_KEY',  'F~KW>1WaBxe?4G3.6)F08xXZhQ,KOxZSYUc0A<`>dORDh7,W@+fSJ}}AVzP% PY+' );
define( 'LOGGED_IN_KEY',    'uKvP_-%Zqr~uU~eDx*Mc5FQ?mM#F*;GJWk%A3s(*S?;80EgKYfS)u*RikX9$d?2h' );
define( 'NONCE_KEY',        '`IN Znep L@}Zh=vb-ldVr22I%i4,X.;!rbZ=zYs m8MLd:tr*Q[>qwp:c+vE,mS' );
define( 'AUTH_SALT',        '3rQ=30}_;hLxC7e@`aSb&N.N#FKIjO@8]@{}@()(KrInu,VGlG_DA=;D*m(}u;-W' );
define( 'SECURE_AUTH_SALT', 'UQoKr),(r!}<H.Uav)ziss(rZXddw`?:&lx_BcauB7HoRC5VQ5G!:^vZ@:H9:[Q=' );
define( 'LOGGED_IN_SALT',   'kCDl{8{snFCKJmAzcv%u1D=,q8)F6b*h5np:Fn~>@29uf}}Y}{R=XLq(}gIA>-3d' );
define( 'NONCE_SALT',       'ENF`ut)y~V:1.B P2d{Y}=kV#t&&2oOE&!JRyjFd+#9U<%W6!g8hJmdz#^dx=<Rb' );

/**#@-*/

/**
 * WordPress Database Table prefix.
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

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';