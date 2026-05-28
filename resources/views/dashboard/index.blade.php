@extends('dashboard.layouts.main')

@section('container')
<div class="p-10 lg:ml-64 mt-14 min-h-screen bg-white rounded-lg shadow-xs">

    <h1 class="text-3xl font-bold text-neutral-900 mb-2">{{ $title }}</h1>

    <nav class="flex mb-10" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
            <li aria-current="page">
                <div class="flex items-center space-x-1.5">
                    <span class="inline-flex items-center text-sm font-semibold text-fg-brand">
                        {{ $title }}
                    </span>
                    <svg class="w-3.5 h-3.5 rtl:rotate-180 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
                </div>
            </li>
        </ol>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
        @can('admin')
        <div class="bg-neutral-primary-soft block p-6 border border-default rounded-base shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <h5 class="text-md font-medium tracking-tight text-fg-muted">User</h5>
            </div>
            <p class="text-4xl font-bold text-heading leading-10 mb-4">{{ $users }}</p>
            <a href="/dashboard/users" class="inline-flex items-center text-md font-medium text-brand hover:text-brand-strong">
                Detail
            </a>
        </div>

        <div class="bg-neutral-primary-soft block p-6 border border-default rounded-base shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <h5 class="text-md font-medium tracking-tight text-fg-muted">Barang</h5>
            </div>
            <p class="text-4xl font-bold text-heading leading-10 mb-4">{{ $items }}</p>
            <a href="/dashboard/items" class="inline-flex items-center text-md font-medium text-brand hover:text-brand-strong">
                Detail
            </a>
        </div>

        <div class="bg-neutral-primary-soft block p-6 border border-default rounded-base shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <h5 class="text-md font-medium tracking-tight text-fg-muted">Kategori</h5>
            </div>
            <p class="text-4xl font-bold text-heading leading-10 mb-4">{{ $categories }}</p>
            <a href="/dashboard/categories" class="inline-flex items-center text-md font-medium text-brand hover:text-brand-strong">
                Detail
            </a>
        </div>
        @endcan

        <div class="bg-neutral-primary-soft block p-6 border border-default rounded-base shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <h5 class="text-md font-medium tracking-tight text-fg-muted">Peminjaman</h5>
            </div>
            <p class="text-4xl font-bold text-heading leading-10 mb-4">{{ $loans }}</p>
            <a href="/dashboard/loans" class="inline-flex items-center text-md font-medium text-brand hover:text-brand-strong">
                Detail
            </a>
        </div>
    </div>

    @can('admin')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-4">
        <div class="bg-neutral-primary-soft border border-default rounded-2xl shadow-xs p-6">
            <div class="mb-6">
                <h5 class="text-xl font-semibold text-heading">
                    Status Peminjaman
                </h5>
                <p class="text-sm text-fg-muted">
                    Statistik status peminjaman
                </p>
            </div>
            <div class="h-80 flex items-center justify-center">
                <canvas id="statusLoanChart"></canvas>
            </div>
        </div>

        <div class="bg-neutral-primary-soft border border-default rounded-2xl shadow-xs p-6">
            <div class="mb-6">
                <h5 class="text-xl font-semibold text-heading">
                    Kondisi Barang
                </h5>
                <p class="text-sm text-fg-muted">
                    Statistik kondisi barang
                </p>
            </div>
            <div class="h-80 flex items-center justify-center">
                <canvas id="conditionChart"></canvas>
            </div>
        </div>

        <div class="bg-neutral-primary-soft border border-default rounded-2xl shadow-xs p-6">
            <div class="mb-6">
                <h5 class="text-xl font-semibold text-heading">
                    Status Barang
                </h5>
                <p class="text-sm text-fg-muted">
                    Statistik status barang
                </p>
            </div>
            <div class="h-80 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
    @endcan
</div>

<script type="module">
    const statusLoanChart = document.getElementById('statusLoanChart');
    const conditionChart = document.getElementById('conditionChart');
    const statusChart = document.getElementById('statusChart');

    new Chart(statusLoanChart, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Disetujui', 'Ditolak', 'Selesai'],
            datasets: [{
                data: [
                    {{ $pendingLoans }},
                    {{ $approvedLoans }},
                    {{ $rejectedLoans }},
                    {{ $completedLoans }}
                ],
                backgroundColor: [
                    '#FACA15',
                    '#3F83F8',
                    '#E02424',
                    '#0E9F6E'
                ],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    new Chart(conditionChart, {
        type: 'pie',
        data: {
            labels: ['Bagus', 'Rusak'],
            datasets: [{
                data: [
                    {{ $goodItems }},
                    {{ $damagedItems }}
                ],
                backgroundColor: [
                    '#3F83F8',
                    '#E02424'
                ],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    new Chart(statusChart, {
        type: 'doughnut',
        data: {
            labels: ['Tersedia', 'Dipinjam', 'Diperbaiki'],
            datasets: [{
                data: [
                    {{ $availableItems }},
                    {{ $borrowedItems }},
                    {{ $repairedItems }}
                ],
                backgroundColor: [
                    '#3F83F8',
                    '#FACA15',
                    '#E02424'
                ],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>

@endsection
