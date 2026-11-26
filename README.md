# Guía Rápida de Instalación - Aula Virtual (Acceso por Cédula)

1. Descomprime la carpeta `aula_virtual` dentro de `C:\xampp\htdocs\`.
2. Abre el **Panel de Control de XAMPP** y haz clic en **Start** en **Apache** y **MySQL**.
3. Abre en tu navegador `http://localhost/phpmyadmin`.
4. Si ya tenías una base de datos llamada `aula_virtual`, bórrala ejecutando `DROP DATABASE IF EXISTS aula_virtual;` en la pestaña **SQL**.
5. Ve a la pestaña **Importar**, selecciona el archivo `aula_virtual/database.sql` y haz clic en **Continuar**.
6. Abre tu navegador en `http://localhost/aula_virtual/` (o `http://localhost/` si cambiaste el DocumentRoot).

### Usuarios de prueba (Contraseña para todos: `123456`)
* **Administrador:** `10000001`
* **Profesor:** `20000002`
* **Estudiante:** `30000003`
