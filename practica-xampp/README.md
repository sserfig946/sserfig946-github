# Práctica: instalación y configuración de XAMPP en Windows (hosts virtuales)

**Alumno:** Sergio Serrano Figueroa
**Centro:** IES Rafael Alberti, Ciclo de Grado Medio de Informática
**Software:** XAMPP 8.2.12 (Apache 2.4.58, MariaDB 10.4.32, PHP 8.2.12, phpMyAdmin 5.2.1)

📄 Documento completo con capturas: [Word](Practica_XAMPP_Sergio_Serrano.docx) · [PDF](Practica_XAMPP_Sergio_Serrano.pdf)

## Apartados

1. **Instalación de XAMPP** en `C:\xampp`. Acceso por `http://127.0.0.1`.
2. **Contraseña de root de MySQL.** Se cambia en phpMyAdmin (Cuentas de usuarios → Editar privilegios → Cambiar contraseña) para `root@localhost`, `root@127.0.0.1` y `root@::1`. Después se cambia `C:\xampp\phpMyAdmin\config.inc.php`:
   ```php
   $cfg['Servers'][$i]['auth_type'] = 'cookie';
   $cfg['Servers'][$i]['AllowNoPassword'] = false;
   ```
3. **Pruebas HTML y PHP** con `clase.html` e `index.php` (`phpinfo()`) en `htdocs`.
4. **Acceso a phpMyAdmin** en `http://127.0.0.1/phpmyadmin/`.
5. **Fichero de configuración de Apache:** `C:\xampp\apache\conf\httpd.conf`. Las directivas son `DocumentRoot`, `<Directory>` y `DirectoryIndex`.
6. **Nuevo directorio raíz** `C:\web`:
   ```apache
   DocumentRoot "C:/web"
   <Directory "C:/web">
   ```
7. **Nuevo fichero de inicio** `clase.html`, puesto el primero:
   ```apache
   DirectoryIndex clase.html index.php index.html ...
   ```
8. **Carpetas** `C:\web\p1` y `C:\web\p2`, cada una con su `index.html`.
9. **Hosts virtuales** `p1.alberti.com` y `p2.alberti.com`:
   - `C:\xampp\apache\conf\extra\httpd-vhosts.conf`: ver [configuracion/](configuracion/)
   - `C:\Windows\System32\drivers\etc\hosts`:
     ```
     127.0.0.1   p1.alberti.com
     127.0.0.1   p2.alberti.com
     ```

## Estructura del repositorio

| Carpeta | Contenido |
|---|---|
| `web/` | Contenido de `C:\web` (index, clase.html, p1, p2) e `index.php` |
| `configuracion/` | Líneas de `httpd.conf` y bloque añadido a `httpd-vhosts.conf` |
| `capturas/` | Capturas de pantalla de cada apartado |
