<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

public function search(Request $request)
{
    // Get search term
    $search = $request->input('search', '');

    // Check logged-in user
    $user = $request->user();

    // Admin can search all courses.
    // Normal users can search only their own courses.
    $query = $user->role === 'admin'
        ? Course::query()
        : $user->courses();

    // Search course names
    $query->where('name', 'LIKE', '%' . $search . '%');

    // Get matching courses
    $courses = $query->latest()->get();

    // Return JSON response
    return response()->json($courses);
}


    public function create()
    {
        return view('course.create');
    }

    public function store(StoreCourseRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        // owner comes from the logged-in user, never from the browser
        $course = $request->user()->courses()->create($data);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $course->update($data);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);
        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}