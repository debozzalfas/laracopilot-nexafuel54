@extends('layouts.app')
@section('title', '404 — Page Not Found')
@section('content')
<div class="min-h-[70vh] flex items-center justify-center bg-gray-50">
    <div class="text-center px-4">
        <div class="text-8xl font-serif font-bold text-gray-100 mb-4">404</div>
        <h1 class="text-2xl font-bold text-gray-900 mb-3">Page Not Found</h1>
        <p class="text-gray-500 mb-8">Looks like this page wandered off. Let's get you back on track.</p>
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-brand-500 hover:bg-brand-600 text-white font-semibold px-8 py-3.5 rounded-xl transition-all duration-200">
            Back to Home
        </a>
    </div>
</div>
@endsection
