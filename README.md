Panel MVC - Administración de Usuarios e Imágenes

Este proyecto fue desarrollado utilizando el patrón Modelo Vista Controlador (MVC) con CodeIgniter 4. La aplicación permite la administración de usuarios y la gestión de imágenes mediante una galería personalizada para cada usuario.

El sistema incluye autenticación de usuarios, control de sesiones, administración de roles y un panel moderno con diseño responsivo.

Tiene como objetivo desarrollar una aplicación web que integre:

- Administración de usuarios
- Gestión de imágenes
- Galería personalizada por usuario
- Control de acceso mediante roles
- Interfaz moderna basada en principios de experiencia de usuario (UX)

Las herramientas de tecnología utilizadas son:

En Backend:
- PHP 8
- CodeIgniter 4
- MySQL
- Apache (XAMPP)

En Frontend:
- HTML5
- CSS3
- JavaScript

Otras herramientas:
- Visual Studio Code
- phpMyAdmin
- Git
- GitHub

Funcionalidades principales

Las funcionalidades de los Usuarios:
- Inicio de sesión
- Cierre de sesión
- Creación de usuarios
- Edición de usuarios
- Eliminación de usuarios

Roles
Administrador

Puede:

- Ver todos los usuarios
- Editar usuarios
- Eliminar usuarios
- Ver imágenes de otros usuarios

Usuario

Puede:

- Acceder únicamente a su galería
- Subir imágenes
- Eliminar sus imágenes

Galería de imágenes

Cada usuario cuenta con una galería privada donde puede:

- Subir imágenes
- Visualizar imágenes
- Eliminar imágenes
- Ampliar imágenes mediante modal


Diseño e interfaz

La aplicación utiliza principios modernos de diseño web y experiencia de usuario:

- Navegación uniforme
- Interfaz limpia
- Diseño responsivo
- Tarjetas visuales
- Formularios modernos
- Efectos visuales suaves
- Contraste visual para mejorar legibilidad

Instalación del proyecto
1. Clonar repositorio

```bash
git clone https://github.com/elizabethorozco-ctrlx/panel_mvc.git
```

2. Mover proyecto a XAMPP

Colocar la carpeta dentro de:

```text
C:\xampp\htdocs\
```
3. Instalar dependencias

Abrir terminal en el proyecto y ejecutar:

```bash
composer install
```
4. Configurar archivo .env

Modificar:

```env
app.baseURL = 'http://localhost/panel_mvc/public/'
```

Y configurar conexión MySQL:

```env
database.default.hostname = localhost
database.default.database = panel_mvc
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```
5. Crear base de datos

Crear una base llamada:

```text
panel_mvc
```

Desde phpMyAdmin.

6. Ejecutar proyecto

Abrir en navegador:

```text
http://localhost/panel_mvc/public/
```



Elena Elizabeth Orozco Avalos
Universidad de Guadalajara


