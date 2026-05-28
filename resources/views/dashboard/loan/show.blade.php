@extends('dashboard.layouts.main')

@section('container')
    <div class="p-10 lg:ml-64 mt-14 min-h-screen bg-white rounded-lg shadow-xs">

        <h1 class="text-3xl font-bold text-heading mb-2">Detail Peminjaman</h1>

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
                        <a href="/dashboard/loans" class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">Peminjaman</a>
                        <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://w3.org" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center space-x-1.5">
                        <span class="inline-flex items-center text-sm font-semibold text-fg-brand">
                            {{ $title ?? 'Info Detail' }}
                        </span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="w-full mx-auto lg:max-w-4xl lg:mx-0">
            <h2 class="text-xl font-semibold text-heading mb-4 border-b pb-2 border-default">
                Peminjaman Nomor: <span class="text-brand">{{ $loan->loan_code }}</span>
            </h2>

            <p class="text-sm text-heading font-medium mb-3">Informasi Penanggung Jawab :</p>
            <table class="text-sm text-body mb-6 border-separate border-spacing-y-2">
                <tr>
                    <td class="pr-4 font-medium text-heading w-24">Nama</td>
                    <td>: {{ $loan->user->name }}</td>
                </tr>
                <tr>
                    <td class="pr-4 font-medium text-heading">NIP</td>
                    <td>: {{ $loan->user->nip }}</td>
                </tr>
                <tr>
                    <td class="pr-4 font-medium text-heading">Email</td>
                    <td>: {{ $loan->user->email }}</td>
                </tr>
                <tr>
                    <td class="pr-4 font-medium text-heading">Tanggal</td>
                    <td>: {{ $loan->loan_date }}</td>
                </tr>
            </table>

            <p class="text-sm text-body mb-4">Mengajukan daftar peminjaman barang sebagai berikut :</p>

            <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                <table class="w-full text-sm text-center rtl:text-right text-body">
                    <thead class="bg-neutral-secondary-soft text-heading border-b border-default text-sm">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-semibold w-12">#</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Kode Barang</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Kategori</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Nama Barang</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Kondisi Pinjam</th>
                            <th scope="col" class="px-6 py-3 font-semibold">Kondisi Kembali</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($loanDetail as $detail)
                            <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default hover:bg-neutral-secondary-medium/20 transition-colors">
                                <td class="px-6 py-4 font-medium">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 font-mono font-semibold text-heading">{{ $detail->item->item_code }}</td>
                                <td class="px-6 py-4">{{ $detail->item->category->category_name }}</td>
                                <td class="px-6 py-4 text-heading font-medium">{{ $detail->item->item_name }}</td>
                                <td class="px-6 py-4">
                                    <span class="bg-brand-soft text-fg-brand-strong text-xs font-medium px-1.5 py-0.5 rounded">{{ ucfirst($detail->loan_condition) }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($detail->return_condition === 'bagus')
                                        <span class="bg-brand-soft text-fg-brand-strong text-xs font-medium px-1.5 py-0.5 rounded">Bagus</span>
                                    @elseif($detail->return_condition === 'rusak')
                                        <span class="bg-danger-soft text-fg-danger-strong text-xs font-medium px-1.5 py-0.5 rounded">Rusak</span>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-body">
                                    Tidak ada data rincian barang untuk peminjaman ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                <a href="/dashboard/loans" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Kembali</a>
            </div>

        </div>
    </div>
@endsection
