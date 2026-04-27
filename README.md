# Sistema de Tienda en Línea

Proyecto final de la materia de Desarrollo Web. Es un sistema de comercio electrónico funcional desarrollado bajo la arquitectura Cliente-Servidor, cumpliendo con los estándares de validación y seguridad solicitados.

## Tecnologías Utilizadas
* **Frontend:** HTML5, CSS3 y JavaScript (Validación de datos en el cliente).
* **Backend:** PHP (Manejo de sesiones, lógica de negocio y validaciones en servidor).
* **Base de Datos:** MySQL (Modelo relacional).
* **Servidor Local:** Apache (XAMPP).

## Funcionalidades Principales
* **Autenticación Segura:** Sistema de Login y Registro de usuarios con encriptación de contraseñas utilizando `password_hash()` de PHP.
* **Sistema de Roles:**
  * **Administrador:** Acceso exclusivo al panel de control. Puede gestionar el catálogo de la tienda (Crear, Leer, Actualizar y Eliminar Productos) y administrar el registro de Usuarios (Leer y Eliminar).
  * **Cliente (Docente):** Capacidad de explorar los productos, agregar al carrito y procesar la compra.
* **Carrito de Compras:** Gestión temporal de pedidos e inventario utilizando variables de estado (`$_SESSION`).
* **Diseño UI/UX Modular:** Implementación de `includes` en PHP para el Header y Footer, asegurando una hoja de estilos (CSS) uniforme en todo el sitio web.

##  Instrucciones de Instalación
1. Clona o descarga este repositorio.
2. Coloca la carpeta del proyecto dentro del directorio `htdocs` de XAMPP (por ejemplo: `C:\xampp\htdocs\tienda_web`).
3. Enciende los módulos **Apache** y **MySQL** desde el Panel de Control de XAMPP.
4. Abre tu navegador, ingresa a `http://localhost/phpmyadmin` y crea una base de datos.
5. Importa el archivo `.sql` que se encuentra incluido en este repositorio para generar las tablas (`usuarios`, `productos`, etc.).
6. Verifica que las credenciales en `config/conexion.php` coincidan con tu servidor local (generalmente usuario `root` y contraseña vacía).
7. Accede a la tienda desde tu navegador ingresando a: `http://localhost/tienda_web/index.php`.
