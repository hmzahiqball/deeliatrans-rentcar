@extends('layouts.admin')
@section('title', 'Audit Log Keamanan')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Audit Log Keamanan Data Sensitif</h1>
    <p class="text-sm text-slate-500">Mencatat setiap akses unblur dokumen jaminan (KTP/SIM) serta perubahan biaya transaksi oleh admin.</p>
</div>

<div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-600 uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Waktu (WIB)</th>
                    <th class="px-4 py-3">Admin</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Target</th>
                    <th class="px-4 py-3">IP Address</th>
                    <th class="px-4 py-3">Metadata</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 font-mono">{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td class="px-4 py-3 font-semibold text-slate-900">{{ $log->user->name }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded bg-slate-900 text-white font-mono">{{ $log->action }}</span>
                        </td>
                        <td class="px-4 py-3 font-mono">{{ $log->target_type }} #{{ $log->target_id }}</td>
                        <td class="px-4 py-3 font-mono">{{ $log->ip_address }}</td>
                        <td class="px-4 py-3 font-mono text-[11px] text-slate-600">{{ json_encode($log->metadata) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
