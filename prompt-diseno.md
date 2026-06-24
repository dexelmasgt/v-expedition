# Prompt de Diseño — V-Expedition

## 1. Resumen ejecutivo
- **Cliente:** V-Expedition
- **Industria:** Agencia de viajes — tours en Petén y Guatemala
- **Stack técnico:** HTML5 semántico, CSS3 + Custom Properties, Vanilla JavaScript (ES6+), Intersection Observer API, PHP (send.php), Google Maps Embed API, WhatsApp API, Font Awesome 6
- **Tono visual:** Premium aventurero — elegancia natural con toques de misterio y exploración

## 2. Especificación de diseño
- **Paleta de colores:**
  - Primary: `#1B4D3D` — verde selva, evoca la naturaleza de Petén
  - Acento: `#D4A853` — dorado cálido, amanecer en Tikal, herencia maya
  - Fondo claro: `#F5F0E8` — crema, textura cálida
  - Fondo oscuro: `#0D1117` — negro profundo, sofisticación
  - Texto: `#FAF7F2` — blanco hueso sobre oscuro
- **Tipografía:**
  - Títulos: Playfair Display — serif elegante para transmitir tradición y calidad premium
  - Cuerpo: Inter — sans-serif legible para lectura en pantalla
- **UX highlights:**
  - Scroll reveal con parallax en cada sección (efecto cinematográfico)
  - Hero con video full-screen + partículas animadas de fondo
  - Efecto 3D hover en tarjetas de tours (rotación + glow)
  - Navegación glassmorphism con blur progresivo al hacer scroll
  - Lightbox en galería con zoom y transiciones suaves
  - Animaciones de entrada progresivas gobernadas por Intersection Observer
- **Benchmark aplicado:**
  - **Abercrombie & Kent:** Hero cinematográfico con video/imagen full-screen + menú jerárquico por destino
  - **Black Tomato:** Navegación por tipo de experiencia + CTAs persistentes tipo "Enquire Now" + diseño audaz
  - **Exceptional Travel:** Mapa interactivo de destinos + testimonios reales como pilar de confianza + diseño limpio con espacio negativo generoso

## 3. Arquitectura del sitio

**Estructura de navegación:**
```
Inicio | Tours | Galería | Blog | Contacto
```

**Páginas:**

### Inicio (index.html)
- **Header:** Logo + navegación glassmorphism + CTA "Reservar" siempre visible
- **Hero:** Video/imagen full-screen de Petén con overlay gradiente verde oscuro, título "Descubre la magia de Petén", subtítulo y CTA principal. Efecto de partículas animadas en el overlay.
- **Tours Destacados:** Grid de 3 columnas con tarjetas de tours (Tikal Sunrise, Yaxhá, Lago Petén). Cada tarjeta tiene imagen, título, duración, precio y efecto 3D hover con glow dorado. Botón "Ver todos los tours".
- **Por qué V-Expedition:** 3 pilares de valor en columnas: Expertos Locales, Viaje Seguro, Experiencias Únicas. Cada uno con icono, título y descripción. Animación escalonada al hacer scroll.
- **Galería:** Masonry grid de fotos de Petén con lightbox animado al hacer clic. Efecto hover con overlay dorado.
- **Testimonios:** Carrusel automático con fotos de clientes, nombre, país y texto. Control de navegación manual.
- **Blog:** 3 cards de artículos recientes con imagen, categoría, fecha, título y extracto.
- **CTA Final:** Sección con fondo oscuro, texto "Tu próxima aventura te espera", botones de WhatsApp, formulario y redes sociales.
- **Contacto:** Formulario (nombre, email, teléfono, mensaje) + mapa interactivo de Petén + datos de contacto + WhatsApp directo.
- **Footer:** Logo, enlaces rápidos, redes sociales, copyright, créditos KreatifLab.

