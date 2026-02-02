<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div style="display:flex; min-height:100vh">

    <!-- SIDEBAR -->
    <aside style="width:220px; background:#1f2937; color:white; padding:16px">
        <h3>Admin</h3>
        <hr>

        <ul>
            <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li><a href="{{ route('admin.plants.index') }}">Tanaman</a></li>
            <li><a href="{{ route('admin.encyclopedia.index') }}">Ensiklopedia</a></li>
            <li><a href="{{ route('admin.forum.index') }}">Forum</a></li>
            <li><a href="{{ route('admin.reminders.index') }}">Reminder</a></li>
        </ul>
    </aside>

    <!-- CONTENT -->
    <main style="flex:1; padding:24px">
        @yield('content')
    </main>

</div>

</body>
</html>
