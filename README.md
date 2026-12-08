# JoJo Fandom Hub — Administración (CodeIgniter 4)

Plataforma web para seguidores de la franquicia *JoJo's Bizarre Adventure*. Este repositorio contiene la **base del sistema (autenticación con roles)** y el **módulo de administración** que alimenta el Core «Perfil de afinidad JoJo» definido en el Documento de Especificación Funcional.

## Enlaces

| Recurso | Enlace |
|---|---|
| Aplicación desplegada | https://crud-codeigniter-yixl.onrender.com |
| Video de la Tarea 8 (administración MVC) | PEGAR_ENLACE_DEL_VIDEO_AQUI |
| Video del CRUD inicial (tarea anterior) | https://youtu.be/T1rAPfdlSPw |

> El plan gratuito de Render "duerme" el servicio tras un rato sin visitas: la primera carga puede tardar casi un minuto.

## 1. Descripción del proyecto

El sistema se desarrolla con el patrón **MVC (Modelo-Vista-Controlador)** sobre **CodeIgniter 4** y una base de datos relacional **MySQL**. El proyecto completo contempla:

- **Gestión de cuentas:** inicio de sesión con roles *Usuario* y *Administrador*.
- **Catálogo de personajes** por partes de la saga, con descripción e imágenes.
- **Catálogo de anime y géneros**, administrado por los administradores.
- **Core (Perfil de afinidad JoJo):** test de compatibilidad con personajes, perfil de intereses, recomendación de anime y de usuarios afines.

**Estado actual:** el **Core «Perfil de afinidad JoJo»** está completo: registro de usuarios, test de compatibilidad, resultado con ranking, perfil de intereses (automático y manual), historial, recomendación de anime con catálogo y ficha, y usuarios y grupos afines. El módulo de administración (Tarea 8) alimenta todos esos datos. Quedan fuera del Core las funciones globales de apoyo: capítulos, comentarios en personajes y consulta pública de personajes.

## 2. Tecnologías utilizadas

- **Framework:** CodeIgniter 4.7
- **Lenguaje:** PHP 8.2 o superior
- **Base de datos:** MySQL (local con XAMPP; en producción, Aiven for MySQL)
- **Arquitectura:** Modelo-Vista-Controlador (MVC)
- **Dependencias:** Composer
- **Frontend:** HTML, CSS y JavaScript sin librerías (tema morado y dorado en `public/css/jojo-theme.css`)
- **Despliegue:** Docker (PHP 8.2 + Apache) en Render
- **Control de versiones:** Git y GitHub

## 3. Roles y acceso

| Rol | Acceso |
|---|---|
| **ADMIN** | Panel de administración completo (`/admin`) |
| **USER** | Bienvenida, test de compatibilidad, perfil de intereses y anime recomendado. Si intenta entrar a `/admin` recibe un error 403 |
| Visitante | `/login` y `/registro` (crear cuenta). Cualquier otra ruta lo redirige al login |

## 4. Módulo de administración

| Módulo | Ruta | Qué hace |
|---|---|---|
| Inicio | `/admin` | Contadores del sistema y orden recomendado de carga |
| Partes | `/admin/partes` | CRUD de las partes de la saga |
| Personajes | `/admin/personajes` | CRUD con imagen; cada personaje pertenece a una parte |
| Géneros | `/admin/generos` | CRUD de géneros |
| Anime | `/admin/animes` | CRUD con portada y relación N:M con géneros |
| Test | `/admin/preguntas` | CRUD de preguntas, opciones y **pesos 0-3** hacia personajes y géneros |
| Usuarios | `/admin/usuarios` | Listar, crear, cambiar rol o contraseña y eliminar usuarios |

### Cómo alimenta el Core cada módulo

- **Preguntas, opciones y pesos** → cálculo de compatibilidad con personajes y géneros del test.
- **Partes y personajes** → resultado del test (personaje principal con imagen).
- **Géneros y anime** → recomendación de anime por coincidencia de géneros.
- **Usuarios y roles** → autorización y, más adelante, usuarios afines.

