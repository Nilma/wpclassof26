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
define( 'DB_NAME', 'wpclassof26' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'uHCK=c=FN_E;/vAqQD[SzZ#SdOCbJbh&!Aor0}xG>CVE.G~DDmg{%6,HcL=au|GT' );
define( 'SECURE_AUTH_KEY',  'QOM=jLC1t`{u*Mb|RPg,>HTm>WobT<M89!v<p_f~5Z+j.-:qqya<TM7X7LufiB%b' );
define( 'LOGGED_IN_KEY',    'EX8w5iLa~dNL6pz;e$A9p?$-`A~Zgm%Nc~J%5$uEOn}idM-eh&15Q!#@.^/*s-]R' );
define( 'NONCE_KEY',        'oyC&2BY3 YwKTQ[;#.QjdOkq=vI~Lh_[{5qJv:VK.O;=?hwaQi4Vz|V$><U#83H~' );
define( 'AUTH_SALT',        'X rX&+#cS$RZ]z}KYH>[{QaD:Ro1Qii2EEeE},_!>vcyBt0}^7Qxm7;_:1z!v25(' );
define( 'SECURE_AUTH_SALT', '|(qy)oqy1/V*hiC3.pXMeO5,E4Y*EGs+S`}g~ yTSQ:UwC#mxJ8?aovQn_%~Yn_0' );
define( 'LOGGED_IN_SALT',   'NqJ#kd?viq1f_T1UqXp[n7-F,[(U=F]R$<4,NIzivQZvOzLB>}AR4-)hqxo/f)A|' );
define( 'NONCE_SALT',       '}ydB)7/29F_CjH]gQxIRBefiQNG2Kt]2,IH]Aop!uI:|~uvH<#[?5WU#^C]OJQ5y' );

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
//define( 'WP_DEBUG', false );
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
