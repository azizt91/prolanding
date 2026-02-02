@props(['settings'])

<nav x-data="{ open: false, scrolled: false }" 
     @scroll.window="scrolled = (window.pageYOffset > 20)"
     :class="scrolled ? 'bg-white/90 backdrop-blur-md shadow-md py-2' : 'bg-transparent py-4'"
     class="fixed w-full z-50 transition-all duration-300 top-0 left-0">
    <div class="container mx-auto px-4 md:px-6">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="#" class="flex items-center gap-2">
                @if(isset($settings['logo']))
                    <img src="{{ Storage::url($settings['logo']) }}" alt="Logo" class="h-10 md:h-12">
                @endif
                <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r"
                      :class="scrolled ? 'from-blue-800 to-orange-500' : 'from-white to-orange-300'">
                    {{ $settings['site_title'] ?? 'MORASHA' }}
                </span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden lg:flex items-center space-x-8">
                @foreach(['home' => 'Home', 'about' => 'Tentang Kami', 'services' => 'Layanan', 'portfolio' => 'Portofolio', 'clients' => 'Klien'] as $id => $label)
                    <a href="#{{ $id }}" 
                       class="text-sm font-medium transition-colors"
                       :class="scrolled ? 'text-gray-700 hover:text-orange-500' : 'text-white/90 hover:text-white'">
                        {{ $label }}
                    </a>
                @endforeach
                <a href="#contact" 
                   class="px-5 py-2.5 rounded-full text-sm font-medium transition-all shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                   :class="scrolled ? 'bg-blue-800 text-white hover:bg-blue-900' : 'bg-white text-blue-900 hover:bg-gray-100'">
                    Hubungi Kami
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button @click="open = !open" 
                    class="lg:hidden focus:outline-none transition-colors"
                    :class="(scrolled || open) ? 'text-gray-800' : 'text-white'">
                <svg x-show="!open" class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                <svg x-show="open" x-cloak class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div x-show="open" x-cloak 
         class="fixed inset-0 z-40 bg-black/50 lg:hidden"
         x-transition.opacity
         @click="open = false"></div>

    <!-- Mobile Menu Drawer -->
    <div x-show="open" x-cloak 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full"
         class="lg:hidden fixed top-0 right-0 w-3/4 max-w-sm h-screen bg-white shadow-2xl z-50 flex flex-col p-6 overflow-y-auto">
        
        <div class="flex justify-between items-center mb-8">
            <span class="text-xl font-bold text-blue-900">Menu</span>
            <button @click="open = false" class="text-gray-500 hover:text-red-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <div class="flex flex-col space-y-4">
             @foreach(['home' => 'Home', 'about' => 'Tentang Kami', 'services' => 'Layanan', 'portfolio' => 'Portofolio', 'clients' => 'Klien'] as $id => $label)
                <a href="#{{ $id }}" @click="open = false" class="text-lg font-medium text-gray-700 hover:text-blue-600 border-b border-gray-100 pb-2">
                    {{ $label }}
                </a>
            @endforeach
            <a href="#contact" @click="open = false" class="mt-4 w-full block py-3 bg-blue-800 text-white rounded-xl text-center font-bold shadow-lg">
                Hubungi Kami
            </a>
        </div>
    </div>
</nav>
