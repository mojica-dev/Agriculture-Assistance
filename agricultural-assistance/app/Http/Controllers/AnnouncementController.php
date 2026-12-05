<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\User;
use App\Notifications\AnnouncementPublished;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function publicIndex()
    {
        $announcements = Announcement::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->paginate(10);

        return view('announcements.public', compact('announcements'));
    }

    public function index(Request $request)
    {
        $query = Announcement::with('creator');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if (
            $request->filled('status') &&
            in_array($request->status, ['draft', 'published', 'archived'])
        ) {
            $query->where('status', $request->status);
        }

        $announcements = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function store(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('announcements', 'public');
        }

        $announcement = Announcement::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image_path' => $imagePath,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? now() : null,
            'created_by' => $request->user()->id,
        ]);

        $activityLogger->log(
            'created',
            'Announcements',
            "Created announcement '{$announcement->title}' with status {$announcement->status}.",
            $announcement
        );

        // Notify registered farmers only when the announcement is published.
        if ($announcement->status === 'published') {
            $this->notifyFarmers($announcement);
        }

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Announcement created successfully.');
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.edit', compact('announcement'));
    }

    public function update(
        Request $request,
        Announcement $announcement,
        ActivityLogger $activityLogger
    ) {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
        ]);

        $oldStatus = $announcement->status;
        $wasPublished = $oldStatus === 'published';

        $oldImagePath = $announcement->image_path;
        $newImagePath = $oldImagePath;

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('announcements', 'public');
        }

        if ($validated['status'] === 'draft') {
            $publishedAt = null;
        } elseif (
            $validated['status'] === 'published' &&
            !$announcement->published_at
        ) {
            $publishedAt = now();
        } else {
            $publishedAt = $announcement->published_at;
        }

        $announcement->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'image_path' => $newImagePath,
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ]);

        $activityLogger->log(
            'updated',
            'Announcements',
            "Updated announcement '{$announcement->title}'. Status changed from {$oldStatus} to {$announcement->status}.",
            $announcement
        );

        // Record status transitions separately for a clear audit trail.
        if (!$wasPublished && $announcement->status === 'published') {
            $activityLogger->log(
                'published',
                'Announcements',
                "Published announcement '{$announcement->title}'.",
                $announcement
            );

            // Notify only when transitioning from a non-published status.
            $this->notifyFarmers($announcement);
        }

        if (
            $oldStatus !== 'archived' &&
            $announcement->status === 'archived'
        ) {
            $activityLogger->log(
                'archived',
                'Announcements',
                "Archived announcement '{$announcement->title}'.",
                $announcement
            );
        }

        if ($newImagePath !== $oldImagePath && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(
        Announcement $announcement,
        ActivityLogger $activityLogger
    ) {
        $imagePath = $announcement->image_path;
        $announcementTitle = $announcement->title;

        $announcement->delete();

        $activityLogger->log(
            'deleted',
            'Announcements',
            "Deleted announcement '{$announcementTitle}'.",
            $announcement
        );

        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Announcement deleted successfully.');
    }

    private function notifyFarmers(Announcement $announcement): void
    {
        User::where('role', User::ROLE_FARMER)
            ->get()
            ->each(function (User $farmer) use ($announcement) {
                $farmer->notify(new AnnouncementPublished($announcement));
            });
    }

    private function indexRoute(): string
    {
        return match (auth()->user()->role) {
            'administrator' => 'admin.announcements.index',
            'chief' => 'chief.announcements.index',
            'staff' => 'staff.announcements.index',
            default => abort(403),
        };
    }
}
