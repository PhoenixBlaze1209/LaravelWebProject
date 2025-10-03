@extends('layouts.app')
@section('title','Products')
@section('content')
<h2 class="text-2xl font-bold mb-6">Products</h2>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
@foreach($products as $p)
<div class="bg-[#0f1720] p-4 rounded transform hover:-translate-y-1 transition">
<img src="{{ $p['image'] }}" alt="{{ $p['title'] }}" class="w-full h-44 object-cover rounded">
<h3 class="mt-3 font-semibold">{{ $p['title'] }}</h3>
<p class="text-sm text-gray-300">{{ $p['desc'] }}</p>
<div class="mt-3 flex items-center justify-between">
<div class="font-bold">{{ $p['price'] }}</div>
<button class="px-3 py-1 rounded font-medium" style="background:var(--accent); color:#101820">Add to cart</button>
</div>
</div>
@endforeach
</div>
@endsection