@extends('layouts.app')

@section('title', 'Ubah Jadwal')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Ubah Jadwal Piket</h2>
                </div>

                <form action="{{ route('admin.schedules.update', $schedule) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="school_class_id" class="block text-sm font-medium text-gray-700">Kelas</label>
                        <select name="school_class_id" id="school_class_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <option value="">Select class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ $schedule->school_class_id == $class->id ? 'selected' : '' }}>{{ $class->name }} ({{ $class->grade_level }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="student_id" class="block text-sm font-medium text-gray-700">Siswa</label>
                        <select name="student_id" id="student_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <option value="">Select student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ $schedule->student_id == $student->id ? 'selected' : '' }}>{{ $student->name }} ({{ optional($student->schoolClass)->name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="day" class="block text-sm font-medium text-gray-700">Hari</label>
                        <select name="day" id="day" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            @foreach($days as $day)
                                <option value="{{ $day }}" {{ $schedule->day == $day ? 'selected' : '' }}>{{ $day }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('admin.schedules.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Perbarui Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
