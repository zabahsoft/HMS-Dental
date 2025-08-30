@extends('layouts.error')

@php
$title = '500 - Page Not Found';
@endphp

@section('content')
<div class="flex flex-col items-center justify-center min-h-[80vh] px-4 text-center">
    <img src="{{ asset('images/404-error-lost-in-space-animate.svg') }}" alt="Server Error"
        class="w-full max-w-md mb-2 ">
    <p class="mt-4 text-xl font-semibold">{{ __('Oops! Page not found.') }}</p>
    <p class="mt-2 text-gray-600">
        {{ __("The page you're looking for doesn't exist or has been moved.") }}
    </p>
    <a href="{{ url('/') }}"
        class="inline-block px-6 py-2 mt-6 text-white transition duration-300 bg-teal-500 rounded shadow-md text-pretty hover:bg-blue-700">
        {{ __('general.back to home') }}
    </a>
</div>
@endsection