<div class="ml-10 p-6"> {{-- ml-64 = margin-left 16rem, sesuaikan dengan lebar sidebar --}}
    <div class="flex flex-col gap-1 mb-6">
        <h1 class="font-semibold md:text-lg">Dashboard</h1>
        <div class="flex items-center gap-1">
            <p class="text-xs text-gray-400 md:text-sm">Admin</p>
            <p class="text-xs text-gray-400 md:text-sm">/</p>
            <p class="text-xs text-gray-400 md:text-sm">Dashboard</p>
        </div>
    </div>

    <!-- Cards -->
   <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Card 1 -->
        <div class="bg-white shadow rounded-md p-4 w-100">
            <h2 class="font-semibold text-sm md:text-base">Total Books</h2>
            <div class="border-t my-2"></div>
            <p class="text-3xl font-semibold md:text-4xl">10</p>
        </div>

        <!-- Card 2 -->
        <div class="bg-white shadow rounded-md p-4">
            <h2 class="font-semibold text-sm md:text-base">Total Members</h2>
            <div class="border-t my-2"></div>
            <p class="text-3xl font-semibold md:text-4xl">100</p>
        </div>

        <!-- Card 3 -->
        <div class="bg-white shadow rounded-md p-4">
            <h2 class="font-semibold text-sm md:text-base">Books Borrowed</h2>
            <div class="border-t my-2"></div>
            <p class="text-3xl font-semibold md:text-4xl">5</p>
        </div>
    </div>
</div>

<script>
    setTimeout(() => {
        const alertElement = document.getElementsByClassName('alert')[0];
        if (alertElement) {
            alertElement.style.display = 'none';
        }
    }, 3000);
</script>