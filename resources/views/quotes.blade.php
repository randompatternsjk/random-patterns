<x-layout>
   <x-slot:heading>Home</x-slot:heading>

   <div>

   @foreach ($quotes as $quote)
   <a href="/quotes/{{ $quote['id'] }}">
   <div class="mb-6 p-4 border border-gray-300 rounded-lg shadow-sm max-w-1/2">  
        <div class="text-base italic mb-2">"{{ $quote['text']  }}"</div>
        <div class="text-xs mb-2">– {{ $quote['by'] }}, <em>{{ $quote['from'] }}</em></div>
    <span class="text-sm text-gray-500">
      @foreach ($quote['tags'] as $tag)
        <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">#{{ $tag }}</span>
    </a>
        @endforeach
   </div>

   @endforeach

</div>

</x-layout> 