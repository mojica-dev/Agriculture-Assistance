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
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    private function publishedAnnouncements()
    {
        return Announcement::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();
    }
    /**
     * Administrator dashboard.
     */
    public function admin()
    {
        return view('dashboards.admin', [
            'analytics' => $this->officeAnalytics(true),
            'announcements' => $this->publishedAnnouncements(),
        ]);
    }

    /**
     * Chief dashboard.
     */
    public function chief()
    {
        return view('dashboards.chief', [
            'analytics' => $this->officeAnalytics(),
            'announcements' => $this->publishedAnnouncements(),
        ]);
    }

    /**
     * Staff dashboard.
     */
    public function staff()
    {
        return view('dashboards.staff', [
            'analytics' => $this->officeAnalytics(),
            'announcements' => $this->publishedAnnouncements(),
        ]);
    }

    /**
     * Farmer dashboard.
     */
    public function farmer()
    {
        $farmer = auth()->user()->farmer;

        abort_unless($farmer, 404, 'Farmer profile not found.');

        $assistanceRequests = $farmer->assistanceRequests();
        $distributions = $farmer->distributions();

        $serviceRequests = AgriculturalServiceRequest::query()
            ->where('farmer_id', $farmer->id);

        $analytics = [
            'assistance_requests' => [
                'total' => (clone $assistanceRequests)->count(),
                'by_status' => $this->statusCounts(
                    AssistanceRequest::class,
                    $farmer->id
                ),
                'recent' => (clone $assistanceRequests)
                    ->with('program')
                    ->orderByDesc('updated_at')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get(),
                'monthly' => $this->monthlyTrend(
                    AssistanceRequest::class,
                    'request_date',
                    $farmer->id
                ),
            ],

            'service_requests' => [
                'total' => (clone $serviceRequests)->count(),
                'by_status' => $this->statusCounts(
                    AgriculturalServiceRequest::class,
                    $farmer->id
                ),
                'recent' => (clone $serviceRequests)
                    ->with('agriculturalService')
                    ->orderByDesc('updated_at')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get(),
                'monthly' => $this->monthlyTrend(
                    AgriculturalServiceRequest::class,
                    'created_at',
                    $farmer->id
                ),
            ],

            'distributions' => [
                'total' => (clone $distributions)->count(),
                'recent' => (clone $distributions)
                    ->with('items.item')
                    ->orderByDesc('release_date')
                    ->orderByDesc('id')
                    ->limit(5)
                    ->get(),
            ],
        ];

        $announcements = $this->publishedAnnouncements();

        return view('dashboards.farmer', compact('farmer', 'analytics', 'announcements'));
    }

    /**
     * Shared office analytics for Administrator, Chief, and Staff.
     */
    private function officeAnalytics(bool $administrator = false): array
    {
        $data = [
            'farmers' => [
                'total' => Farmer::count(),

                'registered' => Farmer::where(
                    'registration_type',
                    'registered'
                )->count(),

                'walk_in' => Farmer::where(
                    'registration_type',
                    'walk_in'
                )->count(),

                'active' => Farmer::where('status', 'active')->count(),

                'inactive' => Farmer::where('status', 'inactive')->count(),

                'by_barangay' => Farmer::query()
                    ->selectRaw(
                        "COALESCE(barangay, 'Not specified') as label,
                        COUNT(*) as total"
                    )
                    ->groupBy('barangay')
                    ->orderByDesc('total')
                    ->limit(10)
                    ->get(),
            ],

            'programs' => [
                'total' => AssistanceProgram::count(),

                'by_status' => $this->statusCounts(
                    AssistanceProgram::class
                ),

                'with_requests' => AssistanceRequest::whereNotNull(
                    'program_id'
                )->count(),
            ],

            'assistance_requests' => [
                'total' => AssistanceRequest::count(),

                'by_status' => $this->statusCounts(
                    AssistanceRequest::class
                ),

                'by_type' => $this->groupCounts(
                    AssistanceRequest::class,
                    'request_type'
                ),

                'monthly' => $this->monthlyTrend(
                    AssistanceRequest::class,
                    'request_date'
                ),

                'recent' => AssistanceRequest::with([
                    'farmer',
                    'program',
                ])
                    ->orderByDesc('updated_at')
                    ->orderByDesc('id')
                    ->limit(8)
                    ->get(),
            ],

            'services' => [
                'total' => AgriculturalService::count(),

                'by_status' => $this->statusCounts(
                    AgriculturalService::class
                ),

                'requests_total' => AgriculturalServiceRequest::count(),
            ],

            'service_requests' => [
                'total' => AgriculturalServiceRequest::count(),

                'by_status' => $this->statusCounts(
                    AgriculturalServiceRequest::class
                ),

                'by_type' => $this->groupCounts(
                    AgriculturalServiceRequest::class,
                    'request_type'
                ),

                'monthly' => $this->monthlyTrend(
                    AgriculturalServiceRequest::class,
                    'created_at'
                ),

                'recent' => AgriculturalServiceRequest::with([
                    'farmer',
                    'agriculturalService',
                ])
                    ->orderByDesc('updated_at')
                    ->orderByDesc('id')
                    ->limit(8)
                    ->get(),
            ],

            'distributions' => [
                'total' => Distribution::count(),

                'unique_beneficiaries' => Distribution::distinct()
                    ->count('farmer_id'),

                'monthly' => $this->monthlyTrend(
                    Distribution::class,
                    'release_date'
                ),

                'recent' => Distribution::with([
                    'farmer',
                    'releasedBy',
                ])
                    ->orderByDesc('release_date')
                    ->orderByDesc('id')
                    ->limit(8)
                    ->get(),
            ],

            'inventory' => [
                'total' => Item::count(),

                'active' => Item::where('is_active', true)->count(),

                'inactive' => Item::where('is_active', false)->count(),

                'low_stock' => Item::where('is_active', true)
                    ->whereColumn(
                        'current_stock',
                        '<=',
                        'reorder_level'
                    )
                    ->with('category')
                    ->orderBy('current_stock')
                    ->limit(10)
                    ->get(),

                'low_stock_count' => Item::where('is_active', true)
                    ->whereColumn(
                        'current_stock',
                        '<=',
                        'reorder_level'
                    )
                    ->count(),

                'stock_transactions' => $this->groupCounts(
                    StockTransaction::class,
                    'transaction_type'
                ),
            ],

            'announcements' => [
                'total' => Announcement::count(),

                'by_status' => $this->statusCounts(
                    Announcement::class
                ),

                'published' => Announcement::where(
                    'status',
                    'published'
                )->count(),
            ],
        ];

        if ($administrator) {
            $data['users'] = [
                'total' => User::count(),

                'active' => User::where('status', 'active')->count(),

                'inactive' => User::where('status', 'inactive')->count(),

                'by_role' => $this->groupCounts(User::class, 'role'),

                'by_status' => $this->groupCounts(User::class, 'status'),
            ];

            $data['activities'] = [
                'total' => ActivityLog::count(),

                'recent' => ActivityLog::with('user')
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->limit(10)
                    ->get(),

                'by_module' => $this->groupCounts(
                    ActivityLog::class,
                    'module'
                ),

                'by_action' => $this->groupCounts(
                    ActivityLog::class,
                    'action'
                ),
            ];
        }

        return $data;
    }

    /**
     * Count records grouped by their status.
     */
    private function statusCounts(
        string $model,
        ?int $farmerId = null
    ): array {
        $query = $model::query();

        if ($farmerId !== null) {
            $query->where('farmer_id', $farmerId);
        }

        return $query
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * Count records grouped by a specified database column.
     */
    private function groupCounts(
        string $model,
        string $column
    ): array {
        return $model::query()
            ->select($column, DB::raw('COUNT(*) as total'))
            ->groupBy($column)
            ->pluck('total', $column)
            ->map(fn ($total) => (int) $total)
            ->all();
    }

      //Generate a six-month trend

    private function monthlyTrend(
        string $model,
        string $dateColumn,
        ?int $farmerId = null
    ): array {
        $query = $model::query();

        if ($farmerId !== null) {
            $query->where('farmer_id', $farmerId);
        }

        $earliestDate = (clone $query)->min($dateColumn);

        if (!$earliestDate) {
            return [
                'labels' => [],
                'values' => [],
            ];
        }

        $start = \Illuminate\Support\Carbon::parse($earliestDate)
            ->startOfMonth();

        $end = now()->startOfMonth();

        $results = (clone $query)
            ->whereBetween($dateColumn, [
                $start,
                $end->copy()->endOfMonth(),
            ])
            ->selectRaw(
                "DATE_FORMAT({$dateColumn}, '%Y-%m') as period,
                COUNT(*) as total"
            )
            ->groupBy('period')
            ->pluck('total', 'period');

        $labels = [];
        $values = [];

        $current = $start->copy();

        while ($current <= $end) {
            $period = $current->format('Y-m');

            $labels[] = $current->format('M Y');
            $values[] = (int) ($results[$period] ?? 0);

            $current->addMonth();
        }

        return [
            'labels' => $labels,
            'values' => $values,
        ];
    }
}
