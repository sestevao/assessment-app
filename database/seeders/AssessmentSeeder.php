<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Assessment;
use App\Models\QuestionGroup;
use App\Models\Question;
use App\Models\Option;

class AssessmentSeeder extends Seeder
{
    public function run()
    {
        // ---------------------------------------------------------
        // 1. General Knowledge Exam (Test)
        // ---------------------------------------------------------
        $exam = Assessment::create([
            'title' => 'General Knowledge Exam',
            'description' => 'A comprehensive exam covering History, Science, and Geography.',
            'type' => 'exam',
            'time_limit' => 60,
        ]);

        // Group 1: History
        $history = QuestionGroup::create([
            'assessment_id' => $exam->id,
            'title' => 'History Section',
            'description' => 'Questions about world history.',
            'order' => 1,
        ]);

        $q1 = Question::create([
            'question_group_id' => $history->id,
            'content' => 'Who was the first President of the United States?',
            'type' => 'multiple_choice',
            'points' => 2,
        ]);
        Option::create(['question_id' => $q1->id, 'label' => 'Thomas Jefferson', 'is_correct' => false]);
        Option::create(['question_id' => $q1->id, 'label' => 'George Washington', 'is_correct' => true]);
        Option::create(['question_id' => $q1->id, 'label' => 'Abraham Lincoln', 'is_correct' => false]);
        Option::create(['question_id' => $q1->id, 'label' => 'John Adams', 'is_correct' => false]);

        $q2 = Question::create([
            'question_group_id' => $history->id,
            'content' => 'In which year did World War II end?',
            'type' => 'multiple_choice',
            'points' => 2,
        ]);
        Option::create(['question_id' => $q2->id, 'label' => '1945', 'is_correct' => true]);
        Option::create(['question_id' => $q2->id, 'label' => '1939', 'is_correct' => false]);
        Option::create(['question_id' => $q2->id, 'label' => '1918', 'is_correct' => false]);

        // Group 2: Science
        $science = QuestionGroup::create([
            'assessment_id' => $exam->id,
            'title' => 'Science Section',
            'description' => 'Physics and Biology questions.',
            'order' => 2,
        ]);

        $q3 = Question::create([
            'question_group_id' => $science->id,
            'content' => 'The Earth is flat.',
            'type' => 'boolean',
            'points' => 1,
        ]);
        Option::create(['question_id' => $q3->id, 'label' => 'True', 'is_correct' => false]);
        Option::create(['question_id' => $q3->id, 'label' => 'False', 'is_correct' => true]);

        $q4 = Question::create([
            'question_group_id' => $science->id,
            'content' => 'Water boils at 100 degrees Celsius.',
            'type' => 'boolean',
            'points' => 1,
        ]);
        Option::create(['question_id' => $q4->id, 'label' => 'True', 'is_correct' => true]);
        Option::create(['question_id' => $q4->id, 'label' => 'False', 'is_correct' => false]);

        // Group 3: Geography
        $geo = QuestionGroup::create([
            'assessment_id' => $exam->id,
            'title' => 'Geography Section',
            'order' => 3,
        ]);

        Question::create([
            'question_group_id' => $geo->id,
            'content' => 'What is the capital of Japan?',
            'type' => 'text',
            'points' => 3,
        ]);

        // ---------------------------------------------------------
        // 2. Employee Satisfaction Survey (Survey)
        // ---------------------------------------------------------
        $survey = Assessment::create([
            'title' => 'Employee Satisfaction Survey Q4 2025',
            'description' => 'Your feedback is important to us. Responses are confidential.',
            'type' => 'survey',
        ]);
        
        // Group 1: Work Environment
        $env = QuestionGroup::create([
            'assessment_id' => $survey->id,
            'title' => 'Work Environment',
            'order' => 1,
        ]);

        $s1 = Question::create([
            'question_group_id' => $env->id,
            'content' => 'How satisfied are you with your current office equipment?',
            'type' => 'multiple_choice',
        ]);
        Option::create(['question_id' => $s1->id, 'label' => 'Very Satisfied']);
        Option::create(['question_id' => $s1->id, 'label' => 'Satisfied']);
        Option::create(['question_id' => $s1->id, 'label' => 'Neutral']);
        Option::create(['question_id' => $s1->id, 'label' => 'Dissatisfied']);
        Option::create(['question_id' => $s1->id, 'label' => 'Very Dissatisfied']);

        // Group 2: Management Support
        $mgmt = QuestionGroup::create([
            'assessment_id' => $survey->id,
            'title' => 'Management Support',
            'order' => 2,
        ]);

        $s2 = Question::create([
            'question_group_id' => $mgmt->id,
            'content' => 'Do you feel supported by your direct manager?',
            'type' => 'boolean',
        ]);
        Option::create(['question_id' => $s2->id, 'label' => 'Yes']);
        Option::create(['question_id' => $s2->id, 'label' => 'No']);

        $s3 = Question::create([
            'question_group_id' => $mgmt->id,
            'content' => 'Do you have clear career growth opportunities?',
            'type' => 'boolean',
        ]);
        Option::create(['question_id' => $s3->id, 'label' => 'Yes']);
        Option::create(['question_id' => $s3->id, 'label' => 'No']);

        // Group 3: Open Feedback
        $open = QuestionGroup::create([
            'assessment_id' => $survey->id,
            'title' => 'Additional Feedback',
            'order' => 3,
        ]);

        Question::create([
            'question_group_id' => $open->id,
            'content' => 'What suggests do you have for improving company culture?',
            'type' => 'text',
        ]);

        // ---------------------------------------------------------
        // 3. JavaScript Fundamentals Quiz (Test)
        // ---------------------------------------------------------
        $jsQuiz = Assessment::create([
            'title' => 'JavaScript Fundamentals Quiz',
            'description' => 'Test your knowledge of basic JavaScript concepts.',
            'type' => 'test',
            'time_limit' => 15,
        ]);

        $jsBasics = QuestionGroup::create([
            'assessment_id' => $jsQuiz->id,
            'title' => 'Basics',
            'order' => 1,
        ]);

        $js1 = Question::create([
            'question_group_id' => $jsBasics->id,
            'content' => 'Which keyword is used to declare a constant variable?',
            'type' => 'multiple_choice',
            'points' => 5,
        ]);
        Option::create(['question_id' => $js1->id, 'label' => 'var', 'is_correct' => false]);
        Option::create(['question_id' => $js1->id, 'label' => 'let', 'is_correct' => false]);
        Option::create(['question_id' => $js1->id, 'label' => 'const', 'is_correct' => true]);
        Option::create(['question_id' => $js1->id, 'label' => 'static', 'is_correct' => false]);

        $js2 = Question::create([
            'question_group_id' => $jsBasics->id,
            'content' => 'JavaScript is a strictly typed language.',
            'type' => 'boolean',
            'points' => 5,
        ]);
        Option::create(['question_id' => $js2->id, 'label' => 'True', 'is_correct' => false]);
        Option::create(['question_id' => $js2->id, 'label' => 'False', 'is_correct' => true]);

        // ---------------------------------------------------------
        // 4. Remote Work Readiness (Survey)
        // ---------------------------------------------------------
        $remoteSurvey = Assessment::create([
            'title' => 'Remote Work Readiness Survey',
            'description' => 'Assess your preparedness for working from home.',
            'type' => 'survey',
        ]);

        $connectivity = QuestionGroup::create([
            'assessment_id' => $remoteSurvey->id,
            'title' => 'Connectivity & Workspace',
            'order' => 1,
        ]);

        $rw1 = Question::create([
            'question_group_id' => $connectivity->id,
            'content' => 'Do you have a dedicated workspace at home?',
            'type' => 'boolean',
        ]);
        Option::create(['question_id' => $rw1->id, 'label' => 'Yes']);
        Option::create(['question_id' => $rw1->id, 'label' => 'No']);

        $rw2 = Question::create([
            'question_group_id' => $connectivity->id,
            'content' => 'Rate your internet connection stability.',
            'type' => 'multiple_choice',
        ]);
        Option::create(['question_id' => $rw2->id, 'label' => 'Excellent']);
        Option::create(['question_id' => $rw2->id, 'label' => 'Good']);
        Option::create(['question_id' => $rw2->id, 'label' => 'Fair']);
        Option::create(['question_id' => $rw2->id, 'label' => 'Poor']);

        // ---------------------------------------------------------
        // 5. Global Geography Challenge (Exam)
        // ---------------------------------------------------------
        $geoExam = Assessment::create([
            'title' => 'Global Geography Challenge',
            'description' => 'A challenging exam about countries, capitals, and landmarks.',
            'type' => 'exam',
            'time_limit' => 30,
        ]);

        $europe = QuestionGroup::create([
            'assessment_id' => $geoExam->id,
            'title' => 'Europe',
            'order' => 1,
        ]);

        $g1 = Question::create([
            'question_group_id' => $europe->id,
            'content' => 'What is the capital of France?',
            'type' => 'multiple_choice',
            'points' => 2,
        ]);
        Option::create(['question_id' => $g1->id, 'label' => 'Berlin', 'is_correct' => false]);
        Option::create(['question_id' => $g1->id, 'label' => 'Madrid', 'is_correct' => false]);
        Option::create(['question_id' => $g1->id, 'label' => 'Paris', 'is_correct' => true]);
        Option::create(['question_id' => $g1->id, 'label' => 'Rome', 'is_correct' => false]);

        $g2 = Question::create([
            'question_group_id' => $europe->id,
            'content' => 'The Alps are located in which continent?',
            'type' => 'text',
            'points' => 3,
        ]);

        $asia = QuestionGroup::create([
            'assessment_id' => $geoExam->id,
            'title' => 'Asia',
            'order' => 2,
        ]);

        $g3 = Question::create([
            'question_group_id' => $asia->id,
            'content' => 'China is the largest country by land area in Asia.',
            'type' => 'boolean',
            'points' => 2,
        ]);
        Option::create(['question_id' => $g3->id, 'label' => 'True', 'is_correct' => true]);
        Option::create(['question_id' => $g3->id, 'label' => 'False', 'is_correct' => false]);

        // ---------------------------------------------------------
        // 6. Python Programming Challenge (Test)
        // ---------------------------------------------------------
        $pythonTest = Assessment::create([
            'title' => 'Python Programming Challenge',
            'description' => 'Evaluate your Python skills with these practical questions.',
            'type' => 'test',
            'time_limit' => 45,
        ]);

        $pyBasic = QuestionGroup::create([
            'assessment_id' => $pythonTest->id,
            'title' => 'Core Concepts',
            'order' => 1,
        ]);

        $py1 = Question::create([
            'question_group_id' => $pyBasic->id,
            'content' => 'What data type is the result of: type(3.14)?',
            'type' => 'multiple_choice',
            'points' => 5,
        ]);
        Option::create(['question_id' => $py1->id, 'label' => 'int', 'is_correct' => false]);
        Option::create(['question_id' => $py1->id, 'label' => 'float', 'is_correct' => true]);
        Option::create(['question_id' => $py1->id, 'label' => 'str', 'is_correct' => false]);
        Option::create(['question_id' => $py1->id, 'label' => 'list', 'is_correct' => false]);

        $py2 = Question::create([
            'question_group_id' => $pyBasic->id,
            'content' => 'Write a function named "greet" that takes a name and returns "Hello, [name]!".',
            'type' => 'text',
            'points' => 10,
        ]);

        // ---------------------------------------------------------
        // 7. Customer Feedback 2025 (Survey)
        // ---------------------------------------------------------
        $custSurvey = Assessment::create([
            'title' => 'Customer Feedback 2025',
            'description' => 'Help us improve our services by sharing your experience.',
            'type' => 'survey',
        ]);

        $service = QuestionGroup::create([
            'assessment_id' => $custSurvey->id,
            'title' => 'Service Quality',
            'order' => 1,
        ]);

        $cs1 = Question::create([
            'question_group_id' => $service->id,
            'content' => 'How likely are you to recommend us to a friend?',
            'type' => 'multiple_choice',
        ]);
        Option::create(['question_id' => $cs1->id, 'label' => 'Extremely Likely']);
        Option::create(['question_id' => $cs1->id, 'label' => 'Likely']);
        Option::create(['question_id' => $cs1->id, 'label' => 'Neutral']);
        Option::create(['question_id' => $cs1->id, 'label' => 'Unlikely']);
        Option::create(['question_id' => $cs1->id, 'label' => 'Extremely Unlikely']);

        $cs2 = Question::create([
            'question_group_id' => $service->id,
            'content' => 'Our support team resolved your issue efficiently.',
            'type' => 'boolean',
        ]);
        Option::create(['question_id' => $cs2->id, 'label' => 'True']);
        Option::create(['question_id' => $cs2->id, 'label' => 'False']);

        // ---------------------------------------------------------
        // 8. Movie Trivia Night (Exam - Fun)
        // ---------------------------------------------------------
        $movieTrivia = Assessment::create([
            'title' => 'Movie Trivia Night',
            'description' => 'Test your knowledge of blockbuster movies!',
            'type' => 'exam',
            'time_limit' => 20,
        ]);

        $action = QuestionGroup::create([
            'assessment_id' => $movieTrivia->id,
            'title' => 'Action Movies',
            'order' => 1,
        ]);

        $mv1 = Question::create([
            'question_group_id' => $action->id,
            'content' => 'Who played the character of "John Wick"?',
            'type' => 'multiple_choice',
            'points' => 5,
        ]);
        Option::create(['question_id' => $mv1->id, 'label' => 'Brad Pitt', 'is_correct' => false]);
        Option::create(['question_id' => $mv1->id, 'label' => 'Keanu Reeves', 'is_correct' => true]);
        Option::create(['question_id' => $mv1->id, 'label' => 'Tom Cruise', 'is_correct' => false]);
        Option::create(['question_id' => $mv1->id, 'label' => 'Liam Neeson', 'is_correct' => false]);

        $mv2 = Question::create([
            'question_group_id' => $action->id,
            'content' => 'In "The Matrix", does Neo take the Blue Pill?',
            'type' => 'boolean',
            'points' => 5,
        ]);
        Option::create(['question_id' => $mv2->id, 'label' => 'Yes', 'is_correct' => false]);
        Option::create(['question_id' => $mv2->id, 'label' => 'No', 'is_correct' => true]);
    }
}
