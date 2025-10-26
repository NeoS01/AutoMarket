/* ============================================
   AUTOMARKET - JAVASCRIPT PÚBLICO
   Gestión de interacciones, animaciones y modal 3D
   ============================================ */

// ============================================
// INTERSECTION OBSERVER - Animaciones de Scroll
// ============================================
/**
 * Observador de intersección para detectar cuando los elementos
 * entran en el viewport y activar animaciones
 */
document.addEventListener("DOMContentLoaded", () => {
    // Configuración del observador
    const observerOptions = {
        root: null, // Usa el viewport como contenedor
        rootMargin: "0px",
        threshold: 0.2, // Activa cuando el 20% del elemento es visible
    }

    // Callback que se ejecuta cuando un elemento entra/sale del viewport
    const observerCallback = (entries, observer) => {
        entries.forEach((entry) => {
            // Si el elemento es visible, agregar clase 'visible'
            if (entry.isIntersecting) {
                entry.target.classList.add("visible")
            }
        })
    }

    // Crear el observador
    const observer = new IntersectionObserver(observerCallback, observerOptions)

    // Observar todos los showcases de autos
    const autoShowcases = document.querySelectorAll(".auto-showcase")
    autoShowcases.forEach((showcase) => {
        observer.observe(showcase)
    })

    const numerosContainer = document.querySelector(".numeros-container")
    if (numerosContainer) {
        observer.observe(numerosContainer)
    }

    const testimoniosContainer = document.querySelector(".testimonios-container")
    if (testimoniosContainer) {
        observer.observe(testimoniosContainer)
    }
})

// ============================================
// ANIMACIÓN CONTADOR - Números que cuentan
// ============================================
/**
 * Anima los números de las estadísticas contando desde 0
 * hasta el valor final cuando la sección es visible
 */
function animateCounter(element, target, duration = 2000) {
    const start = 0
    const increment = target / (duration / 16) // 60 FPS
    let current = start

    const timer = setInterval(() => {
        current += increment
        if (current >= target) {
            element.textContent = target
            clearInterval(timer)
        } else {
            element.textContent = Math.floor(current)
        }
    }, 16)
}

// Observador específico para iniciar contadores
const numerosObserver = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting && !entry.target.classList.contains("counted")) {
                entry.target.classList.add("counted")

                // Animar cada número
                const statNumbers = entry.target.querySelectorAll(".stat-number")
                statNumbers.forEach((stat) => {
                    const text = stat.textContent
                    const number = Number.parseInt(text.replace(/\D/g, ""))
                    const suffix = text.replace(/[0-9]/g, "")

                    stat.textContent = "0" + suffix
                    setTimeout(() => {
                        animateCounter(stat, number, 2000)
                        // Agregar sufijo después de contar
                        const interval = setInterval(() => {
                            if (Number.parseInt(stat.textContent) === number) {
                                stat.textContent = number + suffix
                                clearInterval(interval)
                            }
                        }, 50)
                    }, 300)
                })
            }
        })
    },
    { threshold: 0.3 },
)

// Observar la sección de números
document.addEventListener("DOMContentLoaded", () => {
    const numerosSection = document.querySelector(".numeros-container")
    if (numerosSection) {
        numerosObserver.observe(numerosSection)
    }
})

// ============================================
// REGISTRO DE INTERACCIONES - WhatsApp
// ============================================
/**
 * Registra cuando un usuario hace clic en el botón de WhatsApp
 * para trackear el interés en un vehículo específico
 *
 * @param {number} autoId - ID del auto en la base de datos
 */
function registrarInteraccion(autoId) {
    // Obtener el token CSRF del meta tag
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content

    // Enviar petición POST al servidor
    fetch(`/auto/${autoId}/interaccion`, {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken,
        },
        body: JSON.stringify({
            auto_id: autoId,
        }),
    })
        .then((response) => {
            if (!response.ok) {
                console.error("[v0] Error al registrar interacción:", response.statusText)
            }
        })
        .catch((error) => {
            console.error("[v0] Error en la petición de interacción:", error)
        })
}

// ============================================
// MODAL 3D - Gestión de Visualización
// ============================================
/**
 * Abre el modal con el modelo 3D del vehículo
 * Carga el iframe de Sketchfab con el modelo correspondiente
 *
 * @param {string} url3d - URL del embed de Sketchfab
 */
function abrirModal(url3d) {
    // Obtener elementos del DOM
    const modal = document.getElementById("modal3d")
    const iframe = document.getElementById("iframe3d")

    // Configurar y mostrar modal
    iframe.src = url3d
    modal.classList.add("active")

    // Prevenir scroll del body cuando el modal está abierto
    document.body.style.overflow = "hidden"
}

/**
 * Muestra alerta cuando no hay modelo 3D disponible
 * Alternativa cuando el vehículo no tiene visualización 3D
 */
function abrirModalSinModelo() {
    alert("Modelo 3D no disponible para este vehículo. Contáctanos por WhatsApp para más información.")
}

/**
 * Cierra el modal de visualización 3D
 * Limpia el iframe y restaura el scroll del body
 */
function cerrarModal() {
    // Obtener elementos del DOM
    const modal = document.getElementById("modal3d")
    const iframe = document.getElementById("iframe3d")

    // Ocultar modal y limpiar iframe
    modal.classList.remove("active")
    iframe.src = "" // Detener carga del modelo 3D

    // Restaurar scroll del body
    document.body.style.overflow = "auto"
}

// ============================================
// EVENT LISTENERS - Interacciones del Usuario
// ============================================
/**
 * Cerrar modal al hacer clic fuera del contenido
 * Mejora la experiencia de usuario permitiendo cerrar con clic en el overlay
 */
document.getElementById("modal3d").addEventListener("click", function (e) {
    // Solo cerrar si el clic fue en el overlay (no en el contenido)
    if (e.target === this) {
        cerrarModal()
    }
})

/**
 * Cerrar modal con la tecla ESC
 * Atajo de teclado estándar para cerrar modales
 */
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
        const modal = document.getElementById("modal3d")
        // Solo cerrar si el modal está activo
        if (modal.classList.contains("active")) {
            cerrarModal()
        }
    }
})

/**
 * Smooth scroll al hacer clic en el botón de scroll down
 * Mejora la navegación hacia la sección de autos
 */
function scrollToAutos() {
    const autosSection = document.querySelector(".autos-section")
    if (autosSection) {
        autosSection.scrollIntoView({
            behavior: "smooth",
            block: "start",
        })
    }
}
