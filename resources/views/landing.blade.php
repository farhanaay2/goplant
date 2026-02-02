@extends('layouts.guest')

@section('content')

<!-- HERO -->
<section class="text-center py-20 px-6">
    <h2 class="text-4xl font-bold text-green-800 dark:text-green-400 mb-4">
		Rawat Tanaman Lebih Mudah & Teratur
	</h2>

    <p class="text-lg text-gray-600 dark:text-gray-300 max-w-xl mx-auto mb-8">
        GoPlant membantu kamu mengelola perawatan tanaman,
        berbagi pengalaman, dan tidak lupa jadwal penting.
    </p>

    <a href="{{ route('register') }}"
       class="bg-green-600 text-white px-8 py-3 rounded-lg text-lg hover:bg-green-700">
        Mulai Sekarang
    </a>
</section>

<!-- VALUE -->
<section class="bg-white dark:bg-gray-800 py-16">

    <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8 px-6 text-center">
        <div>
            <h3 class="font-semibold text-green-700 text-xl mb-2">🌿 Terorganisir</h3>
            <p>Catat dan pantau perawatan tanamanmu dengan rapi.</p>
        </div>
        <div>
            <h3 class="font-semibold text-green-700 text-xl mb-2">⏰ Pengingat</h3>
            <p>Reminder otomatis agar tidak lupa menyiram dan merawat.</p>
        </div>
        <div>
            <h3 class="font-semibold text-green-700 text-xl mb-2">💬 Komunitas</h3>
            <p>Diskusi, tanya jawab, dan berbagi pengalaman dengan pengguna lain.</p>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 text-center">

    <!-- SVG TANAMAN -->
    <svg class="w-24 h-24 mx-auto mb-6 text-green-600 dark:text-green-400"
         fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="1.5"
              d="M12 2C9 6 7 9 7 13a5 5 0 0010 0c0-4-2-7-5-11z"/>
    </svg>

    <h3 class="text-3xl font-bold text-green-800 dark:text-green-400 mb-4">
        Tanaman sehat dimulai dari perawatan yang konsisten
    </h3>

    <a href="{{ route('register') }}"
       class="bg-green-600 text-white px-8 py-3 rounded-lg hover:bg-green-700 transition">
        Daftar Gratis
    </a>

</section>


<!-- FOOTER -->
<footer class="text-center py-6 text-sm text-gray-500">
    © {{ date('Y') }} GoPlant — Rawat tanaman dengan cerdas
</footer>

@endsection
