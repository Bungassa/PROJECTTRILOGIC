@extends('admin.layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-lg p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Log Aktivitas</h1>
                <p class="text-gray-500 mt-1">Lihat riwayat aktivitas sistem (Auto-refresh 30s)</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2 text-sm text-gray-500 bg-gray-50 px-3 py-2 rounded-xl border border-gray-100">
                    <div class="w-2 h-2 bg-green-500 rounded-circle animate-pulse"></div>
                    <span id="refresh-timer">Refreshing in 30s</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white/80 backdrop-blur-xl rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">Pengguna</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">Aktivitas</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">Waktu</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">IP Address</th>
                        <th class="px-6 py-4 text-xs font-bold text-gray-500 uppercase tracking-wider border-b border-gray-100">Perangkat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br {{ $log->user ? 'from-[#AB6F6E] to-[#C48989]' : 'from-gray-400 to-gray-500' }} flex items-center justify-center text-white font-bold text-xs">
                                    {{ $log->user ? substr($log->user->name, 0, 1) : 'G' }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $log->user ? $log->user->name : 'Guest (Not Logged In)' }}</p>
                                    <p class="text-xs text-gray-500">{{ $log->user ? ucfirst($log->user->role) : 'Public Visitor' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs font-bold {{ str_contains($log->activity, 'Aksi') ? 'text-amber-600' : 'text-blue-600' }}">
                                {{ $log->activity }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $log->created_at->diffForHumans() }}
                        </td>
                        <td class="px-6 py-4">
                            <code class="px-2 py-1 bg-gray-100 rounded text-xs text-gray-600">{{ $log->ip_address }}</code>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-500 whitespace-normal break-all" style="min-width: 200px;">
                            {{ $log->user_agent }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                            Tidak ada data aktivitas ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/30">
            {{ $logs->links() }}
        </div>
        @endif
    </div>

    <div class="text-xs text-gray-400 text-center">
        Menampilkan {{ $logs->firstItem() }} sampai {{ $logs->lastItem() }} dari {{ $logs->total() }} entri log
    </div>
</div>

<script>
    let timeLeft = 30;
    const timerDisplay = document.getElementById('refresh-timer');

    const countdown = setInterval(() => {
        timeLeft--;
        if (timeLeft <= 0) {
            clearInterval(countdown);
            window.location.reload();
        } else {
            timerDisplay.innerText = `Refreshing in ${timeLeft}s`;
        }
    }, 1000);
</script>
@endsection