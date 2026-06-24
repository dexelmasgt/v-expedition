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

### Sitio dinámico (CMS, raíz)
- PHP 8+ con PDO + MySQL
- Arquitectura MVC simple (models en `models/`)
- Admin panel en `admin/` con login, dashboard, CRUD
- MySQL (ver `cms_database.sql` para schema completo)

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
├── styles.css              # Estilos globales (1157 líneas)
├── script.js               # Interactividad (796 líneas)
├── send.php                # Backend formulario de contacto (JSON API)
├── tours.json              # Datos de tours, testimonios, blog
├── presentacion.md/.html   # Propuesta de desarrollo (KreatifLab)
├── prompt-diseno.md        # Especificación de diseño original
├── cms_database.sql        # Schema completo MySQL
├── .htaccess               # Security headers, HTTPS, CSP, caching
├── robots.txt              # Crawl rules
├── sitemap.xml             # SEO sitemap
│
├── config/                 # Config CMS (PHP)
│   ├── constants.php       # Constantes, helpers, session
│   └── database.php        # Clase Database (PDO singleton)
├── models/                 # Modelos del CMS (PHP)
│   ├── Tour.php            # CRUD tours
│   ├── Lead.php            # CRUD leads/contactos
│   ├── Reserva.php         # CRUD reservas
│   ├── User.php            # Autenticación admin
│   ├── Config.php          # Configuración dinámica
│   ├── Categoria.php       # CRUD categorías de blog
│   ├── Post.php            # CRUD posts de blog
│   ├── Galeria.php         # CRUD galería de imágenes
│   └── Testimonio.php      # CRUD testimonios
│
├── admin/                  # Panel de administración (PHP)
│   ├── login.php           # Login
│   ├── logout.php          # Logout
│   ├── dashboard.php       # Dashboard con stats
│   ├── layout.php          # Layout admin (sidebar + topbar)
│   ├── footer.php          # Footer admin
│   ├── tours/              # CRUD tours (index, create, edit, delete)
│   ├── leads/              # Gestión leads (index, view)
│   ├── reservas/           # Gestión reservas (index, view)
│   ├── posts/              # CRUD blog posts
│   ├── galeria/            # CRUD galería
│   ├── testimonios/        # CRUD testimonios
│   └── config/             # Configuración del sitio
│
├── design-system/          # Design system documentation
│   └── v-expedition/
│       └── MASTER.md       # Paleta, tipografía, tokens
│
├── css/                    # CSS legacy
├── js/                     # JS legacy (jQuery)
├── .agents/                # Skills de opencode
└── .opencode/              # Config de plugin opencode
    ├── package.json        # @opencode-ai/plugin 1.17.9
    └── skills/
        └── ui-ux-pro-max/  # Skill UI/UX personalizado
```

---

## Base de Datos

**Motor:** MySQL con charset `utf8mb4_unicode_ci`

**Tablas:**
| Tabla | Descripción |
|-------|-------------|
| `users` | Administradores (login con password_hash) |
| `tours` | Paquetes turísticos (slug único, campo destacado) |
| `categorias` | Categorías de blog |
| `posts` | Artículos del blog (FK a categorias) |
| `tags` / `posts_tags` | Etiquetas y relación muchos-a-muchos |
| `testimonios` | Testimonios de clientes |
| `galeria` | Imágenes de la galería |
| `leads` | Contactos/leads (fuente, estado pipeline) |
| `reservas` | Reservas (FK a leads y tours) |
| `mensajes_chat` | Chat en tiempo real |
| `config` | Configuración clave-valor del sitio |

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

### PHP (CMS raíz)
- `BASE_URL` en `config/constants.php` apunta a `https://www.kreatiflab.com/v-expedition`
- Sesión iniciada en `constants.php` via `session_start()`
- Helpers: `sanitize()`, `slugify()`, `formatCurrency()`, `isLoggedIn()`, `isAdmin()`, `redirect()`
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
| `/` | `index.html` | — |
| `/tours` | `tours.html` | — |
| `/tour/:slug` | `tour.html?id=` | — |
| `/galeria` | `galeria.html` | — |
| `/blog` | `blog.html` | — |
| `/contacto` | `contacto.html` | `send.php` (API JSON) |
| `/admin` | — | `admin/login.php` |

---

## Comandos

No hay build system, package.json, ni task runner configurados. El sitio es completamente estático (lado estático) o servido vía PHP (lado dinámico).

Para servir localmente:
- Estático: usar cualquier servidor HTTP (Live Server, Python http.server, etc.)
- PHP: `php -S localhost:8000` (para admin panel y send.php)

No hay tests, linters ni typecheck configurados.

---

## Skills de opencode Instalados

- `accessibility` — auditoría WCAG 2.2
- `auto-benchmark-web` — propuestas y benchmark de sitios web
- `frontend-design` — diseño UI de alta calidad
- `seo` — optimización para buscadores
- `ui-ux-pro-max` — diseño UI/UX con base de datos de búsqueda (`.opencode/skills/`)

Skills provide specialized instructions and workflows for specific tasks.
Use the skill tool to load a skill when a task matches its description.
