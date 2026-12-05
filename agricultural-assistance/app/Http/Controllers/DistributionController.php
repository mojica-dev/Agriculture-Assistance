<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRequest;
use App\Models\Distribution;
use App\Models\DistributionItem;
use App\Models\Item;
use App\Models\RequestStatusHistory;
use App\Models\StockTransaction;
use App\Notifications\AssistanceRequestStatusUpdated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Services\ActivityLogger;

class DistributionController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        $dashboardRoute = match ($role) {
            'administrator' => 'admin.dashboard',
            'chief' => 'chief.dashboard',
            default => 'staff.dashboard',
        };

        $indexRoute = match ($role) {
            'administrator' => 'admin.distributions.index',
            'chief' => 'chief.distributions.index',
            default => 'staff.distributions.index',
        };

        $showRoute = match ($role) {
            'administrator' => 'admin.distributions.show',
            'chief' => 'chief.distributions.show',
            default => 'staff.distributions.show',
        };

        $distributions = Distribution::with([
            'farmer',
            'assistanceRequest',
            'releasedBy',
            'items.item',
            'stockTransactions.item',
            'stockTransactions.recorder',
        ])
            ->latest('release_date')
            ->latest('id')
            ->paginate(10);

        $eligibleRequests = null;

        // Staff and Chief can see requests ready for distribution.
        if (in_array($role, ['staff', 'chief', 'administrator'], true)) {
            $requests = AssistanceRequest::with([
                'farmer',
                'items.item',
                'distributions.items',
            ])
                ->whereIn('status', [
                    'approved',
                    'partially_fulfilled',
                ])
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->get();

            $requests = $requests->map(function ($assistanceRequest) {
                $previouslyReleasedItems = $assistanceRequest->distributions
                    ->flatMap(function ($distribution) {
                        return $distribution->items;
                    });

                $totalRemaining = 0;

                foreach ($assistanceRequest->items as $requestItem) {
                    $previouslyReleased = $previouslyReleasedItems
                        ->where('item_id', $requestItem->item_id)
                        ->sum('quantity_released');

                    $remaining = max(
                        0,
                        round(
                            (float) $requestItem->quantity_approved
                            - (float) $previouslyReleased,
                            2
                        )
                    );

                    $requestItem->setAttribute(
                        'quantity_previously_released',
                        (float) $previouslyReleased
                    );

                    $requestItem->setAttribute(
                        'remaining_release_quantity',
                        $remaining
                    );

                    $totalRemaining += $remaining;
                }

                $assistanceRequest->setAttribute(
                    'remaining_release_quantity',
                    round($totalRemaining, 2)
                );

                return $assistanceRequest;
            })
                ->filter(function ($assistanceRequest) {
                    return $assistanceRequest->remaining_release_quantity > 0;
                })
                ->values();

            // Paginate after filtering so fully fulfilled requests are excluded.
            $perPage = 10;

            $currentPage = LengthAwarePaginator::resolveCurrentPage(
                'requests_page'
            );

        $eligibleRequests = new LengthAwarePaginator(
            $requests->forPage($currentPage, $perPage)->values(),
            $requests->count(),
            $perPage,
            $currentPage,
            [
                'path' => request()->url(),
                'pageName' => 'requests_page',
            ]
        );

        // Prepare release-item details for the Record Release modals.
        $eligibleRequests->getCollection()->transform(
            function ($assistanceRequest) {
                $previouslyReleasedItems = $assistanceRequest->distributions
                    ->flatMap(function ($distribution) {
                        return $distribution->items;
                    });

                $releaseItems = $assistanceRequest->items
                    ->map(function ($requestItem) use (
                        $previouslyReleasedItems
                    ) {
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

        $eligibleRequests->withQueryString();
        }

        return view('distributions.index', compact(
            'role',
            'dashboardRoute',
            'indexRoute',
            'showRoute',
            'distributions',
            'eligibleRequests'
        ));
    }

    public function create(AssistanceRequest $assistanceRequest)
    {
        if (!in_array($assistanceRequest->status, [
            'approved',
            'partially_fulfilled',
        ])) {
            return redirect()
                ->route(
                    match (auth()->user()->role) {
                        'administrator' => 'admin.assistance-requests.show',
                        'chief' => 'chief.assistance-requests.show',
                        default => 'staff.assistance-requests.show',
                    },
                    $assistanceRequest
                )
                ->with(
                    'error',
                    'Only approved or partially fulfilled requests can be released.'
                );
        }
        
        $assistanceRequest->load([
            'farmer',
            'items.item',
            'distributions.items',
        ]);

        $releaseItems = $assistanceRequest->items
            ->map(function ($requestItem) use ($assistanceRequest) {
                $quantityReleased = $assistanceRequest->distributions
                    ->flatMap(function ($distribution) {
                        return $distribution->items;
                    })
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

        if ($releaseItems->isEmpty()) {
            return redirect()
                ->route(
                    match (auth()->user()->role) {
                        'administrator' => 'admin.assistance-requests.show',
                        'chief' => 'chief.assistance-requests.show',
                        default => 'staff.assistance-requests.show',
                    },
                    $assistanceRequest
                )
                ->with(
                    'error',
                    'There are no remaining approved quantities available for release.'
                );
        }

        return view('distributions.create', compact(
            'assistanceRequest',
            'releaseItems'
        ));
    }

    public function store(Request $request, AssistanceRequest $assistanceRequest, ActivityLogger $activityLogger)
    {
        $validated = $request->validate([
            'release_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'receipt_reference' => [
                'nullable',
                'string',
                'max:100',
            ],
            'remarks' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*' => [
                'nullable',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:9999999999.99',
            ],
        ]);

        $selectedItems = collect($validated['items'])
            ->filter(function ($quantity) {
                return $quantity !== null && (float) $quantity > 0;
            });

        if ($selectedItems->isEmpty()) {
            throw ValidationException::withMessages([
                'items' => 'Enter a quantity greater than zero for at least one item.',
            ]);
        }

        $distribution = DB::transaction(function () use (
            $validated,
            $selectedItems,
            $assistanceRequest
        ) {
            $lockedRequest = AssistanceRequest::whereKey($assistanceRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($lockedRequest->status, [
                'approved',
                'partially_fulfilled',
            ])) {
                return false;
            }

            $requestItems = $lockedRequest->items()
                ->lockForUpdate()
                ->get()
                ->keyBy('item_id');

            // Make sure every submitted item belongs to this request.
            foreach ($selectedItems as $itemId => $quantity) {
                if (!$requestItems->has((int) $itemId)) {
                    throw ValidationException::withMessages([
                        'items' => 'One or more selected items do not belong to this assistance request.',
                    ]);
                }
            }

            $distributionCode = 'DIST-' . Str::upper(Str::random(8));

            while (Distribution::where(
                'distribution_code',
                $distributionCode
            )->exists()) {
                $distributionCode = 'DIST-' . Str::upper(Str::random(8));
            }

            $newDistribution = Distribution::create([
                'distribution_code' => $distributionCode,
                'farmer_id' => $lockedRequest->farmer_id,
                'assistance_request_id' => $lockedRequest->id,
                'release_date' => $validated['release_date'],
                'released_by' => auth()->id(),
                'remarks' => $validated['remarks'] ?? null,
                'receipt_reference' => $validated['receipt_reference'] ?? null,
            ]);

            foreach ($selectedItems as $itemId => $quantity) {
                $itemId = (int) $itemId;
                $quantity = round((float) $quantity, 2);

                $requestItem = $requestItems->get($itemId);

                // Calculate all previous releases for this request item.
                $previouslyReleased = DistributionItem::where('item_id', $itemId)
                    ->whereHas('distribution', function ($query) use ($lockedRequest) {
                        $query->where(
                            'assistance_request_id',
                            $lockedRequest->id
                        );
                    })
                    ->sum('quantity_released');

                $remainingApproved = round(
                    (float) $requestItem->quantity_approved
                    - (float) $previouslyReleased,
                    2
                );

                if ($quantity > $remainingApproved) {
                    throw ValidationException::withMessages([
                        'items.' . $itemId =>
                            'The release quantity exceeds the remaining approved quantity.',
                    ]);
                }

                // Lock the inventory item to prevent concurrent stock changes.
                $item = Item::whereKey($itemId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!$item->is_active) {
                    throw ValidationException::withMessages([
                        'items.' . $itemId =>
                            'This inventory item is no longer active.',
                    ]);
                }

                $stockBefore = round((float) $item->current_stock, 2);

                if ($quantity > $stockBefore) {
                    throw ValidationException::withMessages([
                        'items.' . $itemId =>
                            'The requested release quantity exceeds the current available stock.',
                    ]);
                }

                $stockAfter = round($stockBefore - $quantity, 2);

                // Save the actual released quantity.
                $newDistribution->items()->create([
                    'item_id' => $itemId,
                    'quantity_released' => $quantity,
                ]);

                // Deduct the actual released quantity from inventory.
                $item->update([
                    'current_stock' => $stockAfter,
                ]);

                // Record the corresponding Stock Out transaction.
                StockTransaction::create([
                    'item_id' => $itemId,
                    'transaction_type' => 'stock_out',
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockAfter,
                    'source' => 'Agricultural Assistance Distribution',
                    'reference_number' => $distributionCode,
                    'distribution_id' => $newDistribution->id,
                    'recorded_by' => auth()->id(),
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            }

            // Determine whether the request is partially or fully fulfilled.
            $allApprovedQuantitiesReleased = true;

            foreach ($requestItems as $itemId => $requestItem) {
                $totalReleased = DistributionItem::where('item_id', $itemId)
                    ->whereHas('distribution', function ($query) use ($lockedRequest) {
                        $query->where(
                            'assistance_request_id',
                            $lockedRequest->id
                        );
                    })
                    ->sum('quantity_released');

                $approvedQuantity = (float) $requestItem->quantity_approved;

                if (
                    round($approvedQuantity - (float) $totalReleased, 2) > 0
                ) {
                    $allApprovedQuantitiesReleased = false;
                }
            }

            $previousStatus = $lockedRequest->status;

            $newStatus = $allApprovedQuantitiesReleased
                ? 'fulfilled'
                : 'partially_fulfilled';

            $lockedRequest->update([
                'status' => $newStatus,
            ]);

            if ($previousStatus !== $newStatus) {
                RequestStatusHistory::create([
                    'assistance_request_id' => $lockedRequest->id,
                    'previous_status' => $previousStatus,
                    'new_status' => $newStatus,
                    'changed_by' => auth()->id(),
                    'remarks' => $validated['remarks']
                        ?? 'Request status updated after actual distribution.',
                ]);
            }

            return [
                'distribution' => $newDistribution,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
            ];
        });

        if (!$distribution) {
            return redirect()
                ->route(
                    match (auth()->user()->role) {
                        'administrator' => 'admin.assistance-requests.show',
                        'chief' => 'chief.assistance-requests.show',
                        default => 'staff.assistance-requests.show',
                    },
                    $assistanceRequest
                )
                ->with(
                    'error',
                    'This request is no longer eligible for distribution.'
                );
        }

        $distributionRecord = $distribution['distribution'];

        $activityLogger->log(
            'created',
            'Distributions',
            "Recorded distribution {$distributionRecord->distribution_code} for assistance request {$assistanceRequest->request_code}.",
            $distributionRecord
        );

        if (
            $distribution['previous_status'] !== $distribution['new_status']
        ) {
            $activityLogger->log(
                'status_updated',
                'Assistance Requests',
                "Distribution updated request {$assistanceRequest->request_code}: status changed from {$distribution['previous_status']} to {$distribution['new_status']}.",
                $assistanceRequest
            );
        }

        // Notify the registered farmer only when the request status changes.
        if (
            $distribution['previous_status'] !== $distribution['new_status'] &&
            $assistanceRequest->request_type === 'online'
        ) {
            $assistanceRequest->refresh();
            $assistanceRequest->load('farmer.user');

            $farmerUser = $assistanceRequest->farmer?->user;

            if ($farmerUser) {
                $farmerUser->notify(
                    new AssistanceRequestStatusUpdated(
                        $assistanceRequest,
                        $distribution['new_status']
                    )
                );
            }
        }


        if ($request->filled('_modal')) {
            return redirect()
                ->route(
                    match (auth()->user()->role) {
                        'administrator' => 'admin.assistance-requests.index',
                        'chief' => 'chief.assistance-requests.index',
                        default => 'staff.assistance-requests.index',
                    }
                )
                ->with(
                    'success',
                    'Distribution recorded successfully. Inventory has been updated.'
                );
        }

        return redirect()
            ->route(
                match (auth()->user()->role) {
                    'administrator' => 'admin.distributions.show',
                    'chief' => 'chief.distributions.show',
                    default => 'staff.distributions.show',
                },
                $distributionRecord
            )
            ->with(
                'success',
                'Distribution recorded successfully. Inventory has been updated.'
            );

    }

    public function show(Distribution $distribution)
    {
        $role = auth()->user()->role;

        $dashboardRoute = match ($role) {
            'administrator' => 'admin.dashboard',
            'chief' => 'chief.dashboard',
            default => 'staff.dashboard',
        };

        $indexRoute = match ($role) {
            'administrator' => 'admin.distributions.index',
            'chief' => 'chief.distributions.index',
            default => 'staff.distributions.index',
        };

        $distribution->load([
            'farmer',
            'assistanceRequest',
            'releasedBy',
            'items.item',
            'stockTransactions.item',
            'stockTransactions.recorder',
        ]);

        return view('distributions.show', compact(
            'role',
            'dashboardRoute',
            'indexRoute',
            'distribution'
        ));
    }
}
