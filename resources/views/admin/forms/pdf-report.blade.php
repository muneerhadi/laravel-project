<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Form Report - {{ $form->title_en }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .summary-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 30px; }
        .stat-card { background: #f8f9fa; padding: 15px; border-radius: 5px; text-align: center; }
        .question-section { margin-bottom: 25px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .chart-placeholder { background: #f8f9fa; padding: 20px; text-align: center; margin: 10px 0; }
        .text-responses { background: #f8f9fa; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $form->title_en }}</h1>
        <p>{{ $form->description_en }}</p>
        <p>Report Generated: {{ now()->format('F d, Y H:i') }}</p>
    </div>

    <div class="summary-stats">
        <div class="stat-card">
            <h3>Total Responses</h3>
            <p style="font-size: 24px; font-weight: bold; color: #3B82F6;">{{ $form->responses->count() }}</p>
        </div>
        <div class="stat-card">
            <h3>Total Questions</h3>
            <p style="font-size: 24px; font-weight: bold; color: #10B981;">{{ $form->questions->count() }}</p>
        </div>
        <div class="stat-card">
            <h3>Created Date</h3>
            <p style="font-size: 18px; font-weight: bold; color: #8B5CF6;">{{ $form->created_at->format('M d, Y') }}</p>
        </div>
        <div class="stat-card">
            <h3>Response Rate</h3>
            <p style="font-size: 24px; font-weight: bold; color: #F59E0B;">
                {{ $form->responses->count() > 0 ? round($form->responses->count() / max(1, (now()->diffInDays($form->created_at))) , 1) : 0 }}/day
            </p>
        </div>
    </div>

    @foreach($form->questions as $question)
    <div class="question-section">
        <h3 style="color: #333; border-bottom: 1px solid #eee; padding-bottom: 10px;">{{ $question->question_text_en }}</h3>
        <p><strong>Type:</strong> {{ ucfirst($question->type) }} | <strong>Required:</strong> {{ $question->is_required ? 'Yes' : 'No' }} | <strong>Responses:</strong> {{ $question->answers->count() }}</p>
        
        @if(in_array($question->type, ['radio', 'select', 'checkbox']))
            <div class="chart-placeholder">
                <h4>Response Distribution</h4>
                <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
                    <thead>
                        <tr style="background: #e9ecef;">
                            <th style="padding: 8px; border: 1px solid #ddd;">Option</th>
                            <th style="padding: 8px; border: 1px solid #ddd;">Count</th>
                            <th style="padding: 8px; border: 1px solid #ddd;">Percentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $total = $question->answers->count();
                            $data = $analysisData[$question->id];
                        @endphp
                        @if($question->type === 'checkbox')
                            @foreach($data as $option => $count)
                            <tr>
                                <td style="padding: 8px; border: 1px solid #ddd;">{{ $option }}</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">{{ $count }}</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">{{ $total > 0 ? round(($count / $total) * 100, 1) : 0 }}%</td>
                            </tr>
                            @endforeach
                        @else
                            @foreach($data as $option => $count)
                            <tr>
                                <td style="padding: 8px; border: 1px solid #ddd;">{{ $option }}</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">{{ $count }}</td>
                                <td style="padding: 8px; border: 1px solid #ddd;">{{ $total > 0 ? round(($count / $total) * 100, 1) : 0 }}%</td>
                            </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-responses">
                <h4>Sample Text Responses:</h4>
                @forelse($analysisData[$question->id]->take(5) as $response)
                    <p style="margin: 5px 0; padding: 5px; border-bottom: 1px solid #eee;">"{{ Str::limit($response, 100) }}"</p>
                @empty
                    <p style="color: #666;">No responses yet</p>
                @endforelse
                @if($analysisData[$question->id]->count() > 5)
                    <p style="color: #666; font-style: italic;">... and {{ $analysisData[$question->id]->count() - 5 }} more responses</p>
                @endif
            </div>
        @endif
    </div>
    @endforeach
</body>
</html>