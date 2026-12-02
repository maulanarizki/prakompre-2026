<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Resource;
use App\Models\StudyNote;
use App\Models\Subtopic;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $topics = collect();
        $subtopics = collect();
        $resources = collect();
        $notes = collect();
        $questions = collect();

        if ($q !== '') {
            $topics = Topic::where('title', 'like', "%{$q}%")
                ->orWhere('summary_md', 'like', "%{$q}%")
                ->get();

            $subtopics = Subtopic::with('topic')
                ->where('title', 'like', "%{$q}%")
                ->orWhere('summary_md', 'like', "%{$q}%")
                ->orWhere('detail_md', 'like', "%{$q}%")
                ->get();

            $resources = Resource::with('topic')
                ->where('title', 'like', "%{$q}%")
                ->orWhere('description', 'like', "%{$q}%")
                ->orWhere('original_filename', 'like', "%{$q}%")
                ->orWhere('external_url', 'like', "%{$q}%")
                ->take(20)
                ->get();

            $notes = StudyNote::with('subtopic.topic')
                ->where('user_id', $request->user()->id)
                ->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhere('content_md', 'like', "%{$q}%");
                })
                ->take(20)
                ->get();

            $questions = Question::with('topic')
                ->where('stem', 'like', "%{$q}%")
                ->orWhere('explanation_md', 'like', "%{$q}%")
                ->take(15)
                ->get();
        }

        return view('search.index', compact('q', 'topics', 'subtopics', 'resources', 'notes', 'questions'));
    }
}
