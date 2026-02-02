@props(['services'])

<section id="services" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-16 max-w-2xl mx-auto">
            <span class="text-orange-500 font-semibold uppercase tracking-wider text-sm">Layanan Kami</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2 mb-4">Solusi Terintegrasi</h2>
            <div class="w-20 h-1 bg-blue-600 mx-auto rounded-full"></div>
        </div>

        @if($services->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($services as $service)
                    <div class="bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl transition-all duration-300 group hover:-translate-y-2 border border-gray-100 flex flex-col h-full">
                        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 transition-colors duration-300">
                             @if($service->icon)
                                <img src="{{ Storage::url($service->icon) }}" class="w-10 h-10 group-hover:brightness-0 group-hover:invert transition-all">
                            @else
                                <svg class="w-8 h-8 text-blue-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            @endif
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $service->name }}</h3>
                        <div class="prose prose-sm text-gray-600 mb-4 flex-grow">
                            {!! $service->description !!}
                        </div>
                        <a href="#contact" class="inline-flex items-center text-blue-600 font-semibold hover:text-orange-500 transition-colors mt-auto">
                            Diskusikan Layanan Ini
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-gray-500 py-12">Belum ada layanan yang ditambahkan.</div>
        @endif
    </div>
</section>
