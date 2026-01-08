// =========================
// INIT LUCIDE ICONS
// =========================
document.addEventListener("DOMContentLoaded", () => {
    lucide.createIcons();

    const cursor = document.getElementById("custom-cursor");
    const cursorText = document.getElementById("cursor-text");
    const scrollProgress = document.getElementById("scroll-progress");
    const menuToggle = document.getElementById("menu-toggle");
    const fullscreenMenu = document.getElementById("fullscreen-menu");
    const menuIcon = document.getElementById("menu-icon");
    const menuText = document.getElementById("menu-text");
    const navLinks = document.querySelectorAll(".nav-link");
    const interactiveElements = document.querySelectorAll(".interactive-element, a, button, input, textarea");

    let isNavOpen = false;

    // =========================
    // 1. CUSTOM CURSOR
    // =========================
    document.addEventListener("mousemove", (e) => {
        cursor.style.left = e.clientX + "px";
        cursor.style.top = e.clientY + "px";
    });

    interactiveElements.forEach((el) => {
        el.addEventListener("mouseenter", () => {
            cursor.classList.add("cursor-hover");
            cursorText.classList.remove("hidden");
        });
        el.addEventListener("mouseleave", () => {
            cursor.classList.remove("cursor-hover");
            cursorText.classList.add("hidden");
        });
    });

    // =========================
    // 2. SCROLL PROGRESS BAR
    // =========================
    window.addEventListener("scroll", () => {
        const totalScroll = document.documentElement.scrollTop;
        const windowHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scroll = totalScroll / windowHeight;
        scrollProgress.style.width = scroll * 100 + "%";
    });

    // =========================
    // 3. FULLSCREEN MENU TOGGLE
    // =========================
    menuToggle.addEventListener("click", () => {
        isNavOpen = !isNavOpen;

        if (isNavOpen) {
            fullscreenMenu.classList.remove("-translate-y-full");
            fullscreenMenu.classList.add("translate-y-0");
            menuText.textContent = "Close";
            menuIcon.setAttribute("data-lucide", "x");
        } else {
            fullscreenMenu.classList.add("-translate-y-full");
            fullscreenMenu.classList.remove("translate-y-0");
            menuText.textContent = "Menu";
            menuIcon.setAttribute("data-lucide", "menu");
        }

        lucide.createIcons();
    });

    navLinks.forEach((link) => {
        link.addEventListener("click", () => {
            isNavOpen = false;
            fullscreenMenu.classList.add("-translate-y-full");
            fullscreenMenu.classList.remove("translate-y-0");
            menuText.textContent = "Menu";
            menuIcon.setAttribute("data-lucide", "menu");
            lucide.createIcons();
        });
    });

    // =========================
    // 4. HERO SLIDER
    // =========================
    let currentSlide = 0;
    const slides = document.querySelectorAll(".slide");
    const totalSlides = slides.length;

    function updateSlide() {
        slides.forEach((slide, index) => {
            const title = slide.querySelector(".slide-content-title");
            const subtitle = slide.querySelector(".slide-content-subtitle");

            if (index === currentSlide) {
                slide.classList.remove("opacity-0", "scale-110");
                slide.classList.add("opacity-100", "scale-100");

                setTimeout(() => {
                    title.classList.remove("translate-y-20", "opacity-0");
                    title.classList.add("translate-y-0", "opacity-100");
                }, 300);

                setTimeout(() => {
                    subtitle.classList.remove("translate-y-20", "opacity-0");
                    subtitle.classList.add("translate-y-0", "opacity-100");
                }, 500);
            } else {
                slide.classList.add("opacity-0", "scale-110");
                slide.classList.remove("opacity-100", "scale-100");

                title.classList.add("translate-y-20", "opacity-0");
                title.classList.remove("translate-y-0", "opacity-100");

                subtitle.classList.add("translate-y-20", "opacity-0");
                subtitle.classList.remove("translate-y-0", "opacity-100");
            }
        });
    }

    setInterval(() => {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateSlide();
    }, 5000);

    document.getElementById("next-slide").addEventListener("click", () => {
        currentSlide = (currentSlide + 1) % totalSlides;
        updateSlide();
    });

    document.getElementById("prev-slide").addEventListener("click", () => {
        currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
        updateSlide();
    });

    updateSlide();

    // =========================
    // 5. SERVICES ACCORDION
    // =========================
    const serviceHeaders = document.querySelectorAll(".service-header");

    serviceHeaders.forEach((header) => {
        header.addEventListener("click", function () {
            const content = this.nextElementSibling;
            const icon = this.querySelector(".service-icon");

            document.querySelectorAll(".service-content").forEach((c) => {
                if (c !== content) {
                    c.style.maxHeight = null;
                    c.classList.remove("opacity-100");
                    c.classList.add("opacity-0");
                    const otherIcon = c.previousElementSibling.querySelector(".service-icon");
                    otherIcon.classList.remove("rotate-90", "bg-red-600", "border-red-600");
                }
            });

            if (content.style.maxHeight) {
                content.style.maxHeight = null;
                content.classList.remove("opacity-100");
                content.classList.add("opacity-0");
                icon.classList.remove("rotate-90", "bg-red-600", "border-red-600");
            } else {
                content.style.maxHeight = content.scrollHeight + "px";
                content.classList.remove("opacity-0");
                content.classList.add("opacity-100");
                icon.classList.add("rotate-90", "bg-red-600", "border-red-600");
            }
        });
    });
});