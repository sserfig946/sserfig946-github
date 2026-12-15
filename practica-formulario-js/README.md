# Práctica: formulario con validación en JavaScript

**Alumno:** Sergio Serrano Figueroa · 2º SMR Aplicaciones Web · IES Rafael Alberti

Formulario de registro que **no se envía** hasta que se cumplen todas las restricciones.

| Campo | Restricción | Validación |
|---|---|---|
| Nombre | No vacío | `v.trim() === ""` |
| Apellidos | No vacío | `v.trim() === ""` |
| Edad | ≥ 18 y < 100 | `Number.isInteger(edad) && edad >= 18 && edad < 100` |
| Móvil | `666666666` | `/^[67]\d{8}$/` |
| Correo | `correo@dominio.com` | `/^[\w.+-]+@[\w-]+(\.[\w-]+)*\.[a-zA-Z]{2,}$/` |

Botones: **Enviar** (`submit`) y **Borrar** (`reset`).

## Ficheros

- [index.html](index.html): el formulario (`novalidate`, para que valide JavaScript).
- [validacion.js](validacion.js): la validación, que hace `preventDefault()` si algún campo falla.
- [estilo.css](estilo.css): el diseño (campos en verde o rojo y mensajes de error).
- [enviado.html](enviado.html): la página que muestra los datos recibidos.
- [Practica_Formulario_JS_Sergio_Serrano.pdf](Practica_Formulario_JS_Sergio_Serrano.pdf): la memoria con las pruebas.

## Probarlo

Abre `index.html` en el navegador.

![Errores de validación](capturas/03_datos_incorrectos.png)
