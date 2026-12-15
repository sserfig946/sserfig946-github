<?php
// Ejecutar con: wp eval-file /root/contenido.php --allow-root
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$data = json_decode(file_get_contents('/root/articulos.json'), true);
$admin = get_user_by('login', 'Sergio Serrano') ?: get_users(['role' => 'administrator', 'number' => 1])[0];

function subir_imagen($file, $titulo) {
    $existing = get_page_by_title($titulo, OBJECT, 'attachment');
    if ($existing) return $existing->ID;
    $tmp = wp_tempnam($file); copy("/root/imgs/$file", $tmp);
    $id = media_handle_sideload(['name' => $file, 'tmp_name' => $tmp], 0, $titulo);
    if (is_wp_error($id)) { echo "ERROR imagen $file: " . $id->get_error_message() . "\n"; return 0; }
    update_post_meta($id, '_wp_attachment_image_alt', $titulo);
    return $id;
}

// Categorías
$cats = [];
foreach ($data['categorias'] as $c) {
    $t = term_exists($c['slug'], 'category') ?: wp_insert_term($c['nombre'], 'category', ['slug' => $c['slug'], 'description' => $c['descripcion']]);
    $cats[$c['slug']] = (int)(is_array($t) ? $t['term_id'] : $t);
    echo "Categoría {$c['nombre']} -> {$cats[$c['slug']]}\n";
}

// Artículos
$imgIds = [];
$fecha = strtotime('2026-11-20 10:00');
foreach ($data['articulos'] as $i => $a) {
    if (get_page_by_title($a['titulo'], OBJECT, 'post')) { echo "Ya existe: {$a['titulo']}\n"; continue; }
    $img = subir_imagen($a['imagen'], $a['titulo']); $imgIds[] = $img;
    $url = wp_get_attachment_image_url($img, 'large');
    $figura = "<!-- wp:image {\"id\":$img,\"sizeSlug\":\"large\"} --><figure class=\"wp-block-image size-large\"><img src=\"$url\" alt=\"{$a['titulo']}\" class=\"wp-image-$img\"/><figcaption>Imagen original del blog Vice City Diaries</figcaption></figure><!-- /wp:image -->";
    $html = $a['contenido'];
    if (!empty($a['video'])) {
        $video = "<!-- wp:embed {\"url\":\"{$a['video']}\",\"type\":\"video\",\"providerNameSlug\":\"youtube\",\"responsive\":true} --><figure class=\"wp-block-embed is-type-video is-provider-youtube wp-block-embed-youtube\"><div class=\"wp-block-embed__wrapper\">\n{$a['video']}\n</div></figure><!-- /wp:embed -->";
        $html = str_replace('[VIDEO]', $video, $html);
    }
    $id = wp_insert_post([
        'post_title' => $a['titulo'], 'post_content' => $figura . $html, 'post_status' => 'publish',
        'post_author' => $admin->ID, 'post_category' => [$cats[$a['categoria']]], 'tags_input' => $a['etiquetas'],
        'post_date' => date('Y-m-d H:i:s', $fecha + $i * 86400 * 3),
    ]);
    set_post_thumbnail($id, $img);
    echo "Artículo $id: {$a['titulo']}\n";
}

// Galería FooGallery con todas las imágenes
$logo = subir_imagen('logo.png', 'Vice City Diaries');
if (!get_page_by_title('Galería Vice City', OBJECT, 'foogallery')) {
    $all = array_values(array_filter(array_merge($imgIds, [$logo])));
    $g = wp_insert_post(['post_title' => 'Galería Vice City', 'post_type' => 'foogallery', 'post_status' => 'publish']);
    update_post_meta($g, 'foogallery_attachments', $all);
    echo "Galería FooGallery $g con " . count($all) . " imágenes\n";
}
update_option('vcd_logo_id', $logo);
