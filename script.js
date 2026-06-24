document.addEventListener('DOMContentLoaded', () => {

    // ========== LOADING STATE ==========
    const showLoading = (container) => {
        container.innerHTML = '<div class="loading"></div>';
    };

    // ========== FALLBACK DATA ==========
    const fallbackData = {
        tours: [
            {id:"tikal-sunrise",title:"Tikal Sunrise",slug:"tikal-sunrise",duration:"1 día",price:750,difficulty:"Moderada",location:"Tikal, Petén",image:"https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=800&q=80",description:"Vive la experiencia única de amanecer en Tikal. Observa la selva despertar desde lo alto del Templo IV.",fullDescription:"Este tour comienza muy temprano (4:00 AM) para llegar a Tikal antes del amanecer. Caminaremos por la selva en penumbras hasta el Templo IV, donde presenciaremos uno de los amaneceres más espectaculares del mundo.",itinerary:[{day:"Único día",activities:["4:00 AM — Salida desde Flores","5:00 AM — Entrada a Tikal","5:30 AM — Ascenso al Templo IV","7:00 AM — Desayuno en la selva","8:00 AM — Recorrido por la Gran Plaza","1:00 PM — Regreso a Flores"]}],includes:["Transporte ida y vuelta","Guía bilingüe certificado","Entrada al parque Tikal","Desayuno en la selva","Agua y snacks"],excludes:["Gastos personales","Propinas","Seguro de viaje"],gallery:["https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=600&q=80","https://images.unsplash.com/photo-1567496898669-ee935f5f647a?w=600&q=80","https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=600&q=80","https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=600&q=80"]},
            {id:"yaxha-atardecer",title:"Yaxhá Atardecer",slug:"yaxha-atardecer",duration:"1 día",price:650,difficulty:"Fácil",location:"Yaxhá, Petén",image:"https://images.unsplash.com/photo-1567496898669-ee935f5f647a?w=800&q=80",description:"Explora la tercera ciudad maya más grande de Guatemala y disfruta de un atardecer inolvidable.",fullDescription:"Yaxhá, ubicada entre las lagunas Yaxhá y Sacnab, fue una de las ciudades mayas más importantes del período clásico. Recorreremos sus plazas, juegos de pelota y acrópolis.",itinerary:[{day:"Único día",activities:["8:00 AM — Salida desde Flores","9:30 AM — Llegada a Yaxhá","9:45 AM — Recorrido por el sitio","12:00 PM — Almuerzo frente a la laguna","4:30 PM — Atardecer en Yaxhá","6:00 PM — Regreso a Flores"]}],includes:["Transporte","Guía especializado","Entrada al parque","Almuerzo","Agua"],excludes:["Gastos personales","Propinas","Seguro"],gallery:["https://images.unsplash.com/photo-1567496898669-ee935f5f647a?w=600&q=80","https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=600&q=80"]},
            {id:"lago-peten",title:"Lago Petén Itzá",slug:"lago-peten",duration:"Medio día",price:350,difficulty:"Fácil",location:"Flores, Petén",image:"https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800&q=80",description:"Navega por las aguas del hermoso Lago Petén Itzá y visita la pintoresca isla de Flores.",fullDescription:"Un tour perfecto para quienes buscan combinar cultura y naturaleza. Navegaremos por el lago Petén Itzá y visitaremos la isla de Flores.",itinerary:[{day:"Único día",activities:["9:00 AM — Encuentro en Flores","9:30 AM — Navegación por el lago","10:30 AM — Visita a la Isla de Flores","12:00 PM — Almuerzo frente al lago","2:00 PM — Kayak o nado opcional","4:00 PM — Regreso"]}],includes:["Paseo en lancha","Guía","Almuerzo","Agua"],excludes:["Gastos personales","Propinas","Seguro"],gallery:["https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80","https://images.unsplash.com/photo-1513415756790-2ac1db1297d0?w=600&q=80"]},
            {id:"el-mirador",title:"El Mirador — La Cuna Maya",slug:"el-mirador",duration:"5 días / 4 noches",price:3500,difficulty:"Exigente",location:"Cuenca del Mirador, Petén",image:"https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=800&q=80",description:"La aventura definitiva: camina hasta la pirámide más grande del mundo maya en la selva petenera.",fullDescription:"Una expedición de 5 días a través de la selva para llegar a El Mirador, hogar de la pirámide La Danta (72m).",itinerary:[{day:"Día 1",activities:["Salida desde Flores","Traslado a Carmelita","Inicio de caminata (6 horas)","Campamento en el camino"]},{day:"Día 2",activities:["Caminata hacia El Mirador (8 horas)","Llegada al campamento base","Exploración inicial"]},{day:"Día 3",activities:["Visita a La Danta al amanecer","Recorrido por el sitio","Exploración de estructuras"]},{day:"Día 4",activities:["Retorno hacia Carmelita","Última noche en la selva"]},{day:"Día 5",activities:["Llegada a Carmelita","Traslado de regreso a Flores"]}],includes:["Guía especializado","Equipo de campamento","Alimentación completa","Entradas a parques","Transporte"],excludes:["Seguro de viaje obligatorio","Propinas","Bolsas de dormir"],gallery:["https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=600&q=80","https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=600&q=80"]},
            {id:"cultura-viva",title:"Cultura Maya Viva",slug:"cultura-viva",duration:"2 días / 1 noche",price:1200,difficulty:"Fácil",location:"Comunidades mayas, Petén",image:"https://images.unsplash.com/photo-1513415756790-2ac1db1297d0?w=800&q=80",description:"Sumérgete en la cultura maya contemporánea. Visita comunidades y aprende tradiciones ancestrales.",fullDescription:"Conéctate con la herencia viva maya. Visitarás comunidades locales donde aprenderás sobre tejidos, cocina y ceremonias.",itinerary:[{day:"Día 1",activities:["Salida desde Flores","Llegada a comunidad maya","Taller de tejido tradicional","Almuerzo con familia local","Ceremonia maya opcional","Cena y pernocta"]},{day:"Día 2",activities:["Desayuno tradicional","Taller de cocina maya","Paseo por milpa y senderos","Almuerzo de despedida","Regreso a Flores"]}],includes:["Transporte","Hospedaje en comunidad","Alimentación completa","Talleres y actividades","Guía local"],excludes:["Gastos personales","Propinas","Seguro"],gallery:["https://images.unsplash.com/photo-1513415756790-2ac1db1297d0?w=600&q=80","https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80"]}
        ],
        testimonials: [
            {name:"María Fernanda López",country:"Guatemala",text:"Una experiencia inolvidable. Ver el amanecer en Tikal con V-Expedition fue mágico. El guía conocía cada detalle.",image:"https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=80"},
            {name:"Carlos Mendoza",country:"México",text:"Hice el tour de El Mirador y fue la aventura más increíble de mi vida. Perfectamente organizado.",image:"https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80"},
            {name:"Sarah Johnson",country:"Estados Unidos",text:"V-Expedition made our trip to Guatemala unforgettable. The Tikal sunrise tour was worth every penny!",image:"https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&q=80"}
        ],
        blog: [
            {id:"guia-tikal",title:"Guía completa para visitar Tikal",category:"Guías",date:"15 mayo 2026",image:"https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=600&q=80",excerpt:"Todo lo que necesitas saber antes de visitar Tikal.",content:"Tikal es uno de los sitios arqueológicos más impresionantes del mundo maya.\n\n**Mejor época:** De noviembre a abril (temporada seca).\n\n**Consejos:** Lleva ropa ligera, repelente, agua y calzado cómodo."},
            {id:"que-hacer-flores",title:"Qué hacer en Flores, Petén",category:"Destinos",date:"8 mayo 2026",image:"https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80",excerpt:"La isla de Flores es el punto de partida perfecto para explorar Petén.",content:"Flores es mucho más que un punto de partida hacia Tikal.\n\n**Imperdibles:** Recorrer el malecón al atardecer, probar el tapado, navegar en kayak."},
            {id:"cultura-maya",title:"La cultura maya: pasado y presente",category:"Cultura",date:"1 mayo 2026",image:"https://images.unsplash.com/photo-1513415756790-2ac1db1297d0?w=600&q=80",excerpt:"La herencia maya sigue viva en Petén.",content:"La cultura maya no es solo ruinas. En Petén viven comunidades que preservan tradiciones milenarias.\n\n**Lenguas:** El idioma maya itzá aún se habla en Petén."}
        ]
    };

    const loadData = (url) => {
        return fetch(url).then(r => {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        }).catch(() => fallbackData);
    };

    // ========== SCROLL REVEAL ==========
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.05, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

    // Stagger children
    document.querySelectorAll('.stagger-children > .reveal').forEach((el, i) => {
        el.style.transitionDelay = `${i * 0.1}s`;
    });

    // ========== NAVBAR ==========
    const navbar = document.querySelector('.navbar');
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');

    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        });
    }

    if (navToggle && navLinks) {
        navToggle.addEventListener('click', () => navLinks.classList.toggle('open'));
        navLinks.querySelectorAll('a').forEach(a => {
            a.addEventListener('click', () => navLinks.classList.remove('open'));
        });
    }

    // ========== PARALLAX ==========
    (function initParallax() {
        const isMobile = window.innerWidth < 768;

        // Scroll-based parallax for background elements
        const parallaxBgs = document.querySelectorAll('.parallax-bg, [data-parallax-speed]');
        if (parallaxBgs.length > 0 && !isMobile) {
            let ticking = false;
            window.addEventListener('scroll', () => {
                if (!ticking) {
                    requestAnimationFrame(() => {
                        parallaxBgs.forEach(el => {
                            const rect = el.getBoundingClientRect();
                            const speed = parseFloat(el.dataset.parallaxSpeed) || 0.3;
                            if (rect.top < window.innerHeight && rect.bottom > 0) {
                                const offset = (rect.top * speed);
                                el.style.transform = `translateY(${offset}px)`;
                            }
                        });
                        ticking = false;
                    });
                    ticking = true;
                }
            });
            // Trigger once on load
            window.dispatchEvent(new Event('scroll'));
        }

        // Section entrance parallax (elements slide in with parallax)
        const parallaxSections = document.querySelectorAll('.parallax-section');
        if (parallaxSections.length > 0 && !isMobile) {
            const sectionObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const speed = parseFloat(entry.target.dataset.parallaxSectionSpeed) || 0.15;
                        const startOffset = 100 * speed;
                        entry.target.style.transform = `translateY(${startOffset}px)`;
                        entry.target.style.opacity = '0';
                        requestAnimationFrame(() => {
                            entry.target.style.transition = 'transform 1.2s cubic-bezier(0.16, 1, 0.3, 1), opacity 1s ease';
                            entry.target.style.transform = 'translateY(0)';
                            entry.target.style.opacity = '1';
                        });
                        sectionObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.05 });
            parallaxSections.forEach(el => sectionObserver.observe(el));
        }

        // Mouse parallax for hero
        const heroMouse = document.querySelector('[data-parallax-mouse]');
        if (heroMouse && !isMobile) {
            document.querySelector('.hero')?.addEventListener('mousemove', (e) => {
                const rect = document.querySelector('.hero').getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                const speed = parseFloat(heroMouse.dataset.parallaxMouse) || 20;
                heroMouse.style.transform = `translate(${x * speed}px, ${y * speed}px)`;
            });
            document.querySelector('.hero')?.addEventListener('mouseleave', () => {
                heroMouse.style.transform = 'translate(0, 0)';
            });
        }
    })();

    // ========== SMOOTH SCROLL ==========
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // ========== THEME TOGGLE ==========
    const themeBtn = document.getElementById('themeToggle');
    if (themeBtn) {
        const icon = themeBtn.querySelector('i');
        const saved = localStorage.getItem('ve-theme');
        const isDark = saved === 'dark';
        if (!isDark) {
            document.documentElement.setAttribute('data-theme', 'light');
            if (icon) icon.className = 'fas fa-sun';
        }
        themeBtn.addEventListener('click', () => {
            const html = document.documentElement;
            const isLight = html.getAttribute('data-theme') === 'light';
            if (isLight) {
                html.removeAttribute('data-theme');
                if (icon) icon.className = 'fas fa-moon';
                localStorage.setItem('ve-theme', 'dark');
            } else {
                html.setAttribute('data-theme', 'light');
                if (icon) icon.className = 'fas fa-sun';
                localStorage.setItem('ve-theme', 'light');
            }
        });
    }

    // ========== PARTICLES ==========
    const canvas = document.getElementById('hero-canvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let particles = [];
        let w, h;

        function resize() {
            const parent = canvas.parentElement;
            w = canvas.width = parent.offsetWidth;
            h = canvas.height = parent.offsetHeight;
        }
        resize();
        window.addEventListener('resize', resize);

        class Particle {
            constructor() { this.reset(); }
            reset() {
                this.x = Math.random() * w;
                this.y = Math.random() * h;
                this.size = Math.random() * 2 + 0.5;
                this.speedX = (Math.random() - 0.5) * 0.3;
                this.speedY = (Math.random() - 0.5) * 0.3;
                this.opacity = Math.random() * 0.5 + 0.1;
            }
            update() {
                this.x += this.speedX;
                this.y += this.speedY;
                if (this.x < 0 || this.x > w || this.y < 0 || this.y > h) this.reset();
            }
            draw() {
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(200, 106, 63, ${this.opacity})`;
                ctx.fill();
            }
        }

        const count = Math.min(80, Math.floor((w * h) / 8000));
        for (let i = 0; i < count; i++) particles.push(new Particle());

        function animate() {
            ctx.clearRect(0, 0, w, h);
            particles.forEach(p => { p.update(); p.draw(); });
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 120) {
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.strokeStyle = `rgba(200, 106, 63, ${0.06 * (1 - dist / 120)})`;
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animate);
        }
        animate();
    }

    // ========== LIGHTBOX ==========
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
        const lbImg = lightbox.querySelector('img');
        const lbClose = lightbox.querySelector('.lb-close');
        const lbPrev = lightbox.querySelector('.lb-prev');
        const lbNext = lightbox.querySelector('.lb-next');
        let images = [];
        let currentIdx = 0;

        function openLightbox(src, imgs, idx, altText) {
            images = imgs || [src];
            currentIdx = idx || 0;
            lbImg.src = images[currentIdx];
            lbImg.alt = altText || 'Imagen ampliada de la galería';
            lightbox.classList.add('open');
            document.body.style.overflow = 'hidden';
            updateNav();
        }

        function updateNav() {
            if (lbPrev) lbPrev.style.display = images.length > 1 ? 'flex' : 'none';
            if (lbNext) lbNext.style.display = images.length > 1 ? 'flex' : 'none';
        }

        function closeLightbox() {
            lightbox.classList.remove('open');
            document.body.style.overflow = '';
        }

        function prevImage() {
            if (images.length > 1) {
                currentIdx = (currentIdx - 1 + images.length) % images.length;
                lbImg.src = images[currentIdx];
            }
        }

        function nextImage() {
            if (images.length > 1) {
                currentIdx = (currentIdx + 1) % images.length;
                lbImg.src = images[currentIdx];
            }
        }

        if (lbClose) lbClose.addEventListener('click', closeLightbox);
        if (lbPrev) lbPrev.addEventListener('click', prevImage);
        if (lbNext) lbNext.addEventListener('click', nextImage);
        lightbox.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });
        document.addEventListener('keydown', e => {
            if (!lightbox.classList.contains('open')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') prevImage();
            if (e.key === 'ArrowRight') nextImage();
        });

        window.openLightbox = openLightbox;

        // Gallery item clicks
        document.querySelectorAll('[data-lightbox]').forEach(el => {
            el.addEventListener('click', () => {
                const src = el.dataset.src || el.querySelector('img')?.src;
                const imgs = el.dataset.gallery ? JSON.parse(el.dataset.gallery) : [src];
                const idx = parseInt(el.dataset.index) || 0;
                const altText = el.querySelector('img')?.alt || 'Imagen ampliada de la galería';
                openLightbox(src, imgs, idx, altText);
            });
        });
    }

    // ========== FORM VALIDATION ==========
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        const formGroups = contactForm.querySelectorAll('.form-group');

        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            let valid = true;
            formGroups.forEach(g => g.classList.remove('invalid'));

            const name = contactForm.querySelector('[name="name"]');
            const email = contactForm.querySelector('[name="email"]');
            const message = contactForm.querySelector('[name="message"]');

            if (!name?.value?.trim()) { name?.closest('.form-group')?.classList.add('invalid'); valid = false; }
            if (!email?.value?.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) {
                email?.closest('.form-group')?.classList.add('invalid');
                valid = false;
            }
            if (!message?.value?.trim()) { message?.closest('.form-group')?.classList.add('invalid'); valid = false; }

            if (!valid) return;

            const btn = contactForm.querySelector('.submit-btn');
            btn.disabled = true;
            btn.textContent = 'Enviando...';

            try {
                const formData = new FormData(contactForm);
                const response = await fetch('send.php', { method: 'POST', body: formData });
                const data = await response.json();
                if (data.success) {
                    showToast('Mensaje enviado con éxito. Te contactaremos pronto.', 'success');
                    contactForm.reset();
                } else {
                    showToast('Error al enviar. Intenta de nuevo.', 'error');
                }
            } catch {
                showToast('Error de conexión. Verifica tu internet.', 'error');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Enviar mensaje';
            }
        });
    }

    // ========== TOAST ==========
    function showToast(msg, type) {
        let toast = document.querySelector('.toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'toast';
            document.body.appendChild(toast);
        }
        toast.className = `toast show ${type}`;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${msg}`;
        setTimeout(() => toast.classList.remove('show'), 4000);
    }
    window.showToast = showToast;

    // ========== LOAD TOURS FROM JSON ==========
    (function loadTours() {
        const tourGrid = document.getElementById('tourGrid');
        if (!tourGrid) return;

        showLoading(tourGrid);

        loadData('tours.json').then(data => {
            const tours = data.tours;
            const filterBtns = document.querySelectorAll('.tour-filters .filter-btn');

            function renderTours(filter = 'all') {
                const filtered = filter === 'all' ? tours : tours.filter(t => t.difficulty === filter || t.location.includes(filter));
                if (filtered.length === 0) {
                    tourGrid.innerHTML = `<div style="grid-column:1/-1;text-align:center;color:var(--ve-text-muted);padding:3rem;">No se encontraron tours.</div>`;
                    return;
                }
                tourGrid.innerHTML = filtered.map(t => `
                    <a href="tour.html?id=${t.id}" class="card tour-card reveal">
                        <img src="${t.image}" alt="${t.title}" class="card-img" loading="lazy">
                        <div class="card-body">
                            <div class="card-badge">${t.difficulty}</div>
                            <h3 class="card-title">${t.title}</h3>
                            <div class="card-meta">
                                <span><i class="fas fa-clock"></i> ${t.duration}</span>
                                <span><i class="fas fa-map-marker-alt"></i> ${t.location}</span>
                            </div>
                            <p class="card-desc">${t.description}</p>
                            <div class="card-footer">
                                <div class="card-price">Q.${t.price.toLocaleString()} <small>por persona</small></div>
                                <span class="card-link">Ver detalles <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                `).join('');
                tourGrid.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
            }

            if (filterBtns.length) {
                filterBtns.forEach(btn => {
                    btn.addEventListener('click', () => {
                        filterBtns.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        renderTours(btn.dataset.filter);
                    });
                });
            }
            renderTours('all');
        });
    })();

    // ========== LOAD SINGLE TOUR ==========
    (function loadSingleTour() {
        const tourContainer = document.getElementById('tourDetail');
        if (!tourContainer) return;

        const params = new URLSearchParams(window.location.search);
        const tourId = params.get('id');
        if (!tourId) { tourContainer.innerHTML = '<p style="text-align:center;color:var(--ve-text-muted);">Tour no encontrado.</p>'; return; }

        showLoading(tourContainer);

        loadData('tours.json').then(data => {
            const tour = data.tours.find(t => t.id === tourId);
            if (!tour) { tourContainer.innerHTML = '<p style="text-align:center;color:var(--ve-text-muted);">Tour no encontrado.</p>'; return; }

                document.title = `${tour.title} — V-Expedition`;

                const ogTitle = document.querySelector('meta[property="og:title"]');
                const ogDesc = document.querySelector('meta[property="og:description"]');
                const ogImage = document.querySelector('meta[property="og:image"]');
                const twTitle = document.querySelector('meta[name="twitter:title"]');
                const twDesc = document.querySelector('meta[name="twitter:description"]');
                const twImage = document.querySelector('meta[name="twitter:image"]');
                const ogUrl = document.querySelector('meta[property="og:url"]');
                if (ogTitle) ogTitle.content = `${tour.title} | V-Expedition | Tours en Petén, Guatemala`;
                if (ogDesc) ogDesc.content = `${tour.description} — Itinerario, precio Q.${tour.price.toLocaleString()}, duración ${tour.duration}.`;
                if (ogImage) ogImage.content = tour.image;
                if (twTitle) twTitle.content = `${tour.title} | V-Expedition`;
                if (twDesc) twDesc.content = tour.description;
                if (twImage) twImage.content = tour.image;
                if (ogUrl) ogUrl.content = `https://www.v-expedition.com/tour.html?id=${tourId}`;

                const hero = document.querySelector('.tour-hero');
                if (hero) {
                    hero.querySelector('img').src = tour.image;
                    hero.querySelector('h1').textContent = tour.title;
                    hero.querySelector('.meta').innerHTML = `
                        <span><i class="fas fa-clock"></i> ${tour.duration}</span>
                        <span><i class="fas fa-map-marker-alt"></i> ${tour.location}</span>
                        <span><i class="fas fa-signal"></i> ${tour.difficulty}</span>
                    `;
                }

                tourContainer.innerHTML = `
                    <div class="tour-detail-grid">
                        <div class="tour-info">
                            <p>${tour.fullDescription}</p>
                            <h2>Itinerario</h2>
                            <ul class="itinerary">
                                ${tour.itinerary.map(day => `
                                    <li class="it-day">
                                        <div class="day-title">${day.day}</div>
                                        <ul>
                                            ${day.activities.map(a => `<li>${a}</li>`).join('')}
                                        </ul>
                                    </li>
                                `).join('')}
                            </ul>
                            <h2>Galería</h2>
                            <div class="card-grid card-grid-3" style="margin-top:1rem;">
                                ${tour.gallery.map((img, i) => `
                                    <div class="gallery-item" style="border-radius:12px;overflow:hidden;cursor:pointer;position:relative;aspect-ratio:16/10;"
                                         onclick="openLightbox('${img}', ${JSON.stringify(tour.gallery).replace(/"/g, "'")}, ${i})">
                                        <img src="${img}" alt="${tour.title}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s;"
                                             onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" loading="lazy">
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                        <div class="tour-sidebar reveal">
                            <div class="price">Q.${tour.price.toLocaleString()} <small>por persona</small></div>
                            <p style="font-size:14px;color:var(--ve-text-muted);margin-bottom:0.5rem;">${tour.duration}</p>
                            <div class="includes">
                                <h4>Incluye</h4>
                                <ul>${tour.includes.map(i => `<li><i class="fas fa-check"></i> ${i}</li>`).join('')}</ul>
                            </div>
                            <div class="excludes">
                                <h4>No incluye</h4>
                                <ul>${tour.excludes.map(e => `<li><i class="fas fa-times"></i> ${e}</li>`).join('')}</ul>
                            </div>
                            <a href="https://wa.me/502XXXXXXXX?text=Hola!%20Quiero%20reservar%20el%20tour%20${encodeURIComponent(tour.title)}" target="_blank" class="btn-primary" style="display:block;text-align:center;">
                                <i class="fab fa-whatsapp"></i> Reservar ahora
                            </a>
                        </div>
                    </div>
                `;

                tourContainer.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
            });
    })();

    // ========== LOAD BLOG ==========
    (function loadBlog() {
        const blogGrid = document.getElementById('blogGrid');
        if (!blogGrid) return;

        const params = new URLSearchParams(window.location.search);
        if (params.get('id')) { blogGrid.style.display = 'none'; return; }

        showLoading(blogGrid);

        loadData('tours.json').then(data => {
            const posts = data.blog || [];
            if (posts.length === 0) {
                blogGrid.innerHTML = '<div style="grid-column:1/-1;text-align:center;color:var(--ve-text-muted);">No hay artículos aún.</div>';
                return;
            }
            blogGrid.innerHTML = posts.map(p => `
                <a href="blog.html?id=${p.id}" class="blog-card reveal">
                    <img src="${p.image}" alt="${p.title}" class="blog-img" loading="lazy">
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span class="category">${p.category}</span>
                            <span>${p.date}</span>
                        </div>
                        <h3 class="blog-title">${p.title}</h3>
                        <p class="blog-excerpt">${p.excerpt}</p>
                        <span class="blog-link">Leer más <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            `).join('');
            blogGrid.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
        });
    })();

    // ========== LOAD BLOG SINGLE ==========
    (function loadBlogSingle() {
        const blogContainer = document.getElementById('blogDetail');
        if (!blogContainer) return;

        const params = new URLSearchParams(window.location.search);
        const postId = params.get('id');
        if (!postId) { blogContainer.style.display = 'none'; return; }

        blogContainer.innerHTML = '<div class="loading"></div>';

        loadData('tours.json').then(data => {
            const posts = data.blog || [];
            const post = posts.find(p => p.id === postId);
            if (!post) { blogContainer.innerHTML = '<p style="text-align:center;color:var(--ve-text-muted);">Artículo no encontrado.</p>'; return; }

            document.title = `${post.title} — V-Expedition`;

            const ogTitle = document.querySelector('meta[property="og:title"]');
            const ogDesc = document.querySelector('meta[property="og:description"]');
            const ogImage = document.querySelector('meta[property="og:image"]');
            const twTitle = document.querySelector('meta[name="twitter:title"]');
            const twDesc = document.querySelector('meta[name="twitter:description"]');
            const twImage = document.querySelector('meta[name="twitter:image"]');
            const ogUrl = document.querySelector('meta[property="og:url"]');
            if (ogTitle) ogTitle.content = `${post.title} | V-Expedition Blog`;
            if (ogDesc) ogDesc.content = post.excerpt;
            if (ogImage) ogImage.content = post.image;
            if (twTitle) twTitle.content = `${post.title} | V-Expedition`;
            if (twDesc) twDesc.content = post.excerpt;
            if (twImage) twImage.content = post.image;
            if (ogUrl) ogUrl.content = `https://www.v-expedition.com/blog.html?id=${postId}`;

            const existingSchema = document.querySelector('script.blog-schema');
            if (!existingSchema) {
                const schema = document.createElement('script');
                schema.className = 'blog-schema';
                schema.type = 'application/ld+json';
                schema.textContent = JSON.stringify({
                    "@context": "https://schema.org",
                    "@type": "BlogPosting",
                    "headline": post.title,
                    "description": post.excerpt,
                    "image": post.image,
                    "datePublished": post.date,
                    "author": { "@type": "Organization", "name": "V-Expedition" },
                    "publisher": { "@type": "Organization", "name": "V-Expedition", "logo": { "@type": "ImageObject", "url": "https://www.v-expedition.com/images/logo%20v-expedition.png" } },
                    "mainEntityOfPage": { "@type": "WebPage", "@id": `https://www.v-expedition.com/blog.html?id=${postId}` }
                });
                document.head.appendChild(schema);
            }

            const h1 = document.querySelector('.page-header h1');
            if (h1) h1.textContent = post.title;
            const p = document.querySelector('.page-header p');
            if (p) p.textContent = post.category + ' · ' + post.date;

            const parts = post.content.split('\n\n');
            blogContainer.innerHTML = `
                <div class="blog-detail">
                    <div class="meta">
                        <span class="category" style="color:var(--ve-accent);font-weight:600;">${post.category}</span>
                        <span>${post.date}</span>
                    </div>
                    <img src="${post.image}" alt="${post.title}" class="featured-img" loading="lazy">
                    <div class="content">
                        ${parts.map(p => `<p>${p}</p>`).join('')}
                    </div>
                    <a href="blog.html" style="display:inline-flex;align-items:center;gap:8px;color:var(--ve-accent);margin-top:2rem;">
                        <i class="fas fa-arrow-left"></i> Volver al blog
                    </a>
                </div>
            `;
        });
    })();

    // ========== LOAD TESTIMONIALS ==========
    (function loadTestimonials() {
        const track = document.querySelector('.testimonial-track');
        if (!track || track.dataset.loaded) return;
        track.dataset.loaded = 'true';

        loadData('tours.json').then(data => {
            const testimonials = data.testimonials || [];
            if (testimonials.length === 0) return;

                track.innerHTML = testimonials.map((t, i) => `
                    <div class="testimonial-slide">
                        <div class="testimonial-card">
                            <img src="${t.image}" alt="${t.name}" class="avatar" loading="lazy">
                            <div class="stars">
                                ${'<i class="fas fa-star"></i>'.repeat(5)}
                            </div>
                            <blockquote>"${t.text}"</blockquote>
                            <div class="name">${t.name}</div>
                            <div class="country">${t.country}</div>
                        </div>
                    </div>
                `).join('');

                const dotsContainer = document.querySelector('.testimonial-dots');
                if (dotsContainer) {
                    dotsContainer.innerHTML = testimonials.map((_, i) =>
                        `<button class="dot ${i === 0 ? 'active' : ''}" data-index="${i}" aria-label="Testimonio ${i + 1}"></button>`
                    ).join('');
                }

                // Re-init carousel with new content
                const newTrack = document.querySelector('.testimonial-track');
                const newSlides = newTrack.querySelectorAll('.testimonial-slide');
                const newDots = document.querySelectorAll('.testimonial-dots .dot');
                const prevBtn = document.querySelector('.testimonial-prev');
                const nextBtn = document.querySelector('.testimonial-next');
                let current = 0;
                let autoplay;

                function goTo(index) {
                    if (index < 0) index = newSlides.length - 1;
                    if (index >= newSlides.length) index = 0;
                    current = index;
                    newTrack.style.transform = `translateX(-${current * 100}%)`;
                    newDots.forEach((d, i) => d.classList.toggle('active', i === current));
                }

                function nextSlide() { goTo(current + 1); }
                function prevSlide() { goTo(current - 1); }

                if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); clearInterval(autoplay); startAutoplay(); });
                if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); clearInterval(autoplay); startAutoplay(); });
                if (newDots) newDots.forEach(d => d.addEventListener('click', () => { goTo(parseInt(d.dataset.index)); clearInterval(autoplay); startAutoplay(); }));

                function startAutoplay() { autoplay = setInterval(nextSlide, 5000); }
                startAutoplay();
            })
            .catch(() => {});
    })();

    // ========== LOAD GALLERY ==========
    (function loadGallery() {
        const galleryGrid = document.getElementById('galleryGrid');
        if (!galleryGrid) return;

        // If we already have static gallery items with data attributes, we just need the lightbox
        // Otherwise, load from JSON / generate
        const items = galleryGrid.querySelectorAll('.gallery-item');
        if (items.length > 0) return;

        // Default gallery images
        const images = [
            { src: 'https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=600&q=80', cat: 'Tikal' },
            { src: 'https://images.unsplash.com/photo-1567496898669-ee935f5f647a?w=600&q=80', cat: 'Yaxhá' },
            { src: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80', cat: 'Flores' },
            { src: 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?w=600&q=80', cat: 'Tikal' },
            { src: 'https://images.unsplash.com/photo-1513415756790-2ac1db1297d0?w=600&q=80', cat: 'Cultura' },
            { src: 'https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=600&q=80', cat: 'Naturaleza' },
            { src: 'https://images.unsplash.com/photo-1567496898669-ee935f5f647a?w=600&q=80', cat: 'Yaxhá' },
            { src: 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=600&q=80', cat: 'Tikal' },
            { src: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=600&q=80', cat: 'Flores' },
        ];

        function renderGallery(filter = 'all') {
            const filtered = filter === 'all' ? images : images.filter(i => i.cat === filter);
            if (filtered.length === 0) {
                galleryGrid.innerHTML = '<div style="grid-column:1/-1;text-align:center;color:var(--ve-text-muted);padding:3rem;">No hay imágenes en esta categoría.</div>';
                return;
            }
            galleryGrid.innerHTML = filtered.map((img, i) => `
                <div class="gallery-item" style="border-radius:12px;overflow:hidden;cursor:pointer;position:relative;aspect-ratio:1;"
                     onclick="openLightbox('${img.src}', ${JSON.stringify(filtered.map(f => f.src)).replace(/"/g, "'")}, ${i})">
                    <img src="${img.src}" alt="${img.cat}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.6s;" loading="lazy">
                    <div class="overlay" style="position:absolute;top:0;left:0;right:0;bottom:0;background:linear-gradient(to top,rgba(200,106,63,0.25),transparent);opacity:0;transition:opacity 0.3s;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-expand" style="color:#fff;font-size:1.5rem;"></i>
                    </div>
                </div>
            `).join('');

            // Re-add hover effects for overlay
            galleryGrid.querySelectorAll('.gallery-item').forEach(el => {
                el.addEventListener('mouseenter', () => el.querySelector('.overlay').style.opacity = '1');
                el.addEventListener('mouseleave', () => el.querySelector('.overlay').style.opacity = '0');
            });
        }

        // Category filters
        const cats = document.querySelectorAll('.category-filters button');
        if (cats.length > 0) {
            cats.forEach(btn => {
                btn.addEventListener('click', () => {
                    cats.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    renderGallery(btn.dataset.filter);
                });
            });
        }

        renderGallery('all');
    })();

    // ========== LOAD FEATURED TOURS ON INDEX ==========
    (function loadFeaturedTours() {
        const featuredGrid = document.getElementById('featuredTours');
        if (!featuredGrid) return;

        loadData('tours.json').then(data => {
            const tours = data.tours.slice(0, 3);
            if (!tours.length) return;
            featuredGrid.innerHTML = tours.map(t => `
                <a href="tour.html?id=${t.id}" class="card tour-card reveal">
                    <img src="${t.image}" alt="${t.title}" class="card-img" loading="lazy">
                    <div class="card-body">
                        <div class="card-badge">${t.difficulty}</div>
                        <h3 class="card-title">${t.title}</h3>
                        <div class="card-meta">
                            <span><i class="fas fa-clock"></i> ${t.duration}</span>
                            <span><i class="fas fa-map-marker-alt"></i> ${t.location}</span>
                        </div>
                        <p class="card-desc">${t.description}</p>
                        <div class="card-footer">
                            <div class="card-price">Q.${t.price.toLocaleString()} <small>por persona</small></div>
                            <span class="card-link">Ver tour <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
            `).join('');
            featuredGrid.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
        });
    })();

    // ========== LOAD FEATURED BLOG ON INDEX ==========
    (function loadFeaturedBlog() {
        const blogGrid = document.getElementById('featuredBlog');
        if (!blogGrid) return;

        loadData('tours.json').then(data => {
            const posts = (data.blog || []).slice(0, 3);
            if (!posts.length) return;
            blogGrid.innerHTML = posts.map(p => `
                <a href="blog.html?id=${p.id}" class="blog-card reveal">
                    <img src="${p.image}" alt="${p.title}" class="blog-img" loading="lazy">
                    <div class="blog-body">
                        <div class="blog-meta">
                            <span class="category">${p.category}</span>
                            <span>${p.date}</span>
                        </div>
                        <h3 class="blog-title">${p.title}</h3>
                        <p class="blog-excerpt">${p.excerpt}</p>
                        <span class="blog-link">Leer más <i class="fas fa-arrow-right"></i></span>
                    </div>
                </a>
            `).join('');
            blogGrid.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));
        });
    })();

});
