@extends('layouts.admin')

@section('title', 'Library App - Books')

@section('content')

<main class="p-6 bg-gray-50 min-h-screen w-[180vh]">
    <div class="max-w-screen-xl mx-auto flex flex-col gap-4">
        <div>
            <h1 class="font-semibold text-lg text-gray-800">Publisher</h1>
            <div class="flex items-center gap-1 text-xs text-gray-500 mt-1">
                <span>Admin</span>
                <span>/</span>
                <span>Publisher</span>
            </div>
        </div>

        @if (session('success'))
            <div class="flex alert items-center gap-2 bg-green-100 border border-green-400 rounded-md p-3">
                <span class="text-green-600 font-medium text-sm">{{ session('success') }}</span>
            </div>
        @elseif (session('error'))
            <div class="flex alert items-center gap-2 bg-red-100 border border-red-400 rounded-md p-3">
                <span class="text-red-600 font-medium text-sm">{{ session('error') }}</span>
            </div>
        @endif

        <livewire:admin.author.publisher />

        <div class="grid grid-cols-1 gap-y-6 lg:grid-cols-2 lg:gap-x-8 h-full">
            
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    setTimeout(() => {
        const alertElement = document.getElementsByClassName('alert')[0];
        if (alertElement) {
            alertElement.style.display = 'none';
        }
    }, 3000);
</script>

@endsection