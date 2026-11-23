@extends('layouts.app')

@section('title', 'Audit Log & Rekam Jejak Sistem')

@section('content')
<div class="content-header row mb-1">
    <div class="content-header-left col-md-8 col-12 mb-2">
        <h3 class="content-header-title">Audit Trail & Log Aktivitas Sistem</h3>
        <div class="row breadcrumbs-top">
            <div class="breadcrumb-wrapper col-12">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Audit Log</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="content-body">
    <!-- Filter Card -->
    <div class="card mb-2">
        <div class="card-body p-2">
            <form method="GET" action="{{ route('audit.logs.index') }}" class="form-row align-items-center">
                <div class="col-md-3 my-1">
                    <input type="text" name="search" class="form-control" placeholder="Cari entitas, IP, atau aksi..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 my-1">
                    <select name="user_id" class="form-control">
                        <option value="">Semua Pengguna</option>
                        @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                            {{ $u->name }} ({{ ucfirst($u->role) }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 my-1">
                    <input type="date" name="date_from" class="form-control" title="Dari Tanggal" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2 my-1">
                    <input type="date" name="date_to" class="form-control" title="Sampai Tanggal" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3 my-1 d-flex">
                    <button type="submit" class="btn btn-outline-primary btn-block mr-1">
                        <i class="feather icon-filter mr-1"></i> Filter
                    </button>
                    <a href="{{ route('audit.logs.index') }}" class="btn btn-outline-secondary" title="Reset">
                        <i class="feather icon-rotate-ccw"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center">
            <h4 class="card-title">Catatan Perubahan & Transaksi (Total: {{ $logs->total() }})</h4>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 140px;">Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi / Event</th>
                        <th>Entitas Terkait</th>
                        <th>IP Address</th>
                        <th class="text-center" style="width: 100px;">Detail Perubahan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>
                            <strong>{{ $log->created_at->format('d/m/Y') }}</strong>
                            <small class="d-block text-muted">{{ $log->created_at->format('H:i:s') }}</small>
                        </td>
                        <td>
                            @if($log->user)
                                <strong>{{ $log->user->name }}</strong>
                                <small class="d-block text-muted">{{ ucfirst($log->user->role) }}</small>
                            @else
                                <span class="badge badge-secondary">System / Guest</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $badgeClass = 'badge-primary';
                                if (str_contains($log->action, 'created') || str_contains($log->action, 'registered')) {
                                    $badgeClass = 'badge-success';
                                } elseif (str_contains($log->action, 'updated') || str_contains($log->action, 'counted')) {
                                    $badgeClass = 'badge-info';
                                } elseif (str_contains($log->action, 'deleted') || str_contains($log->action, 'reject')) {
                                    $badgeClass = 'badge-danger';
                                } elseif (str_contains($log->action, 'approved')) {
                                    $badgeClass = 'badge-success';
                                }
                            @endphp
                            <span class="badge {{ $badgeClass }} font-weight-normal text-uppercase">
                                {{ str_replace('_', ' ', $log->action) }}
                            </span>
                        </td>
                        <td>
                            @if($log->auditable_type)
                                <span class="font-weight-bold">{{ class_basename($log->auditable_type) }}</span>
                                <small class="d-block text-muted">ID: #{{ $log->auditable_id }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <code>{{ $log->ip_address ?: '127.0.0.1' }}</code>
                        </td>
                        <td class="text-center">
                            @if($log->old_values || $log->new_values)
                            <button type="button" class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalLog-{{ $log->id }}" title="Lihat Payload">
                                <i class="feather icon-eye"></i> JSON
                            </button>

                            <!-- Modal Payload -->
                            <div class="modal fade" id="modalLog-{{ $log->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg text-left">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Perubahan Data #{{ $log->id }} - {{ $log->action }}</h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6 class="font-weight-bold text-danger">Nilai Lama (Old Values):</h6>
                                                    <pre class="bg-light p-2 border rounded" style="max-height: 300px; font-size: 11px;"><code>{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="font-weight-bold text-success">Nilai Baru (New Values):</h6>
                                                    <pre class="bg-light p-2 border rounded" style="max-height: 300px; font-size: 11px;"><code>{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                                                </div>
                                            </div>
                                            @if($log->user_agent)
                                            <div class="mt-2">
                                                <small class="text-muted">User Agent: {{ $log->user_agent }}</small>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada rekam jejak audit log.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
        <div class="card-footer py-2">
            {{ $logs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
