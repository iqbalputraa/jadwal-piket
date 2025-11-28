@extends('layouts.app')

@section('title', isset($class) ? 'Edit Class' : 'Create Class')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        {{ isset($class) ? 'Edit Class' : 'Create New Class' }}
                    </h2>
                </div>

                <form action="{{ isset($class) ? route('admin.classes.update', $class) : route('admin.classes.store') }}"
                      method="POST">
                    @csrf
                    @if(isset($class))
                        @method('PUT')
                    @endif

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Class Name</label>
                        <input type="text" name="name" id="name"
                               value="{{ isset($class) ? $class->name : old('name') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="grade_level" class="block text-sm font-medium text-gray-700">Grade Level</label>
                        <input type="text" name="grade_level" id="grade_level"
                               value="{{ isset($class) ? $class->grade_level : old('grade_level') }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50"
                               required>
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('admin.classes.index') }}"
                           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
                        <button type="submit"
                                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            {{ isset($class) ? 'Update Class' : 'Create Class' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
