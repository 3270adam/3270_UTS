<!DOCTYPE html>
<html>

<head>
    <title>User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<script>
    const navbar = document.getElementById('navbar');
    const mobileBtn = document.getElementById('mobileBtn');
    const mobileMenu = document.getElementById('mobileMenu');

    // Mobile menu toggle
    mobileBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });

    // Hover effect
    navbar.addEventListener('mouseenter', () => {
        navbar.classList.add('scale-[1.02]', 'shadow-2xl');
    });

    navbar.addEventListener('mouseleave', () => {
        navbar.classList.remove('scale-[1.02]', 'shadow-2xl');
    });

    // Hide on scroll down, show on scroll up
    let lastScroll = 0;

    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;

        if (currentScroll <= 0) {
            navbar.style.transform = 'translate(-50%, 0)';
            return;
        }

        if (currentScroll > lastScroll && currentScroll > 80) {
            // scroll down
            navbar.style.transform = 'translate(-50%, -140%)';
        } else {
            // scroll up
            navbar.style.transform = 'translate(-50%, 0)';
        }

        lastScroll = currentScroll;
    });
</script>

<body class="bg-slate-100">

    <!-- Floating Navbar -->
    <nav id="navbar"
        class="fixed top-4 left-1/2 -translate-x-1/2 w-[92%] max-w-7xl z-50
           bg-white/80 backdrop-blur-xl border border-white/40
           rounded-2xl shadow-lg transition-all duration-300 ease-out">

        <div class="px-6">
            <div class="flex justify-between items-center h-16">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold text-lg shadow-md">
                        AH
                    </div>

                    <div>
                        <h1 class="font-bold text-lg text-slate-800 leading-none">
                            AmikomEventHub
                        </h1>

                        <p class="text-xs text-slate-500">
                            Discover Amazing Events
                        </p>
                    </div>

                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">

                    <a href="{{ route('home') }}"
                        class="font-medium text-slate-600 hover:text-indigo-600 transition">
                        Home
                    </a>

                    <a href="{{ route('home') }}#events"
                        class="font-medium text-slate-600 hover:text-indigo-600 transition">
                        Event
                    </a>

                    <a href="{{ route('profil') }}"
                        class="font-medium text-slate-600 hover:text-indigo-600 transition">
                        Profil
                    </a>

                    <a href="{{ route('bantuan') }}"
                        class="font-medium text-slate-600 hover:text-indigo-600 transition">
                        Bantuan
                    </a>

                </div>

                <!-- Right Side -->
                <div class="flex items-center gap-3">

                    <a href="{{ route('admin.login') }}"
                        class="hidden md:inline-flex bg-indigo-600 hover:bg-indigo-700
                           text-white px-5 py-2 rounded-xl font-semibold transition">

                        Admin Login

                    </a>

                    <!-- Mobile Button -->
                    <button id="mobileBtn"
                        class="md:hidden p-2 rounded-lg hover:bg-slate-100 transition">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>

                    </button>

                </div>

            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4">

                <div class="flex flex-col gap-3 pt-2 border-t border-slate-200">

                    <a href="{{ route('home') }}" class="text-slate-700 hover:text-indigo-600">
                        Home
                    </a>

                    <a href="{{ route('home') }}#events" class="text-slate-700 hover:text-indigo-600">
                        Event
                    </a>

                    <a href="{{ route('profil') }}" class="text-slate-700 hover:text-indigo-600">
                        Profil
                    </a>

                    <a href="{{ route('bantuan') }}" class="text-slate-700 hover:text-indigo-600">
                        Bantuan
                    </a>

                    <a href="{{ route('admin.login') }}"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-xl text-center font-semibold">

                        Admin Login

                    </a>

                </div>

            </div>

        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 pt-28 pb-8">

        @yield('content')

    </main>

</body>

</html>