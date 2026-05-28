@extends('dashboard.layouts.main')

@section('container')
    <div class="p-10 lg:ml-64 mt-14 min-h-screen bg-white rounded-lg shadow-xs">

        <h1 class="text-3xl font-bold text-heading mb-2">{{ $title }}</h1>

        <nav class="flex mb-10" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <div class="flex items-center space-x-1.5">
                        <a href="/dashboard" class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">Dashboard</a>
                        <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
                    </div>
                </li>
                <li>
                    <div class="flex items-center space-x-1.5">
                        <a href="/dashboard/loans" class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">Peminjaman</a>
                        <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center space-x-1.5">
                        <span class="inline-flex items-center text-sm font-semibold text-fg-brand">
                            {{ $title }}
                        </span>
                    </div>
                </li>
            </ol>
        </nav>

        <form action="/dashboard/loans/{{ $loan->id }}" method="POST" class="w-full mx-auto lg:max-w-2xl lg:mx-0" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @if ($loan->status == 'pending')
            <div class="mb-5">
                <label for="status" class="block mb-2.5 text-sm font-medium text-heading">Status</label>
                <select id="status" name="status" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                    <option value="disetujui" {{ old('status', $loan->status) == 'disetujui' ? 'selected' : '' }}>
                        Disetujui
                    </option>

                    <option value="ditolak" {{ old('status', $loan->status) == 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>

                @error('status')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
                </select>
            </div>
            @else
            <div class="mb-5">
                <label for="return_date" class="block mb-2.5 text-sm font-medium text-heading">Tanggal Pengembalian</label>
                <div class="relative">
                    <div class="absolute inset-y-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://w3.org" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z"/></svg>
                    </div>
                    <input datepicker datepicker-buttons datepicker-autoselect-today datepicker-autohide datepicker-format="yyyy-mm-dd" id="return_date" name="return_date" type="text" class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 shadow-xs placeholder:text-body" placeholder="Pilih tanggal" required value="{{ old('return_date', now()->format('Y-m-d')) }}" readonly>
                    @error('return_date')
                        <p class="mt-2.5 text-sm text-fg-danger-strong">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div class="mb-5">
                <label for="status" class="block mb-2.5 text-sm font-medium text-heading">Status</label>
                <select id="status" name="status" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                    <option value="selesai" {{ old('status', $loan->status) == 'selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>
                </select>

                @error('status')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
                </select>
            </div>

            @foreach ($loan_detail as $detail)
            <div class="mb-5">
                <label for="return_condition" class="block mb-2.5 text-sm font-medium text-heading">Kondisi : {{ $detail->item->item_name }}</label>
                <input type="hidden" name="item_id[]" value="{{ $detail->item_id }}">
                <select id="return_condition[]" name="return_condition[]" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                    <option>Pilih Opsi</option>
                    <option value="bagus" {{ old('return_condition', $detail->return_condition) == 'bagus' ? 'selected' : '' }}>
                        Bagus
                    </option>
                    <option value="rusak" {{ old('return_condition', $detail->return_condition) == 'rusak' ? 'selected' : '' }}>
                        Rusak
                    </option>
                </select>

                @error('return_condition')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
                </select>
            </div>
            @endforeach
            @endif


            <div class="flex gap-3">
                <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">Simpan</button>

                <a href="/dashboard/loans" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Kembali</a>
            </div>
        </form>
    </div>
@endsection
