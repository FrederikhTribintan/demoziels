@extends($layout)

@section('page_title', 'Notifikasi')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Semua Notifikasi</h2>
        
        @if($notifications->count() > 0)
        <form action="{{ route('notifications.readAll') }}" method="POST">
            @csrf
            <button type="submit" class="text-sm font-medium text-blue-600 hover:text-blue-800 flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                Tandai Semua Telah Dibaca
            </button>
        </form>
        @endif
    </div>

    @if($notifications->count() > 0)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <ul class="divide-y divide-gray-100">
                @foreach($notifications as $notification)
                    <li class="p-5 {{ empty($notification->read_at) ? 'bg-blue-50/50' : 'hover:bg-gray-50' }} transition-colors relative">
                        <div class="flex items-start">
                            <!-- Icon -->
                            <div class="flex-shrink-0 mt-1">
                                @if($notification->type === 'payment_uploaded')
                                    <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-[#F99920]">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                    </div>
                                @else
                                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Content -->
                            <div class="ml-4 flex-1">
                                <p class="text-sm font-medium {{ empty($notification->read_at) ? 'text-gray-900' : 'text-gray-600' }}">
                                    {{ $notification->data['message'] ?? 'Pemberitahuan baru' }}
                                </p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                            
                            <!-- Action button -->
                            <div class="ml-4 flex-shrink-0 flex items-center">
                                @if(empty($notification->read_at))
                                    <span class="w-2.5 h-2.5 bg-blue-600 rounded-full mr-3" title="New"></span>
                                @endif
                                
                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1.5 bg-white border border-gray-200 text-xs font-semibold text-gray-700 rounded-lg hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 transition-shadow shadow-sm">
                                        Lihat Detail
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        
        <!-- Pagination -->
        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <h3 class="text-sm font-medium text-gray-900">Tidak Ada Notifikasi</h3>
            <p class="mt-1 text-sm text-gray-500">Saat ini Anda tidak memiliki pemberitahuan baru.</p>
        </div>
    @endif
</div>
@endsection
