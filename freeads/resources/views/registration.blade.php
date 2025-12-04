<!-- @extends('layout') -->

<!-- @section('title', 'Registration') -->

@section('content')
<div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-md">
    <h2 class="text-2xl font-bold text-center mb-6">Create Account</h2>
    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Name</label>
            <input type="text" name="name" class="mt-1 block w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium">Email</label>
            <input type="email" name="email" class="mt-1 block w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium">Phone Number</label>
            <input type="text" name="phone_number" class="mt-1 block w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none"required>
        </div>
        <div>
            <label class="block text-sm font-medium">Password</label>
            <input type="password" name="password" class="mt-1 block w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none" >
        </div>
        <div>
            <label class="block text-sm font-medium">Confirm Password</label>
            <input type="password" name="password_confirmation" class="mt-1 block w-full px-3 py-2 border rounded-lg focus:ring focus:ring-blue-300 focus:outline-none">
        </div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Register</button>
    </form>
</div>
@endsection
