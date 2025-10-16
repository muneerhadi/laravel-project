@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Create New Form</h1>

        <form action="{{ route('admin.forms.store') }}" method="POST">
            @csrf
            
            <!-- Form Basic Info -->
            <div class="bg-white shadow rounded-lg p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Form Information</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
                        <input type="text" name="title" required class="w-full border border-gray-300 rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" class="w-full border border-gray-300 rounded px-3 py-2" rows="3"></textarea>
                    </div>
                </div>
            </div>

            <!-- Questions -->
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold">Questions</h2>
                    <button type="button" onclick="addQuestion()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Add Question
                    </button>
                </div>

                <div id="questions-container">
                    <!-- Questions will be added here dynamically -->
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">
                    Create Form
                </button>
            </div>
        </form>
    </div>

    <script>
        let questionCount = 0;

        function addQuestion() {
            questionCount++;
            const container = document.getElementById('questions-container');
            
            const questionHTML = `
                <div class="question-item border border-gray-200 rounded-lg p-4 mb-4">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="font-semibold">Question #${questionCount}</h3>
                        <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-red-600 hover:text-red-800">
                            Remove
                        </button>
                    </div>
                    
                    <div class="space-y-3 mb-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Question Text</label>
                            <input type="text" name="questions[${questionCount}][question_text]" required class="w-full border border-gray-300 rounded px-3 py-2">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Question Type</label>
                            <select name="questions[${questionCount}][type]" onchange="toggleOptions(${questionCount})" class="w-full border border-gray-300 rounded px-3 py-2">
                                <option value="text">Text</option>
                                <option value="textarea">Long Text</option>
                                <option value="radio">Single Choice</option>
                                <option value="checkbox">Multiple Choice</option>
                                <option value="select">Dropdown</option>
                            </select>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" name="questions[${questionCount}][is_required]" value="1" class="mr-2">
                            <label class="text-sm font-medium text-gray-700">Required Question</label>
                        </div>
                    </div>

                    <div id="options-container-${questionCount}" class="hidden">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Options (One per line)</label>
                            <textarea name="questions[${questionCount}][options]" class="w-full border border-gray-300 rounded px-3 py-2" rows="3" placeholder="Option 1&#10;Option 2&#10;Option 3"></textarea>
                        </div>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', questionHTML);
        }

        function toggleOptions(questionId) {
            const select = document.querySelector(`select[name="questions[${questionId}][type]"]`);
            const optionsContainer = document.getElementById(`options-container-${questionId}`);
            
            if (['radio', 'checkbox', 'select'].includes(select.value)) {
                optionsContainer.classList.remove('hidden');
            } else {
                optionsContainer.classList.add('hidden');
            }
        }

        // Add first question on load
        document.addEventListener('DOMContentLoaded', addQuestion);
    </script>
@endsection