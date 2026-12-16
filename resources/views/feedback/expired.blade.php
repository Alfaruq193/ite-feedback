@extends('layouts.public')

@section('title', 'Kode QR Kedaluwarsa — CPM IT Feedback')

@section('content')
<div class="relative z-10 rounded-[24px] border border-stone-200/80 bg-white px-6 py-8 text-center shadow-[0_20px_55px_-30px_rgba(28,25,23,0.28)] sm:px-9">
    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl bg-[#FBF5E6] text-[#9E701B]">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
    </div>

    <h1 class="mt-3.5 text-xl font-semibold tracking-tight text-[#1C1917]">Kode QR Tidak Aktif</h1>
    <p class="mx-auto mt-1.5 max-w-[340px] text-xs leading-5 text-stone-500">
        Kode QR sudah kedaluwarsa. Silakan minta kode QR terbaru ke tim IT.
    </p>
</div>
@endsection
