<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sor Yim & Harmony Logistics Ecosystem</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">

    <!-- Global Dual-Brand Header -->
    <header class="sticky top-0 z-50 bg-brandBlue text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-20">
            <!-- Brand Logos -->
            <div class="flex items-center space-x-6">
                <!-- Sor Yim Logo Graphic Vector -->
                <div class="flex items-center space-x-2">
                    <span class="text-sm font-bold tracking-tight text-white leading-tight">ស ឃឹម គ្រឹះស្ថានដឹកជញ្ជូន</span>
                </div>
                <div class="h-8 w-px bg-blue-400 hidden sm:block"></div>
                <!-- Harmony Logistics Vector -->
                <div class="text-xs tracking-widest text-blue-100 uppercase font-semibold hidden sm:block">Harmony Logistics</div>
            </div>

            <!-- Global Navigation Menu -->
            <nav class="hidden md:flex space-x-8 text-sm font-medium">
                <a href="{{ route('home') }}" class="hover:text-safetyYellow transition">Home</a>
                <a href="{{ route('about') }}" class="hover:text-safetyYellow transition">About Us</a>
                <a href="{{ route('services') }}" class="hover:text-safetyYellow transition">Services Portfolio</a>
                <a href="{{ route('safety') }}" class="hover:text-safetyYellow transition">Safety & Tech</a>
                <a href="{{ route('contact') }}" class="hover:text-safetyYellow transition">Contact Us</a>
            </nav>
        </div>
    </header>

    <!-- Page Content Container -->
    <main>
        @yield('content')
    </main>
    <div class="flex items-center space-x-4">
    <!-- Language Selection Actions -->
    <a href="{{ route('lang.switch', 'en') }}" class="text-xs font-bold @if(app()->getLocale() == 'en') text-safetyYellow @else text-white @endif hover:underline">
        EN
    </a>
    <span class="text-blue-400">|</span>
    <a href="{{ route('lang.switch', 'kh') }}" class="text-xs font-bold @if(app()->getLocale() == 'kh') text-safetyYellow @else text-white @endif hover:underline">
        KH
    </a>
</div>

    <!-- Footer System -->
    <footer class="bg-slate-900 text-slate-400 py-12 mt-20 border-t-4 border-brandCrimson">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h4 class="text-white font-bold mb-3">Ecosystem Infrastructure Hub</h4>
                <p class="text-xs leading-relaxed">Integrated freight networks, custom compliance, and heavy haulage operations across all 25 Cambodian provinces.</p>
            </div>
            <div>
                <h4 class="text-white font-bold mb-3">Quick Navigation</h4>
                <ul class="text-xs space-y-2">
                    <li><a href="{{ route('services') }}" class="hover:underline">Fleet Operations & Domestic Transport</a></li>
                    <li><a href="{{ route('services') }}" class="hover:underline">Customs Clearance & Brokerage</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-3">Security & Legality</h4>
                <p class="text-xs text-slate-500">MOC Lic: MOC-00027123 | GDT ID: K010-902302667. Verified Logistics Compliance Matrix.</p>
            </div>
        </div>
    </footer>

</body>
</html>
