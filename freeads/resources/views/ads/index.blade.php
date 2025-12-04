@extends('layout')

@section('content')
<div class="max-w-4xl mx-auto mt-10">
    <a href="{{ route('ads.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg mb-4 inline-block">Add Ad</a>
    
    @if(session('success'))
        <p class="text-green-600">{{ session('success') }}</p>
    @endif

    <table class="w-full border">
        <thead>
            <tr>
                <th class="border px-2 py-1">Title</th>
                <th class="border px-2 py-1">Price</th>
                <th class="border px-2 py-1">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ads as $ad)
                <tr>
                    <td class="border px-2 py-1">{{ $ad->title }}</td>
                    <td class="border px-2 py-1">{{ $ad->price }}</td>
                    <td class="border px-2 py-1">
                        <a href="{{ route('ads.edit', $ad) }}" class="text-blue-600">Edit</a>
                        <form action="{{ route('ads.destroy', $ad) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $ads->links() }}
</div>
@endsection
