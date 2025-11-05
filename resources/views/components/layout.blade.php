<!doctype html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Random Patterns: {{ $heading }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background-image: url('{{ asset('images/35mm.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat;">

<div class="h-full"> <!-- Add overlay for better text readability -->
  <nav class="bg-white/50"> <!-- Add transparency -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between">
        <div class="flex items-center">
          <div class="shrink-0">
             <x-logo class="text-red-900" alt="Random Patterns" size="8"/>
          </div>
          <div class="hidden md:block">
            <div class="ml-10 flex items-baseline space-x-4">
              <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
              <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
              <x-nav-link href="/contact" :active="request()->is('contact')">Contact</x-nav-link>
              <x-nav-link href="/quotes" :active="request()->is('quotes')">Quotes</x-nav-link> 
            </div>
          </div>
        </div>
        <div class="hidden md:block">
          <div class="ml-4 flex items-center md:ml-6">
            <!-- Your existing profile dropdown code -->
          </div>
        </div>
        <div class="-mr-2 flex md:hidden">
          <!-- Mobile menu button -->
        </div>
      </div>
    </div>

    <!-- Mobile menu -->
  </nav>

  <header class="bg-white/20"> <!-- Add transparency -->
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
      <h1 class="text-3xl font-bold tracking-tight text-red-300 font-mono uppercase">{{ $heading }}</h1> <!-- Changed to gray-900 for better contrast -->
    </div>
  </header>
  
  <main>
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8 font-sans text-4xl bg-black/30 rounded-lg my-6 text-white"> <!-- Added background and rounded corners -->
      {{ $slot }}
    </div>
  </main>
</div>
<footer class="text-center text-white py-4 mx-auto w-full">
    <p>&copy; 2024 Random Patterns. All rights reserved.
       made by painstakingly following along with laracasts
    </p>
  </footer>
</body>
</html>