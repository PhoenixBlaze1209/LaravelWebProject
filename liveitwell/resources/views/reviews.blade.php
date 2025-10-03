@extends('layouts.app')
@section('title','Reviews')
@section('content')
<h2 class="text-2xl font-bold mb-6">What customers say</h2>
<div class="space-y-4">
@foreach($reviews as $r)
<div class="bg-[#0f1720] p-4 rounded">
<div class="flex items-center justify-between">
<div class="font-semibold">{{ $r['name'] }}</div>
<div class="text-yellow-400">{{ str_repeat('★', $r['rating']) }}</div>
</div>
<p class="text-gray-300 mt-2">{{ $r['text'] }}</p>
</div>
@endforeach
</div>
@endsection