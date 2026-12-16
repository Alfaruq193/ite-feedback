@extends('layouts.public')

@section('title', 'Terima Kasih — CPM IT Feedback')

@section('content')
<div class="relative z-10 rounded-[24px] border border-stone-200/80 bg-white px-6 py-8 text-center shadow-[0_20px_55px_-30px_rgba(28,25,23,0.28)] sm:px-9">
    <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-600">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
        </svg>
    </div>

    <h1 class="mt-3.5 text-xl font-semibold tracking-tight text-[#1C1917]">Terima Kasih!</h1>
    <p class="mx-auto mt-1.5 max-w-[340px] text-xs leading-5 text-stone-500">
        Feedback perbaikan IT Anda telah berhasil disimpan. Masukan Anda membantu kami meningkatkan kualitas layanan IT.
    </p>

    <div class="my-4 flex items-center gap-3 text-[10px] font-medium tracking-[0.12em] text-stone-400 uppercase">
        <span class="h-px flex-1 bg-stone-200"></span>
        Feedback Tercatat
        <span class="h-px flex-1 bg-stone-200"></span>
    </div>

    <p class="text-[11px] text-stone-400">
        Anda dapat menutup halaman ini sekarang.
    </p>
</div>
@endsection
