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
                        <a href="/dashboard/categories" class="inline-flex items-center text-sm font-medium text-body hover:text-fg-brand">Kategori</a>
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

        <form action="/categories/{{ $category->id }}" method="POST" class="w-full mx-auto lg:max-w-2xl lg:mx-0">
            @csrf

            @method('PUT')
            <div class="mb-5">
                <label for="category_name" class="block mb-2.5 text-sm font-medium text-heading">Nama Kategori</label>
                <input type="text" id="category_name" name="category_name" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" required autofocus value="{{ old('category_name', $category->category_name) }}" />
                @error('category_name')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="mb-5">
                <label for="category_code" class="block mb-2.5 text-sm font-medium text-heading">Kode Kategori</label>
                <input type="text" id="category_code" name="category_code" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" required autofocus value="{{ old('category_code', $category->category_code) }}" />
                @error('category_code')
                    <p class="mt-2.5 text-sm text-fg-danger-strong">
                        {{ $message }}
                    </p>
                @enderror
            </div>
            <div class="flex gap-3">
                <button type="submit" class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none cursor-pointer">Simpan</button>

                <a href="/categories" class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Kembali</a>
            </div>

        </form>
    </div>
@endsection
