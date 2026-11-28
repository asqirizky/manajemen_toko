@extends('layouts.app')

@section('title', 'Dashboard · Kasir')

@section('content')
    <div class="mx-auto max-w-7xl">
        <div class="mb-6 flex flex-col gap-1">
            <h1 class="text-2xl font-semibold tracking-tight text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500">Ringkasan aktivitas penjualan hari ini.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-emerald-800/40 bg-emerald-700 p-5 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:scale-[1.02] hover:shadow-lg hover:shadow-emerald-900/20 active:scale-[0.99]">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-emerald-200">Pendapatan</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-white">Rp 4.250.000</p>
                <p class="mt-1 text-xs font-medium text-emerald-100">+12,5% dari kemarin</p>
            </div>

            <div class="rounded-xl border border-emerald-800/40 bg-emerald-700 p-5 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:scale-[1.02] hover:shadow-lg hover:shadow-emerald-900/20 active:scale-[0.99]">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-emerald-200">Transaksi</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-white">128</p>
                <p class="mt-1 text-xs font-medium text-emerald-100">+8,2% dari kemarin</p>
            </div>

            <div class="rounded-xl border border-emerald-800/40 bg-emerald-700 p-5 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:scale-[1.02] hover:shadow-lg hover:shadow-emerald-900/20 active:scale-[0.99]">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-emerald-200">Produk Terjual</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-white">342</p>
                <p class="mt-1 text-xs font-medium text-rose-200">-3,1% dari kemarin</p>
            </div>

            <div class="rounded-xl border border-emerald-800/40 bg-emerald-700 p-5 shadow-sm transition-all duration-300 ease-out hover:-translate-y-1 hover:scale-[1.02] hover:shadow-lg hover:shadow-emerald-900/20 active:scale-[0.99]">
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-emerald-200">Pelanggan</span>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/15 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6 0a4 4 0 10-3-6.93" />
                        </svg>
                    </span>
                </div>
                <p class="mt-4 text-2xl font-semibold tracking-tight text-white">56</p>
                <p class="mt-1 text-xs font-medium text-emerald-100">+4,7% dari kemarin</p>
            </div>
        </div>

        <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-5">
            <div class="rounded-xl border border-emerald-100 bg-white p-5 lg:col-span-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-gray-900">Penjualan Mingguan</h2>
                    <span class="text-xs text-gray-400">7 hari terakhir</span>
                </div>
                <div class="mt-6 flex h-48 items-end justify-between gap-2">
                    @foreach ([45, 62, 38, 74, 56, 88, 68] as $i => $height)
                        <div class="flex flex-1 flex-col items-center gap-2">
                            <div class="w-full rounded-t-md {{ $i === 5 ? 'bg-emerald-600' : 'bg-emerald-100' }}" style="height: {{ $height }}%"></div>
                            <span class="text-[11px] text-gray-400">{{ ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'][$i] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-xl border border-emerald-100 bg-white p-5 lg:col-span-2">
                <h2 class="text-sm font-semibold text-gray-900">Transaksi Terbaru</h2>
                <ul class="mt-4 divide-y divide-gray-100">
                    @foreach ([
                        ['kode' => 'TRX-1024', 'nama' => 'Kopi Susu', 'total' => 'Rp 25.000'],
                        ['kode' => 'TRX-1023', 'nama' => 'Roti Bakar', 'total' => 'Rp 18.000'],
                        ['kode' => 'TRX-1022', 'nama' => 'Es Teh Manis', 'total' => 'Rp 8.000'],
                        ['kode' => 'TRX-1021', 'nama' => 'Nasi Goreng', 'total' => 'Rp 22.000'],
                        ['kode' => 'TRX-1020', 'nama' => 'Air Mineral', 'total' => 'Rp 5.000'],
                    ] as $trx)
                        <li class="flex items-center justify-between py-3">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-gray-900">{{ $trx['nama'] }}</p>
                                <p class="text-xs text-gray-400">{{ $trx['kode'] }}</p>
                            </div>
                            <span class="text-sm font-medium text-gray-900">{{ $trx['total'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection
