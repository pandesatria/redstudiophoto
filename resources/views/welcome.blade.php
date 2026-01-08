<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Red Studio - Creative Photography</title>
    
    <!-- Tailwind CSS CDN (Untuk Produksi sebaiknya gunakan npm install tailwindcss) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Custom Styles -->
    <style>
        .navbar-scrolled {
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(6px);
        }
        body {
            background-color: #050505;
            color: white;
            /*cursor: none;*/ /* Sembunyikan kursor default */
            overflow-x: hidden;
        }
        
        /* Custom Selection Color */
        ::selection {
            background-color: #dc2626; /* red-600 */
            color: white;
        }

        /* Custom Cursor Styles */
        #custom-cursor {
            pointer-events: none;
            position: fixed;
            top: 0;
            left: 0;
            transform: translate(-50%, -50%);
            z-index: 9999;
            border-radius: 50%;
            transition: width 0.3s ease, height 0.3s ease, background-color 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cursor-dot {
            width: 16px;
            height: 16px;
            background-color: #dc2626; /* red-600 */
        }

        .cursor-hover {
            width: 80px;
            height: 80px;
            background-color: white;
            mix-blend-mode: difference;
        }

        /* Scroll Progress Bar */
        #scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 4px;
            background-color: #dc2626;
            z-index: 60;
            width: 0%;
            transition: width 0.1s;
        }

        /* Fullscreen Menu Transition */
        #fullscreen-menu {
            transition: transform 0.5s ease-in-out;
        }
        
        /* Hero Slider Transitions */
        .slide {
            transition: opacity 1s ease-in-out, transform 1s ease-in-out;
        }
        .slide-content-title, .slide-content-subtitle {
            transition: transform 1s ease-out, opacity 1s ease-out;
        }
    </style>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">

<style>
/* === WhatsApp Floating Button === */
.whatsapp-float{
    position: fixed;
    width: 65px;
    height: 65px;
    bottom: 30px;
    right: 30px;
    background-color: #25D366;
    color: white;
    border-radius: 50%;
    text-align: center;
    font-size: 32px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
    z-index: 999;
    display: flex;
    justify-content: center;
    align-items: center;

    /* animasi pulse */
    animation: pulse 2s infinite;
    transition: all 0.3s ease;
}

/* Hover Glow */
.whatsapp-float:hover {
    transform: scale(1.15);
    box-shadow: 0 0 25px rgba(37, 211, 102, 0.9);
}

/* Icon inside */
.whatsapp-float i{
    margin-top: 2px;
}

/* Pulse Animation */
@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.08); }
  100% { transform: scale(1); }
}
</style>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">

<style>
/* === WhatsApp Floating Button === */
.whatsapp-float{
    position: fixed;
    width: 65px;
    height: 65px;
    bottom: 30px;
    right: 30px;
    background-color: #25D366;
    color: white;
    border-radius: 50%;
    text-align: center;
    font-size: 32px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.25);
    z-index: 999;
    display: flex;
    justify-content: center;
    align-items: center;

    /* animasi pulse */
    animation: pulse 2s infinite;
    transition: all 0.3s ease;
}

/* Hover Glow */
.whatsapp-float:hover {
    transform: scale(1.15);
    box-shadow: 0 0 25px rgba(37, 211, 102, 0.9);
}

/* Icon inside */
.whatsapp-float i{
    margin-top: 2px;
}

/* Pulse Animation */
@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.08); }
  100% { transform: scale(1); }
}
</style>

</head>
<body class="font-sans antialiased">

    <!-- Custom Cursor -->

    <!-- Progress Bar -->
    <div id="scroll-progress"></div>

    <!-- Full Screen Navigation Menu -->
    <div id="fullscreen-menu" class="fixed inset-0 bg-[#050505] z-[90] flex items-center justify-center -translate-y-full">
        <div class="flex flex-col items-center space-y-5">
            <a href="#works" class="nav-link text-3xl md:text-4xl font-extrabold uppercase text-transparent bg-clip-text 
                bg-gradient-to-b from-white to-gray-500 hover:to-red-600 transition-all duration-300 
                hover:scale-105 tracking-tight interactive-element">
                Works
            </a>

            <a href="#company" class="nav-link text-3xl md:text-4xl font-extrabold uppercase text-transparent bg-clip-text 
                bg-gradient-to-b from-white to-gray-500 hover:to-red-600 transition-all duration-300 
                hover:scale-105 tracking-tight interactive-element">
                Company
            </a>

            <a href="#services" class="nav-link text-3xl md:text-4xl font-extrabold uppercase text-transparent bg-clip-text 
                bg-gradient-to-b from-white to-gray-500 hover:to-red-600 transition-all duration-300 
                hover:scale-105 tracking-tight interactive-element">
                Services
            </a>

            <a href="#contact" class="nav-link text-3xl md:text-4xl font-extrabold uppercase text-transparent bg-clip-text 
                bg-gradient-to-b from-white to-gray-500 hover:to-red-600 transition-all duration-300 
                hover:scale-105 tracking-tight interactive-element">
                Contact
            </a>
            </div>
    </div>

    <!-- Navbar Header -->
