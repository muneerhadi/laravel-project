@extends('layouts.app')

@section('content')
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Available Forms</h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">Choose a form to fill out and submit your responses.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($forms as $form)
            <div class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $form->title }}</h3>
                    <p class="text-gray-600 mb-4">{{ $form->description }}</p>
                    
                    <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                        <span>{{ $form->questions_count }} questions</span>
                        <span>Created {{ $form->created_at->diffForHumans() }}</span>
                    </div>

                    <a href="{{ route('public.forms.show', $form) }}" 
                       class="block w-full bg-blue-600 text-white text-center py-2 px-4 rounded hover:bg-blue-700 transition-colors duration-300">
                        Start Form
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <div class="text-gray-500 text-lg">No forms available at the moment.</div>
                <div class="text-gray-400 mt-2">Please check back later.</div>
            </div>
        @endforelse
    </div>
@endsection