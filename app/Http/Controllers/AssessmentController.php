<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\QuestionGroup;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AssessmentController extends Controller
{
    public function index()
    {
        return Inertia::render('Assessments/Index', [
            'assessments' => Assessment::all()
        ]);
    }

    public function create()
    {
        return Inertia::render('Assessments/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:test,exam,survey',
            'time_limit' => 'nullable|integer|min:1',
        ]);

        Assessment::create($validated);

        return redirect()->route('assessments.index');
    }

    public function show(Assessment $assessment)
    {
        return Inertia::render('Assessments/Show', [
            'assessment' => $assessment->load('groups.questions.options'),
        ]);
    }

    public function edit(Assessment $assessment)
    {
        return Inertia::render('Assessments/Edit', [
            'assessment' => $assessment->load('groups.questions.options')
        ]);
    }

    public function update(Request $request, Assessment $assessment)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:test,exam,survey',
            'time_limit' => 'nullable|integer|min:1',
            'groups' => 'array',
            'groups.*.title' => 'required|string|max:255',
            'groups.*.questions' => 'array',
            'groups.*.questions.*.content' => 'required|string',
            'groups.*.questions.*.type' => 'required|in:multiple_choice,multiple_select,text,boolean',
            'groups.*.questions.*.points' => 'required|integer|min:0',
            'groups.*.questions.*.image' => 'nullable',
            'groups.*.questions.*.options' => 'array',
            'groups.*.questions.*.options.*.label' => 'required|string',
            'groups.*.questions.*.options.*.is_correct' => 'boolean',
        ]);

        DB::transaction(function () use ($assessment, $validated, $request) {
            $assessment->update([
                'title' => $validated['title'],
                'description' => $validated['description'],
                'type' => $validated['type'],
                'time_limit' => $validated['time_limit'] ?? null,
            ]);

            // Sync Groups
            $existingGroupIds = [];
            if (isset($validated['groups'])) {
                foreach ($validated['groups'] as $groupIndex => $groupData) {
                    $group = $assessment->groups()->updateOrCreate(
                        ['id' => $groupData['id'] ?? null],
                        [
                            'title' => $groupData['title'],
                            'order' => $groupIndex + 1,
                            'description' => $groupData['description'] ?? '',
                        ]
                    );
                    $existingGroupIds[] = $group->id;

                    // Sync Questions
                    $existingQuestionIds = [];
                    if (isset($groupData['questions'])) {
                        foreach ($groupData['questions'] as $questionIndex => $questionData) {
                            
                            $questionDataToUpdate = [
                                'content' => $questionData['content'],
                                'type' => $questionData['type'],
                                'points' => $questionData['points'],
                                'order' => $questionIndex + 1,
                            ];

                            // Handle Image Upload
                            // Access file directly from request using the nested array key notation
                            if ($request->hasFile("groups.{$groupIndex}.questions.{$questionIndex}.image")) {
                                $path = $request->file("groups.{$groupIndex}.questions.{$questionIndex}.image")->store('questions', 'public');
                                $questionDataToUpdate['image_path'] = $path;
                            }

                            $question = $group->questions()->updateOrCreate(
                                ['id' => $questionData['id'] ?? null],
                                $questionDataToUpdate
                            );
                            $existingQuestionIds[] = $question->id;

                            // Sync Options
                            $existingOptionIds = [];
                            if (isset($questionData['options'])) {
                                foreach ($questionData['options'] as $optionData) {
                                    $option = $question->options()->updateOrCreate(
                                        ['id' => $optionData['id'] ?? null],
                                        [
                                            'label' => $optionData['label'],
                                            'is_correct' => $optionData['is_correct'] ?? false,
                                        ]
                                    );
                                    $existingOptionIds[] = $option->id;
                                }
                            }
                            $question->options()->whereNotIn('id', $existingOptionIds)->delete();
                        }
                    }
                    $group->questions()->whereNotIn('id', $existingQuestionIds)->delete();
                }
            }
            $assessment->groups()->whereNotIn('id', $existingGroupIds)->delete();
        });

        return redirect()->route('assessments.index');
    }

    public function destroy(Assessment $assessment)
    {
        $assessment->delete();

        return redirect()->route('assessments.index');
    }
}
