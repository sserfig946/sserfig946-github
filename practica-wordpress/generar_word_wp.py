"""Genera Practica_WordPress_Sergio_Serrano.docx con las capturas de ./capturas"""
import os
from docx import Document
from docx.shared import Cm, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH

BASE = os.path.dirname(os.path.abspath(__file__))
CAP = os.path.join(BASE, "capturas")
ROSA, MORADO = RGBColor(0xFF, 0x2E, 0x88), RGBColor(0x7B, 0x2F, 0xF7)

doc = Document()
doc.styles["Normal"].font.name = "Calibri"; doc.styles["Normal"].font.size = Pt(11)
for n, col in (("Title", ROSA), ("Heading 1", MORADO), ("Heading 2", ROSA)):
    doc.styles[n].font.color.rgb = col


def p(t): return doc.add_paragraph(t)


def li(t, bold=None):
    q = doc.add_paragraph(style="List Bullet")
    if bold: q.add_run(bold + ": ").bold = True
    q.add_run(t)


def code(t):
    q = doc.add_paragraph(); q.paragraph_format.left_indent = Cm(0.5)
    r = q.add_run(t.strip("\n")); r.font.name = "Consolas"; r.font.size = Pt(9); r.font.color.rgb = RGBColor(0x1F, 0x3A, 0x5F)


def img(n, pie, ancho=16):
    ruta = os.path.join(CAP, n)
    if os.path.exists(ruta):
        doc.add_picture(ruta, width=Cm(ancho)); doc.paragraphs[-1].alignment = WD_ALIGN_PARAGRAPH.CENTER
        c = p(pie); c.alignment = WD_ALIGN_PARAGRAPH.CENTER; c.runs[0].italic = True; c.runs[0].font.size = Pt(9)
    else:
        q = p(f"[PENDIENTE: captura «{pie}»]"); q.runs[0].bold = True; q.runs[0].font.color.rgb = RGBColor(0xC0, 0, 0)


doc.add_heading("Práctica: instalación y configuración de WordPress", 0)
p("Blog: Vice City Diaries — blog fan de GTA VI")
p("Alumno: Sergio Serrano Figueroa · 2º SMR Aplicaciones Web · IES Rafael Alberti")
q = p("Enlace del blog: "); r = q.add_run("http://vicecitydiaries.infinityfreeapp.com"); r.bold = True; r.font.color.rgb = ROSA
p("Servidor local: Debian 13 (VM Apli Web, apliwebssf) con LAMP — http://192.168.37.137")

doc.add_heading("1. Instalación de WordPress en LAMP", 1)
p("WordPress descargado de la página oficial e instalado en /var/www/html del servidor LAMP. "
  "Se usa una base de datos propia y un usuario de base de datos distinto de root:")
code("""DB_NAME     = wordpress_db
DB_USER     = wp_user        (no es root)
DB_HOST     = localhost
Versión de WordPress: 7.1""")

doc.add_heading("2. Tema, colores y enlaces permanentes", 1)
p("Se cambia el tema por defecto por Astra y se personaliza con la paleta de colores de Vice City "
  "(rosa neón #FF2E88, morado #7B2FF7, naranja atardecer #FF8A3D, cian #22D3EE y fondo noche #120A2A). "
  "Se añade un logo propio y una hoja de estilos con efectos de neón. Las imágenes del blog son originales.")
p("Enlaces permanentes legibles (Ajustes → Enlaces permanentes → Nombre de la entrada):")
code("/%postname%/      ->  http://192.168.37.137/consejos-para-empezar-en-vice-city/")
p("Se desactiva el servidor FTP para instalar temas y plugins añadiendo en wp-config.php:")
code("define('FS_METHOD', 'direct');")
img("01_portada.png", "Portada del blog con el tema Astra personalizado")

doc.add_heading("3. Plugins", 1)
for n, d in [("The Events Calendar", "calendario de eventos (página Eventos)"),
             ("FooGallery", "galería de fotografías (página Galería)"),
             ("Limit Login Attempts Reloaded", "seguridad: bloquea los ataques de fuerza bruta al login"),
             ("Koko Analytics", "estadísticas de visitas que respetan la privacidad"),
             ("Duplicator", "copias de seguridad y migración del sitio"),
             ("Classic Widgets", "gestión clásica de los widgets de la barra lateral")]:
    li(d, n)
p("Todos son compatibles con la versión 7.1 de WordPress instalada.")
img("06_galeria.png", "Galería con FooGallery")
img("07_eventos.png", "Calendario de eventos con The Events Calendar")

doc.add_heading("4. Categorías y artículos", 1)
p("Dos categorías, Noticias y Guías, y siete artículos con etiquetas. Incluyen fotos, texto formateado, "
  "tablas, enlaces, listas con viñetas y numeradas, una cita y un vídeo de YouTube incrustado.")
