@extends('admin.layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

<div class="grid grid-cols-3 gap-6">
    <div class="bg-white dark:bg-gray-800 p-4 shadow rounded">
        <h3 class="font-semibold text-gray-800 dark:text-gray-100">
            Total Tanaman
        </h3>
        <p class="text-3xl text-gray-900 dark:text-white">
            {{ $totalPlants }}
        </p>
    </div>

    <div class="bg-white dark:bg-gray-800 p-4 shadow rounded">
        <h3 class="font-semibold text-gray-800 dark:text-gray-100">
            Posting Forum
        </h3>
        <p class="text-3xl text-gray-900 dark:text-white">
            {{ $totalForums }}
        </p>
    </div>

    <div class="bg-white dark:bg-gray-800 p-4 shadow rounded">
        <h3 class="font-semibold text-gray-800 dark:text-gray-100">
            Pengguna
        </h3>
        <p class="text-3xl text-gray-900 dark:text-white">
            {{ $totalUsers }}
        </p>
    </div>
</div>
@endsection
