<?php

namespace App\Http\Controllers;

use App\Models\AgriculturalService;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AgriculturalServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = AgriculturalService::with('creator')
            ->withCount('requests');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $services = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('services.index', compact('services'));
    }

    public function publicIndex()
    {
        $services = AgriculturalService::where('status', 'published')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('services.public', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                'unique:agricultural_services,name',
            ],
            'description' => ['nullable', 'string'],
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'archived']),
            ],
        ]);

        $service = AgriculturalService::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'created_by' => $request->user()->id,
        ]);

        $activityLogger->log(
            'created',
            'Agricultural Services',
            "Created agricultural service {$service->name} with status {$service->status}.",
            $service
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Agricultural service created successfully.');
    }

    public function edit(AgriculturalService $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(
        Request $request,
        AgriculturalService $service,
        ActivityLogger $activityLogger
    ) {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('agricultural_services', 'name')->ignore($service->id),
            ],
            'description' => ['nullable', 'string'],
            'status' => [
                'required',
                Rule::in(['draft', 'published', 'archived']),
            ],
        ]);

        $oldStatus = $service->status;

        $service->name = $validated['name'];
        $service->description = $validated['description'] ?? null;
        $service->status = $validated['status'];
        $service->save();

        $activityLogger->log(
            'updated',
            'Agricultural Services',
            "Updated agricultural service {$service->name}. Status changed from {$oldStatus} to {$service->status}.",
            $service
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Agricultural service updated successfully.');
    }

    public function toggleStatus(
        AgriculturalService $service,
        ActivityLogger $activityLogger
    ) {
        if (! in_array($service->status, ['published', 'archived'], true)) {
            return redirect()
                ->route($this->indexRoute())
                ->with(
                    'error',
                    'Only published or archived services can be toggled. Edit a draft service to publish it.'
                );
        }

        $oldStatus = $service->status;

        $service->status = $oldStatus === 'published'
            ? 'archived'
            : 'published';

        $service->save();

        $activityLogger->log(
            'updated',
            'Agricultural Services',
            "Changed agricultural service {$service->name} status from {$oldStatus} to {$service->status}.",
            $service
        );

        $message = $service->status === 'archived'
            ? 'Agricultural service archived successfully. It is no longer available for new requests.'
            : 'Agricultural service published successfully. It is now available for new requests.';

        return redirect()
            ->route($this->indexRoute())
            ->with('success', $message);
    }

    public function destroy(
        AgriculturalService $service,
        ActivityLogger $activityLogger
    ) {
        if ($service->requests()->exists()) {
            return redirect()
                ->route($this->indexRoute())
                ->with(
                    'error',
                    'This service cannot be deleted because it already has associated service requests. You may change its status to Archived instead.'
                );
        }

        $serviceName = $service->name;

        $service->delete();

        $activityLogger->log(
            'deleted',
            'Agricultural Services',
            "Permanently deleted agricultural service {$serviceName}.",
            $service
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Agricultural service deleted successfully.');
    }

    private function indexRoute(): string
    {
        return match (auth()->user()->role) {
            'administrator' => 'admin.services.index',
            'chief' => 'chief.services.index',
            default => 'staff.services.index',
        };
    }
}
