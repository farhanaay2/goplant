<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>User - GoPlant</title>

    @vite(['resources/css/app.css', 'resources/js/theme.js'])

    <script>
        (function () {
            try {
                const theme = localStorage.getItem('theme');
                const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (theme === 'dark' || (!theme && systemDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    {{-- ===== SEMUA STYLE IDENTIK DENGAN ADMIN ===== --}}
    @include('admin.layouts._style') 
</head>

<body>

    <!-- TOPBAR -->
    <div class="topbar">
        <button id="toggleTheme" class="btn-theme">🌓</button>

        
            <button onclick="openLogoutModal()"
					class="btn-logout-top">
				Logout
			</button>

        
    </div>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>User GoPlant</h2>
        @include('user.layouts.sidebar')
    </div>

    <!-- CONTENT -->
    <div class="content">
        @yield('content')
    </div>
{{-- ================= MODAL LOGOUT ================= --}}
<div id="logoutModal"
     class="fixed inset-0 z-50 hidden
            bg-black/50 flex items-center justify-center">

    <div class="card max-w-md w-full">
        <h3 class="text-lg font-bold mb-3">
            Keluar dari Akun
        </h3>

        <p class="text-muted mb-6">
            Apakah kamu yakin ingin logout?
        </p>

        <div class="flex justify-end gap-3">
            <button onclick="closeLogoutModal()"
                    class="btn btn-secondary">
                Batal
            </button>

            <form method="POST"
                  action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="btn btn-delete">
                    Ya, Logout
                </button>
            </form>
        </div>
    </div>
</div>
<script>
function openLogoutModal() {
    document.getElementById('logoutModal')
        .classList.remove('hidden');
}

function closeLogoutModal() {
    document.getElementById('logoutModal')
        .classList.add('hidden');
}
</script>

</body>
</html>
