<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Contact AgriTrek — Get in touch with our precision farming team.">
    <title>Contact Us | AgriTrek</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','sans-serif'],heading:['Outfit','sans-serif']},colors:{agri:{light:'#f9fcf8',primary:'#1a5c38',dark:'#0a2617',soft:'#eef6f0',accent:'#84cc16'}}}}}</script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-agri-light text-gray-800 font-sans antialiased">

    {{-- Navbar --}}
    <nav x-data="{scrolled:false}" @scroll.window="scrolled=(window.pageYOffset>20)"
         :class="{'bg-white/95 backdrop-blur-md shadow-sm py-4':scrolled,'bg-transparent py-6':!scrolled}"
         class="fixed w-full z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="text-2xl">🌱</span>
                <span class="font-heading font-bold text-2xl text-agri-dark">AgriTrek</span>
            </a>
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-sm font-medium text-gray-700 hover:text-agri-primary">Home</a>
                <a href="{{ route('about') }}" class="text-sm font-medium text-gray-700 hover:text-agri-primary">About</a>
                <a href="{{ route('contact') }}" class="text-sm font-bold text-agri-primary">Contact</a>
            </div>
            <div class="hidden md:flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-agri-dark rounded-full transition shadow-md">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-agri-dark hover:text-agri-primary">Sign in</a>
                    <a href="{{ route('register') }}" class="px-6 py-2.5 text-sm font-bold text-white bg-agri-dark rounded-full transition shadow-md">Get started</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Page Header --}}
    <div class="pt-32 pb-16 bg-agri-dark text-white text-center relative overflow-hidden">
        <div class="absolute inset-0 opacity-5" style="background-image:radial-gradient(circle at 2px 2px,white 1px,transparent 0);background-size:32px 32px;"></div>
        <div class="relative z-10">
            <h1 class="text-5xl font-heading font-bold mb-4">{{ __('app.contact_us') }}</h1>
            <p class="text-gray-400 text-lg">Get in touch with our precision farming team</p>
        </div>
    </div>

    {{-- Flash Messages --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        @if(session('success'))
        <div class="bg-green-50 border border-green-200 rounded-2xl p-4 mb-6 flex items-center gap-3">
            <span class="text-green-500 text-xl">✅</span>
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
        @endif
    </div>

    {{-- Contact Section --}}
    <div class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-[3rem] shadow-xl border border-gray-100 overflow-hidden flex flex-col lg:flex-row">

                {{-- Info Side --}}
                <div class="lg:w-5/12 bg-agri-dark text-white p-12 lg:p-16 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-agri-primary rounded-full translate-x-1/3 -translate-y-1/3 blur-3xl opacity-40"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-agri-accent rounded-full -translate-x-1/3 translate-y-1/3 blur-3xl opacity-20"></div>
                    <div class="relative z-10">
                        <h2 class="text-3xl font-heading font-bold mb-4">Let's Connect</h2>
                        <p class="text-gray-300 mb-10 leading-relaxed">
                            Whether you're a farmer, government officer, or researcher — we're ready to help.
                        </p>
                        <div class="space-y-6">
                            @foreach([
                                ['icon'=>'📞','label'=>'Phone','value'=>'+91 7068518219'],
                                ['icon'=>'📧','label'=>'Email','value'=>'vaibhavsingh200564@gmail.com'],
                                ['icon'=>'📍','label'=>'Location','value'=>'AgriTrek HQ, Agriculture Valley'],
                            ] as $info)
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center text-xl border border-white/10 flex-shrink-0">{{ $info['icon'] }}</div>
                                <div>
                                    <p class="font-bold text-white">{{ $info['label'] }}</p>
                                    <p class="text-gray-300 text-sm mt-0.5">{{ $info['value'] }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        {{-- Language Switcher (Syllabus: Localization) --}}
                        <div class="mt-10 pt-8 border-t border-white/10">
                            <p class="text-sm font-bold text-gray-400 uppercase tracking-wider mb-3">Language / भाषा</p>
                            <div class="flex gap-2">
                                <a href="{{ route('lang.switch', 'en') }}"
                                   class="px-4 py-2 rounded-lg text-sm font-semibold transition {{ app()->getLocale() === 'en' ? 'bg-agri-accent text-agri-dark' : 'bg-white/10 text-white hover:bg-white/20' }}">
                                    🇬🇧 English
                                </a>
                                <a href="{{ route('lang.switch', 'hi') }}"
                                   class="px-4 py-2 rounded-lg text-sm font-semibold transition {{ app()->getLocale() === 'hi' ? 'bg-agri-accent text-agri-dark' : 'bg-white/10 text-white hover:bg-white/20' }}">
                                    🇮🇳 हिंदी
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form Side (Syllabus: CSRF, Form Validation, Old Input, Request Data Retrieval) --}}
                <div class="lg:w-7/12 p-12 lg:p-16">
                    <h3 class="text-3xl font-heading font-bold text-agri-dark mb-8">{{ __('app.send_message') }}</h3>

                    @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6">
                        <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('app.first_name') }}</label>
                                <input type="text" name="first_name" value="{{ old('first_name') }}"
                                       class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-agri-primary focus:ring-2 focus:ring-agri-primary/20 transition outline-none @error('first_name') border-red-400 @enderror"
                                       placeholder="Vaibhav">
                                @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('app.last_name') }}</label>
                                <input type="text" name="last_name" value="{{ old('last_name') }}"
                                       class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-agri-primary focus:ring-2 focus:ring-agri-primary/20 transition outline-none @error('last_name') border-red-400 @enderror"
                                       placeholder="Singh">
                                @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('app.email') }}</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-agri-primary focus:ring-2 focus:ring-agri-primary/20 transition outline-none @error('email') border-red-400 @enderror"
                                   placeholder="you@example.com">
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">{{ __('app.your_message') }}</label>
                            <textarea name="message" rows="4"
                                      class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-agri-primary focus:ring-2 focus:ring-agri-primary/20 transition outline-none resize-none @error('message') border-red-400 @enderror"
                                      placeholder="Tell us about your query...">{{ old('message') }}</textarea>
                            @error('message')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit"
                                class="w-full bg-agri-primary hover:bg-agri-dark text-white font-bold py-4 px-8 rounded-2xl transition shadow-lg hover:shadow-xl hover:-translate-y-0.5 text-lg">
                            {{ __('app.send_message') }} →
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-agri-dark text-white py-10 text-center">
        <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} AgriTrek. All rights reserved.</p>
    </footer>
</body>
</html>
