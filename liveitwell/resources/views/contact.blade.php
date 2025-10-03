@extends('layouts.app')
@section('title','Contact')
@section('content')
<h2 class="text-2xl font-bold mb-6">Contact us</h2>
<form action="{{ route('contact.send') }}" method="post" class="max-w-xl space-y-4">
@csrf
<div>
<label class="block text-sm">Name</label>
<input type="text" name="name" required class="w-full p-2 rounded bg-[#0b0f12] border border-gray-700">
</div>
<div>
<label class="block text-sm">Email</label>
<input type="email" name="email" required class="w-full p-2 rounded bg-[#0b0f12] border border-gray-700">
</div>
<div>
<label class="block text-sm">Message</label>
<textarea name="message" rows="5" required class="w-full p-2 rounded bg-[#0b0f12] border border-gray-700"></textarea>
</div>
<div>
<button type="submit" class="px-5 py-2 rounded" style="background:var(--accent); color:#101820">Send message</button>
</div>
</form>
@endsection