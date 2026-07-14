@extends('layouts.gymove')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

</div>

<!-- Recent Activity / Info -->
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Sistem</h3>
    <p class="text-gray-600 text-sm leading-relaxed">
        Selamat datang di Dashboard Admin! Anda masuk sebagai <strong>{{ str_replace('_', ' ', Auth::user()->role) }}</strong>.
        @if(Auth::user()->role === 'operator')
            Silakan gunakan menu di sebelah kiri untuk mengelola data penduduk, mengatur template surat, atau memproses antrean surat masuk.
        @else
            Silakan pantau pengeluaran surat dan
        @endif
    </p>
</div>
@endsection
