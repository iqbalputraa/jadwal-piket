@extends('layouts.app')

@section('title', 'Ubah Siswa')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Ubah Siswa</h2>
                </div>

                <form action="{{ route('admin.students.update', $student) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>

                    <div class="mb-4">
                        <label for="student_number" class="block text-sm font-medium text-gray-700">Nomor Induk</label>
                        <input type="text" name="student_number" id="student_number" value="{{ old('student_number', $student->student_number) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>

                    <div class="mb-4">
                        <label for="school_class_id" class="block text-sm font-medium text-gray-700">Kelas</label>
                        <select name="school_class_id" id="school_class_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <option value="">Pilih kelas</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ $student->school_class_id == $class->id ? 'selected' : '' }}>{{ $class->name }} ({{ $class->grade_level }})</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Add redirect_class_id if editing from class page --}}
                    @if(request()->has('redirect_class_id'))
                        <input type="hidden" name="redirect_class_id" value="{{ request('redirect_class_id') }}">
                    @endif

                    <div class="flex justify-between">
                        @if(request()->has('redirect_class_id'))
                            <a href="{{ route('admin.classes.show', request('redirect_class_id')) }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                        @else
                            <a href="{{ route('admin.students.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                        @endif
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Perbarui Siswa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
