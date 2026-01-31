<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initia
l-scale=1.0">



<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Library App - Register</title>
@vite('resources/css/app.css')
<link rel="preconnect" href="https://fonts.googleapis.co
m">
<link rel="preconnect" href="https://fonts.gstatic.com" c
rossorigin>
<link
href="https://fonts.googleapis.com/css2?family=Poppin
s:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;
0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&d
isplay=swap"
rel="stylesheet">
</head>
<body class="bg-gray-100">
<main class="px-6 md:px-64 lg:px-[32rem]">

<section class="flex justify-center items-center min-
h-screen">

<div class="py-6 px-4 bg-white rounded-lg border
border-gray-200 w-full shadow-md">
<h1 class="text-center font-semibold">Library
App - Register</h1>
<hr class="my-3 w-full bg-gray-100">
<form action="#" method="POST" class="mt-4">
<div class="flex flex-col gap-3">
<div class="flex flex-col gap-2">
<label class="font-medium text-s
m">First Name</label>
<input type="text" name="usernam
e" placeholder="First Name"
class="px-3 py-2 border borde
r-gray-300 rounded text-sm placeholder-gray-400 focus:outline
-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 in
valid:border-red-500 invalid:text-red-600 focus:invalid:borde
r-red-500 focus:invalid:ring-red-600" /></div>

<div class="flex flex-col gap-3">
<div class="flex flex-col gap-2">
<label class="font-medium text-s
m">Last Name</label>
<input type="text" name="usernam
e" placeholder="Last Name"
class="px-3 py-2 border borde
r-gray-300 rounded text-sm placeholder-gray-400 focus:outline
-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 in
valid:border-red-500 invalid:text-red-600 focus:invalid:borde
r-red-500 focus:invalid:ring-red-600" /></div>

<div class="flex flex-col gap-3">
<div class="flex flex-col gap-2">
<label class="font-medium text-s
m">Username</label>
<input type="text" name="usernam
e" placeholder="Username"
class="px-3 py-2 border borde
r-gray-300 rounded text-sm placeholder-gray-400 focus:outline
-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 in
valid:border-red-500 invalid:text-red-600 focus:invalid:borde
r-red-500 focus:invalid:ring-red-600" /></div>

<div class="flex flex-col gap-3">
<div class="flex flex-col gap-2">
<label class="font-medium text-s
m">Email</label>
<input type="text" name="usernam
e" placeholder="Email"
class="px-3 py-2 border borde
r-gray-300 rounded text-sm placeholder-gray-400 focus:outline
-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 in
valid:border-red-500 invalid:text-red-600 focus:invalid:borde
r-red-500 focus:invalid:ring-red-600" /></div>




<div class="flex flex-col gap-2">
<label class="font-medium text-s
m">Password</label>
<input type="password" name="pass
word" placeholder="Password"
class="px-3 py-2 border borde
r-gray-300 rounded text-sm placeholder-gray-400 focus:outline
-none focus:border-sky-500 focus:ring-1 focus:ring-sky-500 in
valid:border-red-500 invalid:text-red-600 focus:invalid:borde
r-red-500 focus:invalid:ring-red-600" />
</div>

<div class="flex flex-col gap-3 mt-
2">

<button
class="px-3 py-2 bg-gray-800
rounded text-sm text-white font-medium block w-full transitio
n-all duration-300">Register</button>
<p class="text-sm text-center">Do
n't have account?

<a href="login" class="text-blue-
500 underline">Login here</a>

</p>
</div>
</div>
</form>
</div>
</section>
</main>
</body>
</html>
