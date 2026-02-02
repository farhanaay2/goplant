@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4">

    <div class="card max-w-md w-full
            bg-white dark:bg-gray-800
            border border-gray-200 dark:border-gray-700
            shadow-lg dark:shadow-none">

        <h2 class="text-xl font-bold mb-4 text-center">
            Verifikasi Email
        </h2>

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}">
            @csrf

            <input type="text"
			   name="otp"
			   maxlength="6"
			   class="input w-full text-center tracking-widest
					  bg-gray-50 text-gray-900
					  dark:bg-gray-900 dark:text-gray-100
					  border-2 border-gray-300 dark:border-gray-600
					  focus:border-green-500 focus:ring-2 focus:ring-green-500
					  rounded-md transition"
			   placeholder="Kode OTP">


            <button class="btn-primary w-full mt-4
						   shadow-md hover:shadow-lg
						   transition transform hover:-translate-y-0.5">
				Verifikasi
			</button>

        </form>

        <form method="POST"
              action="{{ route('otp.resend') }}"
              class="mt-4 text-center">
            @csrf
            <button class="btn-link text-sm
						   text-green-600 dark:text-green-400
						   hover:underline">
				Kirim ulang OTP
			</button>

        </form>
    </div>

</div>
@endsection
