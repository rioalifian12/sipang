@extends('dashboard.layouts.main')

@section('container')
    <div class="p-10 lg:ml-64 mt-14 min-h-screen bg-white rounded-lg shadow-xs">

        @if (@session()->has('success'))
            <div class="w-full md:flex md:justify-end">
                <div id="alert-3" class="flex w-full md:max-w-sm sm:items-center p-4 mb-4 text-sm text-fg-success-strong rounded-base bg-success-soft" role="alert">
                    <div class="ms-2 text-sm">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="ms-auto -mx-1.5 -my-1.5 rounded focus:ring-2 focus:ring-success-medium p-1.5 hover:bg-success-medium inline-flex items-center justify-center h-8 w-8" data-dismiss-target="#alert-3" aria-label="Close">
                        <svg class="w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/>
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        <h1 class="text-3xl font-bold text-heading mb-2">Data Barang</h1>

        <nav class="flex mb-10" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <div class="flex items-center space-x-1.5">
                        <a href="/dashboard" class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">Dashboard</a>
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

        <a href="/dashboard/items/create" class="inline-block text-white bg-success box-border border border-transparent hover:bg-success-strong focus:ring-4 focus:ring-success-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none mb-5">Tambah Barang</a>

        <div class="flex justify-between py-4">
            <label for="input-group-1" class="sr-only">Search</label>
            <div class="relative">
                <form action="/dashboard/items" method="GET">
                    <div class="absolute inset-y-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/></svg>
                    </div>
                    <div class="flex gap-2">
                        <input type="text" id="input-group-1" class="block w-full max-w-72 ps-9 pe-3 py-2 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"  name="search" placeholder="Search" value="{{ request('search') }}">

                        <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">Search</button>
                    </div>
                </form>
            </div>

            <div class="flex gap-2">
                <a href="/items/print-tag"
                    onclick="window.open(this.href, '_blank'); return false;"
                    class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">
                    Print Semua QR
                </a>
                <a href="/items/export" class="text-white bg-success box-border border border-transparent hover:bg-success-strong focus:ring-4 focus:ring-success-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">Export</a>
            </div>
        </div>


        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
            <table class="w-full text-sm text-center rtl:text-right text-body">
                <thead class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                    <tr>
                        <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                            #
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                            Gambar
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                            Nama Barang
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                            Merk
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                            Kode Barang
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                            Kategori
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                            Kondisi
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium text-heading whitespace-nowrap">
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                            <td scope="row" class="px-6 py-2">
                                {{ $loop->iteration }}
                            </td>
                            <td class="px-6 py-2">
                                <div class="flex justify-center items-center">
                                    <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('img/default-image.png') }}" alt="{{ $item->image }}" class="h-24 w-24 rounded object-cover my-2">
                                </div>
                            </td>
                            <td class="px-6 py-2 font-medium text-heading">
                                {{ $item->item_name }}
                            </td>
                            <td class="px-6 py-2">
                                {{ $item->brand }}
                            </td>
                            <td class="px-6 py-2">
                                {{ $item->item_code }}
                            </td>
                            <td class="px-6 py-2">
                                {{ $item->category->category_name }}
                            </td>
                            <td class="px-6 py-2">
                                @if($item->condition == 'bagus')
                                    <span class="bg-brand-softer text-fg-brand-strong text-xs font-medium px-1.5 py-0.5 rounded">Bagus</span>
                                @elseif($item->condition == 'rusak')
                                    <span class="bg-danger-soft text-fg-danger-strong text-xs font-medium px-1.5 py-0.5 rounded">Rusak</span>
                                @endif
                            </td>
                            <td class="px-6 py-2">
                                @if($item->status == 'tersedia')
                                    <span class="bg-brand-softer text-fg-brand-strong text-xs font-medium px-1.5 py-0.5 rounded">Tersedia</span>
                                @elseif($item->status == 'dipinjam')
                                    <span class="bg-warning-soft text-fg-warning-strong text-xs font-medium px-1.5 py-0.5 rounded">Dipinjam</span>
                                @elseif($item->status == 'diperbaiki')
                                    <span class="bg-danger-soft text-fg-danger-strong text-xs font-medium px-1.5 py-0.5 rounded">Diperbaiki</span>
                                @endif
                            </td>
                            <td class="px-6 py-2">
                                <div class="flex gap-2 justify-center">
                                    <a href="/dashboard/items/{{ $item->id }}" class="p-2 text-blue-600 hover:text-blue-700 hover:bg-blue-50 rounded-md" title="Edit Data">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                    </a>

                                    <a href="/dashboard/items/{{ $item->id }}/edit" class="p-2 text-amber-600 hover:text-amber-700 hover:bg-amber-50 rounded-md" title="Edit Data">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                        </svg>
                                    </a>

                                    <a href="/items/print-tag/{{ $item->id }}"
                                        onclick="window.open(this.href, '_blank'); return false;"
                                        class="p-2 text-green-600 hover:text-green-700 hover:bg-green-50 rounded-md">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                                        </svg>

                                    </a>

                                    <form action="/dashboard/items/{{ $item->id }}" method="POST" id="delete-form-{{ $item->id }}">
                                        @csrf
                                        @method('DELETE')

                                        <button data-modal-target="popup-modal-{{ $item->id }}" data-modal-toggle="popup-modal-{{ $item->id }}" class="p-2 text-red-600 hover:text-red-700 hover:bg-red-50 rounded-md cursor-pointer" type="button" title="Hapus Data">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                        </button>

                                        <div id="popup-modal-{{ $item->id }}" tabindex="-1" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                            <div class="relative p-4 w-full max-w-md max-h-full">
                                                <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                                                    <button type="button" class="absolute top-3 right-2.5 text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center cursor-pointer" data-modal-hide="popup-modal-{{ $item->id }}">
                                                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6"/></svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                    <div class="p-4 md:p-5 text-center">
                                                        <svg class="mx-auto mb-4 text-fg-disabled w-12 h-12" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 13V8m0 8h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                                                        <h3 class="mb-6 text-body">Apakah anda yakin akan menghapus data <strong>{{ $item->item_name }}</strong>?</h3>
                                                        <div class="flex items-center space-x-4 justify-center">
                                                            <button type="submit" class="text-white bg-danger box-border border border-transparent hover:bg-danger-strong focus:ring-4 focus:ring-danger-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">
                                                                Yakin
                                                            </button>
                                                            <button data-modal-hide="popup-modal-{{ $item->id }}" type="button" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">Tidak</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="m-4">
            {{ $items->links() }}
        </div>
    </div>
@endsection
