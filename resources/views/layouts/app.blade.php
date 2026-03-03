<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lumière — Modern Shop')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50:  '#fdf8f0',
                            100: '#faefd9',
                            200: '#f3d9a8',
                            300: '#e9bc6e',
                            400: '#de9c3e',
                            500: '#d4821f',
                            600: '#bc6716',
                            700: '#9c4f14',
                            800: '#7e4018',
                            900: '#683618',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        serif: ['Georgia', 'serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        .cart-bounce { animation: cartBounce 0.4s ease; }
        @keyframes cartBounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }
    </style>
    @stack('head')
</head>
<body class="bg-white font-sans text-gray-800 antialiased">

    {{-- Announcement Bar --}}
    <div class="bg-gray-900 text-white text-center text-xs py-2 px-4 tracking-widest uppercase">
        Free shipping on orders over $75 &nbsp;&bull;&nbsp; Use code <span class="font-bold text-brand-300">LUMIERE10</span> for 10% off
    </div>

    {{-- Sticky Header --}}
    <header id="main-header" class="sticky top-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-100 transition-shadow duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <div class="w-8 h-8 bg-gray-900 rounded-full flex items-center justify-center group-hover:bg-brand-600 transition-colors duration-300">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                    </div>
                    <span class="text-xl font-serif font-bold tracking-tight text-gray-900">Lumière</span>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex items-center gap-8">
                    @php $currentRoute = request()->route()->getName(); @endphp
                    @foreach([
                        ['home',    'Home'],
                        ['shop',    'Shop'],
                        ['about',   'About'],
                        ['contact', 'Contact'],
                    ] as [$route, $label])
                    <a href="{{ route($route) }}"
                       class="relative text-sm font-medium tracking-wide transition-colors duration-200
                              {{ $currentRoute === $route
                                 ? 'text-brand-600'
                                 : 'text-gray-600 hover:text-gray-900' }}
                              after:absolute after:bottom-[-4px] after:left-0 after:h-[2px] after:bg-brand-500
                              after:transition-all after:duration-300
                              {{ $currentRoute === $route ? 'after:w-full' : 'after:w-0 hover:after:w-full' }}">
                        {{ $label }}
                    </a>
                    @endforeach
                </nav>

                {{-- Right Icons --}}
                <div class="flex items-center gap-3">
                    {{-- Search --}}
                    <button class="hidden sm:flex items-center justify-center w-9 h-9 rounded-full text-gray-500 hover:text-gray-900 hover:bg-gray-100 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                    </button>

                    {{-- Cart --}}
                    <a href="{{ route('cart') }}" class="relative flex items-center justify-center w-9 h-9 rounded-full text-gray-500 hover:text-gray-900 hover:bg-gray-100 transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                        @php $cartCount = collect(session('cart', []))->sum('qty'); @endphp
                        @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-brand-500 text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>

                    {{-- Mobile Menu Button --}}
                    <button id="mobile-menu-btn" class="md:hidden flex items-center justify-center w-9 h-9 rounded-full text-gray-500 hover:text-gray-900 hover:bg-gray-100 transition-all duration-200">
                        <svg id="menu-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                        <svg id="menu-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-gray-100 bg-white">
            <nav class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-1">
                @foreach([
                    ['home',    'Home'],
                    ['shop',    'Shop'],
                    ['about',   'About'],
                    ['contact', 'Contact'],
                ] as [$route, $label])
                <a href="{{ route($route) }}"
                   class="px-4 py-3 rounded-lg text-sm font-medium
                          {{ request()->route()->getName() === $route
                             ? 'bg-brand-50 text-brand-700'
                             : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}
                          transition-colors duration-200">
                    {{ $label }}
                </a>
                @endforeach
            </nav>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div id="flash-msg" class="fixed top-24 right-4 z-50 bg-gray-900 text-white text-sm px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 animate-bounce">
        <svg class="w-4 h-4 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
        {{ session('success') }}
        <button onclick="document.getElementById('flash-msg').remove()" class="ml-2 text-gray-400 hover:text-white">&times;</button>
    </div>
    <script>setTimeout(()=>{const el=document.getElementById('flash-msg');if(el)el.remove();},4000);</script>
    @endif

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">

                {{-- Brand Column --}}
                <div class="lg:col-span-1">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                        <div class="w-7 h-7 bg-brand-500 rounded-full flex items-center justify-center">
                            <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                        </div>
                        <span class="text-white text-lg font-serif font-bold">Lumière</span>
                    </a>
                    <p class="text-sm leading-relaxed text-gray-400 mb-5">Curated lifestyle products for the modern home. Quality you can feel, style you can see.</p>
                    <div class="flex gap-3">
                        @foreach([
                            ['Instagram', 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z'],
                            ['Twitter',   'M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z'],
                            ['Facebook',  'M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z'],
                        ] as [$name, $iconPath])
                        <a href="#" aria-label="{{ $name }}" class="w-8 h-8 rounded-full bg-gray-800 hover:bg-brand-600 flex items-center justify-center transition-colors duration-200">
                            <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="{{ $iconPath }}"/></svg>
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- Shop Links --}}
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-widest mb-5">Shop</h4>
                    <ul class="space-y-3 text-sm">
                        @foreach(['New Arrivals', 'Best Sellers', 'Sale Items', 'Gift Cards', 'All Products'] as $link)
                        <li><a href="{{ route('shop') }}" class="text-gray-400 hover:text-white transition-colors duration-200">{{ $link }}</a></li>
                        @endforeach
                    </ul>
                </div>

                {{-- Help Links --}}
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-widest mb-5">Help</h4>
                    <ul class="space-y-3 text-sm">
                        @foreach(['FAQs', 'Shipping & Returns', 'Track Your Order', 'Size Guide', 'Contact Us'] as $link)
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition-colors duration-200">{{ $link }}</a></li>
                        @endforeach
                    </ul>
                </div>

                {{-- Newsletter --}}
                <div>
                    <h4 class="text-white font-semibold text-sm uppercase tracking-widest mb-5">Stay in the loop</h4>
                    <p class="text-sm text-gray-400 mb-4">Get early access to new arrivals, exclusive deals, and style inspiration.</p>
                    <form class="flex flex-col gap-2">
                        <input type="email" placeholder="your@email.com"
                               class="px-4 py-2.5 rounded-lg bg-gray-800 border border-gray-700 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-brand-400 transition-colors duration-200">
                        <button type="submit"
                                class="bg-brand-500 hover:bg-brand-600 text-white text-sm font-semibold py-2.5 px-4 rounded-lg transition-colors duration-200">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
                <p>&copy; {{ date('Y') }} Lumière. All rights reserved.</p>
                <div class="flex gap-5">
                    <a href="#" class="hover:text-gray-300 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-gray-300 transition-colors">Terms of Service</a>
                    <a href="#" class="hover:text-gray-300 transition-colors">Cookie Policy</a>
                </div>
                <p>Made with &#10084; by <a href="https://laracopilot.com/" target="_blank" class="hover:text-white transition-colors">LaraCopilot</a></p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const btn  = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const iconOpen  = document.getElementById('menu-icon-open');
        const iconClose = document.getElementById('menu-icon-close');
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
            iconOpen.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        });

        // Header shadow on scroll
        window.addEventListener('scroll', () => {
            const header = document.getElementById('main-header');
            header.classList.toggle('shadow-md', window.scrollY > 10);
        });
    </script>
    @stack('scripts')
</body>
</html>
