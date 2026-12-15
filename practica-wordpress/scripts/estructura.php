<?php
// Páginas, menú con desplegable, widgets y eventos. Ejecutar con wp eval-file --allow-root
$home = home_url('/');
function pagina($titulo, $html) {
    $p = get_page_by_title($titulo);
    if ($p) return $p->ID;
    $id = wp_insert_post(['post_title' => $titulo, 'post_content' => $html, 'post_status' => 'publish', 'post_type' => 'page']);
    echo "Página $id: $titulo\n"; return $id;
}

// Portada (Inicio): bienvenida + últimas noticias
$logo = (int)get_option('vcd_logo_id'); $logoUrl = wp_get_attachment_image_url($logo, 'full');
wp_update_post(['ID' => 7, 'post_content' =>
  "<!-- wp:cover {\"url\":\"$logoUrl\",\"id\":$logo,\"dimRatio\":30,\"minHeight\":420,\"align\":\"full\"} --><div class=\"wp-block-cover alignfull\" style=\"min-height:420px\"><span aria-hidden=\"true\" class=\"wp-block-cover__background has-background-dim-30 has-background-dim\"></span><img class=\"wp-block-cover__image-background wp-image-$logo\" alt=\"\" src=\"$logoUrl\" data-object-fit=\"cover\"/><div class=\"wp-block-cover__inner-container\"><!-- wp:heading {\"textAlign\":\"center\",\"level\":1} --><h1 class=\"has-text-align-center\">Vice City Diaries</h1><!-- /wp:heading --><!-- wp:paragraph {\"align\":\"center\"} --><p class=\"has-text-align-center\">Noticias, guías y todo sobre GTA VI</p><!-- /wp:paragraph --></div></div><!-- /wp:cover -->"
. "<!-- wp:heading --><h2>Últimas noticias</h2><!-- /wp:heading --><!-- wp:latest-posts {\"postsToShow\":6,\"displayPostContent\":true,\"excerptLength\":25,\"displayPostDate\":true,\"postLayout\":\"grid\",\"columns\":3,\"displayFeaturedImage\":true,\"featuredImageSizeSlug\":\"medium\"} /-->"]);
echo "Inicio actualizado\n";

$este = pagina('Este blog', '<p><strong>Vice City Diaries</strong> es un blog fan de GTA VI hecho por Sergio Serrano Figueroa para la asignatura de Aplicaciones Web (2º SMR, IES Rafael Alberti).</p><p>No está afiliado a Rockstar Games. Todas las imágenes son originales del blog.</p>');
$contacto = pagina('Contacto', '<p>¿Quieres proponer un artículo o corregir algo? Deja un comentario en cualquier entrada y te responderemos.</p><ul><li>Autor: Sergio Serrano Figueroa</li><li>Centro: IES Rafael Alberti (Cádiz)</li></ul>');
$local = pagina('Localización', '<p>El blog se escribe desde Cádiz. Y el juego transcurre en Leonida, inspirado en Florida.</p><!-- wp:html --><iframe src="https://www.openstreetmap.org/export/embed.html?bbox=-6.32%2C36.50%2C-6.26%2C36.54&amp;layer=mapnik" style="width:100%;height:350px;border:0" loading="lazy" title="Mapa de Cádiz"></iframe><!-- /wp:html -->');
$gal = pagina('Galería', '<!-- wp:shortcode -->[foogallery id="35"]<!-- /wp:shortcode -->');

// Menú nuevo
$m = wp_get_nav_menu_object('Menú Vice City');
$mid = $m ? $m->term_id : wp_create_nav_menu('Menú Vice City');
if (!$m) {
    $add = fn($args) => wp_update_nav_menu_item($mid, 0, $args + ['menu-item-status' => 'publish']);
    $add(['menu-item-title' => 'Inicio', 'menu-item-object' => 'page', 'menu-item-object-id' => 7, 'menu-item-type' => 'post_type']);
    $add(['menu-item-title' => 'Noticias', 'menu-item-object' => 'category', 'menu-item-object-id' => 4, 'menu-item-type' => 'taxonomy']);
    $add(['menu-item-title' => 'Guías', 'menu-item-object' => 'category', 'menu-item-object-id' => 5, 'menu-item-type' => 'taxonomy']);
    $add(['menu-item-title' => 'Eventos', 'menu-item-url' => $home . 'events/', 'menu-item-type' => 'custom']);
    $add(['menu-item-title' => 'Galería', 'menu-item-object' => 'page', 'menu-item-object-id' => $gal, 'menu-item-type' => 'post_type']);
    $acerca = $add(['menu-item-title' => 'Acerca de', 'menu-item-url' => 'http://', 'menu-item-type' => 'custom']);
    foreach ([$este => 'Este blog', $contacto => 'Contacto', $local => 'Localización'] as $pid => $t)
        $add(['menu-item-title' => $t, 'menu-item-object' => 'page', 'menu-item-object-id' => $pid, 'menu-item-type' => 'post_type', 'menu-item-parent-id' => $acerca]);
    echo "Menú $mid creado\n";
}
$loc = get_theme_mod('nav_menu_locations', []); $loc['primary'] = $mid; $loc['mobile_menu'] = $mid; set_theme_mod('nav_menu_locations', $loc);

// Widgets: quitar "Archivos" (va a Widgets inactivos) y añadir nube de etiquetas y calendario
$sb = get_option('sidebars_widgets');
if (($k = array_search('block-5', $sb['sidebar-1'])) !== false) { unset($sb['sidebar-1'][$k]); $sb['sidebar-1'] = array_values($sb['sidebar-1']); $sb['wp_inactive_widgets'][] = 'block-5'; echo "Widget Archivos desactivado\n"; }
$tc = get_option('widget_tag_cloud', []); if (empty($tc[2])) { $tc[2] = ['title' => 'Etiquetas', 'count' => 0, 'taxonomy' => 'post_tag']; $tc['_multiwidget'] = 1; update_option('widget_tag_cloud', $tc); }
$ca = get_option('widget_calendar', []); if (empty($ca[2])) { $ca[2] = ['title' => 'Calendario de entradas']; $ca['_multiwidget'] = 1; update_option('widget_calendar', $ca); }
foreach (['tag_cloud-2', 'calendar-2'] as $w) if (!in_array($w, $sb['sidebar-1'])) array_splice($sb['sidebar-1'], 1, 0, $w);
update_option('sidebars_widgets', $sb); echo "Widgets: " . implode(', ', $sb['sidebar-1']) . "\n";

// Eventos (The Events Calendar)
if (function_exists('tribe_create_event')) {
    foreach ([['Quedada online Vice City Diaries', '2027-01-16', 'Partida en grupo con los lectores del blog.'],
              ['Aniversario del primer tráiler', '2026-12-05', 'Recordamos el estreno del primer tráiler de GTA VI.']] as [$t, $d, $txt]) {
        if (get_page_by_title($t, OBJECT, 'tribe_events')) continue;
        $e = tribe_create_event(['post_title' => $t, 'post_content' => $txt, 'post_status' => 'publish', 'EventStartDate' => $d, 'EventEndDate' => $d, 'EventAllDay' => true]);
        echo "Evento $e: $t\n";
    }
}
// Quitar contenido de ejemplo (a la papelera, recuperable)
foreach ([[1, 'post'], [2, 'page']] as [$id, $type]) if (get_post_status($id) === 'publish') { wp_trash_post($id); echo "Papelera: $id\n"; }
flush_rewrite_rules();
