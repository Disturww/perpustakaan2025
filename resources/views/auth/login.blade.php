<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Library App - Login</title>

    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link 
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" 
        rel="stylesheet" 
    />
</head>
<body class="bg-gray-100 font-[Poppins]">
    <main class="px-6 md:px-64 lg:px-[32rem]">
        <section class="flex justify-center items-center min-h-screen">
            <div class="w-full bg-white border border-gray-200 rounded-lg shadow-md py-6 px-4">
                <h1 class="text-center font-semibold text-lg">Library App - Login</h1>
                <hr class="my-3 w-full bg-gray-100" />

                <form action="#" method="POST" class="mt-4">
                    <div class="flex flex-col gap-3">
                        <!-- Username -->
                        <div class="flex flex-col gap-2">
                            <label for="username" class="font-medium text-sm">Username</label>
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                placeholder="Username"
                                class="px-3 py-2 border border-gray-300 rounded text-sm placeholder-gray-400
                                       focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500
                                       invalid:border-red-500 invalid:text-red-600 focus:invalid:border-red-500
                                       focus:invalid:ring-red-600"
                            />
                        </div>

                        <!-- Password -->
                        <div class="flex flex-col gap-2">
                            <label for="password" class="font-medium text-sm">Password</label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="Password"
                                class="px-3 py-2 border border-gray-300 rounded text-sm placeholder-gray-400
                                       focus:outline-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500
                                       invalid:border-red-500 invalid:text-red-600 focus:invalid:border-red-500
                                       focus:invalid:ring-red-600"
                            />
                        </div>

                        <!-- Button + Link -->
                        <div class="flex flex-col gap-3 mt-2">
                            <button
                                type="submit"
                                class="px-3 py-2 bg-gray-800 rounded text-sm text-white font-medium
                                       block w-full transition-all duration-300 hover:bg-gray-900"
                            >
                                Login
                            </button>
                            <p class="text-sm text-center">
                                Don't have an account?
                                <a href="#" class="text-blue-500 underline">Register here</a>
                            </p>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>
</body>
</html>