
@extends('layouts.app')

@section('title', 'Stock Transaction History')

@section('content')
@php
    $role = auth()->user()->role;

    $dashboardRoute = match ($role) {
        'administrator' => 'admin.dashboard',
        'chief' => 'chief.dashboard',
        default => 'staff.dashboard',
    };

    $createRoute = match ($role) {
        'administrator' => 'admin.stock-transactions.create',
        'chief' => 'chief.stock-transactions.create',
        default => 'staff.stock-transactions.create',
    };
@endphp

<div class="container py-4">
    @include('stock-transactions.partials.create-modal-form')

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2>Stock Transaction History</h2>
            <p class="text-muted mb-0">View and monitor inventory stock movements.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route($dashboardRoute) }}"
               class="btn back-to-dashboard">
                <i class="bi bi-arrow-left me-1"></i>Dashboard
            </a>

            <button type="button"
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#createStockTransactionModal">
                <i class="bi bi-plus-circle me-1"></i>
                Record Stock Transaction
            </button>
        </div>
    </div>


    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Item Code</th>
                            <th>Item Name</th>
                            <th>Transaction Type</th>
                            <th>Quantity</th>
                            <th>Stock Before</th>
                            <th>Stock After</th>
                            <th>Source</th>
                            <th>Reference Number</th>
                            <th>Recorded By</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>
                                    {{ $transaction->created_at->format('M d, Y h:i A') }}
                                </td>

                                <td>
                                    {{ $transaction->item->item_code ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $transaction->item->name ?? 'Deleted Item' }}
                                </td>

                                <td>
                                    @if ($transaction->transaction_type === 'stock_in')
                                        <span class="badge bg-success">Stock In</span>
                                    @elseif ($transaction->transaction_type === 'stock_out')
                                        <span class="badge bg-danger">Stock Out</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Adjustment</span>
                                    @endif
                                </td>

                                <td>{{ number_format((float) $transaction->quantity, 2) }}</td>

                                <td>{{ number_format((float) $transaction->stock_before, 2) }}</td>

                                <td>{{ number_format((float) $transaction->stock_after, 2) }}</td>

                                <td>{{ $transaction->source ?? '—' }}</td>

                                <td>{{ $transaction->reference_number ?? '—' }}</td>

                                <td>{{ $transaction->recorder->name ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    No stock transactions have been recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $transactions->links() }}
            </div>

        </div>
    </div>

</div>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalToOpen = @json(old('_modal'));

    if (modalToOpen === 'create-stock-transaction') {
        const modalElement = document.getElementById('createStockTransactionModal');

        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    }
});
</script>
@endpush
@endsection
