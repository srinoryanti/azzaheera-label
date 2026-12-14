@extends('layouts.admin')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Chat Pembeli</h1>
        <p class="page-subtitle">Percakapan antara toko dengan pembeli.</p>
    </div>
</div>
<div class="breadcrumb-spark"><a href="{{ route('admin.index') }}">Dashboard</a> / Chat Pembeli</div>
<div class="card" id="chat-list" data-channel="admin-chats" data-refresh-url="{{ route('admin.chats.refresh') }}" data-realtime="{{ config('broadcasting.default') === 'pusher' && config('broadcasting.connections.pusher.key') ? '1' : '0' }}" data-pusher-key="{{ config('broadcasting.connections.pusher.key') }}" data-pusher-cluster="{{ config('broadcasting.connections.pusher.options.cluster') ?? 'mt1' }}">
    <div class="card-header"><h2 class="card-title">Daftar Percakapan</h2></div>
    <div class="table-responsive">
        <table class="table-spark">
            <thead>
                <tr>
                    <th>Pembeli</th>
                    <th>Produk / Subjek</th>
                    <th>Pesan Terakhir</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="chat-list-items">
                @include('admin.chats-rows')
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
@vite('resources/js/chat.js')
@endpush
