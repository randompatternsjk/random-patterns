@props(['active'=> false,])

<a class="{{ $active ? 'bg-red-900 text-white hover:bg-red-600': 'text-red-300 hover:bg-white/5 hover:text-white'}} rounded-md px-3 py-2 text-sm font-medium font-mono uppercase"
    aria-current="{{ $active ? 'page': 'false'}}"
    {{  $attributes }}
    >{{ $slot }}</a> 