@props(['cta'])

<section id="contact" class="py-20 bg-gradient-to-r from-blue-900 to-blue-800 text-white relative overflow-hidden">
    <!-- Background Decor -->
    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-orange-500 opacity-10 rounded-full translate-y-1/2 -translate-x-1/4"></div>

    <div class="container mx-auto px-4 relative z-10 text-center">
        <h2 class="text-3xl md:text-5xl font-bold mb-6">{{ $cta->title ?? 'Siap Memulai Proyek Anda?' }}</h2>
        <p class="text-xl text-blue-100 max-w-2xl mx-auto mb-10">
            {{ $cta->description ?? 'Hubungi tim kami untuk konsultasi gratis dan penawaran terbaik.' }}
        </p>
        
        <a href="{{ $cta->button_link ?? 'https://wa.me/' }}" 
           class="inline-block px-10 py-4 bg-orange-500 hover:bg-orange-600 text-white font-bold rounded-full shadow-lg hover:shadow-orange-500/50 transition-all transform hover:-translate-y-1 text-lg">
            {{ $cta->button_text ?? 'Hubungi Kami Sekarang' }}
        </a>
    </div>
</section>
