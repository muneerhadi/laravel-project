@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto text-center">
        <div class="bg-white shadow rounded-lg p-8">
            <div class="text-green-600 mb-4">
                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ __('messages.thank_you') }}</h1>
            <p class="text-xl text-gray-600 mb-6">{{ __('messages.response_submitted') }}</p>
            <p class="text-gray-500 mb-8">{{ __('messages.thank_you_message') }}</p>

            <div class="space-y-4">
                <a href="{{ route('public.forms.index') }}" 
                   class="inline-block bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
                    {{ __('messages.back_to_forms') }}
                </a>
                <br>
                <a href="{{ route('home') }}" 
                   class="inline-block text-blue-600 hover:text-blue-800">
                    {{ __('messages.return_home') }}
                </a>
            </div>
        </div>
    </div>
@endsection