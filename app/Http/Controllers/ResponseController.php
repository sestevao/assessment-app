<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Response;
use App\Models\Answer;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

class ResponseController extends Controller
{
    public function store(Request $request, Assessment $assessment)
    {
        // Create a new response instance
        $response = Response::create([
            'user_id' => Auth::id(),
            'assessment_id' => $assessment->id,
            'started_at' => now(),
            'status' => 'in_progress',
        ]);

        return redirect()->route('responses.show', $response);
    }

    public function show(Response $response)
    {
        // Ensure user owns this response
        if ($response->user_id !== Auth::id()) {
            abort(403);
        }
        
        if ($response->status === 'completed') {
             // For now redirect to dashboard, we will implement results view later
             return redirect()->route('dashboard'); 
        }

        $response->load(['assessment.groups.questions.options', 'answers']);

        return Inertia::render('Assessments/Take', [
            'response' => $response,
            'assessment' => $response->assessment,
            'existingAnswers' => $response->answers
        ]);
    }

    public function update(Request $request, Response $response)
    {
         if ($response->user_id !== Auth::id()) {
            abort(403);
        }

        // Progressive saving
        $data = $request->validate([
            'answers' => 'required|array',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.option_id' => 'nullable|exists:options,id',
            'answers.*.text_value' => 'nullable|string',
        ]);

        foreach ($data['answers'] as $answerData) {
            Answer::updateOrCreate(
                [
                    'response_id' => $response->id,
                    'question_id' => $answerData['question_id'],
                ],
                [
                    'option_id' => $answerData['option_id'] ?? null,
                    'text_value' => $answerData['text_value'] ?? null,
                ]
            );
        }

        return back();
    }

    public function submit(Response $response)
    {
        if ($response->user_id !== Auth::id()) {
            abort(403);
        }
        
        // Calculate score (simple version)
        $score = 0;
        $answers = $response->answers()->with('question', 'option')->get();
        
        foreach($answers as $answer) {
             if ($answer->option && $answer->option->is_correct) {
                 $score += $answer->question->points;
             }
             // Handle other types if needed
        }

        $response->update([
            'submitted_at' => now(),
            'status' => 'completed',
            'score' => $score
        ]);

        return redirect()->route('responses.results', $response);
    }

    public function results(Response $response)
    {
        if ($response->user_id !== Auth::id()) {
            abort(403);
        }

        if ($response->status !== 'completed') {
            return redirect()->route('responses.show', $response);
        }

        $response->load(['assessment.groups.questions.options', 'answers.option']);

        return Inertia::render('Assessments/Results', [
            'response' => $response,
            'assessment' => $response->assessment,
            'answers' => $response->answers->keyBy('question_id')
        ]);
    }
}
