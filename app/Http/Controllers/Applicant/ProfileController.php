<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordChangeRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\TrainingBatch;
use App\Models\TrainingProgram;
use App\Models\UploadedFile;
use App\Models\User;
use App\Models\UserAvatar;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('applicant.profile', [
            'user' => auth()->user()->load(['profile', 'avatar.uploadedFile']),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $attributes = $request->safe()->only([
            'first_name',
            'middle_name',
            'last_name',
            'suffix',
            'contact_number',
        ]);

        DB::transaction(function () use ($request, $user, $attributes): void {
            $user->update($attributes);

            if ($request->hasFile('avatar')) {
                $this->replaceAvatar($user->id, $request->file('avatar'));
            }
        });

        return redirect()->route('applicant.profile')
            ->with('success', 'Your profile has been updated successfully.');
    }

    public function passwordForm(): View
    {
        return view('applicant.password');
    }

    public function passwordUpdate(PasswordChangeRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->update([
            'password' => $request->string('password'),
            'must_change_password' => false,
        ]);

        app(ActivityLogger::class)->log($user, 'password_changed', "Password changed for {$user->email}.");

        return redirect()->route('applicant.password')
            ->with('success', 'Your password has been changed successfully.');
    }

    /**
     * Training programs listing inside the applicant portal.
     */
    public function programs(): View
    {
        return view('applicant.programs', [
            'programs' => TrainingProgram::active()
                ->with([
                    'modules',
                    'batches' => fn ($query) => $query
                        ->whereIn('status', [TrainingBatch::STATUS_UPCOMING, TrainingBatch::STATUS_ONGOING])
                        ->withCount('approvedEnrollments')
                        ->orderBy('start_date'),
                ])
                ->withCount('slotConsumingEnrollments')
                ->orderByDesc('is_featured')
                ->get(),
        ]);
    }

    private function replaceAvatar(int $userId, \Illuminate\Http\UploadedFile $file): void
    {
        $user = User::query()->with('avatar.uploadedFile')->findOrFail($userId);
        $previous = $user->avatar;
        $stored = UploadedFile::storeUploaded($file, 'avatars', 'public');

        UserAvatar::query()->updateOrCreate(
            ['user_id' => $user->id],
            ['uploaded_file_id' => $stored->id]
        );

        if ($previous?->uploadedFile !== null) {
            $oldFile = $previous->uploadedFile;
            $oldFile->deleteFromDisk();
            $oldFile->delete();
        }
    }
}
