@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white shadow rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">{{ $form->title }}</h1>
                <p class="text-gray-600 mt-1">{{ $form->description }}</p>
            </div>

            <form action="{{ route('public.forms.submit', $form) }}" method="POST">
                @csrf
                
                <div class="p-6 space-y-6">
                    @foreach($form->questions as $index => $question)
                        <div class="border border-gray-200 rounded-lg p-4">
                            <label class="block text-lg font-medium text-gray-900 mb-2">
                                {{ $index + 1 }}. {{ $question->question_text }}
                                @if($question->is_required)
                                    <span class="text-red-600">*</span>
                                @endif
                            </label>

                            @if($question->type === 'text')
                                <input type="text" 
                                       name="answers[{{ $question->id }}]" 
                                       {{ $question->is_required ? 'required' : '' }}
                                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

                            @elseif($question->type === 'textarea')
                                <textarea name="answers[{{ $question->id }}]" 
                                          {{ $question->is_required ? 'required' : '' }}
                                          rows="4"
                                          class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>

                            @elseif($question->type === 'radio')
                                <div class="space-y-2">
                                    @foreach($question->options as $option)
                                        @if(!empty(trim($option)))
                                        <label class="flex items-center">
                                            <input type="radio" 
                                                   name="answers[{{ $question->id }}]" 
                                                   value="{{ $option }}"
                                                   {{ $question->is_required ? 'required' : '' }}
                                                   class="mr-3">
                                            <span>{{ $option }}</span>
                                        </label>
                                        @endif
                                    @endforeach
                                </div>

                            @elseif($question->type === 'checkbox')
                                <div class="space-y-2">
                                    @foreach($question->options as $option)
                                        @if(!empty(trim($option)))
                                        <label class="flex items-center">
                                            <input type="checkbox" 
                                                   name="answers[{{ $question->id }}][]" 
                                                   value="{{ $option }}"
                                                   class="mr-3">
                                            <span>{{ $option }}</span>
                                        </label>
                                        @endif
                                    @endforeach
                                </div>

                            @elseif($question->type === 'select')
                                <select name="answers[{{ $question->id }}]" 
                                        {{ $question->is_required ? 'required' : '' }}
                                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Select an option</option>
                                    @foreach($question->options as $option)
                                        @if(!empty(trim($option)))
                                        <option value="{{ $option }}">{{ $option }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                    <button type="submit" 
                            class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                        Submit Form
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection