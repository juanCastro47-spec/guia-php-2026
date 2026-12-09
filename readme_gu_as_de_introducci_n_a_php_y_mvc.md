# Introducción a PHP 8.x y Arquitectura MVC

* **Autor:** [Tu Nombre Completo]
* **Programa / Ficha:** [Nombre del Programa / Número de Ficha]

Repositorio práctico con el material y ejercicios organizados progresivamente en **16 guías de aprendizaje**, abarcando desde los fundamentos del lenguaje PHP hasta el desarrollo de una aplicación web completa bajo el patrón **Modelo-Vista-Controlador (MVC)** con PDO y MySQL.

## Estructura del Proyecto

### Fase 1: Fundamentos de PHP

* **`01_guia_sintaxis_php/`** — Etiquetas PHP, salida de datos (`echo`, `print`) e integración con HTML.
* **`02_guia_variables_php/`** — Tipos de datos escalares y compuestos, tipado estricto (`strict_types`) y ejercicios prácticos de inventario.
* **`03_guia_funcion_var_dump_php/`** — Depuración e inspección de variables, arreglos y objetos con `var_dump()`.
* **`04_guia_funciones_php/`** — Declaración, invocación, paso de parámetros y retorno de valores.
* **`05_guia_condicionales_y_ciclos_php/`** — Estructuras de control (`if`, `switch`, `match`) y bucles (`while`, `do-while`, `for`).

### Fase 2: Programación Orientada a Objetos (POO)

* **`06_guia_poo_php/`** — Clases, encapsulamiento, herencia, polimorfismo, constructores y destructores.
* **`07_guia_imperativa_vs_poo/`** — Comparativa práctica entre código imperativo y el paradigma orientado a objetos.

### Fase 3: Arquitectura MVC, Seguridad y Persistencia

* **`08_guia_introduccion_mvc/`** — Separación de responsabilidades (Modelo, Vista, Controlador) y validación de entrada.
* **`09_guia_aplicando_mvc/`** — Implementación del *Front Controller* (`index.php`), plantillas y listas blancas de navegación.
* **`10_guia_mvc_pdo_estructura_base/`** — Conexión segura a MySQL mediante **PDO** y estructura base del proyecto.
* **`11_guia_persistencia_create_post_mvc/`** — Operación `CREATE` mediante `POST`, sentencias preparadas y cifrado de contraseñas (`password_hash`).
* **`12_guia_login_y_sesiones_mvc/`** — Autenticación de usuarios (`password_verify`), control de sesiones y protección de rutas (*SessionGuard*).
* **`13_guia_lectura_multirregistro_xss_mvc/`** — Consultas multirregistro (`READ`) y prevención de ataques XSS con `htmlspecialchars`.
* **`14_guia_update_y_soft_delete_mvc/`** — Actualización de registros en dos fases (`UPDATE`) y borrado lógico (*Soft Delete*).
* **`15_guia_refactorizacion_mvc/`** — Desacoplamiento de responsabilidades mediante `RouterController`.
* **`16_guia_relaciones_1n_mvc/`** — Gestión de relaciones **Uno a Muchos (1:N)** (`categorias` y `productos`) con `INNER JOIN` y claves foráneas.

## Requisitos Técnicos

* **PHP:** 8.1 o superior (con extensión `pdo_mysql` habilitada).
* **Base de Datos:** MySQL 8.0 / MariaDB.
* **Servidor Local:** Apache / Nginx (XAMPP, Laragon, WAMP o Docker).