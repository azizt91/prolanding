@props(['about', 'highlights'])

<section id="about" class="py-20 md:py-28 bg-white overflow-hidden">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row items-center gap-12">
            
            <!-- Context / Text -->
            <div class="w-full md:w-1/2" x-data x-intersect="$el.classList.add('animate-slide-in-right')">
                <div class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold mb-4">
                    Tentang Kami
                </div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6 leading-tight">
                    {{ $about->title ?? 'Dedikasi untuk Kualitas & Inovasi' }}
                </h2>
                <div class="prose prose-lg text-gray-600 mb-8">
                    {!! $about->description ?? 'Deskripsi perusahaan belum diisi.' !!}
                </div>
            </div>

            <!-- Image -->
            <div class="w-full md:w-1/2 relative" x-data x-intersect="$el.classList.add('animate-slide-in-left')">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl group">
                    @if(isset($about->image))
                        <img src="{{ Storage::url($about->image) }}" alt="About Us" class="w-full h-auto object-cover transform group-hover:scale-105 transition-transform duration-700">
                    @else
                        <div class="w-full h-96 bg-gray-200 flex items-center justify-center text-gray-400">
                            No Image
                        </div>
                    @endif
                    <!-- Decorative Overlay -->
                    <div class="absolute inset-0 bg-blue-900/10 group-hover:bg-blue-900/0 transition-colors"></div>
                </div>
                <!-- Decorative Elements -->
                <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-orange-500 rounded-full opacity-20 blur-xl"></div>
                <div class="absolute -top-6 -left-6 w-32 h-32 bg-blue-500 rounded-full opacity-20 blur-xl"></div>
            </div>

        </div>

        <!-- Highlights Grid -->
        @if($highlights->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-16">
                @foreach($highlights as $highlight)
                    <div class="bg-gray-50 p-6 rounded-xl hover:shadow-lg transition-shadow border border-gray-100 group" x-data x-intersect="$el.classList.add('animate-fade-in-up')">
                        <div class="w-12 h-12 bg-white rounded-lg shadow-sm flex items-center justify-center mb-4 group-hover:bg-blue-600 transition-colors">
                            @if($highlight->icon)
                                <img src="{{ Storage::url($highlight->icon) }}" class="w-8 h-8 group-hover:brightness-0 group-hover:invert transition-all">
                            @else
                                <!-- Default Icon -->
                                <svg class="w-6 h-6 text-blue-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            @endif
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $highlight->title }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            {{ $highlight->description }}
                        </p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<style>
    .animate-slide-in-right { animation: slideInRight 0.8s ease-out forwards; opacity: 0; }
    .animate-slide-in-left { animation: slideInLeft 0.8s ease-out forwards; opacity: 0; }
    
    @keyframes slideInRight {
        from { opacity: 0; transform: translateX(-50px); }
        to { opacity: 1; transform: translateX(0); }
    }
    @keyframes slideInLeft {
        from { opacity: 0; transform: translateX(50px); }
        to { opacity: 1; transform: translateX(0); }
    }
</style>
