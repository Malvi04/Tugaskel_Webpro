@extends('layouts.app')

@section('title', 'Daftar Notifikasi')
@section('page_title', 'Pusat Notifikasi')

@section('breadcrumb')
<li class="breadcrumb-item active">Notifikasi</li>
@endsection

@section('page_actions')
<form action="{{ route('notifications.mark-all-read') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-outline-primary">
        <i class="feather icon-check-square mr-50"></i> Tandai Semua Sudah Dibaca
    </button>
</form>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title"><i class="feather icon-bell mr-1 text-primary"></i> Riwayat Notifikasi</h4>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($notifications as $notif)
                        <div class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ $notif->read_at ? '' : 'bg-light-primary' }}">
                            <div class="d-flex align-items-center">
                                <div class="mr-2">
                                    <span class="avatar avatar-md {{ $notif->read_at ? 'bg-secondary' : 'bg-primary' }} text-white d-flex align-items-center justify-content-center rounded-circle">
                                        <i class="feather icon-alert-circle"></i>
                                    </span>
                                </div>
                                <div>
                                    <h6 class="mb-25 font-weight-bold">
                                        {{ $notif->data['title'] ?? 'Info SITOK' }}
                                        @if(!$notif->read_at)
                                            <span class="badge badge-danger font-small-1 ml-50">Baru</span>
                                        @endif
                                    </h6>
                                    <p class="mb-25 text-muted font-small-3">{{ $notif->data['message'] ?? '' }}</p>
                                    <small class="text-muted"><i class="feather icon-clock mr-25"></i>{{ $notif->created_at->translatedFormat('d M Y, H:i') }} ({{ $notif->created_at->diffForHumans() }})</small>
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('notifications.read', $notif->id) }}" class="btn btn-sm btn-primary">
                                    Lihat Detail <i class="feather icon-arrow-right ml-25"></i>
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="feather icon-inbox font-large-2 text-muted mb-1"></i>
                            <h5>Belum ada notifikasi</h5>
                            <p class="font-small-3">Semua pembaruan sistem akan muncul di sini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
            @if($notifications->hasPages())
                <div class="card-footer">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