<nav id="navbar" class="fixed w-full z-[95] px-6 md:px-12 py-6 flex justify-between items-center 
     mix-blend-difference text-white transition-all duration-500">

    <!-- Logo -->
    <div class="text-2xl md:text-3xl font-black tracking-tighter uppercase z-50 interactive-element">
        <span class="text-red-600">Red</span> Studio Photo.
    </div>

    <!-- Desktop Menu (hidden by default, muncul saat scroll) -->
    <div id="desktop-menu" class="hidden md:flex gap-10 text-sm font-semibold uppercase tracking-wide">
        <a href="#works" class="hover:text-red-600 transition">Works</a>
        <a href="#company" class="hover:text-red-600 transition">Company</a>
        <a href="#services" class="hover:text-red-600 transition">Services</a>
        <a href="#contact" class="hover:text-red-600 transition">Contact</a>
        <a href="{{ asset('storage\pricelist\Red_Studio_Equipment_Rental_Price_List.pdf') }}"
                            target="_blank"
                            class="hover:text-red-600 transition text-red-600 font-bold">
                                Download Price List
                            </a>
    </div>

    <!-- Hamburger Menu (hilang saat scroll) -->
    <button id="menu-toggle" class="group flex items-center gap-2 z-50 interactive-element md:flex">
        <span id="menu-text" class="hidden md:block font-bold uppercase tracking-widest text-xs group-hover:text-red-600 transition">
            Menu
        </span>
        <div class="bg-white text-black p-2 rounded-full group-hover:bg-red-600 group-hover:text-white transition">
            <i id="menu-icon" data-lucide="menu" class="w-6 h-6"></i>
        </div>
    </button>
</nav>

    <!-- 2. HERO SECTION (Animated Slider) -->
    <section class="relative h-screen w-full overflow-hidden">
        <!-- Slides Container -->
        <div id="hero-slider">

            <!-- Slide 1 -->
            <div class="slide absolute inset-0 opacity-100 scale-100" data-index="0">
                <div class="absolute inset-0 bg-black/40 z-10"></div>
                <img src="{{ asset('images/slide1.jpg') }}" class="w-full h-full object-cover" alt="Product Photoshoot">

                <div class="absolute inset-0 z-20 flex flex-col justify-end items-start px-10 pb-16">
                    <h1 class="slide-content-title text-4xl md:text-6xl font-extrabold uppercase tracking-tight text-white translate-y-20 opacity-0">
                        Product Photoshoot
                    </h1>

                    <div class="slide-accent w-24 h-1 bg-red-600 opacity-0 scale-50 transition-all duration-500"></div>

                    <p class="slide-content-subtitle text-sm md:text-base font-light tracking-widest uppercase text-gray-300 translate-y-20 opacity-0">
                        We see what others miss
                    </p>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="slide absolute inset-0 opacity-0 scale-110" data-index="1">
                <div class="absolute inset-0 bg-black/40 z-10"></div>
                <img src="{{ asset('images/slide2.jpg') }}" class="w-full h-full object-cover" alt="Pre-Wedding">

                <div class="absolute inset-0 z-20 flex flex-col justify-end items-start px-10 pb-16">
                    <h1 class="slide-content-title text-4xl md:text-6xl font-extrabold uppercase tracking-tight text-white translate-y-20 opacity-0">
                        Pre-Wedding
                    </h1>

                    <div class="slide-accent w-24 h-1 bg-red-600 opacity-0 scale-50 transition-all duration-500"></div>

                    <p class="slide-content-subtitle text-sm md:text-base font-light tracking-widest uppercase text-gray-300 translate-y-20 opacity-0">
                        Style that speaks volumes
                    </p>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="slide absolute inset-0 opacity-0 scale-110" data-index="2">
                <div class="absolute inset-0 bg-black/40 z-10"></div>
                <img src="{{ asset('images/baby11.jpg') }}" class="w-full h-full object-cover" alt="Baby Smash Cake">

                <div class="absolute inset-0 z-20 flex flex-col justify-end items-start px-10 pb-16">
                    <h1 class="slide-content-title text-4xl md:text-6xl font-extrabold uppercase tracking-tight text-white translate-y-20 opacity-0">
                        Baby Smash Cake
                    </h1>

                    <div class="slide-accent w-24 h-1 bg-red-600 opacity-0 scale-50 transition-all duration-500"></div>

                    <p class="slide-content-subtitle text-sm md:text-base font-light tracking-widest uppercase text-gray-300 translate-y-20 opacity-0">
                        Capturing moments forever
                    </p>
                </div>
            </div>

        </div>

        <!-- Slider Controls -->
        <div class="absolute inset-y-0 left-6 md:left-12 z-30 flex items-center">
    <button id="prev-slide" class="p-4 border border-white/30 rounded-full hover:bg-red-600 hover:border-red-600 transition-all group text-white bg-black/30 backdrop-blur-md">
        <i data-lucide="chevron-left" class="group-hover:-translate-x-1 transition-transform"></i>
    </button>
</div>

<div class="absolute inset-y-0 right-6 md:right-12 z-30 flex items-center">
    <button id="next-slide" class="p-4 border border-white/30 rounded-full hover:bg-red-600 hover:border-red-600 transition-all group text-white bg-black/30 backdrop-blur-md">
        <i data-lucide="chevron-right" class="group-hover:translate-x-1 transition-transform"></i>
    </button>
