<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="AgriTrek — Precision Agriculture Management Platform. Farmer Registry, Land Records, Government Schemes, Drone Analysis.">
    <title>About AgriTrek | Precision Farming Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','sans-serif'],heading:['Outfit','sans-serif']},colors:{agri:{light:'#f9fcf8',primary:'#1a5c38',dark:'#0a2617',soft:'#eef6f0',accent:'#84cc16'}}}}}</script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-agri-light text-gray-800 font-sans antialiased">

    {{-- Navbar (same as welcome) --}}
    <nav x-data="{scrolled:false,menuOpen:false}" @scroll.window="scrolled=(window.pageYOffset>20)"
         :class="{'bg-white/95 backdrop-blur-md shadow-sm py-4':scrolled,'bg-transparent py-6':!scrolled}"
         class="fixed w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="text-2xl">🌱</span>
                <span class="font-heading font-bold text-2xl text-agri-dark">AgriTrek</span>
            </a>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-sm font-medium text-gray-700 hover:text-agri-primary transition">Home</a>
                <a href="{{ route('about') }}" class="text-sm font-bold text-agri-primary">About</a>
                <a href="{{ route('contact') }}" class="text-sm font-medium text-gray-700 hover:text-agri-primary transition">Contact</a>
            </div>
            <div class="hidden md:flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-agri-dark hover:bg-agri-primary rounded-full transition shadow-md">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-agri-dark hover:text-agri-primary">Sign in</a>
                    <a href="{{ route('register') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-agri-dark hover:bg-agri-primary rounded-full transition shadow-md">Get started</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <div class="relative pt-32 pb-20 bg-agri-dark text-white overflow-hidden">
        <div class="absolute inset-0 opacity-5" style="background-image:radial-gradient(circle at 2px 2px,white 1px,transparent 0);background-size:32px 32px;"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <span class="inline-block bg-agri-primary/30 border border-agri-primary/40 text-agri-accent text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full mb-6">Our Mission</span>
            <h1 class="text-5xl md:text-6xl font-heading font-bold leading-tight mb-6">
                Empowering India's<br><span class="text-agri-accent">Farming Community</span>
            </h1>
            <p class="text-gray-300 text-xl max-w-2xl mx-auto">
                AgriTrek bridges the gap between farmers, government schemes, and modern precision farming technology through a unified digital platform.
            </p>
        </div>
    </div>

    {{-- Mission & Vision --}}
    <div class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach([
                    ['icon'=>'🎯','title'=>'Our Mission','text'=>'Digitize farmer registries, land records, and government scheme access to make agriculture more transparent and efficient for every Indian farmer.'],
                    ['icon'=>'🔭','title'=>'Our Vision','text'=>'A future where every farmer has real-time access to AI-powered insights, government support, and precision drone analytics for their land.'],
                    ['icon'=>'💡','title'=>'Our Technology','text'=>'We combine Laravel-powered MVC architecture with Leaflet.js maps, Chart.js analytics, and AI-simulated object detection to deliver a world-class agri platform.'],
                ] as $item)
                <div class="bg-agri-soft rounded-3xl p-8 text-center hover:-translate-y-1 transition duration-300">
                    <div class="text-5xl mb-4">{{ $item['icon'] }}</div>
                    <h3 class="text-xl font-heading font-bold text-agri-dark mb-3">{{ $item['title'] }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $item['text'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Features --}}
    <div class="py-24 bg-agri-dark text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-heading font-bold mb-4">Platform Capabilities</h2>
                <p class="text-gray-400 max-w-xl mx-auto">Everything needed to manage precision agriculture at scale</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach([
                    ['icon'=>'👨‍🌾','title'=>'Farmer Registry','desc'=>'Digital identity cards, Aadhaar-linked profiles, sustainability scoring'],
                    ['icon'=>'🗺️','title'=>'Land Management','desc'=>'GPS-mapped parcels, soil types, irrigation tracking with Leaflet maps'],
                    ['icon'=>'📜','title'=>'Govt Schemes','desc'=>'Apply for PM-KISAN, PMFBY, KCC and more with status tracking'],
                    ['icon'=>'🚁','title'=>'Drone Analysis','desc'=>'Upload aerial imagery; AI detects pests, crops, and waterlogged zones'],
                    ['icon'=>'📊','title'=>'Analytics','desc'=>'Rich Chart.js dashboards with farmer trends, district maps, and reports'],
                    ['icon'=>'📧','title'=>'Email Alerts','desc'=>'Automated notifications for registrations and scheme approvals'],
                    ['icon'=>'🌐','title'=>'Bilingual','desc'=>'Full English and Hindi language support with cookie-based preferences'],
                    ['icon'=>'🔌','title'=>'REST API','desc'=>'Complete JSON API with Sanctum auth for mobile and third-party integration'],
                ] as $f)
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition">
                    <div class="text-3xl mb-3">{{ $f['icon'] }}</div>
                    <h4 class="font-bold text-white mb-2">{{ $f['title'] }}</h4>
                    <p class="text-gray-400 text-sm leading-relaxed">{{ $f['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Syllabus Coverage --}}
    <div class="py-24 bg-gray-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-heading font-bold text-agri-dark mb-4">Laravel Syllabus Coverage</h2>
                <p class="text-gray-500">Every topic from the course syllabus implemented in this project</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach([
                    'Request Lifecycle','Routing','Route Parameters','Views','Passing Data to Views',
                    'Shared View Data','Responses & Headers','Cookies','Redirections','Controllers',
                    'Controller Middleware','Resource Controllers','Blade Templates','Template Inheritance',
                    'Named Routes','Route Groups','Route Prefixing','URL Generation','Request Data',
                    'Old Input','Uploaded Files','Sending Emails','Localization','Sessions',
                    'CSRF Protection','Form Validation','Validation Rules','Custom Validation Rules',
                    'Repopulating Forms','Models','Migrations','Seeding','Query Builder CRUD',
                    'Eloquent ORM CRUD','REST APIs',
                ] as $topic)
                <div class="flex items-center gap-2 bg-white rounded-xl p-3 border border-gray-100 shadow-sm">
                    <span class="text-green-500 font-bold">✓</span>
                    <span class="text-sm text-gray-700 font-medium">{{ $topic }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <footer class="bg-agri-dark text-white py-10 text-center">
        <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} AgriTrek. Built with Laravel for academic excellence.</p>
    </footer>

</body>
</html>
