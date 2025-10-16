@extends('layouts.app')
@section('content')

    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ $form->title }}</h1>
            <p class="text-gray-600">{{ $form->description }}</p>
        </div>
        <div class="flex space-x-2">
            <a href="{{ route('admin.forms.download-pdf', $form) }}" 
               class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Download PDF
            </a>
            <a href="{{ route('admin.forms.download-csv', $form) }}" 
               class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                Download CSV
            </a>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-2xl font-bold text-blue-600">{{ $form->responses->count() }}</div>
            <div class="text-gray-600">Total Responses</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-2xl font-bold text-green-600">{{ $form->questions->count() }}</div>
            <div class="text-gray-600">Total Questions</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-2xl font-bold text-purple-600">{{ $form->created_at->format('M d, Y') }}</div>
            <div class="text-gray-600">Created Date</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-2xl font-bold text-orange-600">
                {{ $form->responses->count() > 0 ? round($form->responses->count() / max(1, (now()->diffInDays($form->created_at))) , 1) : 0 }}
            </div>
            <div class="text-gray-600">Responses/Day</div>
        </div>
    </div>

    <!-- Questions Analysis -->
    <div class="space-y-8">
        @foreach($form->questions as $question)
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold mb-4">{{ $question->question_text }}</h3>
            <div class="text-sm text-gray-600 mb-4">
                Type: <span class="font-medium">{{ ucfirst($question->type) }}</span> • 
                Required: <span class="font-medium">{{ $question->is_required ? 'Yes' : 'No' }}</span> • 
                Responses: <span class="font-medium">{{ $question->answers->count() }}</span>
            </div>

            @if(in_array($question->type, ['radio', 'select']))
                <div class="mt-4">
                    <canvas id="chart-{{ $question->id }}" width="400" height="200"></canvas>
                </div>
                <script>
                    const ctx{{ $question->id }} = document.getElementById('chart-{{ $question->id }}').getContext('2d');
                    const data{{ $question->id }} = {
                        labels: {!! json_encode(array_keys($analysisData[$question->id]->toArray())) !!},
                        datasets: [{
                            label: 'Responses',
                            data: {!! json_encode(array_values($analysisData[$question->id]->toArray())) !!},
                            backgroundColor: [
                                '#3B82F6', '#EF4444', '#10B981', '#F59E0B', '#8B5CF6',
                                '#EC4899', '#06B6D4', '#84CC16', '#F97316', '#6366F1'
                            ],
                            borderWidth: 1
                        }]
                    };
                    
                    new Chart(ctx{{ $question->id }}, {
                        type: 'pie',
                        data: data{{ $question->id }},
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                },
                                title: {
                                    display: true,
                                    text: 'Response Distribution'
                                }
                            }
                        }
                    });
                </script>

            @elseif($question->type === 'checkbox')
                <div class="mt-4">
                    <canvas id="chart-{{ $question->id }}" width="400" height="200"></canvas>
                </div>
                <script>
                    const ctxCheckbox{{ $question->id }} = document.getElementById('chart-{{ $question->id }}').getContext('2d');
                    const dataCheckbox{{ $question->id }} = {
                        labels: {!! json_encode(array_keys($analysisData[$question->id])) !!},
                        datasets: [{
                            label: 'Selection Count',
                            data: {!! json_encode(array_values($analysisData[$question->id])) !!},
                            backgroundColor: '#3B82F6',
                            borderColor: '#1D4ED8',
                            borderWidth: 1
                        }]
                    };
                    
                    new Chart(ctxCheckbox{{ $question->id }}, {
                        type: 'bar',
                        data: dataCheckbox{{ $question->id }},
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            }
                        }
                    });
                </script>

            @else
                <div class="mt-4">
                    <h4 class="font-semibold mb-2">Text Responses (Sample):</h4>
                    <div class="bg-gray-50 p-4 rounded max-h-40 overflow-y-auto">
                        @forelse($analysisData[$question->id]->take(10) as $response)
                            <div class="border-b border-gray-200 py-2 last:border-b-0">
                                "{{ Str::limit($response, 100) }}"
                            </div>
                        @empty
                            <div class="text-gray-500">No responses yet</div>
                        @endforelse
                    </div>
                    @if($analysisData[$question->id]->count() > 10)
                        <div class="text-sm text-gray-600 mt-2">
                            Showing 10 of {{ $analysisData[$question->id]->count() }} responses
                        </div>
                    @endif
                </div>
            @endif
        </div>
        @endforeach
    </div>
@endsection