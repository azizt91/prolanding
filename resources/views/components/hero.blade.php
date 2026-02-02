@props(['hero'])

<section id="home" class="relative w-full h-screen min-h-[600px] flex items-center justify-center overflow-hidden">
    <!-- Background -->
    @if(isset($hero->background_video))
        <video autoplay muted loop playsinline class="absolute top-0 left-0 w-full h-full object-cover z-0">
            <source src="{{ Storage::url($hero->background_video) }}" type="video/mp4">
        </video>
    @elseif(isset($hero->background_image))
        <div class="absolute top-0 left-0 w-full h-full bg-cover bg-center z-0" 
             style="background-image: url('{{ Storage::url($hero->background_image) }}');">
        </div>
    @else
         <div class="absolute top-0 left-0 w-full h-full bg-blue-900 z-0"></div>
    @endif

    <!-- Overlay -->
    <div class="absolute top-0 left-0 w-full h-full bg-black/50 z-10"></div>

    <!-- Content -->
    <div class="relative z-20 container mx-auto px-4 text-center text-white">
        <h1 class="text-4xl md:text-6xl font-bold mb-4 animate-fade-in-up">
            {{ $hero->headline ?? 'Building Towards The Future' }}
        </h1>
        <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto font-light text-gray-200 animate-fade-in-up animation-delay-200">
            {{ $hero->subheadline ?? 'Professional Construction & Telecommunication Services' }}
        </p>

        <div class="flex flex-col md:flex-row gap-4 justify-center animate-fade-in-up animation-delay-400">
            @if(isset($hero->cta_1_text))
                <a href="{{ $hero->cta_1_link ?? '#contact' }}" 
                   class="px-8 py-3 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-full transition-all shadow-lg hover:shadow-orange-500/30 transform hover:-translate-y-1">
                    {{ $hero->cta_1_text }}
                </a>
            @endif
            
            @if(isset($hero->cta_2_text))
                <a href="{{ $hero->cta_2_link ?? '#services' }}" 
                   class="px-8 py-3 bg-transparent border-2 border-white hover:bg-white hover:text-blue-900 text-white font-semibold rounded-full transition-all">
                    {{ $hero->cta_2_text }}
                </a>
            @endif
        </div>
    </div>
    
    <!-- Scroll Down Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 animate-bounce">
        <a href="#about" class="text-white opacity-70 hover:opacity-100">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
        </a>
    </div>
</section>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fadeInUp 0.8s ease-out forwards; opacity: 0; }
    .animation-delay-200 { animation-delay: 0.2s; }
    .animation-delay-400 { animation-delay: 0.4s; }
</style>
