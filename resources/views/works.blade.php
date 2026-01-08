<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Red Studio – Pre-Wedding</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://unpkg.com/lucide@latest"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;900&display=swap" rel="stylesheet" />
  <style>
    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: #050505; }
    ::-webkit-scrollbar-thumb { background: #333; border-radius: 10px; }
    ::-webkit-scrollbar-thumb:hover { background: #ef4444; }

    /* Noise Texture Overlay for Premium Feel */
    .noise-overlay {
      position: fixed; top: 0; left: 0; width: 100%; height: 100%;
      pointer-events: none; z-index: 90; opacity: 0.05;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)'/%3E%3C/svg%3E");
    }

    /* Navbar Glass Effect */
    .navbar-scrolled {
      background: rgba(10, 10, 10, 0.7);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    /* Marquee Animation */
    @keyframes marquee {
      0% { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }
    .animate-marquee { display: flex; width: max-content; animation: marquee 20s linear infinite; }

    /* Fade Up Animation Class */
    .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s ease-out; }
    .reveal.active { opacity: 1; transform: translateY(0); }
    
    /* Image Hover Zoom */
    .img-zoom-container { overflow: hidden; }
    .img-zoom-container img { transition: transform 0.7s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
    .img-zoom-container:hover img { transform: scale(1.05); }
    

/* Mode transparan (posisi atas) */
.navbar-transparent {
  background: transparent !important;
  backdrop-filter: none !important;
}

  </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased selection:bg-red-600 selection:text-white">
<!-- Full Screen Navigation Menu (SAMA DENGAN WELCOME) -->
<div id="fullscreen-menu" class="fixed inset-0 bg-[#050505] z-[90] flex items-center justify-center -translate-y-full">
    <div class="flex flex-col items-center space-y-5">
        <a href="{{ url('/#works') }}" class="nav-link text-3xl font-extrabold uppercase text-white hover:text-red-600 transition">Works</a>
        <a href="{{ url('/#company') }}" class="nav-link text-3xl font-extrabold uppercase text-white hover:text-red-600 transition">Company</a>
        <a href="{{ url('/#services') }}" class="nav-link text-3xl font-extrabold uppercase text-white hover:text-red-600 transition">Services</a>
        <a href="{{ url('/#contact') }}" class="nav-link text-3xl font-extrabold uppercase text-white hover:text-red-600 transition">Contact</a>
    </div>
</div>

<div class="noise-overlay"></div>

<!-- NAVBAR -->
<nav id="navbar"
  class="fixed w-full z-[95] px-6 md:px-12 py-6 flex justify-between items-center
  navbar-transparent text-white transition-all duration-500">

    <!-- LOGO -->
    <a href="/" class="text-2xl md:text-3xl font-black tracking-tighter uppercase z-50">
        <span class="text-red-600">Red</span> Studio Photo.
    </a>

    <!-- DESKTOP MENU (muncul saat scroll) -->
    <div id="desktop-menu"
        class="hidden md:flex gap-10 text-sm font-semibold uppercase tracking-wide">
    <a href="{{ url('/') }}" class="hover:text-red-600 transition">Home</a>
    <a href="{{ url('/#works') }}" class="hover:text-red-600 transition">Works</a>
    <a href="{{ url('/#services') }}" class="hover:text-red-600 transition">Services</a>
    <a href="{{ url('/#contact') }}" class="hover:text-red-600 transition">Contact</a>
</div>

    <!-- HAMBURGER (hilang saat scroll) -->
    <button id="menu-toggle"
        class="group flex items-center gap-2 z-50 md:flex">
        <span id="menu-text"
            class="hidden md:block font-bold uppercase tracking-widest text-xs group-hover:text-red-600 transition">
            Menu
        </span>

        <div
            class="bg-white text-black p-2 rounded-full group-hover:bg-red-600 group-hover:text-white transition">
            <i id="menu-icon" data-lucide="menu" class="w-6 h-6"></i>
        </div>
    </button>
</nav>

<!-- HEADER PREVIEW -->

  <!-- HERO IMAGE -->
<div class="full-visual overflow-hidden">
  <img src="{{ asset('images/slide2.jpg') }}" class="w-full h-screen object-cover" />
</div>

  <section class="max-w-7xl mx-auto px-6 md:px-12 py-24">
    <div class="flex flex-col md:flex-row gap-16 lg:gap-32">
        
        <div class="w-full md:w-1/3">
            <div class="md:sticky md:top-32 space-y-8 reveal">
                <div class="border-t border-white/20 pt-4">
                    <p class="text-xs font-bold text-red-500 uppercase tracking-widest mb-1">Client</p>
                    <p class="text-xl font-medium">Wedding Couple</p>
                </div>
                <div class="border-t border-white/20 pt-4">
                    <p class="text-xs font-bold text-red-500 uppercase tracking-widest mb-1">Services</p>
                    <p class="text-xl font-medium">Wedding Photography & Videography</p>
                </div>
                <div class="border-t border-white/20 pt-4">
                    <p class="text-xs font-bold text-red-500 uppercase tracking-widest mb-1">Year</p>
                    <p class="text-xl font-medium">2025</p>
                </div>
                
                <div class="pt-8">
                    <p class="text-gray-400 text-sm leading-relaxed">
                        An intimate wedding story captured through natural light, genuine emotions, and timeless moments. Every frame is crafted to preserve the feeling, the tears of joy, and the beauty of a once-in-a-lifetime celebration.
                    </p>
                </div>
            </div>
        </div>

        <div class="w-full md:w-2/3 space-y-12">
            <div class="reveal">
                <h2 class="text-3xl md:text-5xl font-bold leading-tight mb-8">
                    Capturing a sacred moment of <span class="text-red-600 italic">love</span> and eternal promises.
                </h2>
                <p class="text-gray-400 text-lg leading-relaxed mb-6">
                    Every wedding has its own story. Our approach focuses on capturing real moments — the quiet prayers, the warm embraces, and the joyful laughter — to create a visual story that feels authentic, emotional, and timeless.
                </p>
            </div>

            <div class="img-zoom-container rounded-sm overflow-hidden w-full h-[60vh] reveal">
                <img
          src="{{ asset('storage/' . ($images['main']->image ?? 'fallback.jpg')) }}"
          class="w-full h-full object-cover">
            </div>

            <div class="grid grid-cols-2 gap-4 md:gap-8 reveal">
                <div class="img-zoom-container rounded-sm overflow-hidden h-[40vh]">
                    <img
            src="{{ asset('storage/' . ($images['grid_1']->image ?? 'fallback.jpg')) }}"
            class="w-full h-full object-cover">
                </div>
                <div class="img-zoom-container rounded-sm overflow-hidden h-[40vh] mt-12"> <img
            src="{{ asset('storage/' . ($images['grid_2']->image ?? 'fallback.jpg')) }}"
            class="w-full h-full object-cover">
                </div>
            </div>
            <!-- STRUCTURED CREATIVE GRID (RAPI & SEJAJAR) -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-20 reveal auto-rows-[280px]">

                <!-- TOP LEFT -->
                <div class="img-zoom-container overflow-hidden md:col-span-2 md:row-span-1">
                    <img
            src="{{ asset('storage/' . ($images['grid_3']->image ?? 'fallback.jpg')) }}"
            class="w-full h-full object-cover">
                </div>

                <div class="img-zoom-container overflow-hidden md:row-span-1">
                    <img
            src="{{ asset('storage/' . ($images['grid_4']->image ?? 'fallback.jpg')) }}"
            class="w-full h-full object-cover">
                </div>

                <div class="img-zoom-container overflow-hidden md:row-span-1">
                    <img
            src="{{ asset('storage/' . ($images['grid_5']->image ?? 'fallback.jpg')) }}"
            class="w-full h-full object-cover">
                </div>

                <!-- FULL WIDTH STRIP -->
                <div class="img-zoom-container overflow-hidden md:col-span-4 md:row-span-1">
                    <img
            src="{{ asset('storage/' . ($images['grid_6']->image ?? 'fallback.jpg')) }}"
            class="w-full h-full object-cover">
                </div>

                <!-- BIG LEFT -->
                <div class="img-zoom-container overflow-hidden md:col-span-2 md:row-span-2">
                    <img
            src="{{ asset('storage/' . ($images['grid_7']->image ?? 'fallback.jpg')) }}"
            class="w-full h-full object-cover">
                </div>

                <!-- BOTTOM RIGHT -->
                <div class="img-zoom-container overflow-hidden md:col-span-2 md:row-span-2">
                    <img
            src="{{ asset('storage/' . ($images['grid_8']->image ?? 'fallback.jpg')) }}"
            class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-32 px-6 border-t border-neutral-900 bg-neutral-950">
    <div class="max-w-7xl mx-auto text-center reveal">        
        <a href="{{ url('/works2') }}" class="group inline-flex flex-col items-center relative z-10">
            <h2 class="text-4xl md:text-6xl font-black text-white group-hover:text-red-600 transition-colors duration-300 tracking-tight">
                Next Works
            </h2>
            <div class="h-0.5 w-0 bg-red-600 group-hover:w-full transition-all duration-500 mt-4"></div>
        </a>
        <h2 class="text-white text-2xl md:text-3xl font-bold mt-12">
        Product Photoshoot
        </h2>
    </div>
</section>

<footer class="bg-black pt-20 pb-10 px-6 md:px-20 border-t border-white/10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
            
            <!-- Logo Column -->
            <div class="flex flex-col items-start">
                <div class="text-3xl font-black tracking-tighter uppercase mb-6">
                    <span class="text-red-600">Red</span> Studio Photo.
                </div>
                <p class="text-gray-500 text-sm leading-relaxed mb-6">
                    Jalan Tukad Anyar 1 No.1, Sanur, Denpasar Selatan, Kota Denpasar, Bali, 80227.
                </p>
                <div class="flex gap-4">
                    <a href="https://www.instagram.com/red.studiophoto?igsh=MTl3OXpiOGxndHF3Zw=="
                    target="_blank"
                    class="w-10 h-10 bg-neutral-900 rounded-full flex items-center justify-center hover:bg-red-600 hover:text-white transition-colors interactive-element">
                        <i data-lucide="instagram" class="w-4 h-4"></i>
                    </a>
                    <a href="https://www.facebook.com/redstudiophoto"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="w-10 h-10 bg-neutral-900 rounded-full flex items-center justify-center hover:bg-red-600 hover:text-white transition-colors interactive-element">
                        <i data-lucide="facebook" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-white font-bold uppercase tracking-widest mb-6">Quick Links</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li><a href="#company" class="hover:text-red-600 transition-colors interactive-element">Company</a></li>
                    <li><a href="#services" class="hover:text-red-600 transition-colors interactive-element">Services</a></li>
                    <li><a href="#contact" class="hover:text-red-600 transition-colors interactive-element">Contact</a></li>
                </ul>
            </div>

            <!-- Services List (Col 1) -->
            <div>
                <h4 class="text-white font-bold uppercase tracking-widest mb-6">Services</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li>Company Profile</li>
                    <li>Headshot</li>
                    <li>Product Photoshoot</li>
                    <li>Studio Rental</li>
                    <li>Pre-wedding</li>
                </ul>
            </div>

            <!-- Services List (Col 2 - Continuation) -->
            <div class="pt-0 lg:pt-12">
                <ul class="space-y-3 text-sm text-gray-400">
                    <li>Pas Photo</li>
                    <li>Baby Smash Cake</li>
                    <li>Photobooth Service</li>
                    <li>Event Documentation</li>
                    <li>Equipment Rental</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-600 uppercase tracking-widest">
            <p>&copy; 2025 Red Studio Photo. All rights reserved.</p>
        </div>
    </footer>

<script>
    // Initialize Icons
    lucide.createIcons();

    // Scroll Logic for Navbar
    const navbar = document.getElementById("navbar");
    const desktopMenu = document.getElementById("desktop-menu");
    
    window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
        // Scroll ke bawah → hitam blur
        navbar.classList.add("navbar-scrolled");
        navbar.classList.remove("navbar-transparent");
        navbar.classList.remove("mix-blend-difference");
    } else {
        // Posisi atas → transparan + blend
        navbar.classList.remove("navbar-scrolled");
        navbar.classList.add("navbar-transparent");
        navbar.classList.add("mix-blend-difference");
    }
});



    // Intersection Observer for Fade-Up Animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const menuToggle = document.getElementById('menu-toggle');
    const fullscreenMenu = document.getElementById('fullscreen-menu');
    const menuIcon = document.getElementById('menu-icon');
    const menuText = document.getElementById('menu-text');
    const navLinks = document.querySelectorAll('.nav-link');

    let isOpen = false;

    menuToggle.addEventListener('click', () => {
        isOpen = !isOpen;

        if (isOpen) {
            fullscreenMenu.classList.remove('-translate-y-full');
            fullscreenMenu.classList.add('translate-y-0');
            menuText.textContent = 'Close';
            menuIcon.setAttribute('data-lucide', 'x');
        } else {
            fullscreenMenu.classList.add('-translate-y-full');
            fullscreenMenu.classList.remove('translate-y-0');
            menuText.textContent = 'Menu';
            menuIcon.innerHTML = lucide.icons.menu.toSvg();
        }
    });

    // Tutup menu saat link diklik
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            isOpen = false;
            fullscreenMenu.classList.add('-translate-y-full');
            fullscreenMenu.classList.remove('translate-y-0');
            menuText.textContent = 'Menu';
            menuIcon.setAttribute('data-lucide', 'menu');
            lucide.createIcons();
        });
    });
});
</script>

</body>
</html>