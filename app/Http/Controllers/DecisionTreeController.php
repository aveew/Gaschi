<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Interest;
use App\Models\Rule;
use Illuminate\View\View;

class DecisionTreeController extends Controller
{
    /**
     * Display a dynamic Neo-Brutalism Decision Tree of all IF-THEN rules.
     */
    public function index(): View
    {
        $rules = Rule::with('recommendation')->orderBy('id')->get();
        $courses = Course::all()->keyBy('id');
        $interests = Interest::all()->keyBy('id');

        $mermaidLines = ['flowchart LR'];
        $mermaidLines[] = '    classDef factNode fill:#FFFDF5,stroke:#000000,stroke-width:3px,color:#000000,font-weight:bold;';
        $mermaidLines[] = '    classDef ruleNode fill:#FFE500,stroke:#000000,stroke-width:3px,color:#000000,font-weight:bold;';
        $mermaidLines[] = '    classDef recNode fill:#00E5FF,stroke:#000000,stroke-width:4px,color:#000000,font-weight:bold;';

        $declaredFacts = [];
        $declaredRecs = [];

        foreach ($rules as $rule) {
            $ruleNodeId = "R{$rule->id}";
            $cfLabel = number_format((float) $rule->cf_weight * 100, 0).'%';
            $mermaidLines[] = "    {$ruleNodeId}[\"Rule R{$rule->id}<br/>CF: {$cfLabel}\"]:::ruleNode";

            $conditions = $rule->conditions ?? [];

            foreach ($conditions['required_courses'] ?? [] as $req) {
                $courseId = (int) ($req['course_id'] ?? 0);
                $minGrade = strtoupper((string) ($req['min_grade'] ?? 'D'));
                $course = $courses->get($courseId);
                $factKey = "C_{$courseId}_{$minGrade}";

                if (! isset($declaredFacts[$factKey])) {
                    $label = $course
                        ? $this->sanitizeMermaidLabel("{$course->code} {$course->name} >= {$minGrade}")
                        : "MK #{$courseId} >= {$minGrade}";
                    $mermaidLines[] = "    {$factKey}[\"{$label}\"]:::factNode";
                    $declaredFacts[$factKey] = true;
                }

                $mermaidLines[] = "    {$factKey} --> {$ruleNodeId}";
            }

            foreach ($conditions['required_interests'] ?? [] as $interestId) {
                $id = (int) $interestId;
                $interest = $interests->get($id);
                $factKey = "I_{$id}";

                if (! isset($declaredFacts[$factKey])) {
                    $label = $interest
                        ? $this->sanitizeMermaidLabel("Minat: {$interest->name}")
                        : "Minat #{$id}";
                    $mermaidLines[] = "    {$factKey}(\"{$label}\"):::factNode";
                    $declaredFacts[$factKey] = true;
                }

                $mermaidLines[] = "    {$factKey} --> {$ruleNodeId}";
            }

            if ($rule->recommendation) {
                $recNodeId = "REC_{$rule->recommendation_id}";
                if (! isset($declaredRecs[$recNodeId])) {
                    $recLabel = $this->sanitizeMermaidLabel($rule->recommendation->title);
                    $mermaidLines[] = "    {$recNodeId}[\"{$recLabel}\"]:::recNode";
                    $declaredRecs[$recNodeId] = true;
                }

                $mermaidLines[] = "    {$ruleNodeId} --> {$recNodeId}";
            }
        }

        $mermaidDiagram = implode("\n", $mermaidLines);

        return view('decision-tree.index', compact(
            'rules',
            'courses',
            'interests',
            'mermaidDiagram'
        ));
    }

    /**
     * Escape characters that could break Mermaid node labels.
     */
    private function sanitizeMermaidLabel(string $text): string
    {
        return str_replace(['"', '[', ']', '(', ')', "\n", "\r"], ["'", '', '', '', '', ' ', ' '], $text);
    }
}
