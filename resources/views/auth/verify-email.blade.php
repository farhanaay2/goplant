@extends('layouts.guest')

@section('content')
<div class="flex items-center justify-center py-20 px-4">
    <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow max-w-md w-full text-center">

        <svg class="w-20 h-20 mx-auto mb-4 text-green-600 dark:text-green-400"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                  d="M12 2C9 6 7 9 7 13a5 5 0 0010 0c0-4-2-7-5-11z"/>
        </svg>

        <h2 class="text-2xl font-bold text-green-700 dark:text-green-400 mb-4">
            Verifikasi Email
        </h2>

        <p class="text-gray-600 dark:text-gray-300 mb-6">
            Terima kasih telah mendaftar!  
            Silakan cek email kamu dan klik link verifikasi untuk
            mengaktifkan akun.
        </p>

        @if (session('status') === 'verification-link-sent')
            <p class="text-green-600 mb-4">
                Link verifikasi baru telah dikirim ke email kamu.
            </p>
        @endif

        <div class="flex flex-col gap-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                        class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
                    Kirim Ulang Email Verifikasi
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full bg-gray-500 text-white py-2 rounded hover:bg-gray-600">
                    Logout
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
