@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-8">Dashboard Admin</h1>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <!-- Stats Cards -->
            <div class="bg-blue-100 rounded-lg p-6">
                <h3 class="text-gray-700 text-sm font-semibold mb-2">Total Kelas</h3>
                <p class="text-3xl font-bold text-blue-600">{{ $total_classes }}</p>
            </div>

            <div class="bg-green-100 rounded-lg p-6">
                <h3 class="text-gray-700 text-sm font-semibold mb-2">Total Siswa</h3>
                <p class="text-3xl font-bold text-green-600">{{ $total_students }}</p>
            </div>

            <div class="bg-yellow-100 rounded-lg p-6">
                <h3 class="text-gray-700 text-sm font-semibold mb-2">Total Jadwal</h3>
                <p class="text-3xl font-bold text-yellow-600">{{ $total_schedules }}</p>
            </div>

            <div class="bg-purple-100 rounded-lg p-6">
                <h3 class="text-gray-700 text-sm font-semibold mb-2">Total Admin</h3>
                <p class="text-3xl font-bold text-purple-600">{{ $total_admins }}</p>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4">Manajemen Data</h2>
                <ul class="space-y-2">
                    <li><a href="{{ route('admin.classes.index') }}" class="text-blue-500 hover:underline">→ Kelola Kelas</a></li>
                    <li><a href="{{ route('admin.students.index') }}" class="text-blue-500 hover:underline">→ Kelola Siswa</a></li>
                    <li><a href="{{ route('admin.users.index') }}" class="text-blue-500 hover:underline">→ Kelola User/Admin</a></li>
                </ul>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4">Informasi Sistem</h2>
                <ul class="space-y-2">
                    <li class="text-sm text-gray-600">User yang Login: <strong>{{ auth()->user()->name }}</strong></li>
                    <li class="text-sm text-gray-600">Email: <strong>{{ auth()->user()->email }}</strong></li>
                    <li class="text-sm text-gray-600">Role: <strong>{{ ucfirst(auth()->user()->role) }}</strong></li>
                </ul>
            </div>
        </div>
    </div>
@endsection