</div>
    </section>

    <section id="works" class="py-32 px-6 md:px-20 bg-[#050505]">

    <!-- Title -->
    <div class="mb-20">
        <span class="text-red-600 font-bold tracking-widest text-sm uppercase block mb-4">
            Selected Projects
        </span>
        <h2 class="text-6xl md:text-8xl font-black uppercase tracking-tighter">Works</h2>
    </div>

    <!-- Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-16">

    @forelse ($works as $work)
        <div class="group relative">

            <!-- WRAPPER GAMBAR -->
            <div class="relative overflow-hidden transition-all duration-700 ease-in-out">

                <!-- Overlay merah -->
                <div class="absolute inset-0 bg-red-600/20 opacity-0 group-hover:opacity-100 transition-opacity z-10 mix-blend-overlay"></div>

                <!-- GAMBAR DARI DATABASE -->
                <img 
                    src="{{ asset('storage/' . $work->image) }}"
                    alt="{{ $work->title }}"
                    class="w-full h-[400px] object-cover group-hover:scale-110 transition-transform duration-700"
                >

                <!-- TEKS HOVER -->
                <div class="absolute inset-0 flex items-end justify-start p-6 
                            bg-black/60 opacity-0 group-hover:opacity-100 
                            transition-all duration-500 z-20 text-left">
                    <p class="text-white text-sm leading-relaxed max-w-[80%]">
                        {{ $work->hover_text ?? 'Deskripsi belum tersedia.' }}
                    </p>
                </div>
            </div>

            <!-- JUDUL DI BAWAH -->
            <div class="flex justify-between items-start mt-6 border-b border-white/10 pb-4">
                <div>
                    <p class="text-red-600 text-xs font-bold uppercase tracking-widest mb-1">
                        {{ $work->category }}
                    </p>
                    <h3 class="text-3xl font-bold leading-tight">
                        {{ $work->title }}
                    </h3>
                </div>
            </div>

        </div>
    @empty
        <p class="text-gray-400">Belum ada portfolio.</p>
    @endforelse

    <!-- Tombol -->
    <div class="md:col-span-2 flex justify-center mt-24">
        <a href="{{ url('/works') }}" 
        class="inline-block px-12 py-4 border border-white/20 rounded-full 
                hover:bg-white hover:text-black transition-all duration-300 
                font-bold uppercase tracking-widest text-sm">
            View All Works
        </a>
    </div>
