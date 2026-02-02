<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Learner Progress</title>
    @if (!app()->environment('testing'))
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="bg-white text-slate-900">
<div class="mx-auto max-w-5xl p-6 space-y-6">
    <header>
        <h1 class="text-2xl font-semibold">Learner Progress</h1>
        <p class="text-sm text-slate-600">View learners, filter by course, and sort by progress.</p>
    </header>

    <form method="GET" action="/learner-progress" class="rounded-xl border p-4">
        <div class="grid gap-4 md:grid-cols-3">
            <label class="block">
                <div class="text-sm font-medium">Filter by course</div>
                <select name="course_id" class="mt-1 w-full rounded-md border px-3 py-2">
                    <option value="">All courses</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected($selectedCourseId === $course->id)>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="block">
                <div class="text-sm font-medium">Sort</div>
                <select name="sort" class="mt-1 w-full rounded-md border px-3 py-2">
                    <option value="">Name (A–Z)</option>
                    <option value="progress" @selected($sort === 'progress')>Progress</option>
                </select>
            </label>

            <label class="block">
                <div class="text-sm font-medium">Direction</div>
                <select name="dir" class="mt-1 w-full rounded-md border px-3 py-2">
                    <option value="desc" @selected($dir === 'desc')>DESC</option>
                    <option value="asc" @selected($dir === 'asc')>ASC</option>
                </select>
            </label>
        </div>
        <div class="mt-4 flex justify-end items-center gap-2">
            <a href="/learner-progress" class="text-sm text-slate-600 hover:underline">
                Clear filters
            </a>
            <button class="rounded-md bg-slate-900 px-4 py-2 text-sm text-white hover:bg-slate-800">
                Apply
            </button>
        </div>
    </form>

    <section class="space-y-4">
        @forelse ($learners as $learner)
            <div class="rounded-xl border p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="font-semibold">
                            {{ $learner->firstname }} {{ $learner->lastname }}
                        </div>
                        <div class="text-xs text-slate-600">Learner ID: {{ $learner->id }}</div>
                    </div>
                </div>

                <div class="mt-3 overflow-hidden rounded-lg border">
                    <div class="grid grid-cols-3 bg-slate-50 px-3 py-2 text-xs font-medium text-slate-700">
                        <div class="col-span-2">Course</div>
                        <div class="text-right">Progress</div>
                    </div>

                    @php
                        // If filtering by course, show only that enrolment row under each learner
                        $rows = $selectedCourseId
                            ? $learner->enrolments->where('course_id', $selectedCourseId)
                            : $learner->enrolments;
                    @endphp

                    @forelse ($rows as $enrolment)
                        <div class="grid grid-cols-3 px-3 py-2 text-sm border-t">
                            <div class="col-span-2">{{ $enrolment->course->name }}</div>
                            <div class="text-right tabular-nums">{{ (int) $enrolment->progress }}%</div>
                        </div>
                    @empty
                        <div class="px-3 py-2 text-sm text-slate-600 border-t">
                            No enrolments.
                        </div>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="rounded-xl border p-6 text-sm text-slate-600">
                No learners found for the selected filter.
            </div>
        @endforelse
    </section>
    <div>
        {{ $learners->links() }}
    </div>
</div>
</body>
</html>
