<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProgramRequest;
use App\Models\CourseModule;
use App\Models\TrainingProgram;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingProgramController extends Controller
{
    public function index(): View
    {
        $programs = TrainingProgram::withCount([
            'enrollments',
            'batches',
            'modules',
            'slotConsumingEnrollments',
            'earlyBirdConsumingEnrollments',
        ])
            ->orderByDesc('is_featured')
            ->orderBy('title')
            ->get();

        return view('admin.programs.index', ['programs' => $programs]);
    }

    public function create(): View
    {
        return view('admin.programs.create', ['program' => new TrainingProgram]);
    }

    public function store(ProgramRequest $request): RedirectResponse
    {
        $program = TrainingProgram::create($request->programAttributes());

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('programs', 'public');
            $program->update(['image_path' => $path]);
        }

        app(ActivityLogger::class)->log(
            $request->user(),
            'program_created',
            "Created training program {$program->title}",
            ['program_id' => $program->id]
        );

        return redirect()->route('admin.programs.edit', $program)
            ->with('success', 'Training program created successfully.');
    }

    public function edit(TrainingProgram $program): View
    {
        $program->load('modules');

        return view('admin.programs.edit', [
            'program' => $program,
            'moduleCategories' => CourseModule::CATEGORIES,
        ]);
    }

    public function update(ProgramRequest $request, TrainingProgram $program): RedirectResponse
    {
        $program->update($request->programAttributes());

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('programs', 'public');
            $program->update(['image_path' => $path]);
        }

        app(ActivityLogger::class)->log(
            $request->user(),
            'program_updated',
            "Updated training program {$program->title}",
            ['program_id' => $program->id]
        );

        return redirect()->route('admin.programs.edit', $program)
            ->with('success', 'Training program updated successfully.');
    }

    /**
     * Add a course module to a program.
     */
    public function storeModule(Request $request, TrainingProgram $program): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:'.implode(',', array_keys(CourseModule::CATEGORIES))],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ]);

        $module = $program->modules()->create([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? ($program->modules()->max('sort_order') + 1),
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'module_created',
            "Added module {$module->title} to program {$program->title}",
            ['program_id' => $program->id, 'module_id' => $module->id]
        );

        return redirect()->route('admin.programs.edit', $program)
            ->with('success', 'Course module added successfully.');
    }

    public function updateModule(Request $request, TrainingProgram $program, CourseModule $module): RedirectResponse
    {
        $validated = $request->validate([
            'category' => ['required', 'in:'.implode(',', array_keys(CourseModule::CATEGORIES))],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'is_active' => ['boolean'],
        ]);

        $module->update([
            'category' => $validated['category'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $module->sort_order,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.programs.edit', $program)
            ->with('success', 'Course module updated successfully.');
    }

    public function destroyModule(Request $request, TrainingProgram $program, CourseModule $module): RedirectResponse
    {
        $module->delete();

        app(ActivityLogger::class)->log(
            $request->user(),
            'module_deleted',
            "Removed module {$module->title} from program {$program->title}",
            ['program_id' => $program->id]
        );

        return redirect()->route('admin.programs.edit', $program)
            ->with('success', 'Course module removed.');
    }
}