## 5. Core: Perfil de afinidad JoJo

Funcionalidades para el usuario con sesión iniciada:

| Pantalla | Ruta | Qué hace |
|---|---|---|
| Registro | `/registro` | Crea una cuenta con rol `USER` (el rol nunca se toma del formulario) |
| Test | `/test` | Presentación, botón para comenzar o repetir e historial de intentos |
| Preguntas | `/test/pregunta` | Una pregunta a la vez, con barra de progreso y botones Anterior / Siguiente |
| Resultado | `/test/resultado/{id}` | Personaje principal con imagen, porcentaje, descripción y ranking |
| Mi perfil | `/perfil` | Personajes, partes y géneros de interés (origen test o manual) e historial |
| Editar intereses | `/perfil/editar` | Selección manual de personajes favoritos, partes de la saga y géneros |
| Anime recomendado | `/anime` | Anime ordenado por porcentaje de coincidencia con los géneros del perfil |
| Catálogo y ficha | `/anime/catalogo`, `/anime/{id}` | Todo el catálogo y la información básica de cada anime |
| Afines | `/afines` | Usuarios con mayor afinidad, intereses compartidos y grupos de interés |

Toda la lógica de cálculo está en `app/Libraries/AffinityService.php` y sigue las fórmulas del documento de especificación:

- **A) Compatibilidad con personajes:** `( Σ peso de la opción elegida ÷ Σ peso máximo de cada pregunta ) × 100`. El resultado **se deriva recorriendo las tablas** (`usuarios → quiz_attempts → attempt_answers → quiz_options → option_character_weights → characters`); la pantalla de resultado muestra ese detalle pregunta por pregunta. El primero del ranking es el resultado principal y los tres primeros se guardan en el perfil con peso = compatibilidad ÷ 100.
- **B) Géneros afines:** el mismo cálculo con los pesos por género; los de peso normalizado ≥ 0,5 pasan al perfil con origen `TEST`. Los que el usuario elige manualmente se guardan con peso 1,0 y origen `MANUAL`.
- **C) Recomendación de anime:** `( Σ peso del usuario en los géneros del anime ÷ nº de géneros del anime ) × 100`, calculada con una consulta SQL que recorre `usuarios → user_genres → genres → anime_genres → animes`. Solo se muestran los de coincidencia mayor a 0, ordenados por coincidencia y luego por calificación. La ficha del anime muestra el cálculo.
- **D) Usuarios afines:** cada perfil es un vector (personajes, partes con peso 1 y géneros) y la afinidad es la **similitud del coseno** × 100, calculada en la base de datos con un auto-`JOIN` de las tablas `user_characters`, `user_parts` y `user_genres` (producto punto con `SUM` y normas con `SQRT`). Cada usuario recomendado tiene un desplegable que muestra el cálculo. Se recomiendan hasta 10 usuarios con al menos 30 %, indicando los intereses compartidos. Nadie aparece como recomendación de sí mismo.
- **Grupos de interés:** no se guardan en la base de datos; se calculan al vuelo agrupando a los usuarios por su interés dominante (el de mayor peso; desempate: parte, personaje, género). Ejemplo: «Fans de la Parte 4».

Reglas de negocio aplicadas:

- Solo los usuarios autenticados hacen el test, editan su perfil y ven recomendaciones.
- Un intento solo se guarda si **todas** las preguntas activas fueron respondidas; los incompletos no modifican el perfil.
- Al repetir el test se crea un nuevo intento y el perfil se actualiza con el más reciente, **sin borrar las selecciones manuales**.
- Solo el dueño de un intento puede ver su resultado.
- En el servidor se comprueba que cada opción enviada pertenezca a la pregunta actual y que cada id del perfil exista.

Datos de ejemplo:

- `php spark db:seed TestSeeder`: 34 personajes de las 8 partes (protagonistas, aliados y villanos), 10 preguntas con sus opciones y pesos, y 15 anime (calificaciones aproximadas, solo de referencia).
- `php spark db:seed DemoSeeder`: 6 usuarios de demostración con perfiles (contraseña `Demo1234`, solo para pruebas) para ver los usuarios afines.

