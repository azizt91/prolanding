@props(['portfolios'])

@php
    $categories = $portfolios->pluck('category')->unique()->filter()->values();
@endphp

<section id="portfolio" class="py-20 bg-white" x-data="{ activeCategory: 'all', limit: 6 }">
    <div class="container mx-auto px-4">
        <!-- Section Header -->
        <div class="text-center mb-12">
            <span class="text-orange-500 font-semibold uppercase tracking-wider text-sm">Portofolio</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Proyek Terpilih</h2>
        </div>

        <!-- Filter Buttons -->
        @if($categories->count() > 0)
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button @click="activeCategory = 'all'" 
                    :class="activeCategory === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                    class="px-6 py-2 rounded-full text-sm font-semibold transition-all">
                Semua
            </button>
            @foreach($categories as $category)
                <button @click="activeCategory = '{{ $category }}'" 
                        :class="activeCategory === '{{ $category }}' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                        class="px-6 py-2 rounded-full text-sm font-semibold transition-all">
                    {{ $category }}
                </button>
            @endforeach
        </div>
        @endif

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($portfolios as $portfolio)
                <div x-show="(activeCategory === 'all' || activeCategory === '{{ $portfolio->category }}')"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 scale-90"
                     x-transition:enter-end="opacity-100 scale-100"
                     class="group relative overflow-hidden rounded-xl shadow-lg cursor-pointer"
                     x-data="{ showModal: false }">
                    
                    <!-- Cover Image -->
                    <div class="relative h-64 md:h-80 overflow-hidden">
                         @if($portfolio->images->count() > 0)
                            <img src="{{ Storage::url($portfolio->images->first()->image_path) }}" alt="{{ $portfolio->title }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        @else
                             <div class="w-full h-full bg-gray-200 flex items-center justify-center">No Image</div>
                        @endif
                        
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-blue-900/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center p-6 text-center">
                            <div class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                <span class="text-orange-400 text-sm font-semibold tracking-wide uppercase">{{ $portfolio->category ?? 'Project' }}</span>
                                <h3 class="text-2xl font-bold text-white mt-2 mb-2">{{ $portfolio->title }}</h3>
                                <p class="text-gray-300 text-sm">{{ $portfolio->location }} • {{ $portfolio->year }}</p>
                                <button @click="showModal = true" class="mt-4 px-6 py-2 border-2 border-white text-white rounded-full hover:bg-white hover:text-blue-900 transition-colors font-semibold text-sm">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Modal -->
                    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center px-4" x-cloak>
                        <!-- Backdrop -->
                        <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" @click="showModal = false"></div>
                        
                        <!-- Modal Content -->
                        <div class="relative bg-white rounded-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto z-10 p-6 md:p-10 shadow-2xl animate-fade-in-up">
                            <button @click="showModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>

                            <div class="grid md:grid-cols-2 gap-8">
                                <!-- Gallery Slider (Simple) -->
                                <div class="space-y-4">
                                     @foreach($portfolio->images as $img)
                                        <img src="{{ Storage::url($img->image_path) }}" class="w-full rounded-lg shadow-sm">
                                     @endforeach
                                </div>
                                
                                <!-- Info -->
                                <div>
                                    <span class="text-blue-600 font-semibold">{{ $portfolio->category }}</span>
                                    <h3 class="text-3xl font-bold text-gray-900 mt-2 mb-4">{{ $portfolio->title }}</h3>
                                    
                                    <div class="flex gap-4 text-sm text-gray-500 mb-6 border-b border-gray-100 pb-4">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            {{ $portfolio->location }}
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            {{ $portfolio->year }}
                                        </div>
                                    </div>

                                    <div class="prose text-gray-600">
                                        {!! $portfolio->description !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
        
    </div>
</section>
