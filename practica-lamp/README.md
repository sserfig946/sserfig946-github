# Práctica: instalación de LAMP (Apache + PHP + MySQL en Linux)

**Alumno:** Sergio Serrano Figueroa
**Centro:** IES Rafael Alberti, Ciclo de Grado Medio de Informática
**Servidor:** Debian 13 en VMware, host `apliwebssf`, IP `192.168.37.137` (NAT)
**Software:** Apache 2.4.71, MariaDB 11.8, PHP 8.4, phpMyAdmin 5.2.2

📄 Documento completo con capturas: [Word](Practica_LAMP_Sergio_Serrano.docx) · [PDF](Practica_LAMP_Sergio_Serrano.pdf)

## Apartados

1. **Instalación de LAMP**
   ```bash
   apt-get update && apt-get upgrade
   apt-get install apache2 mariadb-server php libapache2-mod-php php-mysql phpmyadmin
   ```
   La carpeta raíz es `/var/www/html`. PHP se comprueba con `info.php` (`phpinfo()`).
2. **Permisos de los sitios**
   ```bash
   chmod -R 771 /var/www/html/misitio
   chown -R root:www-data /var/www/html/misitio
   ```
3. **Host virtual HTTP:** [`drupal.conf`](configuracion/sites-available/drupal.conf) para `drupal.dominio.com`, apuntando a `/var/www/html/drupal`.
   ```bash
   cp 000-default.conf drupal.conf && a2ensite drupal.conf && systemctl reload apache2
   ```
   En el `hosts` del cliente Windows: `192.168.37.137  drupal.dominio.com`
4. **Host virtual HTTPS:** [`drupalseguro.conf`](configuracion/sites-available/drupalseguro.conf), con un certificado autofirmado.
   ```bash
   a2enmod ssl
   openssl req -new -x509 -days 365 -nodes -out /etc/apache2/certificados/drupal.pem -keyout /etc/apache2/certificados/drupal.pem
   a2ensite drupalseguro.conf && systemctl restart apache2
   ```
5. **Web de usuario (ampliación):** `a2enmod userdir`, la carpeta `/home/sergio/public_html` y el acceso por `http://192.168.37.137/~sergio/`. Para que PHP funcione ahí se comenta `php_admin_flag engine Off` en `php8.4.conf`.
6. **Ficheros de configuración de Apache:** `apache2.conf`, `ports.conf`, `conf-*`, `sites-available` / `sites-enabled` y `mods-available` / `mods-enabled`.

## Estructura del repositorio

| Carpeta | Contenido |
|---|---|
| `configuracion/` | `ports.conf`, `drupal.conf`, `drupalseguro.conf` y el bloque `userdir` de `php8.4.conf` |
| `web/` | `info.php`, los `index.html` de drupal, misitio y misitio2, y la web de usuario (`public_html`) |
| `capturas/` | Capturas de cada apartado |

> El certificado y la clave privada (`drupal.pem`) se quedan solo en el servidor; no se suben al repositorio.
