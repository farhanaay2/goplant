<!DOCTYPE html>
<html lang="id" ">
<head>
    <meta charset="UTF-8">
    <title>GoPlant</title>
    @vite(['resources/css/app.css', 'resources/js/theme.js'])

</head>
<script>
(function () {
    try {
        const theme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

        if (theme === 'dark' || (!theme && prefersDark)) {
            document.documentElement.classList.add('dark');
        }
    } catch (e) {}
})();
</script>

<body class="bg-green-50 dark:bg-gray-900
             text-gray-800 dark:text-gray-100
             min-h-screen transition-colors duration-300">


<nav class="flex justify-between items-center px-8 py-4 bg-white dark:bg-gray-800 shadow">
    <h1 class="text-2xl font-bold text-green-700 dark:text-green-400">
        🌱 GoPlant
    </h1>

    <div class="flex items-center gap-4">
        <button id="toggleTheme"
            class="px-3 py-1 rounded bg-green-100 dark:bg-gray-700 text-sm">
            🌓
        </button>

        <a href="{{ route('login') }}" class="hover:underline">Login</a>
        <a href="{{ route('register') }}"
           class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Daftar
        </a>
    </div>
</nav>

@yield('content')

</body>
</html>
