@extends('dashboard.layouts.main')

@section('container')
    <div class="p-10 lg:ml-64 mt-14 min-h-screen bg-white rounded-lg shadow-xs">

        <!-- Header -->
        <div class="mb-6 text-center lg:text-left">
            <h1 class="text-3xl font-bold text-heading mb-2">Scanner QR Code</h1>
            <p class="text-sm text-body">Arahkan kamera perangkat Anda ke QR Code Asset Tag untuk melacak status logistik barang.</p>
        </div>

        <!-- Layout Kamera Centered (Disederhanakan tanpa panel kanan AJAX) -->
        <div class="max-w-md mx-auto bg-white rounded-xl shadow-xs border border-default p-5 flex flex-col items-center justify-center">

            <!-- Bingkai Kotak Kamera -->
            <div class="w-full aspect-square rounded-lg overflow-hidden bg-neutral-secondary-dark flex items-center justify-center border-2 border-default-medium relative">
                <div id="reader" class="w-full"></div>
            </div>

            <!-- Tombol Kontrol Kamera -->
            <div class="mt-4 flex gap-3 w-full">
                <button id="start-btn" class="flex-1 text-white bg-brand hover:bg-brand-strong font-medium rounded-base text-sm px-4 py-2.5 shadow-xs transition cursor-pointer">
                    Mulai Kamera
                </button>
                <button id="stop-btn" class="flex-1 text-heading bg-neutral-secondary-medium hover:bg-neutral-secondary-strong font-medium rounded-base text-sm px-4 py-2.5 shadow-xs transition cursor-pointer hidden">
                    Matikan Kamera
                </button>
            </div>
        </div>

    </div>

    <!-- LIBRARY SCANNER -->
    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const html5QrCode = new Html5Qrcode("reader");
            const startBtn = document.getElementById('start-btn');
            const stopBtn = document.getElementById('stop-btn');

            const config = {
                fps: 15,
                aspectRatio: 1.0,
                qrbox: (viewfinderWidth, viewfinderHeight) => {
                    const minEdge = Math.min(viewfinderWidth, viewfinderHeight);
                    const qrboxSize = Math.floor(minEdge * 0.65);
                    return {
                        width: qrboxSize,
                        height: qrboxSize
                    };
                }
            };

            // FUNGSI UTAMA: Berhasil mendeteksi QR -> Langsung Redirect ke Route Laravel Result
            const onScanSuccess = (decodedText, decodedResult) => {
                if (html5QrCode.isScanning) {
                    html5QrCode.stop().then(() => {
                        // Hilangkan spasi tak terlihat di awal/akhir teks kode barang
                        let itemCode = decodedText.trim();

                        // Redirect langsung ke URL hasil sesuai format Route Web Anda
                        window.location.href = `/dashboard/scanner/result/${itemCode}`;
                    }).catch((err) => console.error("Gagal menghentikan kamera:", err));
                }
            };

            const startCamera = () => {
                html5QrCode.start(
                    { facingMode: "environment" },
                    config,
                    onScanSuccess
                ).then(() => {
                    startBtn.classList.add('hidden');
                    stopBtn.classList.remove('hidden');
                }).catch((err) => {
                    alert("Gagal mengakses kamera. Pastikan izin kamera telah disetujui.");
                    console.error(err);
                });
            };

            const stopCamera = () => {
                if (html5QrCode.isScanning) {
                    html5QrCode.stop().then(() => {
                        startBtn.classList.remove('hidden');
                        stopBtn.classList.add('hidden');
                    }).catch((err) => console.error(err));
                }
            };

            startBtn.addEventListener('click', startCamera);
            stopBtn.addEventListener('click', stopCamera);
        });
    </script>
@endsection