### Tours (tours.html)
- Header y footer iguales
- Hero interno con título "Nuestros Tours"
- Grid de tours con filtros por destino, duración y precio
- Cada tour: imagen, título, duración, precio, descripción corta, badge de dificultad, CTA "Ver detalles"

### Tour individual (tour.html)
- Hero con imagen del tour
- Itinerario día por día
- Incluye / No incluye
- Galería de imágenes
- Precio y botón de reserva

### Galería (galeria.html)
- Grid masonry con fotos categorizadas
- Lightbox con navegación entre imágenes
- Categorías: Tikal, Yaxhá, Flores, Naturaleza, Cultura

### Blog (blog.html)
- Lista de artículos con imagen, categoría, fecha, extracto
- Paginación o "cargar más"
- Artículo individual con contenido completo

### Contacto (contacto.html)
- Formulario de contacto completo
- Mapa interactivo de Petén
- WhatsApp directo (link wa.me)
- Redes sociales

## 4. Requerimientos funcionales
- [ ] Diseño responsive mobile-first (mín. 3 breakpoints: 480px, 768px, 1024px)
- [ ] Navegación glassmorphism con blur, que se vuelve sólida al hacer scroll
- [ ] Hero con video de fondo + overlay gradiente + partículas animadas
- [ ] Secciones: Hero, Tours, Por qué, Galería, Testimonios, Blog, CTA, Contacto, Footer
- [ ] Formulario de contacto conectado a PHP (send.php) con validación client-side
- [ ] Mapa interactivo de Petén con Google Maps Embed API
- [ ] Galería con lightbox animado (vanilla JS, sin librerías)
- [ ] Carrusel de testimonios automático con controles manuales
- [ ] Animaciones: scroll reveal con Intersection Observer, parallax suave, hover 3D en tarjetas
- [ ] Integraciones: WhatsApp directo (wa.me), redes sociales (IG, FB), Google Analytics 4
- [ ] SEO on-page básico: meta tags, Open Graph, structured data, sitemap.xml
- [ ] Performance: lazy loading nativo en imágenes, WebP-ready, CSS/JS minificado
- [ ] Modo claro/oscuro con CSS Custom Properties y persistencia en localStorage
- [ ] Smooth scroll en toda la navegación

## 5. Instrucciones de implementación

Construye el sitio web completo siguiendo esta especificación. Genera los siguientes archivos en la raíz del proyecto:

- `index.html` — estructura semántica completa (página principal)
- `tours.html` — listado de tours
- `tour.html` — página individual de tour
- `galeria.html` — galería de imágenes
- `blog.html` — listado de artículos
- `contacto.html` — página de contacto
- `styles.css` — todos los estilos (variables CSS, responsive, animaciones)
- `script.js` — toda la interactividad (menú, sliders, formulario, scroll reveal, lightbox, partículas)
- `send.php` — backend para formulario de contacto

### Formato de salida esperado
- HTML5 semántico y accesible (etiquetas ARIA donde aplique)
- CSS con Custom Properties para theming claro/oscuro
- JavaScript vanilla (sin frameworks ni librerías externas excepto Font Awesome 6 y Google Fonts)
- Código limpio sin comentarios excesivos
- Diseño responsive probado en mobile (480px), tablet (768px) y desktop (1024px+)
- Animaciones sutiles y performantes (usar `transform` y `opacity` en lugar de propiedades costosas)
- Paleta de colores verde selva (#1B4D3D) + dorado (#D4A853) sobre fondo oscuro (#0D1117)

### Benchmark aplicado
- **Abercrombie & Kent:** Hero cinematográfico de alto impacto con video + storytelling visual. Menú limpio con jerarquía clara por destino y tipo de experiencia.
- **Black Tomato:** Navegación audaz y CTAs persistentes tipo "Enquire Now" adaptado como "Reservar". Diseño con personalidad que refleja la esencia de la marca.
- **Exceptional Travel:** Mapa interactivo como herramienta de exploración visual. Testimonios reales como prueba social. Diseño limpio con abundante espacio negativo.
