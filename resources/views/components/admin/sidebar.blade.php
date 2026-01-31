<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Library')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">

    <div class="flex">
        <!-- Sidebar -->
        <nav id="sidebar"
             class="bg-white border-r border-r-gray-200 text-black w-64 lg:w-65 space-y-1 py-6 px-10 min-h-screen">
            <a href="{{ route('admin.dashboard') }}"
               class="text-sm flex items-center gap-3 px-4 py-4 rounded transition hover:bg-gray-200">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.author') }}"
               class="text-sm flex items-center gap-3 px-4 py-4 rounded transition hover:bg-gray-200">
                <i class="fas fa-user-alt"></i>
                <span>Author</span>
            </a>

            <a href="{{ route('admin.publisher') }}"
               class="text-sm flex items-center gap-3 px-4 py-4 rounded transition hover:bg-gray-200">
                <i class="fas fa-building"></i>
                <span>Publisher</span>
            </a>

            <a href="{{ route('admin.shelf') }}"
               class="text-sm flex items-center gap-3 px-4 py-4 rounded transition hover:bg-gray-200">
                <i class="fas fa-archive"></i>
                <span>Shelf</span>
            </a>

            <a href="{{ route('admin.category') }}"
               class="text-sm flex items-center gap-3 px-4 py-4 rounded transition hover:bg-gray-200">
                <i class="fas fa-tags"></i>
                <span>Category</span>
            </a>

            <a href="/admin/book"
               class="text-sm flex items-center gap-3 px-4 py-4 rounded transition hover:bg-gray-200">
                <i class="fas fa-book"></i>
                <span>Book</span>
            </a>

            <a href="/admin/borrowing"
               class="text-sm flex items-center gap-3 px-4 py-4 rounded transition hover:bg-gray-200">
                <i class="fas fa-handshake"></i>
                <span>Borrowing</span>
            </a>
        </nav>

        <!-- Content -->
        <main class="">
            @yield('content')
        </main>