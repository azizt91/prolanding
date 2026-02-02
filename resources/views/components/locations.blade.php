@props(['locations'])

<section  class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
         <div class="text-center mb-12">
            <span class="text-orange-500 font-semibold uppercase tracking-wider text-sm">Jangkauan Kami</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Area Layanan & Cabang</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($locations as $location)
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center shrink-0 text-blue-600">
                           <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg text-gray-900">{{ $location->name }}</h3>
                            <p class="text-gray-500 text-sm mt-1">{{ $location->city }}</p>
                            <p class="text-gray-600 mt-2 text-sm leading-relaxed">{{ $location->address }}</p>
                            
                            @if($location->latitude && $location->longitude)
                                <a href="https://www.google.com/maps/search/?api=1&query={{ $location->latitude }},{{ $location->longitude }}" target="_blank" class="inline-flex items-center text-blue-600 text-xs font-semibold mt-3 hover:underline">
                                    Lihat di Peta 
                                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
