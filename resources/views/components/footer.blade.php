@props(['footer', 'settings'])

<footer class="bg-gray-900 text-gray-300 pt-16 pb-8 border-t border-gray-800">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
            
            <!-- Company Info -->
            <div>
                 @if(isset($settings['logo']))
                    <img src="{{ Storage::url($settings['logo']) }}" alt="Logo" class="h-10 mb-6 brightness-0 invert">
                @else
                    <h3 class="text-2xl font-bold text-white mb-6">{{ $settings['site_title'] ?? 'MORASHA' }}</h3>
                @endif
                <p class="text-gray-400 leading-relaxed mb-6">
                    {{ $settings['site_description'] ?? 'Mitra terpercaya dalam konstruksi dan telekomunikasi. Kami membangun masa depan dengan kualitas dan integritas.' }}
                </p>
                <div class="flex space-x-4">
                    @if($footer && $footer->facebook) <a href="{{ $footer->facebook }}" class="text-gray-400 hover:text-white transition-colors"><span class="sr-only">Facebook</span>FB</a> @endif
                    @if($footer && $footer->instagram) <a href="{{ $footer->instagram }}" class="text-gray-400 hover:text-white transition-colors"><span class="sr-only">Instagram</span>IG</a> @endif
                    @if($footer && $footer->linkedin) <a href="{{ $footer->linkedin }}" class="text-gray-400 hover:text-white transition-colors"><span class="sr-only">LinkedIn</span>LN</a> @endif
                </div>
            </div>

            <!-- Quick Links (Placeholder) -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-6">Navigasi</h4>
                <ul class="space-y-3">
                    <li><a href="#home" class="hover:text-orange-500 transition-colors">Home</a></li>
                    <li><a href="#about" class="hover:text-orange-500 transition-colors">Tentang Kami</a></li>
                    <li><a href="#services" class="hover:text-orange-500 transition-colors">Layanan</a></li>
                    <li><a href="#portfolio" class="hover:text-orange-500 transition-colors">Portofolio</a></li>
                    <li><a href="#contact" class="hover:text-orange-500 transition-colors">Hubungi Kami</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="text-lg font-semibold text-white mb-6">Hubungi Kami</h4>
                <ul class="space-y-4">
                    @if($footer && $footer->address)
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-orange-500 mt-1 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>{{ $footer->address }}</span>
                    </li>
                    @endif
                    @if($footer && $footer->email)
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-orange-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>{{ $footer->email }}</span>
                    </li>
                    @endif
                    @if($footer && $footer->phone)
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-orange-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span>{{ $footer->phone }}</span>
                    </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="border-t border-gray-800 pt-8 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} {{ $settings['site_title'] ?? ($footer->company_name ?? 'Company Name') }}. All rights reserved.
        </div>
    </div>
</footer>
