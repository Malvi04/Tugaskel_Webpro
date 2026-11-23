@extends('layouts.app')

@section('title', 'Berita Acara (BA)')
@section('page_title', 'Dokumen Berita Acara Serah Terima & Mutasi')

@section('breadcrumb')
<li class="breadcrumb-item">Siklus Hidup Aset</li>
<li class="breadcrumb-item active">Berita Acara</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header pb-0">
                <form action="{{ route('assets.handovers.index') }}" method="GET" class="row">
                    <div class="col-md-5 col-12 mb-1">
                        <input type="text" name="search" class="form-control" placeholder="Cari nomor dokumen BA..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3 col-12 mb-1">
                        <select name="type" class="form-control" onchange="this.form.submit()">
                            <option value="">-- Semua Jenis Berita Acara --</option>
                            <option value="loan" {{ request('type') == 'loan' ? 'selected' : '' }}>Serah Terima Peminjaman</option>
                            <option value="return" {{ request('type') == 'return' ? 'selected' : '' }}>Pengembalian Aset</option>
                            <option value="transfer" {{ request('type') == 'transfer' ? 'selected' : '' }}>Mutasi Aset</option>
                        </select>
                    </div>
                    @if(request()->hasAny(['search', 'type']))
                        <div class="col-md-2 col-12 mb-1">
                            <a href="{{ route('assets.handovers.index') }}" class="btn btn-outline-secondary btn-block">Reset</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No. Berita Acara</th>
                                <th>Tanggal</th>
                                <th>Jenis Dokumen</th>
                                <th>Pihak Menyerahkan</th>
                                <th>Pihak Menerima</th>
                                <th>Keterangan</th>
                                <th class="text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($documents as $doc)
                                <tr>
                                    <td>
                                        <a href="{{ route('assets.handovers.show', $doc->id) }}" class="font-weight-bold text-primary">
                                            {{ $doc->document_number }}
                                        </a>
                                    </td>
                                    <td>{{ $doc->date->translatedFormat('d M Y') }}</td>
                                    <td>
                                        @php
                                            $typeBadge = match($doc->document_type) {
                                                'loan' => 'badge-primary',
                                                'return' => 'badge-success',
                                                'transfer' => 'badge-info',
                                                default => 'badge-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $typeBadge }}">{{ $doc->type_label }}</span>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $doc->handedBy->name }}</div>
                                        <small class="text-muted">{{ $doc->handedBy->role_label }}</small>
                                    </td>
                                    <td>
                                        <div class="font-weight-bold">{{ $doc->receivedBy->name }}</div>
                                        <small class="text-muted">{{ $doc->receivedBy->role_label }}</small>
                                    </td>
                                    <td><small class="text-muted">{{ $doc->notes ?? '-' }}</small></td>
                                    <td class="text-right">
                                        <a href="{{ route('assets.handovers.show', $doc->id) }}" class="btn btn-sm btn-outline-info" title="Lihat">
                                            <i class="feather icon-eye"></i>
                                        </a>
                                        <a href="{{ route('assets.handovers.pdf', $doc->id) }}" class="btn btn-sm btn-outline-danger" title="Download PDF" target="_blank">
                                            <i class="feather icon-printer"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Belum ada dokumen Berita Acara terbit.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($documents->hasPages())
                <div class="card-footer">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
