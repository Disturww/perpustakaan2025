@extends('layouts.app')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">User Settings</h1>
    <p>Halo, {{ Auth::user()->firstname }} {{ Auth::user()->lastname }}</p>
    <p>Email: {{ Auth::user()->email }}</p>
</div>
@endsection
