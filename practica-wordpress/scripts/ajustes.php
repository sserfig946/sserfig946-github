<?php
// Logo de cabecera, fondo de portada sin texto, título legible y fechas reales. wp eval-file --allow-root
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
$font = '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf';

// Logo 600x120
$im = imagecreatetruecolor(600, 120); imagesavealpha($im, true); imagefill($im, 0, 0, imagecolorallocatealpha($im, 0, 0, 0, 127));
imagefilledellipse($im, 60, 60, 96, 96, imagecolorallocate($im, 255, 209, 102));
for ($i = 0; $i < 4; $i++) imagefilledrectangle($im, 10, 66 + $i * 10, 110, 69 + $i * 10 + $i, imagecolorallocate($im, 255, 46, 136));
imagettftext($im, 36, 0, 128, 62, imagecolorallocate($im, 255, 46, 136), $font, 'VICE CITY');
imagettftext($im, 22, 0, 130, 98, imagecolorallocate($im, 34, 211, 238), $font, 'DIARIES · GTA VI');
imagepng($im, '/root/imgs/logo-cabecera.png');

// Fondo de portada: copia de logo.png sin textos (rehecho sin títulos)
$src = imagecreatefrompng('/root/imgs/leonida.png');
$bg = imagecreatetruecolor(1200, 675); imagecopy($bg, $src, 0, 0, 0, 0, 1200, 675);
// tapar textos con el degradado de la parte superior (franja 100-290)
for ($y = 100; $y < 290; $y++) { $c = imagecolorat($src, 5, $y); imageline($bg, 0, $y, 1200, $y, $c); }
imagepng($bg, '/root/imgs/fondo-portada.png');

function sube($file, $title) {
    if ($p = get_page_by_title($title, OBJECT, 'attachment')) return $p->ID;
    $tmp = wp_tempnam($file); copy("/root/imgs/$file", $tmp);
    return media_handle_sideload(['name' => $file, 'tmp_name' => $tmp], 0, $title);
}
$logo = sube('logo-cabecera.png', 'Logo Vice City Diaries');
$fondo = sube('fondo-portada.png', 'Fondo portada Vice City');
set_theme_mod('custom_logo', $logo);
echo "logo $logo, fondo $fondo\n";

// Portada: fondo sin texto y títulos en blanco
$url = wp_get_attachment_image_url($fondo, 'full');
$c = get_post_field('post_content', 7);
$c = preg_replace('/<!-- wp:cover .*?<!-- \/wp:cover -->/s',
 "<!-- wp:cover {\"url\":\"$url\",\"id\":$fondo,\"dimRatio\":20,\"minHeight\":420,\"isDark\":true,\"align\":\"full\"} --><div class=\"wp-block-cover alignfull is-dark\" style=\"min-height:420px\"><span aria-hidden=\"true\" class=\"wp-block-cover__background has-background-dim-20 has-background-dim\"></span><img class=\"wp-block-cover__image-background wp-image-$fondo\" alt=\"\" src=\"$url\" data-object-fit=\"cover\"/><div class=\"wp-block-cover__inner-container\"><!-- wp:heading {\"textAlign\":\"center\",\"level\":1,\"style\":{\"color\":{\"text\":\"#ffffff\"}}} --><h1 class=\"wp-block-heading has-text-align-center has-text-color\" style=\"color:#ffffff\">Vice City Diaries</h1><!-- /wp:heading --><!-- wp:paragraph {\"align\":\"center\",\"style\":{\"color\":{\"text\":\"#22D3EE\"}}} --><p class=\"has-text-align-center has-text-color\" style=\"color:#22D3EE\"><strong>Noticias, guías y todo sobre GTA VI</strong></p><!-- /wp:paragraph --></div></div><!-- /wp:cover -->", $c, 1);
wp_update_post(['ID' => 7, 'post_content' => $c]);

// Fechas reales: publicados hoy, con unos minutos de diferencia y en el orden del JSON
$base = current_time('timestamp') - 6 * 600;
$titles = array_column(json_decode(file_get_contents('/root/articulos.json'), true)['articulos'], 'titulo');
foreach ($titles as $i => $t) {
    if (!($p = get_page_by_title($t, OBJECT, 'post'))) continue;
    $d = date('Y-m-d H:i:s', $base + $i * 600);
    wp_update_post(['ID' => $p->ID, 'post_date' => $d, 'post_date_gmt' => get_gmt_from_date($d)]);
}
echo "fechas actualizadas\n";
