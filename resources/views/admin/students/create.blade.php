@extends('layouts.app')

@section('title', 'Tambah Siswa')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">Tambah Siswa Baru</h2>
                </div>

                <form action="{{ route('admin.students.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>

                    <div class="mb-4">
                        <label for="student_number" class="block text-sm font-medium text-gray-700">Nomor Induk</label>
                        <input type="text" name="student_number" id="student_number" value="{{ old('student_number') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>

                    @php $preClass = request()->get('school_class_id'); @endphp
                    <div class="mb-4">
                        <label for="school_class_id" class="block text-sm font-medium text-gray-700">Kelas</label>
                        <select name="school_class_id" id="school_class_id" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50" {{ $preClass ? 'disabled' : '' }}>
                            <option value="">Pilih kelas</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ $preClass && $preClass == $class->id ? 'selected' : '' }}>{{ $class->name }} ({{ $class->grade_level }})</option>
                            @endforeach
                        </select>
                        @if($preClass)
                            {{-- include hidden input so disabled select value still submits --}}
                            <input type="hidden" name="school_class_id" value="{{ $preClass }}">
                        @endif
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('admin.students.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</a>
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Tambah Siswa</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
