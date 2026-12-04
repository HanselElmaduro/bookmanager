# BookManager

Proyecto final individual de Programación Web

BookManager gestiona las tiendas de distribución y los títulos de una librería mediante PHP 8, PDO y MySQL. El panel usa la plantilla SB Admin 7, basada en Bootstrap 5. Incluye el esquema y los registros iniciales de `publicadores`, `tiendas` y `titulos` del SQL de la asignatura.

## Ejecutar con XAMPP en Windows

1. Copia la carpeta `bookmanager` en `C:\xampp\htdocs\`.
2. Inicia Apache y MySQL en el panel de XAMPP.
3. En [phpMyAdmin local](http://localhost/phpmyadmin/), crea y selecciona una base de datos vacía llamada `dblibreria`. Importa `database/dblibreria.sql` como UTF-8.
4. Abre [BookManager](http://localhost/bookmanager/). Si tu instalación de MySQL usa otra contraseña, usuario o puerto, copia `config/database.example.php` como `config/database.local.php` y edita la copia.
5. Comprueba que el inicio muestre 7 tiendas, 18 títulos y 3 editoriales antes de registrar datos nuevos.

Requisitos equivalentes para otros entornos: Apache 2.4, PHP 8.x con PDO MySQL y MySQL o MariaDB.

## Arquitectura

- `config/database.php` encapsula la conexión y habilita las sentencias preparadas nativas de PDO.
- `models/Tienda.php` y `models/Titulo.php` implementan las operaciones CRUD. `Titulo::getPublicadores()` obtiene las opciones del selector y el listado muestra el nombre de la editorial.
- `controllers/` coordina las peticiones, valida los formularios en PHP, verifica el token de sesión en las operaciones de escritura y redirige al listado al guardar.
- `views/tiendas/` y `views/titulos/` exponen las páginas de cada CRUD. El encabezado y el menú son compartidos.
- El código de cada registro se define al crearlo y se conserva al editarlo. Precio, anticipo y total de ventas admiten valores vacíos según el esquema original.

## Despliegue en InfinityFree

1. Desde el [panel de InfinityFree](https://dash.infinityfree.com/), crea o selecciona un sitio y abre **MySQL Databases**. Crea una base vacía y consulta el host, nombre completo, usuario y contraseña que indica el panel.
2. Abre **phpMyAdmin**, selecciona la base nueva e importa `database/dblibreria.sql`. El archivo opera sobre la base seleccionada, de modo que sirve para cualquier prefijo de cuenta.
3. Copia `config/database.example.php` como `config/database.local.php`. Configura `host`, `port`, `name`, `user` y `password` con los valores del sitio. Conserva esta copia fuera de Git.
4. Sube `index.php`, `.htaccess` y las carpetas `assets`, `config`, `controllers`, `includes`, `models` y `views` dentro de `htdocs`, conservando los archivos `.htaccess` internos. La carpeta `database` se usa para importar desde phpMyAdmin.
5. Abre el dominio público, comprueba el dashboard y prueba crear, editar y eliminar un registro de prueba en ambos módulos. Para el PDF final, toma capturas de la cuenta de hosting y de la importación, ocultando credenciales.

## Despliegue en Vercel

1. Importa este repositorio como un proyecto de tipo **Other**. La configuración de `vercel.json` usa PHP 8.5 y publica los recursos de la interfaz.
2. Crea una base MySQL que acepte conexiones externas con TLS e importa `database/dblibreria.sql` en la base seleccionada.
3. Define `BOOKMANAGER_DB_HOST`, `BOOKMANAGER_DB_PORT`, `BOOKMANAGER_DB_NAME`, `BOOKMANAGER_DB_USER` y `BOOKMANAGER_DB_PASSWORD` en las variables del entorno de destino en Vercel. Vuelve a desplegar después de guardarlas.
4. Comprueba que carguen Inicio, Tiendas y Títulos. Crea, edita y elimina un registro de prueba en ambos módulos.

## Recursos

- [SB Admin de Start Bootstrap](https://startbootstrap.com/template/sb-admin)
- [Bootstrap Icons](https://icons.getbootstrap.com/)
- [Importar una base de datos en InfinityFree](https://forum.infinityfree.com/t/how-to-import-a-mysql-database-backup/49341)
