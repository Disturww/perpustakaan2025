@extends('layouts.admin')

@section('title', 'Library App - Books')

@section('content')
<main class="p-6 bg-gray-50 min-h-screen w-[180vh]">
    <!-- GANTI max-w jadi w-full -->
    <div class="w-full px-6 flex flex-col gap-4">
        <div>
            <h1 class="font-semibold text-lg text-gray-800">Shelf</h1>
            <div class="flex items-center gap-1 text-xs text-gray-500 mt-1">
                <span>Admin</span>
                <span>/</span>
                <span>Shelf</span>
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

        <livewire:admin.author.shelf />

        <div class="mt-4">
            {{ $shelfs->links() }}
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
