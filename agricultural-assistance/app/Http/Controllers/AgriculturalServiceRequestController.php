<?php

namespace App\Http\Controllers;

use App\Models\AgriculturalService;
use App\Models\AgriculturalServiceRequest;
use App\Models\AgriculturalServiceRequestStatusHistory;
use App\Models\Farmer;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Notifications\AgriculturalServiceRequestStatusUpdated;

class AgriculturalServiceRequestController extends Controller
{

    //Farmer Requests


    public function farmerIndex()
    {
        $farmer = $this->getAuthenticatedFarmer();

        $requests = AgriculturalServiceRequest::with([
            'agriculturalService',
            'farmer',
            'creator',
            'reviewer',
            'statusHistories.changedBy',
        ])
            ->where('farmer_id', $farmer->id)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10);

        $services = AgriculturalService::where('status', 'published')
            ->orderBy('name')
            ->get();

        return view('farmer.service-requests.index', [
            'serviceRequests' => $requests,
            'services' => $services,
        ]);
    }


    public function farmerCreate()
    {
        $services = AgriculturalService::where('status', 'published')
            ->orderBy('name')
            ->get();

        return view('service-requests.create', compact('services'));
    }

    public function farmerStore(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        $farmer = $this->getAuthenticatedFarmer();

        $validated = $this->validateRequestDetails($request);

        $service = AgriculturalService::findOrFail(
            $validated['agricultural_service_id']
        );

        if ($service->status !== 'published') {
            return back()
                ->withErrors([
                    'agricultural_service_id' => 'The selected service is not currently available.',
                ])
                ->withInput();
        }

        $serviceRequest = DB::transaction(function () use (
            $farmer,
            $service,
            $validated,
            $request
        ) {
            $serviceRequest = AgriculturalServiceRequest::create([
                'request_code' => $this->generateRequestCode(),
                'farmer_id' => $farmer->id,
                'agricultural_service_id' => $service->id,
                'machinery_type' => $validated['machinery_type'] ?? null,
                'request_type' => 'online',
                'status' => 'pending',
                'created_by' => $request->user()->id,
            ]);

            $this->recordStatusHistory(
                $serviceRequest,
                null,
                'pending',
                $request->user()->id
            );

            return $serviceRequest;
        });

        $activityLogger->log(
            'created',
            'Agricultural Service Requests',
            "Farmer submitted agricultural service request {$serviceRequest->request_code}.",
            $serviceRequest
        );

        return redirect()
            ->route('farmer.service-requests.show', $serviceRequest)
            ->with('success', 'Agricultural service request submitted successfully.');
    }

    public function farmerShow(AgriculturalServiceRequest $agriculturalServiceRequest)
    {
        $farmer = $this->getAuthenticatedFarmer();

        abort_unless(
            $agriculturalServiceRequest->farmer_id === $farmer->id,
            403
        );

        return $this->showRequest($agriculturalServiceRequest);
    }

    /*
    |--------------------------------------------------------------------------
    | Staff Requests
    |--------------------------------------------------------------------------
    */

    public function staffIndex(Request $request)
    {
        return $this->managedIndex($request);
    }

    public function staffCreate()
    {
        return $this->managedCreate();
    }

    public function staffStore(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        return $this->storeWalkInRequest($request, $activityLogger);
    }

    public function staffShow(AgriculturalServiceRequest $agriculturalServiceRequest)
    {
        return $this->showRequest($agriculturalServiceRequest);
    }


    public function staffReview(
        Request $request,
        AgriculturalServiceRequest $agriculturalServiceRequest
    ) {
        $validated = $request->validate([
            'review_remarks' => ['required', 'string', 'max:5000'],
        ]);

        abort_unless($agriculturalServiceRequest->status === 'pending', 422);

        DB::transaction(function () use (
            $agriculturalServiceRequest,
            $validated,
            $request
        ) {
            $serviceRequest = AgriculturalServiceRequest::whereKey(
                $agriculturalServiceRequest->id
            )->lockForUpdate()->firstOrFail();

            abort_unless($serviceRequest->status === 'pending', 422);

            $previousStatus = $serviceRequest->status;

            $serviceRequest->update([
                'status' => 'under_review',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_remarks' => $validated['review_remarks'],
            ]);

            $this->recordStatusHistory(
                $serviceRequest,
                $previousStatus,
                'under_review',
                $request->user()->id,
                $validated['review_remarks']
            );
        });

        return redirect()
            ->route('staff.service-requests.show', $agriculturalServiceRequest)
            ->with('success', 'Service request marked as under review.');
    }

    //Chief Requests

    public function chiefIndex(Request $request)
    {
        return $this->managedIndex($request);
    }

    public function chiefCreate()
    {
        return $this->managedCreate();
    }

    public function chiefStore(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        return $this->storeWalkInRequest($request, $activityLogger);
    }

    public function chiefShow(AgriculturalServiceRequest $agriculturalServiceRequest)
    {
        return $this->showRequest($agriculturalServiceRequest);
    }

    public function chiefReview(
        Request $request,
        AgriculturalServiceRequest $agriculturalServiceRequest
    ) {
        $validated = $request->validate([
            'remarks' => ['required', 'string', 'max:5000'],
        ]);

        abort_unless($agriculturalServiceRequest->status === 'pending', 422);

        DB::transaction(function () use (
            $agriculturalServiceRequest,
            $validated,
            $request
        ) {
            $serviceRequest = AgriculturalServiceRequest::whereKey(
                $agriculturalServiceRequest->id
            )->lockForUpdate()->firstOrFail();

            abort_unless($serviceRequest->status === 'pending', 422);

            $previousStatus = $serviceRequest->status;

            $serviceRequest->update([
                'status' => 'under_review',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_remarks' => $validated['remarks'],
            ]);

            $this->recordStatusHistory(
                $serviceRequest,
                $previousStatus,
                'under_review',
                $request->user()->id,
                $validated['remarks']
            );
        });

        return redirect()
            ->route('chief.service-requests.show', $agriculturalServiceRequest)
            ->with('success', 'Service request marked as under review.');
    }

    public function chiefDecision(
        Request $request,
        AgriculturalServiceRequest $agriculturalServiceRequest
    ) {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'remarks' => ['required', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use (
            $agriculturalServiceRequest,
            $validated,
            $request
        ) {
            $serviceRequest = AgriculturalServiceRequest::whereKey(
                $agriculturalServiceRequest->id
            )->lockForUpdate()->firstOrFail();

            abort_unless(
                in_array($serviceRequest->status, ['pending', 'under_review'], true),
                422
            );

            $previousStatus = $serviceRequest->status;

            $serviceRequest->update([
                'status' => $validated['decision'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_remarks' => $validated['remarks'],
            ]);

            $this->recordStatusHistory(
                $serviceRequest,
                $previousStatus,
                $validated['decision'],
                $request->user()->id,
                $validated['remarks']
            );
        });

        // Notify the registered farmer after the decision is committed.
        $agriculturalServiceRequest->refresh();

        if ($agriculturalServiceRequest->request_type === 'online') {
            $agriculturalServiceRequest->load('farmer.user');

            $farmerUser = $agriculturalServiceRequest->farmer?->user;

            if ($farmerUser) {
                $farmerUser->notify(
                    new AgriculturalServiceRequestStatusUpdated(
                        $agriculturalServiceRequest,
                        $validated['decision']
                    )
                );
            }
        }
        

        return redirect()
            ->route('chief.service-requests.show', $agriculturalServiceRequest)
            ->with(
                'success',
                'Service request ' . $validated['decision'] . ' successfully.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Administrator Requests
    |--------------------------------------------------------------------------
    */

    public function adminIndex(Request $request)
    {
        return $this->managedIndex($request);
    }

    public function adminCreate()
    {
        return $this->managedCreate();
    }

    public function adminStore(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        return $this->storeWalkInRequest($request, $activityLogger);
    }

    public function adminShow(AgriculturalServiceRequest $agriculturalServiceRequest)
    {
        return $this->showRequest($agriculturalServiceRequest);
    }


    public function adminDecision(
        Request $request,
        AgriculturalServiceRequest $agriculturalServiceRequest
    ) {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approved', 'rejected'])],
            'remarks' => ['required', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use (
            $agriculturalServiceRequest,
            $validated,
            $request
        ) {
            $serviceRequest = AgriculturalServiceRequest::whereKey(
                $agriculturalServiceRequest->id
            )->lockForUpdate()->firstOrFail();

            abort_unless(
                in_array($serviceRequest->status, ['pending', 'under_review'], true),
                422
            );

            $previousStatus = $serviceRequest->status;

            $serviceRequest->update([
                'status' => $validated['decision'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'review_remarks' => $validated['remarks'],
            ]);

            $this->recordStatusHistory(
                $serviceRequest,
                $previousStatus,
                $validated['decision'],
                $request->user()->id,
                $validated['remarks']
            );
        });

        $agriculturalServiceRequest->refresh();

        if ($agriculturalServiceRequest->request_type === 'online') {
            $agriculturalServiceRequest->load('farmer.user');

            $farmerUser = $agriculturalServiceRequest->farmer?->user;

            if ($farmerUser) {
                $farmerUser->notify(
                    new AgriculturalServiceRequestStatusUpdated(
                        $agriculturalServiceRequest,
                        $validated['decision']
                    )
                );
            }
        }

        return redirect()
            ->route('admin.service-requests.show', $agriculturalServiceRequest)
            ->with(
                'success',
                'Service request ' . $validated['decision'] . ' successfully.'
            );
    }

    //Shared Requests Operations

    private function managedIndex(Request $request)
    {
        $query = AgriculturalServiceRequest::with([
            'farmer',
            'agriculturalService',
        ]);

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('request_code', 'like', "%{$search}%")
                    ->orWhereHas('farmer', function ($farmerQuery) use ($search) {
                        $farmerQuery->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('request_type')) {
            $query->where('request_type', $request->request_type);
        }

        $serviceRequests = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $farmers = Farmer::where('status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $services = AgriculturalService::where('status', 'published')
            ->orderBy('name')
            ->get();

        return view('service-requests.index', compact(
            'serviceRequests',
            'farmers',
            'services'
        ));
    }

    private function managedCreate()
    {
        $farmers = Farmer::where('status', 'active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        $services = AgriculturalService::where('status', 'published')
            ->orderBy('name')
            ->get();

        return view('service-requests.create', compact('farmers', 'services'));
    }

    private function storeWalkInRequest(
        Request $request,
        ActivityLogger $activityLogger
    ) {
        $validated = $this->validateRequestDetails($request);

        $validated['farmer_id'] = $request->validate([
            'farmer_id' => [
                'required',
                'integer',
                Rule::exists('farmers', 'id')->where(
                    fn ($query) => $query->where('status', 'active')
                ),
            ],
        ])['farmer_id'];

        $service = AgriculturalService::findOrFail(
            $validated['agricultural_service_id']
        );

        if ($service->status !== 'published') {
            return back()
                ->withErrors([
                    'agricultural_service_id' => 'The selected service is not currently available.',
                ])
                ->withInput();
        }

        $serviceRequest = DB::transaction(function () use (
            $validated,
            $service,
            $request
        ) {
            $serviceRequest = AgriculturalServiceRequest::create([
                'request_code' => $this->generateRequestCode(),
                'farmer_id' => $validated['farmer_id'],
                'agricultural_service_id' => $service->id,
                'machinery_type' => $validated['machinery_type'] ?? null,
                'request_type' => 'walk_in',
                'status' => 'pending',
                'created_by' => $request->user()->id,
            ]);

            $this->recordStatusHistory(
                $serviceRequest,
                null,
                'pending',
                $request->user()->id
            );

            return $serviceRequest;
        });

        $activityLogger->log(
            'created',
            'Agricultural Service Requests',
            "Recorded walk-in agricultural service request {$serviceRequest->request_code}.",
            $serviceRequest
        );

        return redirect()
            ->route($this->indexRoute())
            ->with('success', 'Walk-in agricultural service request recorded successfully.');
    }

    private function showRequest(
        AgriculturalServiceRequest $agriculturalServiceRequest
    ) {
        $agriculturalServiceRequest->load([
            'farmer',
            'agriculturalService',
            'creator',
            'reviewer',
            'statusHistories.changedBy',
        ]);

        return view(
            'service-requests.show',
            ['serviceRequest' => $agriculturalServiceRequest]
        );
    }

    private function validateRequestDetails(Request $request): array
    {
        $validated = $request->validate([
            'agricultural_service_id' => [
                'required',
                'integer',
                'exists:agricultural_services,id',
            ],
            'machinery_type' => [
                'nullable',
                Rule::in([
                    'four_wheel_tractor',
                    'hand_tractor',
                    'auger',
                ]),
            ],
        ]);

        $service = AgriculturalService::findOrFail(
            $validated['agricultural_service_id']
        );

        if ($service->name === 'Machinery Assistance') {
            $request->validate([
                'machinery_type' => ['required', Rule::in([
                    'four_wheel_tractor',
                    'hand_tractor',
                    'auger',
                ])],
            ]);
        }

        return $validated;
    }

    private function getAuthenticatedFarmer(): Farmer
    {
        $farmer = Farmer::where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();

        abort_unless($farmer, 403, 'No active farmer record is associated with this account.');

        return $farmer;
    }

    private function generateRequestCode(): string
    {
        do {
            $code = 'ASR-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
        } while (AgriculturalServiceRequest::where('request_code', $code)->exists());

        return $code;
    }

    private function recordStatusHistory(
        AgriculturalServiceRequest $serviceRequest,
        ?string $previousStatus,
        string $newStatus,
        ?int $changedBy,
        ?string $remarks = null
    ): void {
        AgriculturalServiceRequestStatusHistory::create([
            'agricultural_service_request_id' => $serviceRequest->id,
            'previous_status' => $previousStatus,
            'new_status' => $newStatus,
            'changed_by' => $changedBy,
            'remarks' => $remarks,
        ]);
    }

    private function indexRoute(): string
    {
        return match (auth()->user()->role) {
            'administrator' => 'admin.service-requests.index',
            'chief' => 'chief.service-requests.index',
            default => 'staff.service-requests.index',
        };
    }
}
