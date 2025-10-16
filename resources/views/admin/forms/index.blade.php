@extends('layouts.app')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">{{ __('messages.forms_management') }}</h1>
        <a href="{{ route('admin.forms.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            {{ __('messages.create_form') }}
        </a>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold">{{ __('messages.all_forms') }}</h2>
        </div>
        <div class="divide-y divide-gray-200">
            @forelse($forms as $form)
                <div class="px-6 py-4 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">{{ $form->title }}</h3>
                        <p class="text-gray-600">{{ $form->description }}</p>
                        <div class="mt-2 text-sm text-gray-500">
                            <span>{{ __('messages.questions') }}: {{ $form->questions_count }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ __('messages.responses') }}: {{ $form->responses_count }}</span>
                            <span class="mx-2">•</span>
                            <span class="{{ $form->is_active ? 'text-green-600' : 'text-red-600' }}">
                                {{ $form->is_active ? __('messages.active') : __('messages.inactive') }}
                            </span>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.forms.analysis', $form) }}" 
                           class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">
                            {{ __('messages.analysis') }}
                        </a>
                        <a href="{{ route('admin.forms.download-pdf', $form) }}" 
                           class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                            {{ __('messages.download_pdf') }}
                        </a>
                        <a href="{{ route('admin.forms.download-csv', $form) }}" 
                           class="bg-purple-600 text-white px-3 py-1 rounded text-sm hover:bg-purple-700">
                            {{ __('messages.download_csv') }}
                        </a>
                    </div>
                </div>
            @empty
                <div class="px-6 py-8 text-center text-gray-500">
                    {{ __('messages.no_forms_created') }} <a href="{{ route('admin.forms.create') }}" class="text-blue-600 hover:underline">{{ __('messages.create_first_form') }}</a>.
                </div>
            @endforelse
        </div>
    </div>
@endsection