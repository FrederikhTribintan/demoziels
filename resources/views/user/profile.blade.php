@extends('layouts.user')

@section('page_title', 'Profile')

@section('content')
<div class="max-w-4xl max-w-[800px] mx-auto" x-data="{ isEditing: {{ $errors->any() ? 'true' : 'false' }} }">
    
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 px-10 py-10 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-blue-300"></div>

        <h2 class="text-3xl font-semibold text-gray-800 mb-8 pb-4 border-b border-gray-200 uppercase tracking-wide">Profile</h2>
        
        <!-- View Mode -->
        <div x-show="!isEditing" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100">
                <div class="text-sm font-medium text-gray-500">Full name</div>
                <div class="md:col-span-2 text-sm font-semibold text-gray-900">{{ $user->name }}</div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100">
                <div class="text-sm font-medium text-gray-500">Email address</div>
                <div class="md:col-span-2 text-sm font-semibold text-gray-900">{{ $user->email }}</div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100">
                <div class="text-sm font-medium text-gray-500">Password</div>
                <div class="md:col-span-2 text-sm font-semibold text-gray-900">********</div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100">
                <div class="text-sm font-medium text-gray-500">Nomor Handphone</div>
                <div class="md:col-span-2 text-sm font-semibold text-gray-900">{{ $user->no_hp ?? '-' }}</div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100">
                <div class="text-sm font-medium text-gray-500">Tanggal lahir</div>
                <div class="md:col-span-2 text-sm font-semibold text-gray-900">
                    {{ $user->tanggal_lahir ? date('d/m/Y', strtotime($user->tanggal_lahir)) : '-' }}
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100">
                <div class="text-sm font-medium text-gray-500">Gender</div>
                <div class="md:col-span-2 text-sm font-semibold text-gray-900">{{ $user->gender ?? '-' }}</div>
            </div>

            <div class="mt-12 flex justify-center">
                <button type="button" @click="isEditing = true" class="text-blue-600 font-bold hover:text-blue-800 uppercase tracking-widest text-sm focus:outline-none hover:underline transition-colors mt-4 pb-8">
                    UPDATE
                </button>
            </div>
        </div>

        <!-- Edit Mode -->
        <div x-show="isEditing" x-cloak class="space-y-6">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100 items-center">
                    <label class="text-sm font-medium text-gray-500">Full name</label>
                    <div class="md:col-span-2">
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full text-sm font-medium text-gray-900 border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 bg-gray-50">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100 items-center">
                    <label class="text-sm font-medium text-gray-500">Email address</label>
                    <div class="md:col-span-2">
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full text-sm font-medium text-gray-900 border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 bg-gray-50">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100 items-center">
                    <label class="text-sm font-medium text-gray-500">Password</label>
                    <div class="md:col-span-2">
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah..." class="w-full text-sm font-medium text-gray-900 border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 bg-gray-50">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100 items-center">
                    <label class="text-sm font-medium text-gray-500">Nomor Handphone</label>
                    <div class="md:col-span-2">
                        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full text-sm font-medium text-gray-900 border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 bg-gray-50">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100 items-center">
                    <label class="text-sm font-medium text-gray-500">Tanggal lahir</label>
                    <div class="md:col-span-2">
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir ? explode(' ', $user->tanggal_lahir)[0] : '') }}" class="w-full text-sm font-medium text-gray-900 border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 bg-gray-50">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pb-4 border-b border-gray-100 items-center">
                    <label class="text-sm font-medium text-gray-500">Gender</label>
                    <div class="md:col-span-2">
                        <select name="gender" class="w-full text-sm font-medium text-gray-900 border-gray-300 rounded shadow-sm focus:border-blue-500 focus:ring-blue-500 px-3 py-2 bg-gray-50">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-Laki" {{ old('gender', $user->gender) == 'Laki-Laki' ? 'selected' : '' }}>Laki-Laki</option>
                            <option value="Perempuan" {{ old('gender', $user->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="mt-8 flex justify-center space-x-3 pb-8">
                    <button type="submit" class="bg-blue-600 text-white font-bold py-2.5 px-8 rounded hover:bg-blue-700 transition uppercase tracking-widest text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        SAVE
                    </button>
                    <button type="button" @click="isEditing = false" class="bg-gray-100 text-gray-600 border border-gray-300 font-bold py-2.5 px-8 rounded hover:bg-gray-200 transition uppercase tracking-widest text-sm shadow-sm focus:outline-none">
                        CANCEL
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
