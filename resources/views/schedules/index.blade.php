@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Jadwal Kelas</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($classes as $class)
                    <a href="{{ route('class.schedule', $class) }}"
                       class="block p-6 bg-gray-50 rounded-lg shadow hover:shadow-md transition-shadow">
                        <h3 class="text-xl font-semibold text-gray-700">{{ $class->name }}</h3>
                        <p class="text-gray-600">Tingkat: {{ $class->grade_level }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
