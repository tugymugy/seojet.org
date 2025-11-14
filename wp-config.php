<?php
define( 'WP_CACHE', true );
/**
 * WordPress için başlangıç ayar dosyası.
 *
 * Bu dosya kurulum sırasında wp-config.php dosyasının oluşturulabilmesi için
 * kullanılır. İsterseniz bu dosyayı kopyalayıp, ismini "wp-config.php" olarak değiştirip,
 * değerleri girerek de kullanabilirsiniz.
 *
 * Bu dosya şu ayarları içerir:
 * 
 * * MySQL ayarları
 * * Gizli anahtarlar
 * * Veritabanı tablo ön eki
 * * ABSPATH
 * 
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** MySQL ayarları - Bu bilgileri servis sağlayıcınızdan alabilirsiniz ** //
/** WordPress için kullanılacak veritabanının adı */
define( 'DB_NAME', 'seojetcom_seo' );

/** MySQL veritabanı kullanıcısı */
define( 'DB_USER', 'seojetcom_seo' );

/** MySQL veritabanı parolası */
define( 'DB_PASSWORD', 'kQgkd)wWU9rD' );

/** MySQL sunucusu */
define( 'DB_HOST', 'localhost' );

/** Yaratılacak tablolar için veritabanı karakter seti. */
define( 'DB_CHARSET', 'utf8mb4' );

/** Veritabanı karşılaştırma tipi. Herhangi bir şüpheniz varsa bu değeri değiştirmeyin. */
define( 'DB_COLLATE', '' );

/**#@+
 * Eşsiz doğrulama anahtarları ve tuzlar.
 *
 * Her anahtar farklı bir karakter kümesi olmalı!
 * {@link http://api.wordpress.org/secret-key/1.1/salt WordPress.org secret-key service} servisini kullanarak yaratabilirsiniz.
 * Çerezleri geçersiz kılmak için istediğiniz zaman bu değerleri değiştirebilirsiniz. Bu tüm kullanıcıların tekrar giriş yapmasını gerektirecektir.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '5qFX;[<&bd6OZ^TX]V]1|Z5?$&gew%sPp&8!L:CORw0=Zr,y*1<29NEB)%Zp@)xG' );
define( 'SECURE_AUTH_KEY',  ':y3T+e@v7qtX,=]$HXgHHZ*m=E]JfO}1Y2d:rt0TZ<gNFCb)G{]&f{!>@[q>EpC6' );
define( 'LOGGED_IN_KEY',    '1O{0 /LRtTnnb(|P.++?AB,$&3<VEE^xfEg5_$@$PVRLDYQQQhVmth>,J_>Eg?^C' );
define( 'NONCE_KEY',        'WW[_ce8]GE# }V_E?4ad)^fEF&Zt49sB4*#:OSu~nA7MA2NEglTHCs6SaSnt,G-F' );
define( 'AUTH_SALT',        ' Y&J`/&W>&UgiVKP1i%<d1C*Yp@iPg250U47Z.Is{kA6l$ubPB}U3;B4PEuJ`$d*' );
define( 'SECURE_AUTH_SALT', 'dhe04O8b*[&+$LCPk:?DoqbMA`[JMyqE3xV%hau!_5/Cg!u1}d4HoGx8`A1wQpC7' );
define( 'LOGGED_IN_SALT',   '@o?t7O6&4%1aIWCTJb~.a<aP>|tN5%>s+F31@8[)OiEiVB .f%_}z0tfm_:XH/!w' );
define( 'NONCE_SALT',       '?ra$HtipB-YR78[A=gDtNjUh(H>TLS=(MK?`0(UPV^d+;V${$F~bm*5I93&7@.?I' );

/**#@-*/

/**
 * WordPress veritabanı tablo ön eki.
 *
 * Tüm kurulumlara ayrı bir önek vererek bir veritabanına birden fazla kurulum yapabilirsiniz.
 * Sadece rakamlar, harfler ve alt çizgi lütfen.
 */
$table_prefix = 'wp_';

/**
 * Geliştiriciler için: WordPress hata ayıklama modu.
 *
 * Bu değeri "true" yaparak geliştirme sırasında hataların ekrana basılmasını sağlayabilirsiniz.
 * Tema ve eklenti geliştiricilerinin geliştirme aşamasında WP_DEBUG
 * kullanmalarını önemle tavsiye ederiz.
 * 
 * Hata ayıklama için kullanabilecek diğer sabitler ile ilgili daha fazla bilgiyi
 * belgelerden edinebilirsiniz.
 * 
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );

/* Hepsi bu kadar. Mutlu bloglamalar! */

/** WordPress dizini için mutlak yol. */
if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

/** WordPress değişkenlerini ve yollarını kurar. */
require_once ABSPATH . 'wp-settings.php';