@extends('layouts.guest')

@section('content')
<div class="flex items-center justify-center py-20 px-4">
    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow max-w-md w-full">

        <h2 class="text-2xl font-bold text-green-700 dark:text-green-400 mb-6 text-center">
            Daftar Akun GoPlant
        </h2>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <input type="text" name="name" placeholder="Nama"
                   class="w-full p-3 rounded border dark:bg-gray-700"
                   required>

            <input type="email" name="email" placeholder="Email"
                   class="w-full p-3 rounded border dark:bg-gray-700"
                   required>

            <input type="password" name="password" placeholder="Password"
                   class="w-full p-3 rounded border dark:bg-gray-700"
                   required>

            <input type="password" name="password_confirmation"
                   placeholder="Konfirmasi Password"
                   class="w-full p-3 rounded border dark:bg-gray-700"
                   required>

            <button type="submit"
                    class="w-full bg-green-600 text-white py-3 rounded hover:bg-green-700">
                Daftar
            </button>
        </form>

    </div>
</div>
@endsection
