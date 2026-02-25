@extends('layouts.auth-layout') 
@section('content') 
<h2 class="text-2xl font-bold text-white mb-4 text-center">Set Semula Kata Laluan PMO</h2> 
<form method="POST" action="{{ route('password.update.pmo') }}"> 
    @csrf 
    <input type="hidden" name="token" value="{{ $token }}"> 
    <input type="hidden" name="email" value="{{ $email }}"> 
    <div class="mb-4"> 
        <label class="block text-gray-400 text-sm mb-2">E-mel</label> 
    <input type="email" value="{{ $email }}" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white" disabled> 
</div> 
<div class="mb-4"> 
    <label for="password" class="block text-gray-400 text-sm mb-2">Kata Laluan Baru</label> 
    <input type="password" id="password" name="password" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" required autofocus> 
</div> 
<div class="mb-4"> 
    <label for="password_confirmation" class="block text-gray-400 text-sm mb-2">Sahkan Kata Laluan Baru</label> 
    <input type="password" id="password_confirmation" name="password_confirmation" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-800" required> 
</div> 
<button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition duration-300">Simpan Kata Laluan
    
</button> 
</form> 
@endsection

