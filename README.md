# Sistema de Inventario 
Este proyecto es un sistema web de inventario desarrollado en PHP con autenticación segura mediante JWT.

El sistema permite:

- Login seguro con token JWT
- Gestión de productos
- Gestión de categorías
- Registro de entradas de inventario
- Registro de salidas de inventario


---

# Decisiones Técnicas

## PHP
Se utilizó PHP como lenguaje backend por:
- Integración directa con MySQL
- Uso común en entornos empresariales
- Facilidad para implementar autenticación segura

## MySQL
Se eligió MySQL como base de datos relacional por:
- Estabilidad
- Compatibilidad con PDO
- Uso estándar en aplicaciones web

## JWT
Se implementó autenticación basada en tokens para:
- Evitar sesiones tradicionales
- Proteger rutas internas
- Demostrar conocimiento en autenticación moderna

## Seguridad
- Contraseñas almacenadas con `password_hash()`
- Validación con `password_verify()`
- Token firmado con clave secreta
- Uso de consultas preparadas (PDO)

---

# Arquitectura del Proyecto

Estructura del repositorio:

inventarioPrueba/
├── includes/
│   ├── conexion.php
│   ├── footer.php
|   ├── header.php
|
├── classes/
|   ├──Categoria.php
│   ├──Inventario.php
|   ├──Producto.php
|
├── img/
|
├── css/
|
├── vendor/composer
|
| 
├── base_de_datos.sql
├── categorias.php
├── entradas.php
├── index.php
├── login.php
├── logout.php
├── productos.php
├── salidas.php
├── stock.php
├── README.md
└── PROMPTS.md



---

# Base de Datos

El archivo `base_de_datos.sql` crea la base de datos `inventarioprueba` y las siguientes tablas:

- categorias
- productos
- entradas
- salidas
- usuarios

La tabla `usuarios` incluye:

```sql
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);
```

---

# Instalación y Ejecución

##  Requisitos

- PHP 8.0 o superior
- MySQL 8+
- Apache o XAMPP
- Git
- Composer

---

##  1. Clonar el repositorio

```bash
git clone https://github.com/Vargas0409/inventarioPrueba.git
cd inventarioPrueba
```

```bash
Instalación de composer
composer install

# Instalar JWT 
composer require firebase/php-jwt

```
---

##  2. Crear base de datos

Cómo ejecutar la base de datos

1. Opción 1: línea de comandos MySQL

- mysql -u root -p < base_de_datos.sql

2. Opción 2: MySQL Workbench

- Abrir Workbench
- Seleccionar tu conexión local
- Abrir el archivo base_de_datos.sql
- Ejecutar todas las consultas


##  3. Ejecutar el proyecto

Si usas XAMPP:

1. Colocar carpeta en `htdocs`
2. Iniciar Apache y MySQL
3. Abrir en el navegador:

```
http://localhost/Puerto/inventarioPrueba/login.php
```

---

#  Credenciales de Prueba

Usuario: `admin`  
Password: `Admin123!`

⚠ Estas credenciales son solo para entorno local de desarrollo.

---

#  Seguridad Implementada

- Hash seguro de contraseñas
- Validación segura en login
- Protección de rutas mediante JWT
- Uso de consultas preparadas
- Eliminación del script de creación de usuario después de usarlo

---

# Uso de Inteligencia Artificial

Durante el desarrollo se utilizó IA como herramienta de apoyo para:

- Organización de arquitectura
- Mejora de documentación técnica
- Aplicación de buenas prácticas

La implementación fue revisada manualmente y probada en entorno local.

---

#  Resultado

Proyecto funcional que demuestra:

- Autenticación segura con JWT  
- Protección de dashboard  
- CRUD estructurado  
- Base de datos relacional normalizada  
- Código organizado en capas  
- Documentación profesional para revisión técnica  

---

•	¿Cuál sería el prompt que le darías a la IA para que te genere el código de este módulo?

Genera un módulo en PHP para un sistema de inventario que tengan las siguientes características, autenticación de usuarios usando JWT, conexión a MySQL, funciones para CRUD de productos, categorías, entradas y salidas de inventario. Asegúrate de usar consultas preparadas, validar datos de entrada, proteger rutas privadas mediante JWT, y validaciones necesarias para el sistema.


•	¿Cuáles serían las funcionalidades extra que agregarías al proyecto?
-Registro de usuarios con roles y permisos distintos para acceder o modificar el sistema.
-Exportación de reportes a Excel o PDF.
-Notificaciones por email cuando el stock esté bajo.
-Dashboard con gráficos de stock y movimientos.
-Cuando se llegue al minimo de stock puede decir una alerta antes de estar en un nivel mas bajo.

•	¿Cuáles serían las funcionalidades básicas y las buenas prácticas de código que pedirías?
-CRUD completo para productos, categorías, entradas y salidas.
-Login seguro con JWT y validación de rutas privadas.
-Conexión segura a la base de datos.
-Hash seguro de contraseñas.
-Manejo de errores y mensajes claros al usuario.

-Uso de funciones y métodos claros y reutilizables.
-Comentarios explicativos en funciones y métodos importantes.
-Validación de datos de entrada antes de ejecutar consultas SQL.
-Cumplir con convenciones de nombres consistentes para variables, métodos y archivos.
-Protección contra inyecciones SQL y ataques comunes.
 