</div>
</section>

    <!-- 4. COMPANY SECTION -->
    <section id="company" class="py-32 px-6 md:px-20 bg-neutral-900 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-red-900/10 rounded-full blur-[150px]"></div>
        
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
            <div>
                <span class="text-red-600 font-bold tracking-widest text-sm uppercase mb-4 block">Who We Are</span>
                <h2 class="text-5xl md:text-7xl font-black uppercase tracking-tighter leading-tight mb-8">
                    Rama Rupa <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-500 to-red-800">Photobooth</span>
                </h2>
                <p class="text-xl text-gray-400 leading-relaxed mb-8">
                    Rama Rupa Photobooth adalah layanan photobooth modern yang menawarkan foto instan dengan kualitas cetak tinggi dan desain yang bisa disesuaikan. Mengusung konsep kreatif, layanan ini menghadirkan berbagai backdrop dan properti menarik untuk menambah keseruan acara.
                </p>
                <p class="text-xl text-gray-400 leading-relaxed mb-12">
                    Cocok untuk pernikahan, ulang tahun, hingga event perusahaan, Rama Rupa Photobooth memberikan pengalaman foto yang cepat, menyenangkan, dan estetik. Setiap momen dibuat lebih berkesan dengan hasil foto yang bisa langsung dibawa pulang atau dibagikan secara digital.
                </p>
                <div class="grid grid-cols-2 gap-8 border-t border-white/10 pt-8">
                    <div>
                        <h4 class="text-4xl font-black text-white mb-2">500+</h4>
                        <p class="text-sm text-gray-500 uppercase tracking-widest">Projects Done</p>
                    </div>
                    <div>
                        <h4 class="text-4xl font-black text-white mb-2">100%</h4>
                        <p class="text-sm text-gray-500 uppercase tracking-widest">Creativity</p>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="grid grid-cols-2 gap-4">
                    <img src="{{ asset('images/rama.jpg') }}" class=" w-full h-64 object-cover mb-12" alt="Studio 1">
                    <img src="{{ asset('images/works3.jpg') }}" class=" w-full h-80 object-cover mt-12" alt="Studio 2">
                </div>
            </div>
        </div>
    </section>

    <!-- 5. SERVICES SECTION -->
    <section id="services" class="py-32 px-6 md:px-20 bg-[#050505]">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-20">
            <span class="text-red-600 font-bold tracking-widest text-sm uppercase mb-4 block">What We Offer</span>
            <h2 class="text-5xl md:text-7xl font-black uppercase tracking-tighter">Services</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-8" id="services-container">
            
            <div class="space-y-2">
                
                <div class="service-item group border border-white/5 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
                    <button class="service-header w-full flex items-center justify-between p-6 md:p-8 text-left interactive-element">
                        <div class="flex items-center gap-6">
                            <span class="text-red-600/50 font-mono text-xl group-hover:text-red-600 transition-colors">01</span>
                            <h3 class="text-xl md:text-3xl font-bold uppercase tracking-tight">Company Profile</h3>
                        </div>
                        <div class="service-icon w-8 h-8 rounded-full border border-white/20 flex items-center justify-center transition-transform duration-300">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div class="service-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                        <div class="px-8 pb-8 pl-20">
                            <p class="text-gray-400 text-lg leading-relaxed border-l-2 border-red-600 pl-6">
                                Layanan pemotretan profesional untuk perusahaan, menampilkan identitas, budaya, dan citra bisnis secara elegan.
                            </p>
                            <p class="text-white text-2xl font-bold tracking-wide border-l-2 border-red-600 pl-6">
                                Mulai dari Rp 1.500.000
                                <span class="text-sm text-gray-400 font-normal"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="service-item group border border-white/5 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
                    <button class="service-header w-full flex items-center justify-between p-6 md:p-8 text-left interactive-element">
                        <div class="flex items-center gap-6">
                            <span class="text-red-600/50 font-mono text-xl group-hover:text-red-600 transition-colors">02</span>
                            <h3 class="text-xl md:text-3xl font-bold uppercase tracking-tight">Headshot</h3>
                        </div>
                        <div class="service-icon w-8 h-8 rounded-full border border-white/20 flex items-center justify-center transition-transform duration-300">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div class="service-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                        <div class="px-8 pb-8 pl-20">
                            <p class="text-gray-400 text-lg leading-relaxed border-l-2 border-red-600 pl-6">
                                Foto close-up profesional untuk kebutuhan kerja, branding personal, dan profile bisnis.
                            </p>
                            <p class="text-white text-2xl font-bold tracking-wide border-l-2 border-red-600 pl-6">
                                Mulai dari Rp 150.000
                                <span class="text-sm text-gray-400 font-normal">/ orang</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="service-item group border border-white/5 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
                    <button class="service-header w-full flex items-center justify-between p-6 md:p-8 text-left interactive-element">
                        <div class="flex items-center gap-6">
                            <span class="text-red-600/50 font-mono text-xl group-hover:text-red-600 transition-colors">03</span>
                            <h3 class="text-xl md:text-3xl font-bold uppercase tracking-tight">Product Photoshoot</h3>
                        </div>
                        <div class="service-icon w-8 h-8 rounded-full border border-white/20 flex items-center justify-center transition-transform duration-300">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div class="service-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                        <div class="px-8 pb-8 pl-20">
                            <p class="text-gray-400 text-lg leading-relaxed border-l-2 border-red-600 pl-6">
                                Pemotretan produk dengan lighting dan setup khusus untuk menghasilkan foto yang rapi, estetik, dan siap digunakan untuk promosi.
                            </p>
                            <p class="text-white text-2xl font-bold tracking-wide border-l-2 border-red-600 pl-6">
                                Mulai dari Rp 300.000
                                <span class="text-sm text-gray-400 font-normal">/ produk</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="service-item group border border-white/5 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
                    <button class="service-header w-full flex items-center justify-between p-6 md:p-8 text-left interactive-element">
                        <div class="flex items-center gap-6">
                            <span class="text-red-600/50 font-mono text-xl group-hover:text-red-600 transition-colors">04</span>
                            <h3 class="text-xl md:text-3xl font-bold uppercase tracking-tight">Studio Rental</h3>
                        </div>
                        <div class="service-icon w-8 h-8 rounded-full border border-white/20 flex items-center justify-center transition-transform duration-300">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div class="service-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                        <div class="px-8 pb-8 pl-20">
                            <p class="text-gray-400 text-lg leading-relaxed border-l-2 border-red-600 pl-6">
                                Penyewaan studio dengan fasilitas lengkap seperti lighting, backdrop, dan alat pendukung pemotretan.
                            </p>
                            <p class="text-white text-2xl font-bold tracking-wide border-l-2 border-red-600 pl-6">
                                Mulai dari Rp 100.000
                                <span class="text-sm text-gray-400 font-normal">/ jam</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="service-item group border border-white/5 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
                    <button class="service-header w-full flex items-center justify-between p-6 md:p-8 text-left interactive-element">
                        <div class="flex items-center gap-6">
                            <span class="text-red-600/50 font-mono text-xl group-hover:text-red-600 transition-colors">05</span>
                            <h3 class="text-xl md:text-3xl font-bold uppercase tracking-tight">Pre-wedding</h3>
                        </div>
                        <div class="service-icon w-8 h-8 rounded-full border border-white/20 flex items-center justify-center transition-transform duration-300">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div class="service-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                        <div class="px-8 pb-8 pl-20">
                            <p class="text-gray-400 text-lg leading-relaxed border-l-2 border-red-600 pl-6">
                                Pemotretan pasangan sebelum pernikahan dengan konsep yang romantis dan sesuai tema yang diinginkan.
                            </p>
                            <p class="text-white text-2xl font-bold tracking-wide border-l-2 border-red-600 pl-6">
                                Mulai dari Rp 2.500.000
                                <span class="text-sm text-gray-400 font-normal"></span>
                            </p>
                        </div>
                    </div>
                </div>

            </div> <div class="space-y-2">
                
                <div class="service-item group border border-white/5 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
                    <button class="service-header w-full flex items-center justify-between p-6 md:p-8 text-left interactive-element">
                        <div class="flex items-center gap-6">
                            <span class="text-red-600/50 font-mono text-xl group-hover:text-red-600 transition-colors">06</span>
                            <h3 class="text-xl md:text-3xl font-bold uppercase tracking-tight">Pas Photo</h3>
                        </div>
                        <div class="service-icon w-8 h-8 rounded-full border border-white/20 flex items-center justify-center transition-transform duration-300">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div class="service-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                        <div class="px-8 pb-8 pl-20">
                            <p class="text-gray-400 text-lg leading-relaxed border-l-2 border-red-600 pl-6">
                                Foto formal untuk kebutuhan dokumen seperti ijazah, CV, administrasi, dan identitas resmi.
                            </p>
                            <p class="text-white text-2xl font-bold tracking-wide border-l-2 border-red-600 pl-6">
                                Mulai dari Rp 50.000
                                <span class="text-sm text-gray-400 font-normal"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="service-item group border border-white/5 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
                    <button class="service-header w-full flex items-center justify-between p-6 md:p-8 text-left interactive-element">
                        <div class="flex items-center gap-6">
                            <span class="text-red-600/50 font-mono text-xl group-hover:text-red-600 transition-colors">07</span>
                            <h3 class="text-xl md:text-3xl font-bold uppercase tracking-tight">Baby Smash Cake</h3>
                        </div>
                        <div class="service-icon w-8 h-8 rounded-full border border-white/20 flex items-center justify-center transition-transform duration-300">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div class="service-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                        <div class="px-8 pb-8 pl-20">
                            <p class="text-gray-400 text-lg leading-relaxed border-l-2 border-red-600 pl-6">
                                Pemotretan bayi yang merayakan ulang tahun dengan konsep lucu dan ceria menggunakan cake smash.
                            </p>
                            <p class="text-white text-2xl font-bold tracking-wide border-l-2 border-red-600 pl-6">
                                Mulai dari Rp 750.000
                                <span class="text-sm text-gray-400 font-normal"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="service-item group border border-white/5 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
                    <button class="service-header w-full flex items-center justify-between p-6 md:p-8 text-left interactive-element">
                        <div class="flex items-center gap-6">
                            <span class="text-red-600/50 font-mono text-xl group-hover:text-red-600 transition-colors">08</span>
                            <h3 class="text-xl md:text-3xl font-bold uppercase tracking-tight">Photobooth Service</h3>
                        </div>
                        <div class="service-icon w-8 h-8 rounded-full border border-white/20 flex items-center justify-center transition-transform duration-300">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div class="service-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                        <div class="px-8 pb-8 pl-20">
                            <p class="text-gray-400 text-lg leading-relaxed border-l-2 border-red-600 pl-6">
                                Layanan photobooth dengan cetak instan, backdrop menarik, dan properti untuk memeriahkan acara.
                            </p>
                            <p class="text-white text-2xl font-bold tracking-wide border-l-2 border-red-600 pl-6">
                                Mulai dari Rp 1.000.000
                                <span class="text-sm text-gray-400 font-normal">/ event</span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="service-item group border border-white/5 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
                    <button class="service-header w-full flex items-center justify-between p-6 md:p-8 text-left interactive-element">
                        <div class="flex items-center gap-6">
                            <span class="text-red-600/50 font-mono text-xl group-hover:text-red-600 transition-colors">09</span>
                            <h3 class="text-xl md:text-3xl font-bold uppercase tracking-tight">Event Documentation</h3>
                        </div>
                        <div class="service-icon w-8 h-8 rounded-full border border-white/20 flex items-center justify-center transition-transform duration-300">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div class="service-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                        <div class="px-8 pb-8 pl-20">
                            <p class="text-gray-400 text-lg leading-relaxed border-l-2 border-red-600 pl-6">
                                Dokumentasi foto dan video untuk berbagai acara seperti seminar, konser, ulang tahun, dan pernikahan.
                            </p>
                            <p class="text-white text-2xl font-bold tracking-wide border-l-2 border-red-600 pl-6">
                                Mulai dari Rp 1.200.000
                                <span class="text-sm text-gray-400 font-normal"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="service-item group border border-white/5 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
                    <button class="service-header w-full flex items-center justify-between p-6 md:p-8 text-left interactive-element">
                        <div class="flex items-center gap-6">
                            <span class="text-red-600/50 font-mono text-xl group-hover:text-red-600 transition-colors">10</span>
                            <h3 class="text-xl md:text-3xl font-bold uppercase tracking-tight">Equipment Rental</h3>
                        </div>
                        <div class="service-icon w-8 h-8 rounded-full border border-white/20 flex items-center justify-center transition-transform duration-300">
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </div>
                    </button>
                    <div class="service-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out opacity-0">
                        <div class="px-8 pb-8 pl-20">
                            <p class="text-gray-400 text-lg leading-relaxed border-l-2 border-red-600 pl-6">
                                Beragam peralatan fotografi dan videografi tersedia untuk disewa.
                                <br>
                                <span class="text-sm text-gray-500">
                                    Silakan unduh daftar harga untuk informasi lengkap.
                                </span>
                            </p>
                            <a href="{{ asset('storage\pricelist\Red_Studio_Equipment_Rental_Price_List.pdf') }}"
                            target="_blank"
                            class="inline-flex items-center gap-2 mt-4 text-red-600 font-bold uppercase tracking-widest text-sm hover:underline">
                                Download Price List
                            </a>
                        </div>
                    </div>
                </div>

            </div> </div>
    </div>
