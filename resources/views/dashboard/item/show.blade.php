@extends('dashboard.layouts.main')

@section('container')
    <div class="p-10 lg:ml-64 mt-14 min-h-screen bg-white rounded-lg shadow-xs">

        <h1 class="text-3xl font-bold text-heading mb-2">{{ $title }}</h1>

        <nav class="flex mb-10" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <div class="flex items-center space-x-1.5">
                        <a href="/dashboard" class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">Dashboard</a>
                        <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://w3.org" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
                    </div>
                </li>
                <li>
                    <div class="flex items-center space-x-1.5">
                        <a href="/dashboard/items" class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">Barang</a>
                        <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://w3.org" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center space-x-1.5">
                        <span class="inline-flex items-center text-sm font-semibold text-fg-brand">
                            {{ $item->item_name }}
                        </span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="w-full mx-auto lg:mx-0">
            <h2 class="text-xl font-semibold text-heading mb-6 border-b pb-2 border-default">
                Kode Barang: <span class="text-brand">{{ $item->item_code }}</span>
            </h2>

            <div class="flex flex-col lg:flex-row gap-8 mb-10 items-start">

                <div class="w-full lg:w-1/5 flex justify-center items-start">
                    <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('img/default-image.png') }}" alt="{{ $item->item_name }}" class="w-full max-w-xs h-auto rounded-lg shadow-sm border border-default object-cover aspect-square">
                </div>

                <div class="w-full lg:w-2/5 flex flex-col justify-between">
                    <div>
                        <p class="text-sm text-heading font-semibold mb-3 text-neutral-tertiary-strong uppercase tracking-wider">Spesifikasi Barang :</p>
                        <table class="text-sm text-body w-full border-separate border-spacing-y-3">
                            <tr class="border-b border-default">
                                <td class="font-medium text-heading w-32">Nama Barang</td>
                                <td>: {{ $item->item_name }}</td>
                            </tr>
                            <tr>
                                <td class="font-medium text-heading">Merk</td>
                                <td>: {{ $item->brand ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td class="font-medium text-heading">Kategori</td>
                                <td>: {{ $item->category->category_name }}</td>
                            </tr>
                            <tr>
                                <td class="font-medium text-heading">Kondisi</td>
                                <td>:
                                    @if($item->condition == 'bagus')
                                        <span class="bg-brand-softer text-fg-brand-strong text-xs font-medium px-1.5 py-0.5 rounded">Bagus</span>
                                    @elseif($item->condition == 'rusak')
                                        <span class="bg-danger-soft text-fg-danger-strong text-xs font-medium px-1.5 py-0.5 rounded">Rusak</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="font-medium text-heading">Status</td>
                                <td>:
                                    @if($item->status == 'tersedia')
                                        <span class="bg-brand-softer text-fg-brand-strong text-xs font-medium px-1.5 py-0.5 rounded">Tersedia</span>
                                    @elseif($item->status == 'dipinjam')
                                        <span class="bg-warning-soft text-fg-warning-strong text-xs font-medium px-1.5 py-0.5 rounded">Dipinjam</span>
                                    @elseif($item->status == 'diperbaiki')
                                        <span class="bg-danger-soft text-fg-danger-strong text-xs font-medium px-1.5 py-0.5 rounded">Diperbaiki</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="w-full lg:w-2/5 pt-6 lg:pt-0 border-t border-dashed lg:border-t-0 lg:border-l lg:pl-8 border-default-medium flex flex-col items-center lg:items-start">
                    <p class="text-xs text-heading font-semibold mb-3 uppercase tracking-wider text-neutral-tertiary-strong self-start">Asset Tag QR Code :</p>

                    <div class="w-full block border border-default-medium rounded-xl overflow-hidden bg-white shadow-xs max-w-xs text-center">

                        <div class="bg-white p-3 flex items-center justify-between gap-4">
                            <div class="p-1 flex items-center justify-center shrink-0">
                                {!! QrCode::size(100)->errorCorrection('H')->generate($item->item_code) !!}
                            </div>

                            <div class="w-full text-center flex flex-col justify-center items-center gap-2">
                                <span class="text-sm font-bold text-neutral-tertiary-strong uppercase block">Property Of</span>
                                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="h-14 max-w-full object-contain block mx-auto">
                                <span class="text-xs text-heading block font-medium">Tracked by SIPANG</span>
                            </div>
                        </div>

                        <div class="bg-brand px-3 py-2.5 border-t border-default shadow-inner">
                            <div class="text-lg font-bold text-white tracking-widest">{{ $item->item_code }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-4 border-t border-default flex gap-3">
                <a href="/dashboard/items" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Kembali</a>
            </div>
        </div>
    </div>
@endsection
