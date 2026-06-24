# V-Expedition — Guía del Proyecto

## Descripción
Sitio web de agencia de viajes especializada en tours por Petén y Guatemala. Dos implementaciones coexisten: una versión **estática** (HTML/CSS/JS vanilla) y una versión **dinámica** con PHP + MySQL + panel admin.

---

## Stack Técnico

### Sitio estático (raíz)
- HTML5 semántico + ARIA
- CSS3 con Custom Properties (theming claro/oscuro)
- Vanilla JavaScript ES6+ (sin frameworks)
- PHP ligero (`send.php` para formulario de contacto)
- Datos desde `tours.json` con fallback inline en `script.js`

### Sitio dinámico (`sitio2/`)
- PHP 8+ con PDO + MySQL
- Arquitectura MVC simple (models en `sitio2/models/`)
- Admin panel en `sitio2/admin/` con login, dashboard, CRUD
- MySQL (ver `base_de_datos.sql` para schema completo)

---

## Estructura del Proyecto

```
v-expedition/
├── index.html              # Landing page (estático)
├── tours.html              # Listado de tours (estático)
├── tour.html               # Detalle de tour (estático, ?id=)
├── galeria.html            # Galería de imágenes
├── blog.html               # Blog
├── contacto.html           # Formulario de contacto
├── styles.css              # Estilos globales (1098 líneas)
├── script.js               # Interactividad (744 líneas)
├── send.php                # Backend formulario de contacto
├── tours.json              # Datos de tours, testimonios, blog
├── presentacion.md/.html   # Propuesta de desarrollo (KreatifLab)
├── prompt-diseno.md        # Especificación de diseño original
├── base_de_datos.sql       # Schema completo MySQL
│
├── sitio2/                 # Implementación PHP dinámica
│   ├── config/
│   │   ├── constants.php   # Constantes, helpers, session
│   │   └── database.php    # Clase Database (PDO)
│   ├── models/
│   │   ├── Tour.php        # CRUD tours
│   │   ├── Lead.php        # CRUD leads/contactos
│   │   ├── Reserva.php     # CRUD reservas
│   │   ├── User.php        # Autenticación admin
│   │   └── Config.php      # Configuración dinámica
│   ├── public/             # Front-end público PHP
│   │   ├── index.php       # Home
│   │   ├── tours.php       # Listado tours (con filtros)
│   │   ├── tour.php        # Detalle tour (?slug=)
│   │   ├── contacto.php    # Contacto
│   │   ├── header.php      # Header global
│   │   └── footer.php      # Footer
│   └── admin/              # Panel de administración
│       ├── login.php       # Login
│       ├── dashboard.php   # Dashboard con stats
│       ├── layout.php      # Layout admin (sidebar + topbar)
│       ├── tours/          # CRUD tours (index, create, edit, delete)
│       ├── leads/          # Gestión leads (index, view)
│       ├── reservas/       # Gestión reservas (index, view)
│       └── config/         # Configuración del sitio
│
├── css/                    # CSS legacy
├── js/                     # JS legacy (jQuery)
└── .agents/                # Skills de opencode
```

---

## Base de Datos

**Motor:** MySQL con charset `utf8mb4_unicode_ci`

**Tablas:**
| Tabla | Descripción |
|-------|-------------|
| `users` | Administradores (login con password_hash) |
| `tours` | Paquetes turísticos (slug único, campo destacado) |
| `leads` | Contactos/leads (fuente, estado pipeline) |
| `reservas` | Reservas (FK a leads y tours) |
| `config` | Configuración clave-valor del sitio |
| `mensajes_chat` | Chat en tiempo real |

**Credenciales DB (dev):**
- Host: `vuxmysql13`
- DB: `v_expedition`
- User: `vexpedition`
- Pass: `Vexpedition2026@`

**Credenciales admin:**
- Email: `admin@v-expedition.com`
- Pass: `admin123`

---

## Convenciones de Código

### Estático (HTML/CSS/JS)
- Sin comentarios en producción
- CSS Custom Properties con prefijo `--ve-`
- Toggle claro/oscuro con `[data-theme="light"]`
- Animaciones solo con `transform` y `opacity`
- Lazy loading nativo en `<img loading="lazy">`
- Intersección de parallax y scroll reveal vía IntersectionObserver

### PHP (sitio2)
- `BASE_URL` en `constants.php` apunta a `https://www.kreatiflab.com/v-expedition`
- Sesión iniciada en `constants.php` via `session_start()`
- Helpers: `sanitize()`, `slugify()`, `formatCurrency()`, `isLoggedIn()`
- Models estáticos con `Database::query()` para SQL directo
- `htmlspecialchars()` en toda salida de datos
- Admin layout con sidebar fijo y topbar sticky
- Paths: siempre usar `__DIR__` y paths absolutos con constantes

### Admin Panel
- Sidebar con navegación fija (260px)
- Topbar sticky con breadcrumb y acceso a ver sitio
- Estilos CSS inline en cada archivo (no hay CSS separado)
- Stats en cards con iconos de color
- Tablas con badges de estado y acciones por fila

---

## Páginas y Rutas

| Ruta | Archivo (estático) | Archivo (PHP) |
|------|-------------------|---------------|
| `/` | `index.html` | `sitio2/public/index.php` |
| `/tours` | `tours.html` | `sitio2/public/tours.php` |
| `/tour/:slug` | `tour.html?id=` | `sitio2/public/tour.php?slug=` |
| `/galeria` | `galeria.html` | — |
| `/blog` | `blog.html` | — |
| `/contacto` | `contacto.html` | `sitio2/public/contacto.php` |
| `/admin` | — | `sitio2/admin/login.php` |

---

## Comandos

No hay build system, package.json, ni task runner configurados. El sitio es completamente estático (lado estático) o servido vía PHP (lado dinámico).

Para servir localmente:
- Estático: usar cualquier servidor HTTP (Live Server, Python http.server, etc.)
- PHP: `php -S localhost:8000 -t sitio2/public`

No hay tests, linters ni typecheck configurados.

---

## Skills de opencode Instalados

- `accessibility` — auditoría WCAG 2.2
- `auto-benchmark-web` — propuestas y benchmark de sitios web
- `frontend-design` — diseño UI de alta calidad
- `seo` — optimización para buscadores