</section>

    <!-- 6. CONTACT SECTION -->
    <section id="contact" class="py-32 px-6 md:px-20 bg-neutral-900 relative overflow-hidden">
    
    <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-red-600/5 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        
        <div class="relative z-10">
            <h2 class="text-6xl md:text-8xl font-black uppercase leading-[0.9] mb-12">
                Let's <br/> <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-orange-600">Create</span>
            </h2>
            <p class="text-xl text-gray-400 mb-12 max-w-md">
                Ready to elevate your visual game? Drop us a line or visit our creative space.
            </p>

            <div class="space-y-8">
                <div class="flex items-center gap-6 group cursor-pointer interactive-element">
                    <div class="w-16 h-16 bg-black border border-white/10 rounded-full flex items-center justify-center group-hover:border-red-600 group-hover:text-red-600 transition-all duration-300">
                        <i data-lucide="phone" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 uppercase tracking-widest mb-1">Call Us</p>
                        <p class="text-xl font-bold group-hover:text-white transition-colors">+62 812 2866 3080</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-6 group cursor-pointer interactive-element">
                    <div class="w-16 h-16 bg-black border border-white/10 rounded-full flex items-center justify-center group-hover:border-red-600 group-hover:text-red-600 transition-all duration-300">
                        <i data-lucide="mail" class="w-6 h-6"></i>
                    </div>
                    <div>
    <p class="text-sm text-gray-500 uppercase tracking-widest mb-1">Email Us</p>
    <a href="mailto:redgroup.co.id"
       class="text-xl font-bold group-hover:text-white transition-colors">
        redgroup.co.id
    </a>
