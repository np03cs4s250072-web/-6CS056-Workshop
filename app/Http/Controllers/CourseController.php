<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = $request->user()->role === 'admin'
            ? Course::with('user')->latest('id')->get()
            : $request->user()->courses()->with('user')->latest('id')->get();

        return view('courses.index', compact('courses'));
    }

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $search = $validated['search'] ?? '';

        // Same rule as index(): admins search every course, other users only their own
        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        $courses = $query
            ->with('user:id,name')
            ->where('name', 'like', "%{$search}%")
            ->latest('id')
            ->get();

        return response()->json($courses);
    }

    public function create(): View
    {
        return view('courses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'string', 'in:Easy,Medium,Hard'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        // Force boolean value even when an unchecked checkbox omits "is_active"
        $validated['is_active'] = $request->boolean('is_active');

        // Never trust user_id from request input; tie creation to the logged-in user
        $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course created successfully.');
    }

    public function show(Course $course): View
    {
        Gate::authorize('manage-course', $course);
        $course->load('user');

        return view('courses.show', compact('course'));
    }

    public function edit(Course $course): View
    {
        Gate::authorize('manage-course', $course);

        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'string', 'in:Easy,Medium,Hard'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $course->update($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
