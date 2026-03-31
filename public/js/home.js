// public/js/home.js - Lógicas interactivas exclusivas de la vista Home (Hero)

document.addEventListener("DOMContentLoaded", () => {

    // 2. REVELADO EXPANSIVO (Bloque Rojo Monolítico que crece desde el centro)
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        const revealTL = gsap.timeline({
            scrollTrigger: {
                trigger: "#reveal-trigger",
                start: "top top", // OBLIGATORIO para sangrado completo sin cortes
                end: "+=320%", 
                scrub: 1.2, 
                pin: true, 
                anticipatePin: 1,
                onUpdate: self => {
                    // Navbar (Arriba): Entra al 10%, sale al 82% (cuando el bloque ya subió suficiente)
                    if (self.progress > 0.10 && self.progress < 0.82) {
                        document.body.classList.add('is-nav-on-white');
                    } else {
                        document.body.classList.remove('is-nav-on-white');
                    }

                    // Sidebar (Derecha): Entra al 20% (expansión lateral), sale al 75% (bloque ya subió bastante)
                    if (self.progress > 0.20 && self.progress < 0.75) {
                        document.body.classList.add('is-sidebar-on-white');
                    } else {
                        document.body.classList.remove('is-sidebar-on-white');
                    }
                }
            }
        });

        // Fase 1: Expansión del círculo hasta llenar la pantalla
        revealTL.to("#expanding-reveal-block", {
            clipPath: "circle(150% at 50% 50%)",
            ease: "none",
            duration: 1
        });

        // Fase 2: Mostrar contenido (se mantiene un momento para lectura)
        revealTL.to("#offer-content", {
            opacity: 1,
            y: 0,
            duration: 0.5,
            ease: "power2.out"
        }, "-=0.2");

        // --- LÓGICA DE RECORRIDO RESPONSIVO ---
        // Sincronizamos el movimiento vertical para evitar huecos blancos excesivos
        let mm = gsap.matchMedia();
        let currentY = -20; // Laptop por defecto

        mm.add({
            isMobile: "(max-width: 767px)",
            isTablet: "(min-width: 768px) and (max-width: 1024px)",
            isDesktop: "(min-width: 1025px)"
        }, (context) => {
            let { isMobile, isTablet } = context.conditions;
            if (isMobile) currentY = -320; // Para la columna única de móvil
            else if (isTablet) currentY = -360; // Para las 2 columnas de tablet
            else currentY = -10; // Solo un toque sutil en desktop
        });

        // Fase 3: LECTURA DINÁMICA (Sincronizada con el tamaño de pantalla)
        revealTL.to("#offer-content", {
            y: currentY,
            duration: 1.5,
            ease: "none"
        });

        // Fase 4: EFECTO DE SALIDA (Encogimiento y Rotación en Z/X)
        revealTL.to("#expanding-reveal-block", {
            scale: 0.8,
            rotateX: 20,
            borderRadius: "100px",
            boxShadow: "0 150px 200px rgba(10, 16, 29, 0.6)",
            y: -1300,
            duration: 1,
            ease: "power2.inOut"
        });
    }

    // 1. SISTEMA DE SCROLL (Transforma el Hero Header en Nav Normal)
    const stickyHeader = document.getElementById("sticky-header");
    if (stickyHeader) {
        window.addEventListener("scroll", () => {
            // Evaluamos si el usuario bajó más de 50px
            if (window.scrollY > 80) {
                // Header se ancla arriba
                stickyHeader.classList.add("is-scrolled");
            } else {
                // Header regresa a su posición monumental del Hero
                stickyHeader.classList.remove("is-scrolled");
            }
        });
    }

    // 2. ANIMACIÓN PREMIUM DE TARJETAS (ScrollTrigger)
    // Este efecto hace que las tarjetas de Oferta Académica aparezcan con un revelado de lujo.
    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);

        // Seleccionamos las tarjetas dentro de la sección de contenido
        const cards = document.querySelectorAll("#content-section .group");

        if (cards.length > 0) {
            gsap.from(cards, {
                scrollTrigger: {
                    trigger: "#content-section",
                    start: "top 80%", // Empieza cuando la sección está al 80% del viewport
                    toggleActions: "play none none none"
                },
                opacity: 0,
                y: 100, // Desplazamiento desde abajo
                scale: 0.9, // Empieza un poco más pequeñas
                duration: 1.2,
                stagger: 0.2, // Retraso entre cada tarjeta
                ease: "power4.out" // Curva de suavizado premium
            });
        }
    }

    // 3. SCROLL SMOOTH PARA EL INDICADOR (Arrow Down)
    // Vinculamos la flecha con el motor Lenis para un desplazamiento de lujo.
    const scrollIndicator = document.getElementById("scroll-indicator");
    if (scrollIndicator) {
        scrollIndicator.addEventListener("click", (e) => {
            e.preventDefault();
            if (window.lenis) {
                window.lenis.scrollTo("#reveal-trigger", {
                    offset: window.innerHeight * 1.3, // Salta directamente al punto de expansión revelada
                    duration: 1.5,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t))
                });
            }
        });
    }

    // 4. EFECTO PARALLAX EN LA IMAGEN DEL TÍTULO HERO
    const heroTitle = document.getElementById("hero-title-parallax");
    if (heroTitle && typeof gsap !== 'undefined') {
        gsap.to(heroTitle, {
            backgroundPositionY: "250%", // Desplazamiento más agresivo para que se sienta más rápido
            ease: "none",
            scrollTrigger: {
                trigger: "body", // Dispara inmediatamente
                start: "top top",
                end: "20% top", // Extendemos el rango para un movimiento más pronunciado
                scrub: 1.5 // Inercia un poco más duradera para acentuar la velocidad
            }
        });
    }
});
