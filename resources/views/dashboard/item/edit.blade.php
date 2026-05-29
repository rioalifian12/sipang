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
                        <a href="/dashboard/items" class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">Barang</a>
                        <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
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

        <form action="/dashboard/items/{{ $item->id }}" method="POST" class="w-full mx-auto lg:max-w-2xl lg:mx-0" enctype="multipart/form-data">
            @csrf

            @method('PUT')
            <div class="mb-5">
                <label for="item_name" class="block mb-2.5 text-sm font-medium text-heading">Nama Barang</label>
                <input type="text" id="item_name" name="item_name" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" required autofocus value="{{ old('item_name', $item->item_name) }}" />
                @error('item_name')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="mb-5">
                <label for="brand" class="block mb-2.5 text-sm font-medium text-heading">Merk</label>
                <input type="text" id="brand" name="brand" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" required autofocus value="{{ old('brand', $item->brand) }}" />
                @error('brand')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="mb-5">
                <label for="category_id" class="block mb-2.5 text-sm font-medium text-heading">Kategori</label>
                <select id="category_id" name="category_id" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                    @foreach ($categories as $category)
                        @if (old('category_id', $item->category_id) == $category->id)
                            <option value="{{ $category->id }}" selected>{{ $category->category_name }}</option>
                        @else
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="mb-5">
                <label for="condition" class="block mb-2.5 text-sm font-medium text-heading">Kondisi</label>
                <select id="condition" name="condition" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                    <option value="bagus" {{ old('condition', $item->condition) == 'bagus' ? 'selected' : '' }}>
                        Bagus
                    </option>
                    <option value="rusak" {{ old('condition', $item->condition) == 'rusak' ? 'selected' : '' }}>
                        Rusak
                    </option>

                </select>

                @error('condition')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
                </select>
            </div>
            <div class="mb-5">
                <label for="status" class="block mb-2.5 text-sm font-medium text-heading">Status</label>
                <select id="status" name="status" class="block w-full px-3 py-2.5 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body">
                    <option value="tersedia" {{ old('status', $item->status) == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="dipinjam" {{ old('status', $item->status) == 'dipinjam' ? 'selected' : '' }}>
                        Dipinjam
                    </option>

                    <option value="diperbaiki" {{ old('status', $item->status) == 'diperbaiki' ? 'selected' : '' }}>
                        Diperbaiki
                    </option>
                </select>

                @error('condition')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
                </select>
            </div>
            <div class="my-5">
                {{-- <label for="image" class="block mb-2.5 text-sm font-medium text-heading">Gambar</label> --}}
                <div class="flex items-center justify-center w-full">
                    <label for="image" class="flex flex-col items-center justify-center w-full h-64 bg-neutral-secondary-medium border border-dashed border-default-strong rounded-base cursor-pointer hover:bg-neutral-tertiary-medium">
                        <div class="flex flex-col items-center justify-center text-body pt-5 pb-6">
                            <input type="hidden" name="oldImage" value="{{ $item->image }}">
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" class="img-preview h-36 w-36 rounded object-cover">
                            @else
                                <img src="{{ asset('img/default-image.png') }}" class="img-preview h-36 w-36 rounded object-cover">
                            @endif
                            {{-- <svg class="flex justify-center items-center w-8 h-8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h3a3 3 0 0 0 0-6h-.025a5.56 5.56 0 0 0 .025-.5A5.5 5.5 0 0 0 7.207 9.021C7.137 9.017 7.071 9 7 9a4 4 0 1 0 0 8h2.167M12 19v-9m0 0-2 2m2-2 2 2"/></svg> --}}
                            <p class="my-2 text-sm"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                            <p class="text-xs">PNG, JPG, JPEG (MAX. 3MB)</p>
                        </div>
                        <input id="image" name="image" type="file" class="hidden" accept="image/png, image/jpg, image/jpeg" onchange="previewImage()" />
                    </label>
                </div>
                @error('image')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="flex gap-3">
                <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">Simpan</button>

                <a href="/dashboard/items" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Kembali</a>
            </div>
        </form>
    </div>

    <script>
        // Preview image di form
        function previewImage() {
            const image = document.querySelector('#image');
            const imgPreview = document.querySelector('.img-preview')

            imgPreview.style.display = 'block';

            // data gambar
            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function (oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        }
    </script>
@endsection
