@extends('layouts.admin')

@section('page_title', 'Tambah Demo Kelas')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl text-gray-800 font-bold tracking-tight">Tambah Demo</h2>
        </div>
        <a href="{{ route('admin.demo.index') }}" class="text-gray-500 hover:text-gray-700 transition">
            &larr; Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form action="{{ route('admin.demo.store') }}" method="POST">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label for="judul_demo" class="block text-sm font-medium text-gray-700">Judul Demo</label>
                    <input type="text" name="judul_demo" id="judul_demo" value="{{ old('judul_demo') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
                    @error('judul_demo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="link_video" class="block text-sm font-medium text-gray-700">Link Video YouTube (Optional)</label>
                    <input type="url" name="link_video" id="link_video" value="{{ old('link_video') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" placeholder="https://www.youtube.com/watch?v=...">
                    @error('link_video')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button type="submit" class="inline-flex justify-center rounded-md border border-transparent bg-blue-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
