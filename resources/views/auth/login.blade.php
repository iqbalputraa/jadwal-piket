@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
    <div class="max-w-md mx-auto mt-10">
        <div class="bg-white shadow-md rounded-lg overflow-hidden p-6">
            <h2 class="text-2xl font-bold mb-4">Login Admin</h2>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    @error('email')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                    <input id="password" name="password" type="password" required
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    @error('password')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <div>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="remember" class="form-checkbox"> <span class="ml-2 text-sm">Ingat saya</span>
                        </label>
                    </div>

                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Masuk</button>
                </div>
            </form>
        </div>
    </div>
@endsection