## 6. Seguridad y validaciones en back-end

Todas las validaciones se ejecutan **en el servidor**, antes de guardar en la base de datos; el HTML y el JavaScript solo son una ayuda visual.

**Autenticación y autorización**

- Filtros de CodeIgniter: `auth` (sesión iniciada), `admin` (rol ADMIN) y `csrf` (token en todos los formularios POST).
- Contraseñas con `password_hash()` y `password_verify()`.
- Las acciones destructivas usan POST, no enlaces GET.

**Datos sensibles del Core**

| Dato | Validación |
|---|---|
| Peso de una opción de respuesta | `in_list[0,1,2,3]` (alimenta las fórmulas de compatibilidad) |
| Calificación (rating) del anime | numérica entre 0 y 10 (desempata las recomendaciones) |
| Activar una pregunta del test | mínimo 2 opciones y pesos de personajes en cada opción; si deja de cumplirse se desactiva sola |
| Imágenes | `is_image`, `mime_in` (JPG, PNG, WEBP), máximo 2 MB y nombre aleatorio |
| Nombre de género, número de parte y usuario | únicos (`is_unique`) y, además, `UNIQUE` en la base de datos |

**Cuentas y permisos**

- Contraseña: mínimo 8 caracteres, con mayúscula, minúscula y número.
- Rol: solo `ADMIN` o `USER` (`in_list`).
- Un administrador no puede quitarse su propio rol ni eliminar su propia cuenta.
- Siempre debe existir al menos un administrador.

**Claves foráneas sin inputs manuales**

- Todas se eligen en desplegables o casillas de selección, y el servidor comprueba con `is_not_unique[tabla.id]` que el registro exista.
- **Dropdown dependiente Parte → Personaje:** al asignar pesos se elige primero la parte y el segundo desplegable se llena por AJAX (`GET /admin/api/partes/{id}/personajes`, respuesta JSON). El servidor vuelve a comprobar que el personaje pertenezca a la parte elegida.

## 7. Estructura del proyecto

```text
crud-codeigniter/
├── app/
│   ├── Config/            Routes.php, Filters.php, Database.php ...
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── BienvenidaController.php
│   │   ├── RegistroController.php  registro público
│   │   ├── TestController.php      test de compatibilidad
│   │   ├── PerfilController.php    perfil de intereses (ver y editar)
│   │   ├── CatalogoAnimeController.php  recomendados, catálogo y ficha
│   │   ├── AfinesController.php    usuarios y grupos afines
│   │   └── Admin/         Dashboard, Parte, Personaje, Genero, Anime,
│   │                      Pregunta, Opcion, Peso y Usuario
│   ├── Database/
│   │   ├── Migrations/    tablas de usuarios y del Core
│   │   └── Seeds/         CoreSeeder, TestSeeder, DemoSeeder y AdminSeeder
│   ├── Filters/           AuthFilter.php y AdminFilter.php
│   ├── Helpers/           seguridad_helper.php (complejidad de contraseña)
│   ├── Libraries/         AffinityService.php (fórmulas del Core)
│   ├── Language/es/       mensajes de validación en español
│   ├── Models/            Usuario, Parte, Personaje, Genero, Anime, Pregunta, Opcion
│   └── Views/
│       ├── auth/login.php
│       ├── bienvenida.php
│       ├── test/, perfil/, anime/ y afines/   vistas del Core
│       └── admin/         layout y vistas de cada módulo
├── docker/entrypoint.sh
├── public/
│   ├── css/jojo-theme.css
│   └── uploads/           personajes/ y animes/
├── Dockerfile
├── DEPLOY.md
└── composer.json
```

## 8. Modelo de datos

Basado en el Diagrama Entidad-Relación aprobado. Tablas creadas por las migraciones:

`usuarios` (con columna `rol`), `jojo_parts`, `characters`, `character_images`, `genres`, `animes`, `anime_genres`, `quiz_questions`, `quiz_options`, `option_character_weights` y `option_genre_weights`; y, para el Core del usuario, `quiz_attempts`, `attempt_answers`, `attempt_results`, `user_characters`, `user_parts` y `user_genres`.

