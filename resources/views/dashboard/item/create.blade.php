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
                            {{ $title }}
                        </span>
                    </div>
                </li>
            </ol>
        </nav>

        <label class="block mb-2.5 text-sm font-medium text-heading" for="file">Import Excel <span class="text-xs font-light text-gray-500">*optional (XLSX, XLS, CSV (MAX. 2MB))</span></label>
        <form action="/items/import" method="POST" enctype="multipart/form-data" class="flex gap-2 w-full mx-auto lg:max-w-2xl lg:mx-0">
            @csrf

            <input class="cursor-pointer bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full shadow-xs placeholder:text-body" aria-describedby="file" id="file" name="file" type="file" accept=".xlsx, .xls, .csv">

            <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">Import</button>
        </form>
        @error('file')
            <p class="mt-2.5 text-sm text-fg-danger-strong">
                {{ $message }}
            </p>
        @enderror

        <div class="w-full mx-auto lg:max-w-2xl lg:mx-0 border-b pb-2 border-default my-4"></div>

        <form action="/dashboard/items" method="POST" class="w-full mx-auto lg:max-w-2xl lg:mx-0" enctype="multipart/form-data">
            @csrf
            <div class="mb-5">
                <label for="item_name" class="block mb-2.5 text-sm font-medium text-heading">Nama Barang</label>

                <input list="item_name_list" id="item_name" name="item_name" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base block w-full px-3 py-2.5 shadow-xs focus:outline-none focus:ring-1 focus:ring-brand focus:border-brand" required autofocus value="{{ old('item_name') }}"
                />

                <datalist id="item_name_list">
                    @foreach ($unique_names as $item)
                    <option value="{{ $item->item_name }}"></option>
                    @endforeach
                </datalist>
                @error('item_name')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="mb-5">
                <label for="brand" class="block mb-2.5 text-sm font-medium text-heading">Merk</label>

                <input list="brand_list" id="brand" name="brand" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base block w-full px-3 py-2.5 shadow-xs focus:outline-none focus:ring-1 focus:ring-brand focus:border-brand" required autofocus value="{{ old('brand') }}"
                />

                <datalist id="brand_list">
                    @foreach ($unique_brands as $item)
                    <option value="{{ $item->brand }}"></option>
                    @endforeach
                </datalist>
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
                        @if (old('category_id') == $category->id)
                            <option value="{{ $category->id }}" selected>{{ $category->category_name }}</option>
                        @else
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="my-5">
                <label for="image" class="block mb-2.5 text-sm font-medium text-heading">Gambar</label>
                <div class="flex items-center justify-center w-full">
                    <label for="image" class="flex flex-col items-center justify-center w-full h-64 bg-neutral-secondary-medium border border-dashed border-default-strong rounded-base cursor-pointer hover:bg-neutral-tertiary-medium">
                        <div class="flex flex-col items-center justify-center text-body pt-5 pb-6">
                            <img class="img-preview h-36 w-36 rounded object-cover  hidden">
                            <svg class="flex justify-center items-center w-8 h-8" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h3a3 3 0 0 0 0-6h-.025a5.56 5.56 0 0 0 .025-.5A5.5 5.5 0 0 0 7.207 9.021C7.137 9.017 7.071 9 7 9a4 4 0 1 0 0 8h2.167M12 19v-9m0 0-2 2m2-2 2 2"/></svg>
                            <p class="my-2 text-sm"><span class="font-semibold">Click to upload</span> or drag and drop</p>
                            <p class="text-xs">PNG, JPG, JPEG (MAX. 3MB)</p>
                        </div>
                        <input id="image" name="image" type="file" class="hidden" accept="image/png, image/jpg, image/jpeg" onchange="previewImage()" />
                    </label>
                    @error('image')
                        <p class="mt-2.5 text-sm text-fg-danger-strong">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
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
            const imgPreview = document.querySelector('.img-preview');
            const svgIcon = document.querySelector('label[for="image"] svg');
            if (image.files && image.files[0]) {
                imgPreview.style.display = 'block';

                if (svgIcon) svgIcon.classList.add('hidden');

                // data image
                const oFReader = new FileReader();
                oFReader.readAsDataURL(image.files[0]);

                oFReader.onload = function (oFREvent) {
                    imgPreview.src = oFREvent.target.result;
                }
            }
        }
    </script>
@endsection
