<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AgriculturalService;
use App\Models\AgriculturalServiceRequest;
use App\Models\Announcement;
use App\Models\AssistanceProgram;
use App\Models\AssistanceRequest;
use App\Models\Distribution;
use App\Models\Farmer;
use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private array $categories = [
        'farmers' => 'Farmer / Beneficiary Reports',
        'programs' => 'Agricultural Program Reports',
        'assistance_requests' => 'Assistance Request Reports',
        'distributions' => 'Distribution Reports',
        'inventory' => 'Inventory Reports',
        'service_requests' => 'Agricultural Service Reports',
        'announcements' => 'Announcement Reports',
        'activity_logs' => 'System Activity Reports',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'category' => 'nullable|in:farmers,programs,assistance_requests,distributions,inventory,service_requests,announcements,activity_logs',
            'search' => 'nullable|string|max:255',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'status' => 'nullable|string|max:50',
            'barangay' => 'nullable|string|max:255',
            'request_type' => 'nullable|string|max:50',
            'module' => 'nullable|string|max:100',
            'action' => 'nullable|string|max:100',
        ]);

        $category = $filters['category'] ?? 'farmers';

        $this->authorizeCategory($category);

        $query = $this->buildQuery($category, $filters);

        $query = match ($category) {
            'programs' => $query
                ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
                ->orderByDesc('updated_at')
                ->orderByDesc('id'),

            'distributions' => $query
                ->orderByDesc('release_date')
                ->orderByDesc('id'),

            'announcements' => $query
                ->orderByDesc('published_at')
                ->orderByDesc('id'),

            'activity_logs' => $query
                ->orderByDesc('created_at')
                ->orderByDesc('id'),

            default => $query
                ->orderByDesc('updated_at')
                ->orderByDesc('id'),
        };

        $records = $query->paginate(15)->withQueryString();

        $records->through(
            fn ($record) => $this->formatRow($category, $record)
        );

        return view('reports.index', [
            'categories' => $this->availableCategories(),
            'category' => $category,
            'categoryTitle' => $this->categories[$category],
            'filters' => $filters,
            'columns' => $this->columnsFor($category),
            'records' => $records,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $request->validate([
            'category' => 'required|in:farmers,programs,assistance_requests,distributions,inventory,service_requests,announcements,activity_logs',
            'search' => 'nullable|string|max:255',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'status' => 'nullable|string|max:50',
            'barangay' => 'nullable|string|max:255',
            'request_type' => 'nullable|string|max:50',
            'module' => 'nullable|string|max:100',
            'action' => 'nullable|string|max:100',
        ]);

        $category = $filters['category'];

        $this->authorizeCategory($category);

        $query = $this->buildQuery($category, $filters);

        $filename = $category . '_report_' . now()->format('Y-m-d_H-i-s') . '.csv';

        return response()->streamDownload(function () use ($query, $category) {
            $handle = fopen('php://output', 'w');

            // Add a UTF-8 BOM for compatibility with Microsoft Excel.
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, $this->columnsFor($category));

            $query->chunkById(500, function ($records) use ($handle, $category) {
                foreach ($records as $record) {
                    fputcsv($handle, $this->formatRow($category, $record));
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function authorizeCategory(string $category): void
    {
        if (
            $category === 'activity_logs' &&
            auth()->user()->role !== 'administrator'
        ) {
            abort(403, 'You are not authorized to access System Activity Reports.');
        }
    }

    private function availableCategories(): array
    {
        $categories = $this->categories;

        if (auth()->user()->role !== 'administrator') {
            unset($categories['activity_logs']);
        }

        return $categories;
    }

    private function buildQuery(string $category, array $filters): Builder
    {
        $query = match ($category) {
            'farmers' => Farmer::query(),

            'programs' => AssistanceProgram::query()
                ->with('creator'),

            'assistance_requests' => AssistanceRequest::query()
                ->with(['farmer', 'program', 'reviewer']),

            'distributions' => Distribution::query()
                ->with([
                    'farmer',
                    'assistanceRequest',
                    'releasedBy',
                    'items.item',
                ]),

            'inventory' => Item::query()
                ->with('category'),

            'service_requests' => AgriculturalServiceRequest::query()
                ->with(['farmer', 'agriculturalService', 'reviewer']),

            'announcements' => Announcement::query()
                ->with('creator'),

            'activity_logs' => ActivityLog::query()
                ->with(['user', 'subject']),

            default => abort(404),
        };

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function (Builder $q) use ($category, $search) {
                switch ($category) {
                    case 'farmers':
                        $q->where('farmer_code', 'like', "%{$search}%")
                            ->orWhere('first_name', 'like', "%{$search}%")
                            ->orWhere('middle_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('barangay', 'like', "%{$search}%")
                            ->orWhere('rsbsa_number', 'like', "%{$search}%");
                        break;

                    case 'programs':
                        $q->where('program_code', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                        break;

                    case 'assistance_requests':
                        $q->where('request_code', 'like', "%{$search}%")
                            ->orWhere('purpose', 'like', "%{$search}%")
                            ->orWhereHas('farmer', function ($farmer) use ($search) {
                                $farmer->where('first_name', 'like', "%{$search}%")
                                    ->orWhere('last_name', 'like', "%{$search}%")
                                    ->orWhere('farmer_code', 'like', "%{$search}%");
                            })
                            ->orWhereHas('program', function ($program) use ($search) {
                                $program->where('name', 'like', "%{$search}%");
                            });
                        break;

                    case 'distributions':
                        $q->where('distribution_code', 'like', "%{$search}%")
                            ->orWhere('receipt_reference', 'like', "%{$search}%")
                            ->orWhereHas('farmer', function ($farmer) use ($search) {
                                $farmer->where('first_name', 'like', "%{$search}%")
                                    ->orWhere('last_name', 'like', "%{$search}%")
                                    ->orWhere('farmer_code', 'like', "%{$search}%");
                            });
                        break;

                    case 'inventory':
                        $q->where('item_code', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                        break;

                    case 'service_requests':
                        $q->where('request_code', 'like', "%{$search}%")
                            ->orWhereHas('farmer', function ($farmer) use ($search) {
                                $farmer->where('first_name', 'like', "%{$search}%")
                                    ->orWhere('last_name', 'like', "%{$search}%")
                                    ->orWhere('farmer_code', 'like', "%{$search}%");
                            })
                            ->orWhereHas('agriculturalService', function ($service) use ($search) {
                                $service->where('name', 'like', "%{$search}%");
                            });
                        break;

                    case 'announcements':
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('content', 'like', "%{$search}%");
                        break;

                    case 'activity_logs':
                        $q->where('description', 'like', "%{$search}%")
                            ->orWhere('module', 'like', "%{$search}%")
                            ->orWhere('action', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($user) use ($search) {
                                $user->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                        break;
                }
            });
        }

        if (!empty($filters['status']) && in_array($category, [
            'farmers',
            'programs',
            'assistance_requests',
            'service_requests',
            'inventory',
            'announcements',
        ])) {
            if ($category === 'inventory') {
                if ($filters['status'] === 'active') {
                    $query->where('is_active', true);
                } elseif ($filters['status'] === 'inactive') {
                    $query->where('is_active', false);
                } elseif ($filters['status'] === 'low_stock') {
                    $query->whereColumn('current_stock', '<=', 'reorder_level');
                }
            } else {
                $query->where('status', $filters['status']);
            }
        }

        if (!empty($filters['barangay']) && $category === 'farmers') {
            $query->where('barangay', $filters['barangay']);
        }

        if (!empty($filters['request_type'])) {
            if (in_array($category, ['assistance_requests', 'service_requests'])) {
                $query->where('request_type', $filters['request_type']);
            }
        }

        if (!empty($filters['module']) && $category === 'activity_logs') {
            $query->where('module', $filters['module']);
        }

        if (!empty($filters['action']) && $category === 'activity_logs') {
            $query->where('action', $filters['action']);
        }

        $dateColumn = match ($category) {
            'assistance_requests', 'service_requests' => 'created_at',
            'distributions' => 'release_date',
            'announcements' => 'published_at',
            default => 'created_at',
        };

        if (!empty($filters['date_from'])) {
            $query->whereDate($dateColumn, '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate($dateColumn, '<=', $filters['date_to']);
        }

        return $query;
    }

    private function columnsFor(string $category): array
    {
        return match ($category) {
            'farmers' => [
                'Farmer Code',
                'Full Name',
                'Sex',
                'Contact Number',
                'Email',
                'Barangay',
                'Farm Area',
                'Farm Type',
                'RSBSA Number',
                'Registration Type',
                'Status',
                'Registration Date',
            ],

            'programs' => [
                'Program Code',
                'Program Name',
                'Start Date',
                'End Date',
                'Status',
                'Created By',
                'Date Created',
            ],

            'assistance_requests' => [
                'Request Code',
                'Farmer',
                'Program',
                'Request Date',
                'Request Type',
                'Status',
                'Reviewed By',
                'Reviewed At',
                'Remarks',
            ],

            'distributions' => [
                'Distribution Code',
                'Farmer',
                'Assistance Request',
                'Release Date',
                'Released By',
                'Released Items',
                'Receipt Reference',
                'Remarks',
            ],

            'inventory' => [
                'Item Code',
                'Item Name',
                'Category',
                'Unit',
                'Current Stock',
                'Reorder Level',
                'Stock Status',
                'Active Status',
            ],

            'service_requests' => [
                'Request Code',
                'Farmer',
                'Agricultural Service',
                'Machinery Type',
                'Request Type',
                'Status',
                'Reviewed By',
                'Reviewed At',
                'Remarks',
            ],

            'announcements' => [
                'Title',
                'Status',
                'Published At',
                'Created By',
                'Date Created',
            ],

            'activity_logs' => [
                'User',
                'Action',
                'Module',
                'Description',
                'Subject',
                'IP Address',
                'Date and Time',
            ],

            default => [],
        };
    }

    private function formatRow(string $category, $record): array
    {
        return match ($category) {
            'farmers' => [
                $record->farmer_code,
                $record->full_name,
                $record->sex,
                $record->contact_number,
                $record->email,
                $record->barangay,
                $record->farm_area
                    ? $record->farm_area . ' ' . $record->farm_area_unit
                    : null,
                $record->farm_type,
                $record->rsbsa_number,
                $record->registration_type,
                $record->status,
                $record->created_at?->format('Y-m-d'),
            ],

            'programs' => [
                $record->program_code,
                $record->name,
                $record->start_date?->format('Y-m-d'),
                $record->end_date?->format('Y-m-d'),
                $record->status,
                $record->creator?->name,
                $record->created_at?->format('Y-m-d'),
            ],

            'assistance_requests' => [
                $record->request_code,
                $record->farmer?->full_name,
                $record->program?->name,
                $record->request_date?->format('Y-m-d'),
                $record->request_type,
                $record->status,
                $record->reviewer?->name,
                $record->reviewed_at?->format('Y-m-d H:i:s'),
                $record->review_remarks,
            ],

            'distributions' => [
                $record->distribution_code,
                $record->farmer?->full_name,
                $record->assistanceRequest?->request_code,
                $record->release_date?->format('Y-m-d'),
                $record->releasedBy?->name,

                $record->items->map(function ($distributionItem) {
                    $itemName = $distributionItem->item?->name ?? 'Unknown Item';
                    $unit = $distributionItem->item?->unit ?? '';

                    return $itemName . ' - '
                        . number_format((float) $distributionItem->quantity_released, 2)
                        . ' ' . $unit;
                })->implode('; '),

                $record->receipt_reference,
                $record->remarks,
            ],
            'inventory' => [
                $record->item_code,
                $record->name,
                $record->category?->name,
                $record->unit,
                $record->current_stock,
                $record->reorder_level,
                $record->current_stock <= $record->reorder_level
                    ? 'Low Stock'
                    : 'Sufficient Stock',
                $record->is_active ? 'Active' : 'Inactive',
            ],

            'service_requests' => [
                $record->request_code,
                $record->farmer?->full_name,
                $record->agriculturalService?->name,
                $record->machinery_type,
                $record->request_type,
                $record->status,
                $record->reviewer?->name,
                $record->reviewed_at?->format('Y-m-d H:i:s'),
                $record->review_remarks,
            ],

            'announcements' => [
                $record->title,
                $record->status,
                $record->published_at?->format('Y-m-d H:i:s'),
                $record->creator?->name,
                $record->created_at?->format('Y-m-d'),
            ],

            'activity_logs' => [
                $record->user?->name ?? 'Deleted User',
                $record->action,
                $record->module,
                $record->description,
                $record->subject
                    ? class_basename($record->subject_type) . ' #' . $record->subject_id
                    : null,
                $record->ip_address,
                $record->created_at?->format('Y-m-d H:i:s'),
            ],

            default => [],
        };
    }
}