</div>

                </div>
            </div>

            <a href="https://wa.me/6281238904300?text=Halo%20Red%20Studio%20Photo,%20saya%20ingin%20bertanya%20mengenai%20layanan%20photoshoot."
            target="_blank"
            class="mt-8 bg-[#25D366] text-black px-3 py-2 rounded-full font-medium text-sm inline-flex items-center gap-2 hover:scale-105 hover:shadow-[0_0_20px_rgba(37,211,102,0.4)] transition-all duration-300">
                <i data-lucide="message-circle" class="w-8 h-8 fill-black"></i>
                WhatsApp
            </a>

        </div>
        <div class="relative w-full h-[500px] lg:h-full min-h-[500px] bg-neutral-900 border border-white/10 rounded-3xl overflow-hidden group">
    
    <div class="absolute inset-0 w-full h-full pointer-events-auto">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.2255776077366!2d115.2230678758832!3d-8.669586391378377!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd240974e47460b%3A0x6c6e7529452b47!2sBajra%20Sandhi%20Monument!5e0!3m2!1sen!2sid!4v1708496662451!5m2!1sen!2sid" 
            width="100%" 
            height="100%" 
            style="border:0; filter: grayscale(100%) invert(92%) contrast(83%);" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>

    <div class="absolute inset-0 pointer-events-none bg-gradient-to-t from-black via-transparent to-transparent"></div>

    <div class="absolute bottom-6 left-6 right-6 bg-black/80 backdrop-blur-md border border-white/10 p-6 rounded-2xl flex flex-col md:flex-row items-center justify-between gap-6">
        
        <div>
            <div class="flex items-center gap-2 mb-1">
                <div class="w-2 h-2 bg-red-600 rounded-full animate-pulse"></div>
                <span class="text-xs font-bold uppercase tracking-widest text-gray-400">Red Studio Photo</span>
            </div>
            <h3 class="text-xl font-bold text-white">Denpasar Selatan, Kota Denpasar, Bali</h3>
            <p class="text-sm text-gray-400">Jalan Tukad Anyar 1 No. 1, Sanur</p>
        </div>

        <a href="https://maps.app.goo.gl/HeFyYryQm1NjoBer5" target="_blank" 
           class="bg-white text-black hover:bg-red-600 hover:text-white px-6 py-3 rounded-full font-bold text-sm uppercase tracking-wider transition-all duration-300 flex items-center gap-2">
            <i data-lucide="map" class="w-4 h-4"></i>
            Open Map
        </a>
    </div>

    <div class="absolute top-6 right-6 px-3 py-1 bg-black/50 border border-white/20 rounded text-[10px] font-mono text-red-500 pointer-events-none">
        LIVE_VIEW ● REC
    </div>
</div>
        
            <div class="absolute top-8 right-8 w-20 h-20 border-r-2 border-t-2 border-white/20 rounded-tr-3xl"></div>
        </div>

    </div>
</section>
<!-- FAQ -->
<section id="faq" class="py-32 px-6 md:px-20 bg-[#0a0a0a] border-t border-white/10">
    <div class="max-w-4xl mx-auto">

        <!-- Title -->
        <div class="text-center mb-20">
            <span class="text-red-600 font-bold tracking-widest text-sm uppercase block mb-4">
                Frequently Asked Questions
            </span>
            <h2 class="text-5xl md:text-7xl font-black uppercase tracking-tighter">
                FAQ
            </h2>
        </div>
