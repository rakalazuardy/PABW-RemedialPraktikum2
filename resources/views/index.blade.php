@extends('layouts.main')

@include('partials.navbar')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <div class="bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Selamat Datang 👋
        </h1>

        <p class="text-gray-600 mb-6">
            Sistem Pelaporan & Monitoring Bencana
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 border rounded-lg hover:shadow transition">
                <h3 class="font-semibold mb-2">📍 Lokasi Sensor</h3>
                <p class="text-sm text-gray-600">
                    Pantau lokasi sensor aktif secara real-time.
                </p>
            </div>

            <div class="p-6 border rounded-lg hover:shadow transition">
                <h3 class="font-semibold mb-2">📝 Laporan Bencana</h3>
                <p class="text-sm text-gray-600">
                    Buat & kelola laporan bencana dengan bukti foto.
                </p>
            </div>

            <div class="p-6 border rounded-lg hover:shadow transition">
                <h3 class="font-semibold mb-2">👤 Profil</h3>
                <p class="text-sm text-gray-600">
                    Kelola akun & data pribadi Anda.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
