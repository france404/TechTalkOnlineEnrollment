<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ToolRequest;
use App\Models\Tool;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function index(): View
    {
        $tools = Tool::query()
            ->newest()
            ->get();

        return view('admin.tools.index', ['tools' => $tools]);
    }

    public function create(): View
    {
        return view('admin.tools.create', [
            'tool' => new Tool(['is_active' => true, 'stock' => 0]),
        ]);
    }

    public function store(ToolRequest $request): RedirectResponse
    {
        $path = $request->file('image')->store('tools', 'public');

        $tool = Tool::create([
            ...$request->toolAttributes(),
            'image_path' => $path,
        ]);

        app(ActivityLogger::class)->log(
            $request->user(),
            'tool_created',
            "Created tool {$tool->name}",
            ['tool_id' => $tool->id]
        );

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool saved. It is now listed on the public Tools page.');
    }

    public function edit(Tool $tool): View
    {
        return view('admin.tools.edit', ['tool' => $tool]);
    }

    public function update(ToolRequest $request, Tool $tool): RedirectResponse
    {
        $tool->update($request->toolAttributes());

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($tool->image_path);

            $path = $request->file('image')->store('tools', 'public');
            $tool->update(['image_path' => $path]);
        }

        app(ActivityLogger::class)->log(
            $request->user(),
            'tool_updated',
            "Updated tool {$tool->name}",
            ['tool_id' => $tool->id]
        );

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool updated. The public Tools page now shows the latest details.');
    }

    public function destroy(Request $request, Tool $tool): RedirectResponse
    {
        $this->deleteStoredImage($tool->image_path);

        $toolId = $tool->id;
        $name = $tool->name;
        $tool->delete();

        app(ActivityLogger::class)->log(
            $request->user(),
            'tool_deleted',
            "Deleted tool {$name}",
            ['tool_id' => $toolId]
        );

        return redirect()->route('admin.tools.index')
            ->with('success', 'Tool deleted.');
    }

    /**
     * Delete an uploaded tool image from the public disk.
     */
    private function deleteStoredImage(?string $imagePath): void
    {
        if ($imagePath === null || $imagePath === '') {
            return;
        }

        if (Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }
    }
}