<div class="space-y-6">

    @forelse ($faqs as $faq)
        <div class="faq-item border border-white/10 rounded-2xl overflow-hidden bg-white/5 hover:bg-white/10 transition-all duration-300">
            
            <button class="faq-header w-full flex items-center justify-between p-6 text-left interactive-element">
                <h3 class="text-xl font-semibold">
                    {{ $faq->question }}
                </h3>

                <div class="faq-icon w-10 h-10 rounded-full border border-white/20 flex items-center justify-center transition-all duration-300">
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </div>
            </button>

            <div class="faq-content max-h-0 overflow-hidden opacity-0 transition-all duration-500 ease-in-out">
                <p class="px-6 pb-6 text-gray-400">
                    {{ $faq->answer }}
                </p>
            </div>

        </div>
    @empty
        <p class="text-gray-400">Belum ada FAQ.</p>
    @endforelse

</div>
</section>

    <!-- 7. FOOTER -->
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
                    <li><a href="{{ url('/works') }}" class="hover:text-red-600 transition-colors interactive-element">Works</a></li>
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

    <!-- JavaScript Logic -->
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        document.addEventListener('DOMContentLoaded', () => {
            /*const cursor = document.getElementById('custom-cursor'); */
            const cursorText = document.getElementById('cursor-text');
            const scrollProgress = document.getElementById('scroll-progress');
            const menuToggle = document.getElementById('menu-toggle');
            const fullscreenMenu = document.getElementById('fullscreen-menu');
            const menuIcon = document.getElementById('menu-icon');
            const menuText = document.getElementById('menu-text');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let isNavOpen = false;

            // 1. Custom Cursor Logic
            document.addEventListener('mousemove', (e) => {
                cursor.style.left = e.clientX + 'px';
                cursor.style.top = e.clientY + 'px';
            });

            // Hover effects for cursor
            const interactiveElements = document.querySelectorAll('.interactive-element, a, button, input, textarea');
            interactiveElements.forEach(el => {
                el.addEventListener('mouseenter', () => {
                    cursor.classList.add('cursor-hover');
                    cursorText.classList.remove('hidden');
                });
                el.addEventListener('mouseleave', () => {
                    cursor.classList.remove('cursor-hover');
                    cursorText.classList.add('hidden');
                });
            });

            // 2. Scroll Progress
            window.addEventListener('scroll', () => {
                const totalScroll = document.documentElement.scrollTop;
                const windowHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
                const scroll = totalScroll / windowHeight;
                scrollProgress.style.width = (scroll * 100) + '%';
            });

            // 3. Mobile/Fullscreen Menu Toggle
            menuToggle.addEventListener('click', () => {
    isNavOpen = !isNavOpen;

    if (isNavOpen) {
        fullscreenMenu.classList.remove('-translate-y-full');
        fullscreenMenu.classList.add('translate-y-0');
        menuText.textContent = 'Close';

        // GANTI ICON KE X
        menuIcon.innerHTML = lucide.icons.x.toSvg();

    } else {
        fullscreenMenu.classList.add('-translate-y-full');
        fullscreenMenu.classList.remove('translate-y-0');
        menuText.textContent = 'Menu';

        // GANTI ICON KE HAMBURGER
        menuIcon.innerHTML = lucide.icons.menu.toSvg();
    }
});


            // Close menu when clicking a link
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    isNavOpen = false;
                    fullscreenMenu.classList.add('-translate-y-full');
                    fullscreenMenu.classList.remove('translate-y-0');
                    menuText.textContent = 'Menu';
                    menuIcon.innerHTML = lucide.icons.menu.toSvg();

                });
            });

            // ========== HERO SLIDER SUPER SMOOTH ========== //

let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const totalSlides = slides.length;

// Tambahkan transition halus ke semua slide
slides.forEach(slide => {
    slide.style.transition = "opacity 1.4s cubic-bezier(0.22, 1, 0.36, 1), transform 1.4s cubic-bezier(0.22, 1, 0.36, 1)";
});

function updateSlide() {
    slides.forEach((slide, index) => {
        const title = slide.querySelector('.slide-content-title');
        const subtitle = slide.querySelector('.slide-content-subtitle');
        const accent = slide.querySelector('.slide-accent');

        if (index === currentSlide) {
            slide.style.opacity = "1";
            slide.style.transform = "scale(1)";

            if (accent) {
                accent.style.opacity = "1";
                accent.style.transform = "scale(1)";
                accent.style.transition = "all 1s cubic-bezier(0.22, 1, 0.36, 1)";
            }

            setTimeout(() => {
                title.style.opacity = "1";
                title.style.transform = "translateY(0)";
                title.style.transition = "all 0.9s ease-out";
            }, 200);

            setTimeout(() => {
                subtitle.style.opacity = "1";
                subtitle.style.transform = "translateY(0)";
                subtitle.style.transition = "all 0.9s ease-out";
            }, 400);

        } else {
            slide.style.opacity = "0";
            slide.style.transform = "scale(1.05)";

            if (accent) {
                accent.style.opacity = "0";
                accent.style.transform = "scale(0.8)";
            }

            title.style.opacity = "0";
            title.style.transform = "translateY(20px)";
            subtitle.style.opacity = "0";
            subtitle.style.transform = "translateY(20px)";
        }
    });
}

