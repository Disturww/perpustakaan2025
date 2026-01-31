@extends('layouts.admin')

@section('title', 'Library App - Books')

@section('content')
<main class="p-6 bg-gray-50 min-h-screen w-[180vh]">
    
        <div>
            <h1 class="font-semibold text-lg text-gray-800">Category</h1>
            <div class="flex items-center gap-1 text-xs text-gray-500 mt-1">
                <span>Admin</span>
                <span>/</span>
                <span>Category</span>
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

        <div class="grid grid-cols-1 gap-y-6 lg:grid-cols-2 lg:gap-x-8 h-full">
            <!-- Form Create -->
            <div class="w-full border border-gray-200 rounded-md h-full lg:order-2">
                <div class="px-4 py-4 h-full flex flex-col">
                    <h2 class="font-medium text-base text-gray-700">Create Category Form</h2>
                    <hr class="my-2 border-gray-300">
                    <form action="{{ route('admin.category.store') }}" method="POST" class="flex flex-col gap-4 flex-1">
                        @csrf
                        <div class="flex flex-col gap-2">
                            <label class="text-sm font-medium text-gray-600">Name</label>
                            <input type="text" name="category_name" placeholder="Category Name"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-gray-400" />
                            @error('category_name')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-2 flex-1">
                            <label class="text-sm font-medium text-gray-600">Description</label>
                            <textarea name="category_description" placeholder="Category Description"
                                class="w-full h-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-gray-400 resize-none"></textarea>
                            @error('category_description')
                                <span class="text-sm text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                        <button type="submit"
                            class="px-4 py-2 bg-gray-800 rounded-md text-sm text-white font-medium w-full hover:bg-gray-900 transition-colors">
                            Create
                        </button>
                    </form>
                </div>
            </div>

            <!-- Table Category -->
            <div class="w-full border border-gray-200 rounded-md h-full lg:order-1">
                <div class="px-4 py-4 h-full flex flex-col">
                    <h2 class="font-medium text-base text-gray-700">Category Table</h2>
                    <hr class="my-2 border-gray-300">
                    <div class="overflow-x-auto flex-1">
                        <table class="w-full border-collapse border border-gray-200 text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-2 border border-gray-200 text-left">No</th>
                                    <th class="px-4 py-2 border border-gray-200 text-left">Name</th>
                                    <th class="px-4 py-2 border border-gray-200 text-left">Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr class="cursor-pointer hover:bg-gray-100 border-b border-gray-200"
                                        onclick="document.getElementById('categoryDetailModal-{{ $category->category_id }}').showModal()">
                                        <td class="px-4 py-2 border-r border-gray-200">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-2 border-r border-gray-200">{{ $category->category_name }}</td>
                                        <td class="px-4 py-2">{{ $category->category_description }}</td>
                                    </tr>

                                    <!-- Modal -->
                                    <dialog id="categoryDetailModal-{{ $category->category_id }}" class="modal">
                                        <div class="modal-box bg-white rounded px-4 py-4">
                                            <div class="flex items-center justify-between">
                                                <h3 class="font-medium text-lg">Update Category Form</h3>
                                                <form method="dialog">
                                                    <button>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            class="lucide lucide-x text-gray-700 hover:text-gray-900 transition-colors">
                                                            <path d="M18 6 6 18" />
                                                            <path d="m6 6 12 12" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                            <hr class="my-2 border-gray-300">

                                            <!-- Form Update -->
                                            <form action="{{ route('admin.category.update', ['category_id' => $category->category_id]) }}"
                                                method="POST" class="flex flex-col gap-y-4">
                                                @csrf
                                                @method('PATCH')
                                                <div class="flex flex-col gap-2">
                                                    <label class="text-sm font-medium text-gray-600">Name</label>
                                                    <input type="text" name="category_name"
                                                        value="{{ $category->category_name }}"
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-gray-400" />
                                                    @error('category_name')
                                                        <span class="text-sm text-red-600">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="flex flex-col gap-2">
                                                    <label class="text-sm font-medium text-gray-600">Description</label>
                                                    <textarea name="category_description"
                                                        class="w-full h-24 px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-gray-400 resize-none">{{ $category->category_description }}</textarea>
                                                    @error('category_description')
                                                        <span class="text-sm text-red-600">{{ $message }}</span>
                                                    @enderror
                                                </div>

                                                <!-- Tombol Update -->
                                                <button type="submit"
                                                    class="w-full px-3 py-2 bg-gray-600 rounded-md text-sm text-white font-medium hover:bg-blue-700 transition-colors">
                                                    Update
                                                </button>
                                            </form>

                                            <!-- Tombol Delete (Terpisah di Bawah) -->
                                            <form action="{{ route('admin.category.delete', ['category_id' => $category->category_id]) }}"
                                                method="POST" class="mt-3">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-full px-3 py-2 bg-red-600 rounded-md text-sm text-white font-medium hover:bg-red-700 transition-colors">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </dialog>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-4">
                            {{ $categories->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

 <livewire:admin.author.category />

<script>
    setTimeout(() => {
        const alertElement = document.getElementsByClassName('alert')[0];
        if (alertElement) {
            alertElement.style.display = 'none';
        }
    }, 3000);
</script>
@endsection