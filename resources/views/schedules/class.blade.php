@extends('layouts.app')

@section('title', 'Jadwal Kelas')

@section('content')
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Jadwal {{ $class->name }}</h2>
                <a href="{{ route('home') }}" class="text-blue-500 hover:text-blue-700">Kembali ke Daftar Kelas</a>
            </div>

            @php
                $hariIndonesia = [
                    'Monday' => 'Senin',
                    'Tuesday' => 'Selasa',
                    'Wednesday' => 'Rabu',
                    'Thursday' => 'Kamis',
                    'Friday' => 'Jumat',
                    'Saturday' => 'Sabtu',
                    'Sunday' => 'Minggu',
                ];

                $order = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                $schedules = collect($schedules)->sortBy(function ($value, $key) use ($order) {
                    return array_search($key, $order);
                });
            @endphp

            @foreach ($schedules as $day => $daySchedules)
                <div class="mb-6">
                    <h3 class="text-xl font-semibold text-gray-700 mb-3">{{ $hariIndonesia[$day] ?? $day }}</h3>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <ul class="space-y-2">
                            @foreach ($daySchedules as $schedule)
                                <li class="flex items-center space-x-2">
                                    <span class="text-gray-600">•</span>
                                    <span class="text-gray-800">{{ $schedule->student->name }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
