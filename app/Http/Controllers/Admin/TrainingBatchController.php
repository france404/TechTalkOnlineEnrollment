<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BatchRequest;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainingBatchController extends Controller
{
    public function index(Request $request): View
    {
        $query = TrainingBatch::with('program')->withCount('approvedEnrollments');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($programId = $request->query('program')) {
            $query->where('training_program_id', $programId);
        }

        $batches = $query->orderBy('start_date', 'desc')
            ->paginate(per_page())
            ->withQueryString();

        return view('admin.batches.index', [
            'batches' => $batches,
            'programs' => TrainingProgram::orderBy('title')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.batches.create', [
            'batch' => new TrainingBatch,
            'programs' => TrainingProgram::active()->orderBy('title')->get(),
        ]);
    }

    public function store(BatchRequest $request): RedirectResponse
    {
        $batch = TrainingBatch::create($request->batchAttributes());

        app(ActivityLogger::class)->log(
            $request->user(),
            'batch_created',
            "Created training batch {$batch->name} ({$batch->code})",
            ['batch_id' => $batch->id]
        );

        return redirect()->route('admin.batches.index')
            ->with('success', 'Training batch created successfully.');
    }

    public function edit(TrainingBatch $batch): View
    {
        $batch->load(['program', 'enrollments.user'])->loadCount('approvedEnrollments');

        return view('admin.batches.edit', [
            'batch' => $batch,
            'programs' => TrainingProgram::orderBy('title')->get(),
        ]);
    }

    public function update(BatchRequest $request, TrainingBatch $batch): RedirectResponse
    {
        $batch->update($request->batchAttributes());

        app(ActivityLogger::class)->log(
            $request->user(),
            'batch_updated',
            "Updated training batch {$batch->name} ({$batch->code})",
            ['batch_id' => $batch->id]
        );

        return redirect()->route('admin.batches.index')
            ->with('success', 'Training batch updated successfully.');
    }
}
