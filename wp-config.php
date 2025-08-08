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
define( 'DB_NAME', 'Romero' );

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
define( 'AUTH_KEY',         '-aRdpkUP&#b&,2*6.@MVhps=FpXT{r*(z]P re>Ie}br.DaBft+BczAW>]C/U52Y' );
define( 'SECURE_AUTH_KEY',  '-B6U63iW/axZ*F?Nv|J<10C/f;b>+Zqv*@8,]sKk2vqa#(u!nHJuL;7J1s_Lr*5K' );
define( 'LOGGED_IN_KEY',    ' L25nbL<Kj?d]pJkQpEfDEQn,1Or@1w &?$FH_~ed?{D1F6u 1;w?#tLIT&9}iR2' );
define( 'NONCE_KEY',        'wZ`c?IdTLOuxAR3&lD=I}tL8cT8=L~<UbW?>7XH!xbY[[rcM0Xx@Ah7)QqdW.U<F' );
define( 'AUTH_SALT',        ' Fn09>|892GV?R&$*T)D4of&~a}nuqk[&lWEpOAXO7v^3GahQFgo=]<FeqQku:Sm' );
define( 'SECURE_AUTH_SALT', 'CJ1+4YMFO@w|LO0yq[#A6c7yCH&QX{`D3^,`woE7nB2RL#n nPi&W3g=PBtKMWaX' );
define( 'LOGGED_IN_SALT',   'L),o/!N!kPO~&CFITrx?_L~;Ew5f|XiS_3!^[8v/GZ8on2YZ?q-CN)#-y#0uR)@n' );
define( 'NONCE_SALT',       'aE aOn]s`KMa2idZ]29K*.p_o_]YdW<6CzDt[iE5:EKN,&GU_D}*6(8&at?ohbwv' );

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
