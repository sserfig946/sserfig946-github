# Práctica WordPress — Vice City Diaries

**Alumno:** Sergio Serrano Figueroa · 2º SMR Aplicaciones Web · IES Rafael Alberti

**Blog publicado:** http://vicecitydiaries.infinityfreeapp.com

Blog fan de GTA VI con WordPress sobre LAMP (Debian 13), migrado después a un hosting remoto (InfinityFree).

## Documentación

- [Practica_WordPress_Sergio_Serrano.pdf](Practica_WordPress_Sergio_Serrano.pdf): memoria completa con capturas.
- [Practica_WordPress_Sergio_Serrano.docx](Practica_WordPress_Sergio_Serrano.docx): la misma memoria en Word.
- [capturas/](capturas): capturas del blog, de Duplicator y de InfinityFree.

## Qué incluye el blog

| Requisito | Cómo se cumple |
|---|---|
| WordPress en LAMP | Debian 13, Apache 2.4, MariaDB 11.8, PHP 8.4. Base de datos `wordpress_db` con usuario propio `wp_user` (no root) |
| Tema personalizado | Astra con la paleta de Vice City, logo propio y CSS de neón ([scripts/vice.css](scripts/vice.css)) |
| Enlaces permanentes | `/%postname%/` |
| `FS_METHOD` | `define('FS_METHOD','direct');` en `wp-config.php` |
| Plugins | The Events Calendar (calendario), FooGallery (fotografía), Limit Login Attempts Reloaded (seguridad), Koko Analytics (estadísticas), Duplicator, Classic Widgets |
| Contenido | 2 categorías (Noticias, Guías) y 7 artículos con etiquetas, imágenes, tablas, enlaces, listas, texto formateado y vídeo |
| Menú | Inicio · Noticias · Guías · Eventos · Galería · **Acerca de ▾** (enlace vacío `http://`) → Este blog / Contacto / Localización |
| Widgets | Se quita «Archivos» y se añaden «Etiquetas» y «Calendario» |
| Usuarios | Editor (Lucía) y Autor (Jason), con sus permisos probados, y comentarios de otros usuarios |
| Duplicator | Backup completo creado (84 MB) |
| Hosting remoto | InfinityFree: base de datos importada con phpMyAdmin y archivos subidos por FTP |

## Scripts

Los artículos, las imágenes (originales, generadas con PHP GD), el menú y los widgets se crearon con WP-CLI:

- [scripts/articulos.json](scripts/articulos.json): textos de los artículos.
- [scripts/imagenes.php](scripts/imagenes.php): genera las imágenes retro.
- [scripts/contenido.php](scripts/contenido.php): crea las categorías, los artículos y la galería.
- [scripts/estructura.php](scripts/estructura.php): crea las páginas, el menú con desplegable, los widgets y los eventos.
- [scripts/ajustes.php](scripts/ajustes.php): pone el logo y la portada.
- [scripts/vhost_wordpress.conf](scripts/vhost_wordpress.conf): host virtual `wordpress.dominio.es` para XAMPP.

Se ejecutan así:

```bash
wp --allow-root --path=/var/www/html eval-file contenido.php
```

> Por seguridad, el repositorio **no** incluye `wp-config.php`, contraseñas ni volcados de la base de datos.
