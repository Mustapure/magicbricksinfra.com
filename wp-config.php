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
define( 'DB_NAME', 'aka1' );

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
define( 'AUTH_KEY',         '2Fusm-Hh.?jYucPn!+;(O+j&k;vgSZhwZJe1NA^v4)X$zLk.T_wIk`Pc>k[`eIop' );
define( 'SECURE_AUTH_KEY',  '/[{`_<xM4CCvIE,%I`A-)2#3XyOGtCT04y~!/7u}`AW~8`=K/ye0}8MAYwYsJOO)' );
define( 'LOGGED_IN_KEY',    'sXz?rlXKUrc,UCrI|l0IPsspq+k[Jd5^*Tm~4FQlB})S,:GpV^-uHT7V Rl{;`:[' );
define( 'NONCE_KEY',        '>4>d^gk&N}}%1{+C>f?B9Yy4-d;i;Sre9J{eb$.uTSD]l6-dMNd~RCJZ2/eaRD:C' );
define( 'AUTH_SALT',        '+#_7+fp|rP}-Q0i+w9pQ|@k5Vl}Urv~CAI$:C;g*BE]/0GiIdR)lNety@oG|=dQb' );
define( 'SECURE_AUTH_SALT', 'N85kG|CMps0>>~6.935Rs`DkltwVfo%D.DQM9oKgqpX]<b1m7]e5)N7;fn`ju3pT' );
define( 'LOGGED_IN_SALT',   '4FCOHB)jfR|P|&bCH M@T)C47o1J.UeVWc1e/MxC Xgi(QAk`hMEE:3p1^3[BjR]' );
define( 'NONCE_SALT',       '/9=n&F^4%S#{:sTv`$>?nuLwJ2MdBpzkWJsi_q1B5-i0=*iJJxy8@<mGWWN43acs' );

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
