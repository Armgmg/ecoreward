<div class="space-y-6">

    <!-- HEADER -->
    <div>
        <h2 class="text-xl font-bold">Admin Panel</h2>
        <p class="text-sm text-gray-400">EcoRewards</p>
    </div>

    <!-- NAVIGATION -->
    <nav class="space-y-2">

        <!-- DASHBOARD -->
        <a href="{{ route('admin.dashboard') }}"
           class="block px-4 py-2 rounded hover:bg-slate-700">
            📊 Dashboard
        </a>

        <!-- USERS -->
        <a href="{{ route('admin.users.index') }}"
           class="block px-4 py-2 rounded hover:bg-slate-700">
            👥 Manajemen User
        </a>

        <!-- SCAN CONFIRMATION -->
        <a href="{{ route('admin.scans.index') }}"
           class="block px-4 py-2 rounded hover:bg-slate-700">
            📸 Konfirmasi Scan AI
        </a>

        <!-- TRANSAKSI -->
        <a href="{{ route('admin.transaksi.index') }}"
           class="block px-4 py-2 rounded hover:bg-slate-700">
            📦 Transaksi
        </a>

        <!-- RIWAYAT TRANSAKSI -->
        <a href="{{ route('admin.transaksi.riwayat') }}"
           class="block px-4 py-2 rounded hover:bg-slate-700">
            📜 Riwayat Transaksi
        </a>

        <!-- PENGATURAN -->
        <a href="{{ route('admin.settings') }}"
           class="block px-4 py-2 rounded hover:bg-slate-700">
            ⚙️ Pengaturan
        </a>

    </nav>

    <!-- LOGOUT -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button
            class="w-full text-left px-4 py-2 text-red-400 hover:bg-red-500/10 rounded">
            🚪 Logout
        </button>
    </form>

</div>
