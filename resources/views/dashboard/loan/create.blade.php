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
                        <a href="/dashboard/loans" class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">Peminjaman</a>
                        <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://w3.org" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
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

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">

            <div class="w-full">
                <h2 class="text-xl font-semibold text-heading mb-4 border-b pb-2 border-default">Form Input Peminjaman</h2>
                <form action="/dashboard/loans" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-5">
                        <label for="loan_date" class="block mb-2.5 text-sm font-medium text-heading">Tanggal Peminjaman</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://w3.org" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z"/></svg>
                            </div>
                            <input datepicker datepicker-buttons datepicker-autoselect-today datepicker-autohide datepicker-format="yyyy-mm-dd" id="loan_date" name="loan_date" type="text" class="block w-full ps-9 pe-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand px-3 shadow-xs placeholder:text-body" placeholder="Pilih tanggal" required value="{{ old('loan_date', now()->format('Y-m-d')) }}">
                            @error('loan_date')
                                <p class="mt-2.5 text-sm text-fg-danger-strong">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="flex justify-between items-end mb-2.5">
                            <label class="block text-sm font-medium text-heading">
                                Nama Barang
                            </label>

                            <button type="button" id="add-item" class="text-white bg-brand hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium rounded-md p-2 cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </button>
                        </div>

                        <div id="item-wrapper" class="space-y-3">
                            <div class="item-group flex gap-2 items-center">
                                <select name="item_id[]" class="item-select block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs mb-1 cursor-pointer">
                                    <option>Pilih Barang</option>
                                    @foreach ($items as $item)
                                        @if ($item->status === 'tersedia')
                                            <option value="{{ $item->id }}">
                                                {{ $item->category->category_name }} - {{ $item->item_name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('item_id')
                                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                                        {{ $message }}
                                    </p>
                                @enderror

                                <button type="button" class="remove-item text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-danger-medium shadow-xs font-medium rounded-md p-2 cursor-pointer hidden">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">Simpan</button>
                        <a href="/dashboard/loans" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Kembali</a>
                    </div>
                </form>
            </div>

            <div class="w-full">
                <h2 class="text-xl font-semibold text-heading mb-4 border-b pb-2 border-default">Daftar Barang Tersedia</h2>
                <div class="flex justify-between py-4">
                    <label for="input-group-1" class="sr-only">Search</label>
                    <div class="relative">
                        <form action="/dashboard/loans/create" method="GET">
                            <div class="absolute inset-y-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                            </div>
                            <div class="flex gap-2">
                                <input type="text" id="input-group-1" class="block w-full max-w-72 ps-9 pe-3 py-2 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"  name="search" placeholder="Search" value="{{ request('search') }}">

                                <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">Search</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                    <table class="w-full text-sm text-center rtl:text-right text-body">
                        <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">Nama Barang</th>
                                <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">Merk</th>
                                <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">Kode Barang</th>
                                <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">Kategori</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($items as $item)
                                @if ($item->status === 'tersedia')
                                    <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                                        <td class="px-6 py-2 font-medium text-heading">{{ $item->item_name }}</td>
                                        <td class="px-6 py-2">{{ $item->brand }}</td>
                                        <td class="px-6 py-2">{{ $item->item_code }}</td>
                                        <td class="px-6 py-2">{{ $item->category->category_name }}</td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-4 text-center text-body">Tidak ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            const wrapper = document.getElementById("item-wrapper");
            const addButton = document.getElementById("add-item");

            function updateOptions() {

                let selectedValues = [];

                document.querySelectorAll(".item-select").forEach(select => {
                    if (select.value) {
                        selectedValues.push(select.value);
                    }
                });

                document.querySelectorAll(".item-select").forEach(currentSelect => {

                    const currentValue = currentSelect.value;

                    currentSelect.querySelectorAll("option").forEach(option => {

                        if (option.value === "") return;

                        if (
                            selectedValues.includes(option.value) &&
                            option.value !== currentValue
                        ) {
                            option.hidden = true;
                        } else {
                            option.hidden = false;
                        }
                    });
                });
            }

            addButton.addEventListener("click", function () {

                const firstGroup = document.querySelector(".item-group");
                const newGroup = firstGroup.cloneNode(true);

                const select = newGroup.querySelector("select");
                select.value = "";

                const removeButton = newGroup.querySelector(".remove-item");
                removeButton.classList.remove("hidden");

                wrapper.appendChild(newGroup);

                updateOptions();
            });

            wrapper.addEventListener("change", function (e) {
                if (e.target.classList.contains("item-select")) {
                    updateOptions();
                }
            });

            wrapper.addEventListener("click", function (e) {

                if (e.target.classList.contains("remove-item")) {

                    e.target.closest(".item-group").remove();

                    updateOptions();
                }
            });

            updateOptions();
        });
    </script>
@endsection
