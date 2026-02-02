<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Learner;
use Illuminate\Http\Request;

class LearnerProgressController extends Controller
{
    public function index(Request $request)
    {
        $courseId = $request->integer('course_id');
        $sort = $request->string('sort')->toString();
        $dir = strtolower($request->string('dir', 'desc')->toString()) === 'asc' ? 'asc' : 'desc';

        $courses = Course::query()
            ->select(['id', 'name'])
            ->orderBy('name')
            ->get();

        $learnersQuery = Learner::query()
            ->select(['id', 'firstname', 'lastname'])
            ->with(['enrolments.course' => fn ($q) => $q->select(['id', 'name'])]);

        // Filter learners by course name (via course_id)
        if ($courseId) {
            $learnersQuery->whereHas('enrolments', fn ($q) => $q->where('course_id', $courseId));
        }

        // Sort learners by progress:
        // - If filtered by a course: sort by that course's enrolment progress
        // - Else: sort by average progress across all enrolments
        if ($sort === 'progress') {
            if ($courseId) {
                $learnersQuery
                    ->withAvg(['enrolments as sort_progress' => fn ($q) => $q->where('course_id', $courseId)], 'progress')
                    ->orderBy('sort_progress', $dir);
            } else {
                $learnersQuery
                    ->withAvg('enrolments as sort_progress', 'progress')
                    ->orderBy('sort_progress', $dir);
            }
        } else {
            $learnersQuery->orderBy('lastname')->orderBy('firstname');
        }

        $learners = $learnersQuery->paginate(25)->withQueryString();

        return view('learner-progress.index', [
            'courses' => $courses,
            'learners' => $learners,
            'selectedCourseId' => $courseId,
            'sort' => $sort,
            'dir' => $dir,
        ]);
    }
}