// Auto Slide
setInterval(() => {
    currentSlide = (currentSlide + 1) % totalSlides;
    updateSlide();
}, 5000);

// Manual Next/Prev
document.getElementById('next-slide').addEventListener('click', () => {
    currentSlide = (currentSlide + 1) % totalSlides;
    updateSlide();
});
document.getElementById('prev-slide').addEventListener('click', () => {
    currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
    updateSlide();
});

// Initial load
updateSlide();


            // Initial call
            updateSlide();

            // 5. Services Accordion
            const serviceHeaders = document.querySelectorAll('.service-header');
            serviceHeaders.forEach(header => {
                header.addEventListener('click', function() {
                    const content = this.nextElementSibling;
                    const icon = this.querySelector('.service-icon');
                    
                    // Close all others
                    document.querySelectorAll('.service-content').forEach(c => {
                        if (c !== content) {
                            c.style.maxHeight = null;
                            c.classList.remove('opacity-100');
                            c.classList.add('opacity-0');
                            // Reset icon rotation for others
                            const otherIcon = c.previousElementSibling.querySelector('.service-icon');
                            otherIcon.classList.remove('rotate-90', 'bg-red-600', 'border-red-600');
                        }
                    });

                    // Toggle current
                    if (content.style.maxHeight) {
                        content.style.maxHeight = null;
                        content.classList.remove('opacity-100');
                        content.classList.add('opacity-0');
                        icon.classList.remove('rotate-90', 'bg-red-600', 'border-red-600');
                    } else {
                        content.style.maxHeight = content.scrollHeight + "px";
                        content.classList.remove('opacity-0');
                        content.classList.add('opacity-100');
                        icon.classList.add('rotate-90', 'bg-red-600', 'border-red-600');
                    }
                });
            // ==== NAVBAR SCROLL BEHAVIOR ==== //
            const navbar = document.getElementById("navbar");
            const desktopMenu = document.getElementById("desktop-menu");
            const hamburger = document.getElementById("menu-toggle");

            window.addEventListener("scroll", () => {
                if (window.scrollY > 50) {
                    // Navbar jadi hitam
                    navbar.classList.add("navbar-scrolled");

                    // Desktop menu muncul
                    desktopMenu.classList.remove("hidden");
                    desktopMenu.classList.add("flex");

                    // Hamburger menghilang
                    hamburger.classList.add("hidden");

                    // Mix-blend supaya tampilan stabil saat hitam
                    navbar.classList.remove("mix-blend-difference");
                } else {
                    // Navbar kembali transparan
                    navbar.classList.remove("navbar-scrolled");

                    // Desktop menu hilang
                    desktopMenu.classList.add("hidden");
                    desktopMenu.classList.remove("flex");

                    // Hamburger muncul lagi
                    hamburger.classList.remove("hidden");

                    // Mix blend aktif lagi
                    navbar.classList.add("mix-blend-difference");
                }
            });
            });
        });
    </script>
    <script>
// === FIX WORK DESCRIPTION TOGGLE ===
document.addEventListener("DOMContentLoaded", () => {

    const toggles = document.querySelectorAll(".work-toggle");

    toggles.forEach((btn) => {
        btn.addEventListener("click", () => {

            // Cari container .group terdekat
            const workItem = btn.closest(".group");

            // Cari deskripsi DI DALAM .group
            const description = workItem.querySelector(".work-description");

            // Cari ikon
            const icon = btn.querySelector("i");

            // Toggle
            description.classList.toggle("hidden");

            // Ganti icon
            if (description.classList.contains("hidden")) {
                icon.setAttribute("data-lucide", "chevron-down");
            } else {
                icon.setAttribute("data-lucide", "chevron-up");
            }
            lucide.createIcons();
        });
    });
});
</script>
<!-- FAQ Script -->
<script>
document.querySelectorAll(".faq-item").forEach((item) => {
    const header = item.querySelector(".faq-header");
    const content = item.querySelector(".faq-content");
    const icon = item.querySelector(".faq-icon");

    header.addEventListener("click", () => {
        const isOpen = content.style.maxHeight;

        // Tutup semua FAQ lain
        document.querySelectorAll(".faq-content").forEach((el) => {
            el.style.maxHeight = null;
            el.style.opacity = 0;
        });
        document.querySelectorAll(".faq-icon").forEach((ic) => {
            ic.classList.remove("rotate-90");
        });

        // Buka FAQ yang diklik
        if (!isOpen) {
            content.style.maxHeight = content.scrollHeight + "px";
            content.style.opacity = 1;
            icon.classList.add("rotate-90");
        }
    });
});
</script>
<a href="https://api.whatsapp.com/send?phone=6281238904300&text=Halo%20Red%20Studio%20Photo,%20saya%20ingin%20bertanya%20mengenai%20layanan%20photoshoot." 
   class="whatsapp-float" target="_blank">
    <i class="fa fa-whatsapp"></i>
</a>

</body>
</html>