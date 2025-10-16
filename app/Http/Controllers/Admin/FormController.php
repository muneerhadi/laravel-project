<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\Question;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class FormController extends Controller
{
    public function index()
    {
        $forms = Form::withCount(['questions', 'responses'])->latest()->get();
        return view('admin.forms.index', compact('forms'));
    }

    public function create()
    {
        return view('admin.forms.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'questions' => 'required|array|min:1',
    ]);

    DB::transaction(function () use ($request) {
        $form = Form::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
        ]);

        foreach ($request->questions as $index => $q) {
            $question = new Question([
                'question_text' => $q['question_text'],
                'type' => $q['type'],
                'is_required' => $q['is_required'] ?? false,
                'order' => $index,
            ]);

            if (in_array($q['type'], ['radio', 'checkbox', 'select'])) {
                $question->options = $this->processOptions($q['options'] ?? '');
            }

            $form->questions()->save($question);
        }
    });

    return redirect()->route('admin.forms.index')->with('success', 'Form created successfully!');
}

    public function analysis(Form $form)
    {
        $form->load(['questions.answers', 'responses']);
        
        $analysisData = [];
        foreach ($form->questions as $question) {
            $analysisData[$question->id] = $this->analyzeQuestion($question);
        }

        return view('admin.forms.analysis', compact('form', 'analysisData'));
    }

    private function analyzeQuestion(Question $question)
    {
        $answers = $question->answers;
        
        if (in_array($question->type, ['radio', 'select'])) {
            return $answers->groupBy('answer_text')->map->count();
        } elseif ($question->type === 'checkbox') {
            $counts = [];
            foreach ($answers as $answer) {
                $selectedOptions = json_decode($answer->answer_text, true) ?? [];
                foreach ($selectedOptions as $option) {
                    $counts[$option] = ($counts[$option] ?? 0) + 1;
                }
            }
            return $counts;
        } else {
            return $answers->pluck('answer_text');
        }
    }

    public function downloadPdf(Form $form)
    {
        $form->load(['questions.answers', 'responses']);
        $analysisData = [];
        
        foreach ($form->questions as $question) {
            $analysisData[$question->id] = $this->analyzeQuestion($question);
        }

        $pdf = PDF::loadView('admin.forms.pdf-report', compact('form', 'analysisData'));
        return $pdf->download("form-{$form->id}-report.pdf");
    }

    public function downloadCsv(Form $form)
    {
        $form->load(['questions', 'responses.answers']);

        $fileName = "form-{$form->id}-responses.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $callback = function() use ($form) {
            $file = fopen('php://output', 'w');
            
            // Header row
            $headers = ['Response ID', 'Submitted At'];
            foreach ($form->questions as $question) {
                $headers[] = $question->question_text_en;
            }
            fputcsv($file, $headers);

            // Data rows
            foreach ($form->responses as $response) {
                $row = [$response->id, $response->created_at];
                
                foreach ($form->questions as $question) {
                    $answer = $response->answers->where('question_id', $question->id)->first();
                    $answerText = $answer ? $answer->answer_text : '';
                    
                    if ($question->type === 'checkbox') {
                        $options = json_decode($answerText, true) ?? [];
                        $answerText = implode(', ', $options);
                    }
                    
                    $row[] = $answerText;
                }
                
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function processOptions($optionsText)
    {
        if (empty($optionsText)) {
            return [];
        }
        
        $options = array_filter(
            array_map('trim', explode("\n", $optionsText)),
            function($option) {
                return !empty($option);
            }
        );
        
        return array_values($options);
    }
    
}