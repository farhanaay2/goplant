@extends('layouts.guest')

@section('content')
<div class="flex items-center justify-center py-20 px-4">

    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow
                max-w-md w-full text-center">

        <!-- ICON -->
        <svg class="w-20 h-20 mx-auto mb-4 text-green-600 dark:text-green-400"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                  d="M12 2C9 6 7 9 7 13a5 5 0 0010 0c0-4-2-7-5-11z"/>
        </svg>

        <!-- TITLE -->
        <h2 class="text-2xl font-bold text-green-700 dark:text-green-400 mb-6">
            Masuk ke GoPlant
        </h2>

        <!-- FORM -->
        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <input type="email" name="email" placeholder="Email"
                   class="w-full p-3 rounded border border-gray-300
                          dark:bg-gray-700 dark:border-gray-600"
                   required>

            <input type="password" name="password" placeholder="Password"
                   class="w-full p-3 rounded border border-gray-300
                          dark:bg-gray-700 dark:border-gray-600"
                   required>

            <button type="submit"
                    class="w-full bg-green-600 text-white py-3 rounded
                           hover:bg-green-700 transition">
                Login
            </button>
        </form>

    </div>
</div>
@endsection
