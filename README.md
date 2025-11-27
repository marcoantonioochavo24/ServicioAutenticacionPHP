# Servicio de autenticación con sesiones en PHP

Pequeña práctica de DWEC donde hago un mini sistema de login usando sesiones.

## Qué hace

- Pantalla de login (`index.php`) con usuario y contraseña.
- Comprueba las credenciales contra un array de usuarios.
- Si son correctas, guarda el nombre en la sesión y muestra una zona privada.
- En la zona privada (`bienvenida.php`) se ven:
  - Usuario que ha iniciado sesión
  - Fecha
  - Hora
- Si alguien intenta entrar sin estar logueado, se le envía a `sin_permiso.php`.
- Desde la zona privada se puede cerrar sesión con `cerrar_sesion.php`.

## Usuarios de prueba

En el código he dejado dos usuarios de ejemplo:

- **Usuario:** `admin` · **Contraseña:** `1234`
- **Usuario:** `usuario` · **Contraseña:** `abcd`

## Cómo probarlo en local

1. Copiar la carpeta del proyecto dentro de `htdocs` (XAMPP).
2. Arrancar Apache desde el panel de XAMPP.
3. Abrir en el navegador:

   ```text
   http://localhost/SERVICIOAUTENTICACIONPHP/index.php
