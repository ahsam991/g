<?php

namespace App\Http\Controllers;

use App\Http\Requests\AvatarRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Profile pictures. Re-encoded to a 400px WebP square, which strips EXIF data (such as location) and anything hidden in the file.
 * Stored on the private disk and served only to people allowed to see that person.
 */
class AvatarController extends Controller
{
    private const SIDE = 400;

    public function update(AvatarRequest $request): RedirectResponse
    {
        $user = $request->user();
        $source = @imagecreatefromstring(file_get_contents($request->file('avatar')->getRealPath()));
        if ($source === false) {
            return back()->withErrors(['avatar' => 'That file could not be read as a picture.']);
        }

        $side = min(imagesx($source), imagesy($source));
        $target = imagecreatetruecolor(self::SIDE, self::SIDE);
        imagecopyresampled($target, $source, 0, 0, intdiv(imagesx($source) - $side, 2), intdiv(imagesy($source) - $side, 2), self::SIDE, self::SIDE, $side, $side);

        ob_start();
        imagewebp($target, null, 85);
        $webp = ob_get_clean();
        imagedestroy($source);
        imagedestroy($target);

        $path = 'avatars/'.$user->id.'.webp';
        Storage::disk('private')->put($path, $webp);
        $user->update(['avatar_path' => $path]);

        return back()->with('status', 'Profile picture updated.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user->avatar_path) {
            Storage::disk('private')->delete($user->avatar_path);
            $user->update(['avatar_path' => null]);
        }

        return back()->with('status', 'Profile picture removed.');
    }

    public function show(Request $request, User $user): StreamedResponse
    {
        abort_unless($this->canSee($request->user(), $user), 403);
        abort_unless($user->avatar_path && Storage::disk('private')->exists($user->avatar_path), 404);

        return Storage::disk('private')->response($user->avatar_path, null, [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'private, max-age=300',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** Yourself, admins, a student's consultant, and a student's view of their own consultant. */
    private function canSee(User $viewer, User $target): bool
    {
        if ($viewer->id === $target->id || $viewer->isAdmin() || ! $target->isStudent() && ! $viewer->isStudent()) {
            return true;
        }
        if ($viewer->isConsultant() && $target->isStudent()) {
            return $target->candidate?->assigned_to === $viewer->id;
        }
        if ($viewer->isStudent()) {
            return $viewer->candidate?->assigned_to === $target->id;
        }

        return false;
    }
}
