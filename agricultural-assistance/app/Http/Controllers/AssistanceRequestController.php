<?php

namespace App\Http\Controllers;

use App\Models\AssistanceProgram;
use App\Models\AssistanceRequest;
use App\Models\Farmer;
use App\Models\Item;
use App\Models\RequestStatusHistory;
use App\Notifications\AssistanceRequestStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Services\ActivityLogger;


class AssistanceRequestController extends Controller
{
    /*
    Farmer Request Management
    */


    public function farmerIndex()
    {
        $farmer = $this->getAuthenticatedFarmer();

        $requests = AssistanceRequest::with([
            'program',
            'items.item',
            'statusHistories.changedBy',
            'creator',
            'reviewer',
        ])
            ->where('farmer_id', $farmer->id)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10);

        $programs = $this->availablePrograms();
        $items = $this->activeItems();

        return view('assistance-requests.farmer.index', compact(
            'requests',
            'programs',
            'items'
        ));
    }


    public function farmerCreate()
    {
        $farmer = $this->getAuthenticatedFarmer();

        $programs = $this->availablePrograms();
        $items = $this->activeItems();

        return view('assistance-requests.create', compact(
            'farmer',
            'programs',
            'items'
        ))->with('role', 'farmer');
    }

    public function farmerStore(Request $request)
    {
        $farmer = $this->getAuthenticatedFarmer();

        return $this->saveRequest($request, $farmer->id, 'online');
    }

    public function farmerShow(AssistanceRequest $assistanceRequest)
    {
        $farmer = $this->getAuthenticatedFarmer();

        abort_unless(
            $assistanceRequest->farmer_id === $farmer->id,
            404
        );

        $assistanceRequest->load([
            'program',
            'items.item',
            'statusHistories.changedBy',
        ]);

        return view('assistance-requests.show', [
            'assistanceRequest' => $assistanceRequest,
            'role' => 'farmer',
        ]);
    }


    //Staff Request Management


    public function staffIndex()
    {
        $requests = $this->allRequests();

        $farmers = Farmer::where('status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $programs = $this->availablePrograms();
        $items = $this->activeItems();

        return view('assistance-requests.index', compact(
            'requests',
            'farmers',
            'programs',
            'items'
        ))->with('role', 'staff');
    }

    public function staffStore(Request $request)
    {
        $validated = $request->validate([
            'farmer_id' => [
                'required',
                Rule::exists('farmers', 'id')
                    ->where(fn ($query) => $query->where('status', 'active')),
            ],
        ]);

        return $this->saveRequest(
            $request,
            (int) $validated['farmer_id'],
            'walk_in'
        );
    }

    public function staffShow(AssistanceRequest $assistanceRequest)
    {
        return $this->showManagedRequest($assistanceRequest, 'staff');
    }

    public function staffReview(Request $request, AssistanceRequest $assistanceRequest)
    {
        $validated = $request->validate([
            'remarks' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        if (!in_array($assistanceRequest->status, ['pending', 'pending_stock'], true)) {
            return back()->with('error', 'This request is not available for review.');
        }

        $assistanceRequest->load('items.item');

        $insufficientItems = [];

        foreach ($assistanceRequest->items as $requestItem) {
            $availableStock = (float) $requestItem->item->current_stock;
            $requestedQuantity = (float) $requestItem->quantity_requested;

            if ($availableStock < $requestedQuantity) {
                $insufficientItems[] = $requestItem->item->name;
            }
        }

        $previousStatus = $assistanceRequest->status;

        $newStatus = count($insufficientItems) > 0
            ? 'pending_stock'
            : 'under_review';

        DB::transaction(function () use (
            $assistanceRequest,
            $previousStatus,
            $newStatus,
            $validated,
            $insufficientItems
        ) {
            $assistanceRequest->update([
                'status' => $newStatus,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
                'review_remarks' => $validated['remarks'],
            ]);

            $stockRemarks = count($insufficientItems) > 0
                ? ' Insufficient stock: ' . implode(', ', $insufficientItems) . '.'
                : ' Requested item quantities are currently available.';

            RequestStatusHistory::create([
                'assistance_request_id' => $assistanceRequest->id,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'changed_by' => auth()->id(),
                'remarks' => $validated['remarks'] . $stockRemarks,
            ]);
        });

        $reviewerRole = ucfirst(auth()->user()->role);

        app(ActivityLogger::class)->log(
            'reviewed',
            'Assistance Requests',
            "{$reviewerRole} reviewed request {$assistanceRequest->request_code}. Status changed from {$previousStatus} to {$newStatus}.",
            $assistanceRequest
        );

        return redirect()
            ->route(
                auth()->user()->role === 'chief'
                    ? 'chief.assistance-requests.show'
                    : 'staff.assistance-requests.show',
                $assistanceRequest
            )
            ->with(
                'success',
                $newStatus === 'pending_stock'
                    ? 'Review recorded. The request is pending due to insufficient stock.'
                    : 'Review completed. The request is now ready for the next evaluation step.'
            );
    }


    //Chief Request Management

    public function chiefIndex()
    {
        $requests = $this->allRequests();

        $farmers = Farmer::where('status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $programs = $this->availablePrograms();
        $items = $this->activeItems();

        return view('assistance-requests.index', compact(
            'requests',
            'farmers',
            'programs',
            'items'
        ))->with('role', 'chief');
    }

    public function chiefCreate()
    {
        $farmers = Farmer::where('status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $programs = $this->availablePrograms();
        $items = $this->activeItems();

        return view('assistance-requests.create', compact(
            'farmers',
            'programs',
            'items'
        ))->with('role', 'chief');
    }

    public function chiefStore(Request $request)
    {
        $validated = $request->validate([
            'farmer_id' => [
                'required',
                Rule::exists('farmers', 'id')
                    ->where(fn ($query) => $query->where('status', 'active')),
            ],
        ]);

        return $this->saveRequest(
            $request,
            (int) $validated['farmer_id'],
            'walk_in'
        );
    }
    public function chiefShow(AssistanceRequest $assistanceRequest)
    {
        return $this->showManagedRequest(
            $assistanceRequest,
            'chief'
        );
    }



    public function chiefDecision(Request $request, AssistanceRequest $assistanceRequest)
    {
        $validated = $request->validate([
            'decision' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
            'remarks' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $previousStatus = DB::transaction(function () use (
            $assistanceRequest,
            $validated
        ) {
            $lockedRequest = AssistanceRequest::whereKey($assistanceRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedRequest->status, [
                'pending',
                'pending_stock',
                'under_review',
            ], true)) {
                return false;
            }

            $previousStatus = $lockedRequest->status;
            $newStatus = $validated['decision'];

            // Approve all requested item quantities.
            if ($newStatus === 'approved') {
                $lockedRequest->items()->update([
                    'quantity_approved' => DB::raw('quantity_requested'),
                ]);
            }

            $lockedRequest->update([
                'status' => $newStatus,
            ]);

            RequestStatusHistory::create([
                'assistance_request_id' => $lockedRequest->id,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'changed_by' => auth()->id(),
                'remarks' => $validated['remarks'],
            ]);

            return $previousStatus;
        });

        if (!$previousStatus) {
            return back()->with(
                'error',
                'This request is not available for a Chief decision. It must be under review.'
            );
        }

        app(ActivityLogger::class)->log(
            $validated['decision'],
            'Assistance Requests',
            "Chief decision for request {$assistanceRequest->request_code}: status changed from {$previousStatus} to {$validated['decision']}.",
            $assistanceRequest
        );

        // Notify the registered farmer only after the decision is committed.
        $assistanceRequest->refresh();

        if ($assistanceRequest->request_type === 'online') {
            $assistanceRequest->load('farmer.user');

            $farmerUser = $assistanceRequest->farmer?->user;

            if ($farmerUser) {
                $farmerUser->notify(
                    new AssistanceRequestStatusUpdated(
                        $assistanceRequest,
                        $validated['decision']
                    )
                );
            }
        }

        return redirect()
            ->route('chief.assistance-requests.show', $assistanceRequest)
            ->with(
                'success',
                $validated['decision'] === 'approved'
                    ? 'Assistance request approved successfully.'
                    : 'Assistance request rejected successfully.'
            );
    }

    

    /*
    Administrator Request Management
    */

    public function adminIndex()
    {
        $requests = $this->allRequests();

        $farmers = Farmer::where('status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $programs = $this->availablePrograms();
        $items = $this->activeItems();

        return view('assistance-requests.index', compact(
            'requests',
            'farmers',
            'programs',
            'items'
        ))->with('role', 'administrator');
    }

    public function adminCreate()
    {
        $farmers = Farmer::where('status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $programs = $this->availablePrograms();
        $items = $this->activeItems();

        return view('assistance-requests.create', compact(
            'farmers',
            'programs',
            'items'
        ))->with('role', 'administrator');
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'farmer_id' => [
                'required',
                Rule::exists('farmers', 'id')
                    ->where(fn ($query) => $query->where('status', 'active')),
            ],
        ]);

        return $this->saveRequest(
            $request,
            (int) $validated['farmer_id'],
            'walk_in'
        );
    }

    public function adminShow(AssistanceRequest $assistanceRequest)
    {
        return $this->showManagedRequest(
            $assistanceRequest,
            'administrator'
        );
    }


    public function adminDecision(Request $request, AssistanceRequest $assistanceRequest)
    {
        $validated = $request->validate([
            'decision' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
            'remarks' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $previousStatus = DB::transaction(function () use (
            $assistanceRequest,
            $validated
        ) {
            $lockedRequest = AssistanceRequest::whereKey($assistanceRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedRequest->status, [
                'pending',
                'pending_stock',
                'under_review',
            ], true)) {
                return false;
            }

            $previousStatus = $lockedRequest->status;
            $newStatus = $validated['decision'];

            if ($newStatus === 'approved') {
                $lockedRequest->items()->update([
                    'quantity_approved' => DB::raw('quantity_requested'),
                ]);
            }

            $lockedRequest->update([
                'status' => $newStatus,
            ]);

            RequestStatusHistory::create([
                'assistance_request_id' => $lockedRequest->id,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'changed_by' => auth()->id(),
                'remarks' => $validated['remarks'],
            ]);

            return $previousStatus;
        });

        if (!$previousStatus) {
            return back()->with(
                'error',
                'This request is not available for an Administrator decision.'
            );
        }

        app(ActivityLogger::class)->log(
            $validated['decision'],
            'Assistance Requests',
            "Administrator decision for request {$assistanceRequest->request_code}: status changed from {$previousStatus} to {$validated['decision']}.",
            $assistanceRequest
        );

        $assistanceRequest->refresh();

        if ($assistanceRequest->request_type === 'online') {
            $assistanceRequest->load('farmer.user');

            $farmerUser = $assistanceRequest->farmer?->user;

            if ($farmerUser) {
                $farmerUser->notify(
                    new AssistanceRequestStatusUpdated(
                        $assistanceRequest,
                        $validated['decision']
                    )
                );
            }
        }

        return redirect()
            ->route('admin.assistance-requests.show', $assistanceRequest)
            ->with(
                'success',
                $validated['decision'] === 'approved'
                    ? 'Assistance request approved successfully.'
                    : 'Assistance request rejected successfully.'
            );
    }


    /*
    Shared Request Functions
    */

    private function getAuthenticatedFarmer(): Farmer
    {
        $farmer = Farmer::where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();

        abort_unless($farmer, 403, 'Your active farmer record could not be found.');

        return $farmer;
    }

    private function availablePrograms()
    {
        return AssistanceProgram::where('status', 'published')
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhereDate('start_date', '<=', today());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', today());
            })
            ->orderBy('name')
            ->get();
    }

    private function activeItems()
    {
        return Item::where('is_active', true)
            ->with('category')
            ->orderBy('name')
            ->get();
    }


    private function allRequests()
    {
        $requests = AssistanceRequest::with([
            'farmer',
            'program',
            'items.item',
            'distributions.items',
            'creator',
        ])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10);

        // Prepare release-item details for the Record Distribution modals.
        $requests->getCollection()->transform(
            function ($assistanceRequest) {
                $previouslyReleasedItems = $assistanceRequest->distributions
                    ->flatMap(function ($distribution) {
                        return $distribution->items;
                    });

                $releaseItems = $assistanceRequest->items
                    ->map(function ($requestItem) use ($previouslyReleasedItems) {
                        $quantityReleased = $previouslyReleasedItems
                            ->where('item_id', $requestItem->item_id)
                            ->sum('quantity_released');

                        $quantityApproved = (float) $requestItem->quantity_approved;

                        $remainingQuantity = round(
                            $quantityApproved - (float) $quantityReleased,
                            2
                        );

                        return [
                            'request_item' => $requestItem,
                            'item' => $requestItem->item,
                            'quantity_approved' => $quantityApproved,
                            'quantity_released' => (float) $quantityReleased,
                            'remaining_quantity' => max(0, $remainingQuantity),
                            'current_stock' => (float) $requestItem->item->current_stock,
                        ];
                    })
                    ->filter(function ($releaseItem) {
                        return $releaseItem['remaining_quantity'] > 0;
                    })
                    ->values();

                $assistanceRequest->setAttribute(
                    'release_items',
                    $releaseItems
                );

                return $assistanceRequest;
            }
        );

        return $requests;
    }



    private function showManagedRequest(
        AssistanceRequest $assistanceRequest,
        string $role
    ) {
        $assistanceRequest->load([
            'farmer',
            'program',
            'items.item',
            'distributions.items',
            'creator',
            'reviewer',
            'statusHistories.changedBy',
        ]);

        // Prepare release-item details for the Record Distribution modal.
        $previouslyReleasedItems = $assistanceRequest->distributions
            ->flatMap(function ($distribution) {
                return $distribution->items;
            });

        $releaseItems = $assistanceRequest->items
            ->map(function ($requestItem) use ($previouslyReleasedItems) {
                $quantityReleased = $previouslyReleasedItems
                    ->where('item_id', $requestItem->item_id)
                    ->sum('quantity_released');

                $quantityApproved = (float) $requestItem->quantity_approved;

                $remainingQuantity = round(
                    $quantityApproved - (float) $quantityReleased,
                    2
                );

                return [
                    'request_item' => $requestItem,
                    'item' => $requestItem->item,
                    'quantity_approved' => $quantityApproved,
                    'quantity_released' => (float) $quantityReleased,
                    'remaining_quantity' => max(0, $remainingQuantity),
                    'current_stock' => (float) $requestItem->item->current_stock,
                ];
            })
            ->filter(function ($releaseItem) {
                return $releaseItem['remaining_quantity'] > 0;
            })
            ->values();

        $assistanceRequest->setAttribute(
            'release_items',
            $releaseItems
        );

        return view('assistance-requests.show', compact(
            'assistanceRequest',
            'role'
        ));
    }


    private function saveRequest(
        Request $request,
        int $farmerId,
        string $requestType
    ) {
        $validated = $request->validate([
            'program_id' => [
                'nullable',
                'exists:assistance_programs,id',
            ],

            'purpose' => [
                'nullable',
                'string',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.item_id' => [
                'required',
                Rule::exists('items', 'id')
                    ->where(fn ($query) => $query->where('is_active', true)),
            ],

            'items.*.quantity_requested' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
                'max:9999999999.99',
            ],

            'items.*.remarks' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        // Check for duplicate agricultural items.
        $itemIds = array_map(
            'strval',
            array_column($validated['items'], 'item_id')
        );

        if (count($itemIds) !== count(array_unique($itemIds))) {
            throw ValidationException::withMessages([
                'items' => 'The same agricultural item cannot be selected more than once. Please choose a different item for each entry.',
            ]);
        }

        // Ensure the selected program is currently available.
        if (!empty($validated['program_id'])) {
            $programIsAvailable = $this->availablePrograms()
                ->contains('id', (int) $validated['program_id']);

            if (!$programIsAvailable) {
                throw ValidationException::withMessages([
                    'program_id' => 'The selected agricultural program is not currently available.',
                ]);
            }
        }

        // Confirm that the selected farmer still exists and is active.
        $farmer = Farmer::where('id', $farmerId)
            ->where('status', 'active')
            ->firstOrFail();

        $assistanceRequest = DB::transaction(function () use (
            $validated,
            $farmer,
            $requestType
        ) {
            do {
                $requestCode = 'REQ-' . strtoupper(Str::random(8));
            } while (
                AssistanceRequest::where('request_code', $requestCode)->exists()
            );

            $assistanceRequest = AssistanceRequest::create([
                'request_code' => $requestCode,
                'farmer_id' => $farmer->id,
                'program_id' => $validated['program_id'] ?? null,
                'purpose' => $validated['purpose'] ?? null,
                'request_date' => today(),
                'request_type' => $requestType,
                'status' => 'pending',
                'created_by' => auth()->id(),
            ]);

            foreach ($validated['items'] as $item) {
                $assistanceRequest->items()->create([
                    'item_id' => $item['item_id'],
                    'quantity_requested' => $item['quantity_requested'],
                    'quantity_approved' => 0,
                    'remarks' => $item['remarks'] ?? null,
                ]);
            }

            RequestStatusHistory::create([
                'assistance_request_id' => $assistanceRequest->id,
                'previous_status' => null,
                'new_status' => 'pending',
                'changed_by' => auth()->id(),
                'remarks' => $requestType === 'online'
                    ? 'Online assistance request submitted.'
                    : 'Walk-in assistance request recorded.',
            ]);

            return $assistanceRequest;
        });

        app(ActivityLogger::class)->log(
            'created',
            'Assistance Requests',
            "Created {$requestType} assistance request {$assistanceRequest->request_code}.",
            $assistanceRequest
        );

        $role = auth()->user()->role;

        if ($role === 'chief') {
            return redirect()
                ->route('chief.assistance-requests.index')
                ->with(
                    'success',
                    'Assistance request created successfully.'
                );
        }

        $route = match ($role) {
            'farmer' => 'farmer.assistance-requests.show',
            'staff' => 'staff.assistance-requests.show',
            'administrator' => 'admin.assistance-requests.show',
            default => abort(403),
        };

        return redirect()
            ->route($route, $assistanceRequest)
            ->with('success', 'Assistance request submitted successfully.');
    }
}
