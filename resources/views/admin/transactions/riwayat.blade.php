@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-100 py-12">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Riwayat Transaksi</h1>
            <p class="text-gray-600 mt-2">Kelola dan lihat semua riwayat transaksi pengguna</p>
        </div>

        <!-- Tabs Navigation -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="flex border-b">
                <button onclick="switchTab('approved')" class="tab-btn flex-1 py-4 px-6 text-center font-semibold text-gray-600 hover:text-green-600 border-b-2 border-transparent hover:border-green-600 transition active-tab" id="tab-approved">
                    <i class="fas fa-check-circle mr-2"></i>Disetujui
                </button>
                <button onclick="switchTab('pending')" class="tab-btn flex-1 py-4 px-6 text-center font-semibold text-gray-600 hover:text-yellow-600 border-b-2 border-transparent hover:border-yellow-600 transition" id="tab-pending">
                    <i class="fas fa-clock mr-2"></i>Pending
                </button>
                <button onclick="switchTab('rejected')" class="tab-btn flex-1 py-4 px-6 text-center font-semibold text-gray-600 hover:text-red-600 border-b-2 border-transparent hover:border-red-600 transition" id="tab-rejected">
                    <i class="fas fa-times-circle mr-2"></i>Ditolak
                </button>
            </div>
        </div>

        <!-- Approved Tab -->
        <div id="approved-content" class="tab-content">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if($approved->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-green-50 border-b">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">User</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Sampah</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Berat (kg)</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Poin</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($approved as $index => $transaction)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{ $transaction->user->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $transaction->jenis_sampah }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $transaction->berat }}</td>
                                        <td class="px-6 py-4 text-sm font-semibold text-green-600">+{{ $transaction->poin }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                                <i class="fas fa-check mr-1"></i>Disetujui
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Tidak ada transaksi yang disetujui</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Pending Tab -->
        <div id="pending-content" class="tab-content hidden">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if($pending->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-yellow-50 border-b">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">User</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Sampah</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Berat (kg)</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Poin</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($pending as $index => $transaction)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{ $transaction->user->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $transaction->jenis_sampah }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $transaction->berat }}</td>
                                        <td class="px-6 py-4 text-sm font-semibold text-yellow-600">{{ $transaction->poin }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                        <td class="px-6 py-4 space-x-2">
                                            <form action="{{ route('transaksi.approve', $transaction->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-3 py-1 rounded text-xs font-semibold bg-green-100 text-green-800 hover:bg-green-200 transition">
                                                    <i class="fas fa-check mr-1"></i>Setujui
                                                </button>
                                            </form>
                                            <form action="{{ route('transaksi.reject', $transaction->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center px-3 py-1 rounded text-xs font-semibold bg-red-100 text-red-800 hover:bg-red-200 transition">
                                                    <i class="fas fa-times mr-1"></i>Tolak
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Tidak ada transaksi pending</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Rejected Tab -->
        <div id="rejected-content" class="tab-content hidden">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if($rejected->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-red-50 border-b">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">No</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">User</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Jenis Sampah</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Berat (kg)</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Poin</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($rejected as $index => $transaction)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $index + 1 }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{ $transaction->user->name }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $transaction->jenis_sampah }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-700">{{ $transaction->berat }}</td>
                                        <td class="px-6 py-4 text-sm font-semibold text-gray-600">{{ $transaction->poin }}</td>
                                        <td class="px-6 py-4 text-sm text-gray-600">{{ $transaction->created_at->format('d M Y H:i') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                                <i class="fas fa-times mr-1"></i>Ditolak
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-6 py-12 text-center">
                        <i class="fas fa-inbox text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Tidak ada transaksi yang ditolak</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .active-tab {
        @apply text-green-600 border-green-600;
    }
</style>

<script>
    function switchTab(tab) {
        // Hide all content
        document.getElementById('approved-content').classList.add('hidden');
        document.getElementById('pending-content').classList.add('hidden');
        document.getElementById('rejected-content').classList.add('hidden');

        // Remove active state from all buttons
        document.getElementById('tab-approved').classList.remove('active-tab');
        document.getElementById('tab-pending').classList.remove('active-tab');
        document.getElementById('tab-rejected').classList.remove('active-tab');

        // Show selected content
        document.getElementById(tab + '-content').classList.remove('hidden');
        document.getElementById('tab-' + tab).classList.add('active-tab');
    }
</script>
@endsection
