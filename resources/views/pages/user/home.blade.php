<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Library App - Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <style>
        .hero-section {
            background-image: url('wdesktop wallpaper.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            width: 100%;
            min-height: 100vh; /* Full layar */
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>

<body class="bg-gray-100">
    <!-- Navbar -->
   
    
<x-user.navbar/>
    <!-- Hero Section -->
    <main>
        <section class="hero-section">
            <div class="bg-white/80 p-6 rounded-lg flex flex-col md:flex-row justify-between items-center gap-8 lg:gap-24 max-w-5xl w-full mx-4">
                <!-- Gambar Buku -->
                <div class="hidden md:block md:w-fit md:rounded md:overflow-hidden">
                    <img 
                        src="https://png.pngtree.com/png-clipart/20250513/original/pngtree-open-book-png-sticker-stationery-vintage-illustration-png-image_20953619.png"
                        alt="Open Book"
                        class="w-32 md:w-48 lg:w-60 object-contain"
                    >
                </div>

                <!-- Teks Welcome -->
                <div class="flex flex-col items-center gap-2 md:items-start text-center md:text-left">
                    <h1 class="font-semibold text-xl md:text-2xl lg:text-3xl">WELCOME TO LIBRARY APP</h1>
                    <p class="text-sm md:text-base">Choose the best books you want to read in here.</p>
                    <button
                        class="px-4 py-2 mt-3 bg-gray-800 rounded text-sm font-medium text-white hover:bg-gray-700 transition">
                        Check Our Books
                    </button>
                </div>
            </div>
        </section>
    </main>

    <!-- Section Buku Terbaru -->
<section class="py-12 bg-gray-50" id="books">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold mb-6">Buku Terbaru</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-white shadow rounded-lg p-4">
                <img src="aot.jpg" class="w-full h-100 object-cover rounded" alt="Buku 1">
                <h3 class="mt-3 font-semibold">Attack On Titan</h3>
                <p class="text-sm text-gray-600">Hajime Isayama</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4">
                <img src="1pis.jpg" class="w-full h-100 object-cover rounded" alt="Buku 2">
                <h3 class="mt-3 font-semibold">One Piece</h3>
                <p class="text-sm text-gray-600">Eiichiro Oda</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4">
                <img src="gembokbiru.jpg" class="w-full h-100 object-cover rounded" alt="Buku 3">
                <h3 class="mt-3 font-semibold">Blue Lock</h3>
                <p class="text-sm text-gray-600">Muneyuki Kaneshiro</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4">
                <img src="doraemon.jpg" class="w-full h-100 object-cover rounded" alt="Buku 4">
                <h3 class="mt-3 font-semibold">Doraemon</h3>
                <p class="text-sm text-gray-600">Fujiko Fujio</p>
            </div>
        </div>
    </div>
</section>

<!-- Section Kategori -->
<section class="py-12 bg-white" id="categories">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold mb-6">Kategori Buku</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div class="bg-gray-100 p-6 shadow rounded-lg text-center">
                <p class="font-semibold">Novel</p>
            </div>
            <div class="bg-gray-100 p-6 shadow rounded-lg text-center">
                <p class="font-semibold">Non-Fiksi</p>
            </div>
            <div class="bg-gray-100 p-6 shadow rounded-lg text-center">
                <p class="font-semibold">Sejarah</p>
            </div>
            <div class="bg-gray-100 p-6 shadow rounded-lg text-center">
                <p class="font-semibold">Teknologi</p>
            </div>
        </div>
    </div>
</section>
<x-user.footer />
<!-- Footer -->
<!-- <footer class="bg-gray-800 text-white py-6">
    <div class="max-w-6xl mx-auto px-4 text-center">
        <p>&copy; 2025 Library App. All rights reserved.</p>
    </div>
</footer> -->


    <!-- Script Toggle Menu -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navButton = document.getElementById('navButton');
            const navMenu = document.getElementById('navMenu');

            navButton.addEventListener('click', () => {
                navMenu.classList.toggle('hidden');
                navMenu.classList.toggle('flex');
            });
        });
    </script>
</body>

</html>