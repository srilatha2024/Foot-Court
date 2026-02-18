<?php
define( 'WP_CACHE', true );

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
define( 'DB_NAME', 'wordpress' );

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
define( 'AUTH_KEY',         'CuNapt@DyPL`Z$^tA{sRp[tS*H]d>oZxHH`LzW5/fnHA$ldYNC~D9yG%WtXqjc5D' );
define( 'SECURE_AUTH_KEY',  'U]]LRl,]x jw-b/|-=]R5kF@[ =ZntJK[XBj-$QR,G`|H0ijYN$Lj}HNa<qezAoC' );
define( 'LOGGED_IN_KEY',    'Glq+Yb:rGocUB^~L>S@+J;dOuikF[.L1!j^mPD>L~duw0dF,XCYqm~AfY|BSXe#P' );
define( 'NONCE_KEY',        '5L6a2,[;@q7oe a^qV1VWI&.[?|3ss{=cb#s$3S *^w5T6q4 &8LO1h)e0e |Y!|' );
define( 'AUTH_SALT',        ' 9j3H3Yk.]bsg>)7^JoI5)-mw)#e8@oK~lvEL+~xl^v=#wBSd]^]QJYCE9cC$P|M' );
define( 'SECURE_AUTH_SALT', 'iN&O&<Q^HG5qFUSPF~$0!g8~#h1aq6=8luGB).^jj/a}$}<JzC{;Oe7=Nm|R=Rcg' );
define( 'LOGGED_IN_SALT',   'iXHebZ9,@Z&Or16-$ ,6x5=?z)oIp|`A34~|VQM#d,^A:Ezb!Fpd&x<tNKXP2Sb|' );
define( 'NONCE_SALT',       '`ITyK^_*9*#t<Lsm|iG?VG.fxN8keH{G,)izgIg2XyYTnab&937<9/vPf*{wezqp' );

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