Nota: `animes.rating` se define como `DECIMAL(4,2)` (y no `(3,2)`) para poder guardar la calificación 10.00.

## 9. Instalación en local

### Requisitos

- PHP 8.2 o superior (extensiones `intl`, `mysqli` y `mbstring`)
- Composer
- MySQL (por ejemplo con XAMPP)

### Pasos

```bash
# 1. Clonar e instalar dependencias
git clone https://github.com/valemolina567/crud-codeigniter.git
cd crud-codeigniter
composer install

# 2. Crear el archivo .env (copia de "env") y configurar la base de datos
#    database.default.hostname = 127.0.0.1
#    database.default.database = ingenieria_web
#    database.default.username = root
#    database.default.password =
#    database.default.DBDriver = MySQLi
#    database.default.port = 3306
```

3. En phpMyAdmin, crea una base de datos vacía llamada `ingenieria_web`.

```bash
# 4. Crear las tablas
php spark migrate

# 5. Crear el usuario administrador (elige tu propia contraseña)
#    Windows PowerShell:
$env:ADMIN_PASSWORD = "TuClave123"
php spark db:seed AdminSeeder
#    Linux / macOS:
#    ADMIN_PASSWORD=TuClave123 php spark db:seed AdminSeeder

# 6. Datos de ejemplo: partes, géneros, 34 personajes, 10 preguntas con pesos y anime
php spark db:seed TestSeeder
#    (opcional) usuarios de demostración para ver los usuarios afines
php spark db:seed DemoSeeder

# 7. Iniciar el servidor
php spark serve
```

La aplicación queda disponible en http://localhost:8080 (redirige a `/login`). Entra con el usuario `admin` y la contraseña definida en `ADMIN_PASSWORD`.

> No publiques contraseñas reales ni el archivo `.env` en el repositorio.

## 10. Despliegue

La aplicación está desplegada en **Render** (contenedor Docker) con la base de datos en **Aiven for MySQL**. Cada `git push` a `main` redespliega automáticamente y el arranque ejecuta `php spark migrate`. Las variables de entorno necesarias y los pasos están en [DEPLOY.md](DEPLOY.md).

Consideraciones:

- En Render el disco es efímero: las imágenes subidas se pierden en cada despliegue.
- Los datos de producción (Aiven) y los locales (XAMPP) son bases distintas: lo que se carga en un entorno no aparece en el otro.

## 11. Pruebas realizadas

- Inicio de sesión con credenciales correctas e incorrectas, y mensaje de error.
- Redirección al login al intentar entrar a rutas protegidas sin sesión.
- Acceso al panel como ADMIN y error 403 para un usuario con rol USER.
- CRUD completo de partes, personajes (con imagen), géneros, anime (con géneros) y usuarios.
- Creación de preguntas con opciones y pesos mediante el dropdown dependiente Parte → Personaje.
- Rechazo en el servidor de pesos fuera de 0-3, ratings inválidos, roles inexistentes y contraseñas débiles.
- Rechazo de nombres de usuario duplicados.
- Intento de activar una pregunta incompleta.
- Intento de eliminar la propia cuenta o al único administrador.
- Test completo: responder las 10 preguntas, retroceder, finalizar y ver el resultado con ranking.
- Repetir el test y comprobar que el historial y el perfil se actualizan.
- Recomendación de anime según los géneros del perfil, catálogo y ficha de cada anime.
- Edición manual del perfil y comprobación de que repetir el test no borra lo manual.
- Usuarios afines (similitud del coseno) y grupos de interés con los usuarios de demostración.
- Registro de un usuario nuevo (rol USER) y rechazo de usuarios duplicados o contraseñas débiles.
- Despliegue en Render y verificación de las migraciones en Aiven.

## 12. Autoría

Proyecto académico de **Ingeniería Web** — Universidad de las Américas.

**Autora:** Valeria Molina · **Docente:** Juan León.
