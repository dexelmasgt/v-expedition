# V-Expedition · Propuesta de Desarrollo Web

---

## Resumen Ejecutivo

**Cliente:** V-Expedition
**Proyecto:** Desarrollo de sitio web desde cero
**URL:** www.v-expedition.com
**Fecha:** Mayo 2026

**Presentado por:** Dexel Mas — Ing. en Sistemas, Colegiado 21201
**Contacto:** [dmas@kreatiflab.com](mailto:dmas@kreatiflab.com)

**Presentado por:** KreatifLab
**Contacto:** [info@kreatiflab.com](mailto:info@kreatiflab.com) | [kreatiflab.com](https://kreatiflab.com)

Se realizó el desarrollo completo del sitio web de **V-Expedition**, agencia de viajes especializada en tours por Petén y Guatemala. El proyecto se ejecutó desde cero sobre el dominio `www.v-expedition.com`, creando una presencia digital premium que compite con los líderes mundiales del turismo de aventura y experiencias.

El diseño se inspira en referentes internacionales como Abercrombie & Kent, Black Tomato y Exceptional Travel, aplicando las mejores prácticas de UI/UX, animación de alto impacto y performance.

---

## Análisis de Referencias (Benchmarking)

Se analizaron 3 sitios web de agencias de viajes premium como inspiración para el desarrollo:

### 1. Abercrombie & Kent — [abercrombiekent.com](https://www.abercrombiekent.com/)
**Posicionamiento:** Pionera del turismo de lujo experiencial — "Life, Well-Travelled"
**Aprendizajes clave:**
- Navegación masiva tipo mega-menú por destinos y experiencias
- Paleta cálida (terracota, linen, onyx) que evoca aventura y sofisticación
- Hero cinematográfico con video de fondo + storytelling de marca
- Integración de filantropía como parte de la propuesta de valor
- Tipografía serif elegante para transmitir tradición y calidad

**Inspiración:** Hero con video/imagen full-screen + menú jerárquico por destino/tipo de viaje

### 2. Black Tomato — [blacktomato.com](https://www.blacktomato.com/)
**Posicionamiento:** Vacaciones a medida ultra-personalizadas, narrativa de marca fuerte
**Aprendizajes clave:**
- Navegación innovadora por "Who / What / Where" — enfoque en el viajero
- Diseño audaz con paleta distintiva (rosa/negro) y estilo cinematográfico
- Trip Finder interactivo para filtrar viajes por intereses
- Microexperiencias con nombres creativos (Blink, Get Lost, Field Trip)
- "Enquire Now" como CTA principal siempre visible

**Inspiración:** Sistema de navegación por tipo de experiencia + CTAs persistentes

### 3. Exceptional Travel — [exceptional-travel.com](https://exceptional-travel.com/)
**Posicionamiento:** Viajes de lujo a medida con servicio personal — "Explore. Dream. Discover."
**Aprendizajes clave:**
- Mapa mundial interactivo como navegación visual principal
- Navegación por preguntas: "Where? / When? / What?" — reduce fricción
- Testimonios reales con nombres como pilar de confianza
- Filosofía de "Personal Service / Personal Experience / Personal Choice"
- Diseño limpio y elegante con generoso espacio negativo

**Inspiración:** Mapa interactivo de Guatemala + navegación por preguntas

---

## Diagnóstico del Sitio Actual

**No aplica** — El proyecto se desarrolla desde cero. El dominio `www.v-expedition.com` está registrado pero sin contenido.

---

## Estructura del Sitio

```
━━━ HEADER ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Logo V-Expedition
  [Inicio] [Tours] [Galería] [Blog] [Contacto]  ·  CTA "Reservar"

━━━ HERO ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Video/imagen full-screen de Petén (Tikal, selva maya)
  Overlay gradiente verde oscuro + partículas
  "Descubre la magia de Petén"
  Subtítulo + CTA principal

━━━ TOURS DESTACADOS ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Grid 3 columnas con efecto 3D hover
  [Tikal Sunrise] [Yaxhá] [Lago Petén] [Más tours →]

━━━ ¿POR QUÉ V-EXPEDITION? ━━━━━━━━━━━━━━━━━━━━━━━━
  3 pilares: Local · Seguro · Único

━━━ GALERÍA ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Masonry de fotos + video tours con lightbox animado

━━━ TESTIMONIOS ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Carrusel automático de clientes reales

━━━ BLOG / TIPS ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  3 artículos recientes (cards con animación)

━━━ CTA FINAL ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  "Tu próxima aventura te espera"
  WhatsApp directo + Formulario + Redes sociales

━━━ CONTACTO ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Formulario + Mapa interactivo de Petén + WhatsApp

━━━ FOOTER ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  Logo V-Expedition · Enlaces · Redes sociales
  Copyright · KreatifLab
```

**Páginas del sitio:**
- **Inicio** — Landing con hero + tours destacados + proof social
- **Tours** — Listado de paquetes con filtros (destino, duración, precio)
- **Tour individual** — Detalle, itinerario, galería, incluye/no incluye, botón reservar
- **Galería** — Fotos y videos categorizados con lightbox
- **Blog** — Tips de viaje, guías, cultura maya
- **Contacto** — Formulario + WhatsApp directo + mapa interactivo

**Flujo de usuario:**
```
Llega → Hero impactante → Explora tours → Selecciona tour
  → Ve detalles e itinerario → Clic "Reservar/Consultar"
  → Formulario/WhatsApp → Confirmación
```

---

## Decisiones de Diseño

### Paleta de Colores

| Color | Código | Uso |
|-------|--------|-----|
| Verde selva | `#1B4D3D` | Primary — evoca la naturaleza de Petén |
| Dorado cálido | `#D4A853` | Acento — amanecer en Tikal, premium |
| Crema | `#F5F0E8` | Fondo claro |
| Negro profundo | `#0D1117` | Fondo modo oscuro |
| Blanco hueso | `#FAF7F2` | Texto sobre oscuro |

**Por qué:** El verde evoca la selva, la naturaleza y los paisajes de Petén. El dorado representa el sol del amanecer en Tikal y la herencia maya. El fondo oscuro transmite sofisticación aventurera.

### Tipografía

| Fuente | Uso |
|--------|-----|
| **Playfair Display** | Títulos, hero, nombres (serif elegante) |
| **Inter** | Cuerpo, navegación, formularios (sans-serif legible) |

**Por qué:** Combinación validada por los sitios de referencia. Playfair Display aporta el toque premium; Inter garantiza legibilidad en pantalla.

### UX Highlights

- **Scroll reveal con parallax** en cada sección — efecto cinematográfico
- **Hero con video + partículas** animadas de fondo
- **Efecto 3D hover** en tarjetas de tours (rotación sutil + glow)
- **Navegación glassmorphism** con blur al hacer scroll
- **Lightbox en galería** con zoom y transiciones suaves
- **Animaciones de entrada** progresivas al hacer scroll

### Tono Visual
**Premium aventurero** — elegancia natural con toques de misterio y exploración.

---

## Propuesta de Valor

1. **<strong>Expertos locales auténticos</strong>** — Guías de la región que conocen cada rincón de Petén, no guías genéricos
2. **<strong>Experiencias exclusivas</strong>** — Amanecer en Tikal sin multitudes, sitios arqueológicos poco conocidos, tours personalizados
3. **<strong>Conecta con la cultura maya viva</strong>** — No solo ruinas: comunidades locales, gastronomía, artesanía, ceremonias
4. **<strong>Viaje sin preocupaciones</strong>** — Coordinación total: transporte, hospedaje, comidas, guías, permisos — todo incluido
5. **<strong>Turismo responsable</strong>** — Compromiso con la conservación de la selva y las comunidades del Petén
6. **<strong>Atención 100% personalizada</strong>** — Desde el primer mensaje hasta el regreso, un solo contacto humano real

---

## Stack Técnico

| Tecnología | Uso |
|------------|-----|
| HTML5 semántico + ARIA | Estructura accesible del sitio |
| CSS3 + Custom Properties | Estilos, theming claro/oscuro, animaciones |
| Vanilla JavaScript (ES6+) | Scroll reveal, parallax, lightbox, menú, interactividad |
| Intersection Observer API | Animaciones performantes al hacer scroll |
| CSS Grid + Flexbox | Layout responsive |
| PHP ligero (send.php) | Formulario de contacto a email |
| Google Maps Embed API | Mapa interactivo de Petén |
| WhatsApp API (link directo) | Botón de contacto inmediato |
| Font Awesome 6 | Iconografía profesional |

**Nota:** Sin frameworks ni CMS. Sitio 100% estático, ultra-rápido, optimizado para SEO.

---

## Paquetes de Inversión

| Concepto | Básico | Premium | Full |
|----------|--------|---------|------|
| Diseño | Tema responsive estándar basado en plantilla | Diseño premium con animaciones, micro-interacciones, personalización avanzada | Diseño UI/UX a medida desde cero + identidad visual completa |
| Páginas | 1 página (landing completo) | 3–5 páginas (inicio, tours, galería, blog, contacto) | 5+ páginas + panel admin |
| Animaciones | Scroll reveal básico | Parallax, hover 3D, lightbox, partículas en hero | Todo + cursor personalizado, transiciones avanzadas |
| Interactividad | Formulario de contacto funcional | Sliders, galería masonry, filtros de tours, mapa interactivo | Dashboard admin con CRUD de tours, buscador interno, multi-idioma |
| Backend | Formulario conectado a email (PHP) | API REST ligera (blog + tours desde JSON) | Backend completo con DB, autenticación, CRUD de tours |
| CMS | Contenido hardcodeado en HTML | Secciones dinámicas vía JSON | CMS completo (admin web para gestionar tours y contenido) |
| Integraciones | Redes sociales, mapa Google Maps | GA4, WhatsApp directo, newsletter | CRM, pasarela de pagos, automatizaciones |

| | Básico | Premium | Full |
|--|--------|---------|------|
| **Inversión** | **Q.4,500** | **Q.9,000** | **Q.16,000** |
| Mantenimiento anual | Q.800 | Q.1,600 | Q.2,400 |

> El mantenimiento cubre cambios menores en el contenido del sitio (texto, imágenes, actualizaciones de tours, etc.).

---

## Próximos Pasos Recomendados

- [ ] Configurar dominio `www.v-expedition.com` con hosting
- [ ] Instalar Google Analytics 4 y Google Search Console
- [ ] Crear perfiles de redes sociales (IG, FB, TikTok) alineados al tono visual
- [ ] Producir contenido fotográfico y video profesional de los tours
- [ ] Publicar artículos de blog semanales (tips, guías, cultura maya)
- [ ] Capturar testimonios de clientes reales post-tour
- [ ] Implementar SEO on-page + estrategia de palabras clave locales
- [ ] Monitorear rendimiento con informes mensuales de analytics

---

*Documento preparado por KreatifLab para V-Expedition · Mayo 2026*
