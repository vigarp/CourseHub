<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesImageUpload;
use App\Models\Course;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCourseController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $courses = Course::latest()->get();

        return view('admin.courses.index', compact('courses'));
    }

    public function create(): View
    {
        $categories = $this->availableCategories();

        return view('admin.courses.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructor' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100', Rule::in($this->availableCategories())],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['image'] = $this->storeImage($request->file('image'));

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil ditambahkan.');
    }

    public function edit(string|int $id): View
    {
        $course = Course::findOrFail($id);
        $categories = $this->availableCategories();

        return view('admin.courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, string|int $id): RedirectResponse
    {
        $course = Course::findOrFail($id);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructor' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:100', Rule::in($this->availableCategories())],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $this->deleteImage($course->image);
            $data['image'] = $this->storeImage($request->file('image'));
        } else {
            unset($data['image']);
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(string|int $id): RedirectResponse
    {
        $course = Course::findOrFail($id);
        $this->deleteImage($course->image);
        $course->delete();

        return redirect()->route('admin.courses.index')->with('success', 'Kursus berhasil dihapus.');
    }

    public function cetakPdf()
    {
        $courses = Course::orderBy('category')->orderBy('title')->get();
        $pdf = Pdf::loadView('admin.courses.pdf', compact('courses'))->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-kursus.pdf');
    }

    /**
     * @return list<string>
     */
    private function availableCategories(): array
    {
        return array_values(array_unique(array_merge(
            Course::CATEGORIES,
            Course::distinct()->pluck('category')->filter()->all(),
        )));
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 2;

        while (Course::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
