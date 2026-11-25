<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordChangeRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\UploadedFile;
use App\Models\User;
use App\Models\UserAvatar;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile as HttpUploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile', [
            'user' => auth()->user()->load(['avatar.uploadedFile']),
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
                $this->replaceAvatar($user, $request->file('avatar'));
            }
        });

        return redirect()->route('admin.profile')
            ->with('success', 'Your profile has been updated successfully.');
    }

    public function passwordUpdate(PasswordChangeRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->update([
            'password' => $request->string('password'),
            'must_change_password' => false,
        ]);

        app(ActivityLogger::class)->log($user, 'password_changed', "Password changed for {$user->email}.");

        return redirect()->route('admin.profile')
            ->with('success', 'Your password has been changed successfully.');
    }

    private function replaceAvatar(User $user, HttpUploadedFile $file): void
    {
        $user->loadMissing('avatar.uploadedFile');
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
