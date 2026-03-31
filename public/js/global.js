/**
 * public/js/global.js - Lógicas interactivas de interfaz global 
 * Aplicables a todas las vistas para mantener consistencia premium.
 */

document.addEventListener("DOMContentLoaded", () => {
    
    // 0. SISTEMA DE SCROLL FLUIDO PREMIUM (Lenis)
    // Este motor reemplaza el scroll nativo por uno inercial y suave.
    if (typeof Lenis !== 'undefined') {
        window.lenis = new Lenis({
            duration: 1.2,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true
        });

        function raf(time) {
            window.lenis.raf(time);
            requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);

        // Sincronización con ScrollTrigger de GSAP (para que las animaciones sean perfectas)
        if (typeof ScrollTrigger !== 'undefined') {
            window.lenis.on('scroll', ScrollTrigger.update);
            gsap.ticker.add((time) => {
                window.lenis.raf(time * 1000);
            });
            gsap.ticker.lagSmoothing(0);
        }
    }

    // 1. EFECTOS MAGNÉTICOS EN LA NAVEGACIÓN (GSAP)
    // Este efecto hace que los ítems del navbar sigan sutilmente el cursor.
    if (typeof gsap !== 'undefined') {
        const navLinks = document.querySelectorAll("#main-nav > a, #main-nav > div > a, #main-nav > div > .relative > a, #mobile-menu-toggle");
        
        navLinks.forEach(link => {
            link.addEventListener("mousemove", (e) => {
                const rect = link.getBoundingClientRect();
                const rx = e.clientX - rect.left - rect.width / 2;
                const ry = e.clientY - rect.top - rect.height / 2;
                
                // Aplicamos un desplazamiento suave basado en la posición del puntero
                gsap.to(link, { 
                    x: rx * 0.25,
                    y: ry * 0.25,
                    duration: 0.4, 
                    ease: "power2.out" 
                });
            });
            
            link.addEventListener("mouseleave", () => {
                // Regresa a su posición original con un efecto elástico suave
                gsap.to(link, { 
                    x: 0, 
                    y: 0, 
                    duration: 0.8, 
                    ease: "elastic.out(1, 0.3)" 
                });
            });
        });
    }

    // 2. LÓGICA DE STICKY HEADER GLOBAL (Opcional por si se requiere scroll dinámico en subpáginas)
    const stickyHeader = document.getElementById("sticky-header");
    if(stickyHeader && document.body.dataset.page !== 'home') {
        // En subpáginas, el header siempre tiene el estado 'scrolled' por defecto visualmente,
        // pero podemos añadir efectos extra al bajar más.
        window.addEventListener("scroll", () => {
            if (window.scrollY > 20) {
                stickyHeader.style.opacity = "0.95";
                stickyHeader.style.transform = "translate(-50%, 15px) scale(0.98)";
            } else {
                stickyHeader.style.opacity = "1";
                stickyHeader.style.transform = "translate(-50%, 24px) scale(1)";
            }
        });
    }

});