img("02_articulo_lista_enlace.png", "Artículo con imagen, lista con viñetas y enlace")
img("03_articulo_tabla_comentarios.png", "Artículo con tabla y comentarios de otros usuarios")
img("04_articulo_video.png", "Artículo con el tráiler oficial de YouTube incrustado")
img("05_categoria_guias.png", "Archivo de la categoría Guías")

doc.add_heading("5. Menú con desplegable", 1)
p("Menú «Menú Vice City» asignado al menú principal y al menú móvil:")
code("""Inicio | Noticias | Guías | Eventos | Galería | Acerca de ▾
                                                  ├─ Este blog
                                                  ├─ Contacto
                                                  └─ Localización""")
p("«Acerca de» es un enlace personalizado vacío (http://) para que solo despliegue el submenú.")
img("08_localizacion.png", "Página Localización (submenú de Acerca de) con el mapa")

doc.add_heading("6. Widgets", 1)
p("Se quita el widget por defecto «Archivos» (pasa a Widgets inactivos) y se añaden «Etiquetas» (nube de "
  "etiquetas) y «Calendario de entradas» en la barra lateral principal.")

doc.add_heading("7. Perfiles de usuario", 1)
p("Se crean dos perfiles distintos del administrador y se prueban sus funciones:")
li("escribe la entrada «Mi top 3 de cosas que quiero hacer en Leonida»; queda Pendiente de revisión "
   "porque un autor no puede editar entradas de otros.", "Jason Autor (rol Autor)")
li("revisa y publica la entrada del autor; puede gestionar categorías pero no instalar plugins.",
   "Lucía Editora (rol Editor)")
p("Además hay comentarios de otros usuarios en los artículos, incluida una respuesta en hilo.")

doc.add_heading("8. Plugin Duplicator", 1)
p("Se crea un backup completo del sitio. En los filtros se excluyen las carpetas de la práctica LAMP y los "
  "temas que no se usan, para que el archivo ocupe menos:")
img("20_duplicator_nuevo.png", "Duplicator → New Backup", 14)
img("21_duplicator_filtros.png", "Filtros de archivos del backup", 14)
img("22_duplicator_scan.png", "Escaneo: todas las comprobaciones en Good (archivos 214 MB, base de datos 3,9 MB)", 14)
img("23_duplicator_build.png", "Backup terminado: Installer y Archive")

doc.add_heading("9. Migración a WAMP (XAMPP) con host virtual", 1)
p("El sitio se copia a C:\\web\\wordpress y se crea el host virtual wordpress.dominio.es en XAMPP:")
code("""<VirtualHost *:80>
    ServerName wordpress.dominio.es
    DocumentRoot "C:/web/wordpress"
    <Directory "C:/web/wordpress">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>""")
p("Fichero hosts de Windows: 127.0.0.1   wordpress.dominio.es")
p("Para solucionar el problema de las redirecciones, todas las URLs de la base de datos se cambian de "
  "http://192.168.37.137 a http://wordpress.dominio.es con un buscar y reemplazar que respeta los datos "
  "serializados. AllowOverride All permite que funcione el .htaccess de los enlaces permanentes.")
code("wp search-replace 'http://192.168.37.137' 'http://wordpress.dominio.es' --all-tables --export=wp_wamp.sql")
img("30_wamp.png", "http://wordpress.dominio.es funcionando en XAMPP")

doc.add_heading("10. Migración al servidor remoto (InfinityFree)", 1)
p("000webhost ya no existe, así que se usa el hosting gratuito InfinityFree con el subdominio "
  "vicecitydiaries.infinityfreeapp.com. Pasos seguidos:")
li("se crea la cuenta de hosting y la base de datos MySQL if0_43698527_blog (servidor sql310.infinityfree.com).", "Cuenta y base de datos")
li("se exporta la base de datos cambiando todas las URLs a la nueva dirección:", "Exportación")
code("wp search-replace 'http://192.168.37.137' 'http://vicecitydiaries.infinityfreeapp.com' --all-tables --export=vicecitydiaries.sql")
li("se importa vicecitydiaries.sql desde el phpMyAdmin de InfinityFree.", "Importación")
li("en wp-config.php se ponen DB_NAME, DB_USER, DB_PASSWORD y DB_HOST del hosting, y se suben los archivos a htdocs por FTP con FileZilla (ftpupload.net).", "Archivos")
p("El paquete de Duplicator (84 MB) no se puede subir porque InfinityFree limita cada archivo a 10 MB; por eso se migra a mano.")
img("41_infinityfree_importacion.png", "Importación de la base de datos en phpMyAdmin de InfinityFree")
img("40_infinityfree.png", "Blog publicado en http://vicecitydiaries.infinityfreeapp.com")

out = os.path.join(BASE, "Practica_WordPress_Sergio_Serrano.docx")
doc.save(out); print("OK", out)
