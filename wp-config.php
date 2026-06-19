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
define( 'DB_NAME', 'bdwordp' );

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
define( 'AUTH_KEY',         '.ymgcnYQ}4jseoylDwn3R9+v^1gH5(F+WetN8KS|55&L(){9Z:RI1-6vfpm@8`LS' );
define( 'SECURE_AUTH_KEY',  '3,:Tq+m|kGV@1-s6 >wN**ztX^ 5w^KkWOu!|=BUXUh JS8<9T,N#7=VBnWfe/|@' );
define( 'LOGGED_IN_KEY',    'Z[z|uV,U3LAp#3@.[rwu1m]f]$Bp=_<;N:Fq{BD;<8Eph/9@MlAj>f)09KZj5.@1' );
define( 'NONCE_KEY',        '>b#gdyY{O$B:_x(Lr#W`jqVEED4,[4IE*np-=5,1+(W0{KPC&1Q+I|EAj[)Lh{ia' );
define( 'AUTH_SALT',        ';FvJfP,u1g8,#=Z=;(TWIqlH?K*Sf9|4i+US.^Ou0;b.B4nFx,6u*lS{Z!E)v0es' );
define( 'SECURE_AUTH_SALT', 'CSpnDxNf`=p+QW]ZKv_4z/#v(%? b 4.z(2/V?7_82!NpaeS3L2S&kABiJ.4x!SA' );
define( 'LOGGED_IN_SALT',   'a)$P8$]qQ{5]`,HhBv>4fEvC l0EQrK&8:f#Aq*]zgm^N-dRr[_F:ROx,z%6O4<5' );
define( 'NONCE_SALT',       '/~N}{ed_HNwaBH [2uY%k4I;vfiKX}|&Z^*pGvjo{dxrE+^tStFkg>H<-MFeDj`X' );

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
