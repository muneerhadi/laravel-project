<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cookie;

class PublicFormController extends Controller
{
    public function index()
    {
        $forms = Form::where('is_active', true)->withCount('questions')->latest()->get();
        
        // Add submission status to each form
        foreach ($forms as $form) {
            $form->user_has_submitted = $this->hasUserSubmitted($form->id);
        }

        return view('public.forms.index', compact('forms'));
    }

    public function show(Form $form)
    {
        if (!$form->is_active) {
            abort(404);
        }

        $hasSubmitted = $this->hasUserSubmitted($form->id);

        return view('public.forms.show', compact('form', 'hasSubmitted'));
    }

    public function submit(Request $request, Form $form)
    {
        if (!$form->is_active) {
            abort(404);
        }

        // Check if user has already submitted this form
        if ($this->hasUserSubmitted($form->id)) {
            return redirect()->back()->with('error', 'You have already submitted this form. Each person can only submit once.');
        }

        $validationRules = [];
        foreach ($form->questions as $question) {
            $rule = '';
            if ($question->is_required) {
                $rule .= 'required|';
            }
            
            if ($question->type === 'checkbox') {
                $rule .= 'array';
            } else {
                $rule .= 'string';
            }
            
            $validationRules["answers.{$question->id}"] = $rule;
        }

        $request->validate($validationRules);

        DB::transaction(function () use ($request, $form) {
            // Create response with IP address
            $response = Response::create([
                'form_id' => $form->id,
                'ip_address' => $request->ip()
            ]);

            foreach ($form->questions as $question) {
                $answerText = $request->answers[$question->id] ?? null;
                
                if ($answerText) {
                    if ($question->type === 'checkbox') {
                        $answerText = json_encode($answerText);
                    }

                    $response->answers()->create([
                        'question_id' => $question->id,
                        'answer_text' => $answerText
                    ]);
                }
            }

            // Store in cookie to remember submission
            $this->markFormAsSubmitted($form->id);
        });

        return redirect()->route('public.forms.thank-you', $form);
    }

    public function thankYou(Form $form)
    {
        return view('public.forms.thank-you', compact('form'));
    }

    /**
     * Check if current user has submitted the form
     */
    private function hasUserSubmitted($formId)
    {
        // Method 1: Check by IP address
        $ipSubmitted = Response::where('form_id', $formId)
            ->where('ip_address', request()->ip())
            ->exists();

        // Method 2: Check by cookie
        $cookieSubmitted = $this->checkCookieSubmission($formId);

        return $ipSubmitted || $cookieSubmitted;
    }

    /**
     * Check if form is submitted via cookie
     */
    private function checkCookieSubmission($formId)
    {
        $submittedForms = json_decode(request()->cookie('submitted_forms', '[]'), true);
        return in_array($formId, $submittedForms);
    }

    /**
     * Mark form as submitted in cookie
     */
    private function markFormAsSubmitted($formId)
    {
        $submittedForms = json_decode(request()->cookie('submitted_forms', '[]'), true);
        $submittedForms[] = $formId;
        $submittedForms = array_unique($submittedForms);
        
        // Set cookie for 1 year
        Cookie::queue('submitted_forms', json_encode($submittedForms), 60 * 24 * 365);
    }
}