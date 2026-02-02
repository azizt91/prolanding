@props(['clients'])

<section id="clients" class="py-16 bg-white border-b border-gray-100">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Dipercaya Oleh</h2>
        </div>

        @if($clients->count() > 0)
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12 opacity-80">
                @foreach($clients as $client)
                    <div class="w-32 h-20 flex items-center justify-center filter grayscale hover:grayscale-0 transition-all duration-500 opacity-60 hover:opacity-100" title="{{ $client->name }}">
                        @if($client->logo)
                            <img src="{{ Storage::url($client->logo) }}" alt="{{ $client->name }}" class="max-w-full max-h-full object-contain">
                        @else
                            <span class="font-bold text-gray-400">{{ $client->name }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-gray-400 text-sm">Partner list coming soon.</div>
        @endif
    </div>
</section>
