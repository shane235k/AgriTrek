<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>AgriTrek | Modern Precision Farming</title>
    
    <!-- Google Fonts for Modern Typography -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind via CDN for immediate styling application -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        agri: {
                            light: '#f9fcf8',
                            primary: '#1a5c38',
                            dark: '#0a2617',
                            soft: '#eef6f0',
                            accent: '#84cc16'
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        .clip-diagonal {
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        }
        .hero-pattern {
            background-color: #f9fcf8;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%231a5c38' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-agri-light text-gray-800 font-sans antialiased overflow-x-hidden selection:bg-agri-primary selection:text-white">

    <!-- Navigation -->
    <nav x-data="{ scrolled: false, mobileMenuOpen: false }" 
         @scroll.window="scrolled = (window.pageYOffset > 20)"
         :class="{ 'bg-white/95 backdrop-blur-md shadow-sm py-4': scrolled, 'bg-transparent py-6': !scrolled }"
         class="fixed w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <svg class="w-8 h-8 text-agri-primary" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    <span class="font-heading font-bold text-2xl tracking-tight text-agri-dark">AgriTrek</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-sm font-medium text-gray-700 hover:text-agri-primary transition-colors">Home</a>
                    <a href="#experiences" class="text-sm font-medium text-gray-700 hover:text-agri-primary transition-colors">Experiences</a>
                    <a href="#farms" class="text-sm font-medium text-gray-700 hover:text-agri-primary transition-colors">Our Farms</a>
                    <a href="#facilities" class="text-sm font-medium text-gray-700 hover:text-agri-primary transition-colors">Facilities</a>
                    <a href="#contact" class="text-sm font-medium text-gray-700 hover:text-agri-primary transition-colors">Contact</a>
                </div>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center gap-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-agri-dark hover:bg-agri-primary rounded-full transition-all shadow-md">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-agri-dark hover:text-agri-primary transition-colors">Sign in</a>
                        <a href="{{ route('register') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-agri-dark hover:bg-agri-primary rounded-full transition-all shadow-md">
                            Get started
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 hero-pattern">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Text Content -->
                <div class="lg:col-span-5 z-10">
                    <h1 class="text-5xl lg:text-7xl font-heading font-bold text-agri-dark leading-[1.1] tracking-tight mb-6">
                        Grow With Nature. <br>
                        <span class="text-agri-primary">Learn From the Land.</span>
                    </h1>
                    <p class="text-lg text-gray-600 mb-10 max-w-lg leading-relaxed">
                        Hands-on agricultural experiences that reconnect you with food, soil, and sustainable living — guided by expert farmers and real-world practices.
                    </p>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('register') }}" class="px-8 py-4 text-base font-bold text-white bg-agri-primary hover:bg-agri-dark rounded-full transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                            Start Your Journey
                        </a>
                        <a href="#explore" class="px-8 py-4 text-base font-bold text-agri-dark bg-white border border-gray-200 hover:border-agri-primary rounded-full transition-all">
                            Explore Farms
                        </a>
                    </div>
                </div>

                <!-- Image Composition -->
                <div class="lg:col-span-7 relative">
                    <!-- Main large image -->
                    <div class="w-full h-[500px] rounded-[2rem] overflow-hidden shadow-2xl relative">
                        <img src="{{ asset('images/hero_field.png') }}" alt="Tractors in field" class="w-full h-full object-cover">
                        <!-- Subtle overlay -->
                        <div class="absolute inset-0 bg-gradient-to-tr from-agri-primary/20 to-transparent"></div>
                    </div>
                    <!-- Floating smaller image -->
                    <div class="absolute -top-10 -right-8 w-64 h-64 rounded-2xl overflow-hidden shadow-2xl border-4 border-white hidden md:block">
                        <img src="https://images.unsplash.com/photo-1586771107445-d3ca888129ff?q=80&w=800&auto=format&fit=crop" alt="Close up tractor" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bento Box Section (Dark Green) -->
    <div class="bg-agri-dark py-24 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row justify-between items-end gap-8 mb-16">
                <h2 class="text-4xl lg:text-5xl font-heading font-bold max-w-md leading-tight">
                    Designed for Modern Agricultural Living
                </h2>
                <p class="text-gray-300 max-w-md text-lg leading-relaxed">
                    We blend traditional farming wisdom with modern comfort, creating spaces and experiences that feel natural, calm, and intentionally crafted.
                </p>
            </div>

            <!-- Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 h-auto md:h-[400px]">
                <!-- Card 1 -->
                <div class="md:col-span-1 rounded-3xl overflow-hidden relative group h-80 md:h-full">
                    <img src="https://images.unsplash.com/photo-1595841696677-6489ff3f8cd1?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Farmer">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <h3 class="font-heading font-bold text-xl">Innovation Agriculture</h3>
                    </div>
                </div>
                
                <!-- Card 2 -->
                <div class="md:col-span-1 flex flex-col gap-6">
                    <div class="flex-1 rounded-3xl overflow-hidden relative group">
                         <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Field">
                    </div>
                    <div class="flex-1 rounded-3xl overflow-hidden relative group">
                         <img src="https://images.unsplash.com/photo-1625246333195-78d9c38ad449?q=80&w=800&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Crops">
                    </div>
                </div>

                <!-- Card 3 (App interface mockup) -->
                <div class="md:col-span-1 rounded-3xl bg-agri-primary/40 p-6 relative overflow-hidden border border-white/10 flex flex-col justify-center gap-4">
                    <img src="https://images.unsplash.com/photo-1518531933037-91b2f5f229cc?q=80&w=800&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-30 mix-blend-overlay">
                    <div class="relative z-10 bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-300 mb-1">Sustainable Leaf</p>
                        <p class="text-sm font-medium">Farming that respects nature.</p>
                    </div>
                    <div class="relative z-10 bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
                        <p class="text-xs font-bold uppercase tracking-wider text-green-300 mb-1">Hands-on Experience</p>
                        <p class="text-sm font-medium">Learn by doing in real fields.</p>
                    </div>
                </div>

                <!-- Card 4 -->
                <div class="md:col-span-1 rounded-3xl overflow-hidden relative group h-80 md:h-full">
                    <img src="{{ asset('images/greenhouse.png') }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="Greenhouse">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        <h3 class="font-heading font-bold text-xl">Thoughtful Farm Design</h3>
                    </div>
                </div>
            </div>
            
            <div class="mt-16 text-center max-w-3xl mx-auto">
                <p class="text-xl text-gray-300 leading-relaxed font-light">
                    We curate agricultural experiences for individuals, families, and communities who seek meaningful connections with nature. From planting and harvesting to understanding food systems, every activity is designed to educate, inspire, and empower.
                </p>
            </div>
        </div>
    </div>

    <!-- Stats Section — Dynamic Data (Syllabus: Passing Data to Views) -->
    <div class="py-20 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <h3 class="text-5xl font-heading font-bold text-agri-dark mb-2">{{ number_format($stats['total_farmers'] ?? 0) }}+</h3>
                    <p class="text-gray-500 font-medium">Registered<br>Farmers</p>
                </div>
                <div>
                    <h3 class="text-5xl font-heading font-bold text-agri-dark mb-2">{{ number_format($stats['total_acres'] ?? 0) }}+</h3>
                    <p class="text-gray-500 font-medium">Acres Mapped<br>Digitally</p>
                </div>
                <div>
                    <h3 class="text-5xl font-heading font-bold text-agri-dark mb-2">{{ number_format($stats['total_schemes'] ?? 0) }}</h3>
                    <p class="text-gray-500 font-medium">Government<br>Schemes Active</p>
                </div>
                <div>
                    <h3 class="text-5xl font-heading font-bold text-agri-dark mb-2">{{ number_format($stats['total_lands'] ?? 0) }}+</h3>
                    <p class="text-gray-500 font-medium">Land Parcels<br>Registered</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Experiences Section -->
    <div id="experiences" class="py-24 bg-agri-soft/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-heading font-bold text-agri-dark mb-4">Immersive Agricultural Experiences</h2>
                <p class="text-gray-600">Explore, learn, and grow through carefully designed farm-based activities.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <!-- Exp 1 -->
                <div class="group cursor-pointer">
                    <div class="w-full h-80 rounded-3xl overflow-hidden mb-6 shadow-md">
                        <img src="{{ asset('images/harvest.png') }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="Harvest">
                    </div>
                    <h3 class="text-2xl font-bold text-agri-dark mb-3">Nature & Harvest Experience</h3>
                    <p class="text-gray-600 leading-relaxed">Participate in real harvesting activities while learning about crop cycles and sustainable methods from expert agronomists.</p>
                </div>

                <!-- Exp 2 -->
                <div class="group cursor-pointer">
                    <div class="w-full h-80 rounded-3xl overflow-hidden mb-6 shadow-md">
                        <img src="https://images.unsplash.com/photo-1464226184884-fa280b87c399?q=80&w=1000&auto=format&fit=crop" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" alt="Farm to table">
                    </div>
                    <h3 class="text-2xl font-bold text-agri-dark mb-3">Farm-to-Table Discovery</h3>
                    <p class="text-gray-600 leading-relaxed">Understand where your food comes from through guided tours, fresh produce tasting, and culinary workshops directly on the farm.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Discover Section -->
    <div class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                <div class="rounded-3xl overflow-hidden shadow-2xl h-[600px]">
                    <img src="{{ asset('images/discover.png') }}" class="w-full h-full object-cover" alt="Growth Seedling">
                </div>
                <div>
                    <h2 class="text-4xl font-heading font-bold text-agri-dark mb-8 leading-tight">
                        Discover Growth With Confidence
                    </h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-10">
                        Our programs are designed for beginners and enthusiasts alike. With clear guidance, safe environments, and supportive mentors, you'll gain practical skills and a deeper appreciation for modern agriculture.
                    </p>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-3.5 border-2 border-agri-primary text-agri-primary font-bold rounded-full hover:bg-agri-primary hover:text-white transition-colors">
                        Start Your Journey
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Our Farms Section -->
    <div id="farms" class="relative py-32 bg-agri-dark text-white overflow-hidden">
        <!-- Background pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row gap-16 items-center">
                <div class="lg:w-5/12">
                    <span class="text-agri-accent font-bold tracking-widest uppercase text-sm mb-2 block">Our Locations</span>
                    <h2 class="text-5xl font-heading font-bold mb-8 leading-tight">Where Growth Happens</h2>
                    <p class="text-gray-400 text-lg mb-10 leading-relaxed">
                        We operate across multiple regions, ensuring diverse crop cultivation and year-round educational opportunities. Each farm is a testament to sustainable, high-yield agriculture.
                    </p>
                    <div class="space-y-8">
                        <!-- Farm 1 -->
                        <div class="group border-l-4 border-agri-primary/30 hover:border-agri-accent pl-6 transition-all duration-300">
                            <h4 class="text-2xl font-bold text-white mb-2 group-hover:text-agri-accent transition-colors">Green Valley Estate</h4>
                            <p class="text-gray-400">120 Acres • Organic Vegetables & Herbs • Soil Research</p>
                        </div>
                        <!-- Farm 2 -->
                        <div class="group border-l-4 border-agri-primary/30 hover:border-agri-accent pl-6 transition-all duration-300">
                            <h4 class="text-2xl font-bold text-white mb-2 group-hover:text-agri-accent transition-colors">Sunrise Wheat Fields</h4>
                            <p class="text-gray-400">300 Acres • Grain Production • Automated Irrigation</p>
                        </div>
                    </div>
                </div>
                <div class="lg:w-7/12 relative">
                    <!-- Glassmorphism decorative elements -->
                    <div class="absolute -top-10 -left-10 w-40 h-40 bg-agri-accent/20 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-agri-primary/40 rounded-full blur-3xl"></div>
                    
                    <img src="{{ asset('images/farm_landscape.png') }}" class="w-full rounded-[2.5rem] shadow-2xl relative z-10 border border-white/10" alt="Aerial Farm View">
                    
                    <!-- Floating stats card -->
                    <div class="absolute -bottom-8 -left-8 bg-white/10 backdrop-blur-xl border border-white/20 p-6 rounded-3xl z-20 shadow-xl hidden md:block">
                        <p class="text-agri-accent text-3xl font-bold font-heading mb-1">420+</p>
                        <p class="text-sm font-medium text-gray-300">Total Acres Managed</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Facilities Section -->
    <div id="facilities" class="py-32 bg-gray-50 border-t border-gray-100 relative overflow-hidden">
        <!-- Abstract gradient background -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-gradient-to-br from-agri-primary/5 to-transparent blur-3xl"></div>
            <div class="absolute bottom-[10%] -right-[10%] w-[40%] h-[40%] rounded-full bg-gradient-to-tl from-agri-accent/10 to-transparent blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row gap-16 justify-between items-end mb-24">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-3 px-4 py-2 rounded-full bg-agri-primary/10 text-agri-primary font-bold text-sm uppercase tracking-widest mb-6">
                        <span class="w-2 h-2 rounded-full bg-agri-primary animate-pulse"></span>
                        Infrastructure
                    </div>
                    <h2 class="text-5xl lg:text-6xl font-heading font-bold text-agri-dark leading-tight">
                        Next-Generation <br> Farming Facilities
                    </h2>
                </div>
                <div class="max-w-md">
                    <p class="text-gray-600 text-lg leading-relaxed">
                        We integrate cutting-edge technology with traditional agriculture, providing unparalleled environments for research, storage, and visitor immersion.
                    </p>
                </div>
            </div>
            
            <!-- Bento Box Grid -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
                
                <!-- Facility 1 (Large Card) -->
                <div class="md:col-span-8 group relative bg-agri-dark rounded-[2.5rem] overflow-hidden p-12 lg:p-16 text-white shadow-2xl transition-transform hover:-translate-y-2 duration-500 flex flex-col justify-between min-h-[450px]">
                    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-agri-accent via-agri-dark to-agri-dark transition-opacity group-hover:opacity-40 duration-700 pointer-events-none"></div>
                    <div class="relative z-10 flex flex-col h-full justify-between">
                        <div class="flex justify-between items-start mb-16">
                            <div class="w-20 h-20 rounded-full bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center">
                                <svg class="w-10 h-10 text-agri-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            </div>
                            <span class="text-7xl font-heading font-black text-white/5 select-none">01</span>
                        </div>
                        <div>
                            <h3 class="text-4xl font-heading font-bold mb-4">Research & Soil Lab</h3>
                            <p class="text-gray-300 text-lg max-w-lg leading-relaxed">Equipped with advanced mass spectrometers and microbiome sequencers to ensure optimal soil health, precise pH balancing, and maximum crop yield.</p>
                        </div>
                    </div>
                </div>

                <!-- Facility 2 (Tall Card) -->
                <div class="md:col-span-4 group bg-white border border-gray-200 rounded-[2.5rem] p-10 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 relative overflow-hidden flex flex-col justify-between min-h-[450px]">
                    <div class="absolute -right-8 -top-8 w-40 h-40 bg-gray-50 rounded-full transition-transform group-hover:scale-150 duration-700 z-0 pointer-events-none"></div>
                    <div class="relative z-10 flex flex-col h-full justify-between">
                        <div class="flex justify-between items-center mb-10">
                            <div class="w-16 h-16 rounded-2xl bg-agri-soft flex items-center justify-center text-agri-primary">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                            </div>
                            <span class="text-6xl font-heading font-black text-gray-100 select-none">02</span>
                        </div>
                        <div>
                            <h3 class="text-3xl font-heading font-bold text-agri-dark mb-4">Smart Storage Silos</h3>
                            <p class="text-gray-500 text-lg leading-relaxed">Climate-controlled, fully automated silos guaranteeing absolute zero post-harvest loss.</p>
                        </div>
                    </div>
                </div>

                <!-- Facility 3 (Wide Card) -->
                <div class="md:col-span-12 group bg-white border border-gray-200 rounded-[2.5rem] p-10 md:p-12 shadow-xl hover:shadow-2xl hover:-translate-y-2 transition-all duration-500 flex flex-col md:flex-row items-center justify-between relative overflow-hidden min-h-[200px]">
                    <div class="absolute inset-0 bg-agri-primary/5 translate-x-full group-hover:translate-x-0 transition-transform duration-700 ease-out pointer-events-none"></div>
                    
                    <div class="relative z-10 flex flex-col md:flex-row items-center gap-8 md:w-2/3 text-center md:text-left">
                        <div class="w-24 h-24 shrink-0 rounded-[2rem] bg-agri-primary text-white flex items-center justify-center shadow-lg">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <span class="text-sm font-bold text-agri-primary uppercase tracking-widest mb-1 block">Facility 03</span>
                            <h3 class="text-3xl font-heading font-bold text-agri-dark mb-3">IoT Sensor Network</h3>
                            <p class="text-gray-500 text-lg leading-relaxed">Uninterrupted real-time monitoring of soil moisture, aerial NDVI indexing, and localized micro-weather patterns.</p>
                        </div>
                    </div>
                    
                    <div class="relative z-10 mt-8 md:mt-0 md:w-1/3 flex justify-center md:justify-end">
                        <button class="w-16 h-16 rounded-full border-2 border-agri-primary text-agri-primary flex items-center justify-center group-hover:bg-agri-primary group-hover:text-white transition-all duration-300">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </div>
                
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div id="contact" class="relative py-32 bg-white overflow-hidden">
        <!-- Abstract shape -->
        <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-agri-soft/50 rounded-full translate-x-1/3 -translate-y-1/3 blur-3xl z-0"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-white rounded-[3rem] shadow-[0_20px_60px_rgb(0,0,0,0.08)] border border-gray-100 overflow-hidden flex flex-col lg:flex-row">
                
                <!-- Contact Info Side -->
                <div class="lg:w-5/12 bg-agri-dark text-white p-12 lg:p-16 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-agri-primary rounded-full translate-x-1/3 -translate-y-1/3 blur-3xl opacity-50"></div>
                    <div class="absolute bottom-0 left-0 w-64 h-64 bg-agri-accent rounded-full -translate-x-1/3 translate-y-1/3 blur-3xl opacity-20"></div>
                    
                    <div class="relative z-10">
                        <h2 class="text-4xl font-heading font-bold mb-4">Let's Connect</h2>
                        <p class="text-gray-300 mb-12 text-lg">
                            Whether you're looking to partner, schedule a visit, or learn more about precision farming—we're here to help.
                        </p>
                        
                        <div class="space-y-8">
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center shrink-0 border border-white/10 text-agri-accent">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Phone</h4>
                                    <p class="text-gray-300 font-medium">+91 7068518219</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center shrink-0 border border-white/10 text-agri-accent">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Email</h4>
                                    <p class="text-gray-300 font-medium">vaibhavsingh200564@gmail.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start gap-5">
                                <div class="w-12 h-12 bg-white/10 backdrop-blur-md rounded-2xl flex items-center justify-center shrink-0 border border-white/10 text-agri-accent">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-white mb-1">Location</h4>
                                    <p class="text-gray-300 font-medium">AgriTrek HQ, Agriculture Valley</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Form Side -->
                <div class="lg:w-7/12 p-12 lg:p-16">
                    <h3 class="text-3xl font-heading font-bold text-agri-dark mb-8">Send a Message</h3>
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">First Name</label>
                                <input type="text" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:border-agri-primary focus:ring-2 focus:ring-agri-primary/20 transition-all outline-none" placeholder="Vaibhav">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Last Name</label>
                                <input type="text" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:border-agri-primary focus:ring-2 focus:ring-agri-primary/20 transition-all outline-none" placeholder="Singh">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                            <input type="email" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:border-agri-primary focus:ring-2 focus:ring-agri-primary/20 transition-all outline-none" placeholder="vaibhavsingh200564@gmail.com">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">How can we help?</label>
                            <textarea rows="4" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:border-agri-primary focus:ring-2 focus:ring-agri-primary/20 transition-all outline-none" placeholder="Tell us about your project or inquiry..."></textarea>
                        </div>
                        <button type="button" class="w-full bg-agri-primary hover:bg-agri-dark text-white font-bold py-4 px-8 rounded-2xl transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 text-lg">
                            Submit Message
                        </button>
                    </form>
                </div>
                
            </div>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="py-32 bg-gray-50 border-t border-gray-100 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span class="text-agri-primary font-bold tracking-widest uppercase text-sm mb-2 block">Community Voices</span>
                <h2 class="text-5xl font-heading font-bold text-agri-dark mb-6">What Our Visitors Say</h2>
                <p class="text-gray-600 text-lg">
                    Discover how AgriTrek is transforming the way people experience and understand modern agriculture.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-white p-10 rounded-[2rem] shadow-lg border border-gray-100 relative">
                    <div class="text-agri-primary mb-6">
                        <svg class="w-10 h-10 opacity-50" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" /></svg>
                    </div>
                    <p class="text-gray-700 text-lg leading-relaxed mb-8">"The smart silo infrastructure was mind-blowing. I've never seen such a perfect blend of high-tech IoT and traditional farming. An absolute must-visit!"</p>
                    <div class="flex items-center gap-4">
                        <img src="https://ui-avatars.com/api/?name=Sarah+Jenkins&background=1a5c38&color=fff" class="w-12 h-12 rounded-full" alt="Sarah">
                        <div>
                            <h4 class="font-bold text-agri-dark">Sarah Jenkins</h4>
                            <p class="text-sm text-gray-500">AgriTech Researcher</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-white p-10 rounded-[2rem] shadow-lg border border-gray-100 relative">
                    <div class="text-agri-primary mb-6">
                        <svg class="w-10 h-10 opacity-50" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" /></svg>
                    </div>
                    <p class="text-gray-700 text-lg leading-relaxed mb-8">"We took our university students here for a field trip. The soil lab facilities gave them hands-on experience they simply couldn't get in a classroom."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://ui-avatars.com/api/?name=David+Chen&background=f5a623&color=fff" class="w-12 h-12 rounded-full" alt="David">
                        <div>
                            <h4 class="font-bold text-agri-dark">Dr. David Chen</h4>
                            <p class="text-sm text-gray-500">University Professor</p>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-white p-10 rounded-[2rem] shadow-lg border border-gray-100 relative">
                    <div class="text-agri-primary mb-6">
                        <svg class="w-10 h-10 opacity-50" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" /></svg>
                    </div>
                    <p class="text-gray-700 text-lg leading-relaxed mb-8">"I was amazed by the Sunrise Wheat Fields. The sheer scale and the precision of the automated irrigation systems completely changed my perspective on farming."</p>
                    <div class="flex items-center gap-4">
                        <img src="https://ui-avatars.com/api/?name=Elena+Rodriguez&background=0a2617&color=fff" class="w-12 h-12 rounded-full" alt="Elena">
                        <div>
                            <h4 class="font-bold text-agri-dark">Elena Rodriguez</h4>
                            <p class="text-sm text-gray-500">Environmental Enthusiast</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="py-24 bg-agri-light">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-heading font-bold text-agri-dark mb-4">Frequently Asked Questions</h2>
            </div>

            <div class="space-y-4" x-data="{ active: 1 }">
                <!-- FAQ 1 -->
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300" :class="{ 'ring-2 ring-agri-primary/20': active === 1 }">
                    <button @click="active = active === 1 ? null : 1" class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-bold text-agri-dark text-lg">What should I prepare before visiting?</span>
                        <span class="text-agri-primary text-2xl" x-text="active === 1 ? '−' : '+'"></span>
                    </button>
                    <div x-show="active === 1" x-collapse>
                        <div class="px-6 pb-5 text-gray-600 leading-relaxed">
                            Comfortable clothing, closed shoes, and a willingness to learn. We provide all necessary farming equipment and safety gear.
                        </div>
                    </div>
                </div>

                <!-- FAQ 2 -->
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300" :class="{ 'ring-2 ring-agri-primary/20': active === 2 }">
                    <button @click="active = active === 2 ? null : 2" class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-bold text-agri-dark text-lg">Do you support group or school visits?</span>
                        <span class="text-agri-primary text-2xl" x-text="active === 2 ? '−' : '+'"></span>
                    </button>
                    <div x-show="active === 2" x-collapse>
                        <div class="px-6 pb-5 text-gray-600 leading-relaxed">
                            Yes! We offer specialized educational packages for schools, corporate retreats, and large families. Contact our team to organize a tailored itinerary.
                        </div>
                    </div>
                </div>

                <!-- FAQ 3 -->
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300" :class="{ 'ring-2 ring-agri-primary/20': active === 3 }">
                    <button @click="active = active === 3 ? null : 3" class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-bold text-agri-dark text-lg">Are your farming methods environmentally friendly?</span>
                        <span class="text-agri-primary text-2xl" x-text="active === 3 ? '−' : '+'"></span>
                    </button>
                    <div x-show="active === 3" x-collapse>
                        <div class="px-6 pb-5 text-gray-600 leading-relaxed">
                            Absolutely. We utilize precision farming techniques, organic fertilizers, and smart water management to ensure our footprint is minimal and restorative.
                        </div>
                    </div>
                </div>

                <!-- FAQ 4 -->
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden transition-all duration-300" :class="{ 'ring-2 ring-agri-primary/20': active === 4 }">
                    <button @click="active = active === 4 ? null : 4" class="w-full px-6 py-5 text-left flex justify-between items-center focus:outline-none">
                        <span class="font-bold text-agri-dark text-lg">Is this experience suitable for beginners?</span>
                        <span class="text-agri-primary text-2xl" x-text="active === 4 ? '−' : '+'"></span>
                    </button>
                    <div x-show="active === 4" x-collapse>
                        <div class="px-6 pb-5 text-gray-600 leading-relaxed">
                            100%. Our expert guides walk you through every step, ensuring you learn in a safe and supportive environment regardless of your prior experience.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Huge CTA Footer Image -->
    <div class="relative h-[600px] w-full flex items-center justify-center">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1560493676-04071c5f467b?q=80&w=2000&auto=format&fit=crop" class="w-full h-full object-cover" alt="Vineyard landscape">
            <div class="absolute inset-0 bg-black/40"></div>
        </div>
        <div class="relative z-10 text-center px-4">
            <h2 class="text-5xl md:text-7xl font-heading font-bold text-white mb-6 drop-shadow-lg">Ready to Step Into the Field?</h2>
            <p class="text-xl text-gray-200 mb-10 max-w-2xl mx-auto drop-shadow-md">Join an agricultural experience that brings you closer to nature and the food you consume.</p>
            <a href="{{ route('register') }}" class="px-10 py-4 bg-white text-agri-dark font-bold rounded-full hover:bg-agri-primary hover:text-white transition-all shadow-xl text-lg">
                Book Now
            </a>
        </div>
    </div>

    <!-- Final Dark Footer -->
    <footer class="bg-agri-dark pt-20 pb-10 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center text-center mb-16 border-b border-white/10 pb-16">
                <div class="flex items-center gap-2 mb-6">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    <span class="font-heading font-bold text-2xl tracking-tight">AgriTrek</span>
                </div>
                <p class="text-gray-400 max-w-lg">
                    AgriTrek is an agricultural experience platform dedicated to sustainable farming, education, and meaningful connections with nature.
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-16">
                <div>
                    <h4 class="font-bold mb-6 text-sm tracking-wider uppercase">Explore</h4>
                    <ul class="space-y-4 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Home</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Experiences</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Our Harvest</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Why Choose Us</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">FAQs</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-6 text-sm tracking-wider uppercase">Experience</h4>
                    <ul class="space-y-4 text-gray-400 text-sm">
                        <li><a href="#" class="hover:text-white transition-colors">Farm Immersion Program</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Harvest & Planting Session</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Farm-to-Table Journey</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Educational Group Visits</a></li>
                    </ul>
                </div>
                <div class="col-span-2">
                    <h4 class="font-bold mb-6 text-sm tracking-wider uppercase">Visit Us</h4>
                    <ul class="space-y-4 text-gray-400 text-sm">
                        <li><a href="mailto:hello@agritrek.com" class="hover:text-white transition-colors">hello@agritrek.com</a></li>
                        <li><span class="text-gray-400">Rural Sustainable Farmland</span></li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center pt-8 border-t border-white/10 text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} AgriTrek. All rights reserved.</p>
                <div class="flex gap-4 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white transition-colors">Terms & Conditions</a>
                    <span>|</span>
                    <a href="#" class="hover:text-white transition-colors">Privacy Statement</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
