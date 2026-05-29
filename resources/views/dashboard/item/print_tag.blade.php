<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }} | {{ $title }}</title>

        <!-- Styles / Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <style>
            @media print {
                @page {
                    margin: 0.5cm;
                }
                .sticker-card {
                    page-break-inside: avoid;
                    break-inside: avoid;
                }
                body {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
            }
        </style>

        <div class=" min-h-screen bg-white rounded-lg shadow-xs print:ml-0 print:mt-0 print:p-0 print:bg-transparent">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 max-w-5xl mx-auto print:grid-cols-2 print:gap-4 print:max-w-full">
                @foreach($items as $item)
                    <div class="sticker-card w-full block border border-default-medium rounded-xl overflow-hidden bg-white shadow-xs max-w-xs text-center">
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
                        <div class="bg-brand px-3 py-2.5 border-t border-default shadow-inner print:bg-brand">
                            <div class="text-lg font-bold text-white tracking-widest">{{ $item->item_code }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </body>

    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.46.0/dist/apexcharts.min.js"></script>

    <script>
        window.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                window.print();
                window.close();
            }, 500);
        });
    </script>
</html>
