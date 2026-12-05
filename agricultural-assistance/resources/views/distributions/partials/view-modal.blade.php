
@php
    $modalId = 'viewDistributionModal-' . $distribution->id;
@endphp

<div class="modal fade"
     id="{{ $modalId }}"
     tabindex="-1"
     aria-labelledby="{{ $modalId }}Label"
     aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold" id="{{ $modalId }}Label">
                        Distribution Details
                    </h5>
                    <small class="text-muted">
                        {{ $distribution->distribution_code }}
                    </small>
                </div>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"></button>
            </div>

            <div class="modal-body">

                {{-- Distribution Information --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h6 class="fw-bold mb-0">Distribution Information</h6>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <strong>Distribution Code</strong>
                                <p class="mb-0">{{ $distribution->distribution_code }}</p>
                            </div>

                            <div class="col-md-6">
                                <strong>Release Date</strong>
                                <p class="mb-0">
                                    {{ $distribution->release_date?->format('F d, Y') ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <strong>Beneficiary</strong>
                                <p class="mb-0">
                                    {{ $distribution->farmer->full_name ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <strong>Related Assistance Request</strong>
                                <p class="mb-0">
                                    {{ $distribution->assistanceRequest->request_code ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <strong>Released By</strong>
                                <p class="mb-0">
                                    {{ $distribution->releasedBy->name ?? 'N/A' }}
                                </p>
                            </div>

                            <div class="col-md-6">
                                <strong>Receipt Reference</strong>
                                <p class="mb-0">
                                    {{ $distribution->receipt_reference ?? '—' }}
                                </p>
                            </div>

                            <div class="col-12">
                                <strong>Remarks</strong>
                                <p class="mb-0">
                                    {{ $distribution->remarks ?? 'No remarks provided.' }}
                                </p>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Released Items --}}
                <div class="card shadow-sm mb-4">
                    <div class="card-header">
                        <h6 class="fw-bold mb-0">Released Items</h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Item Code</th>
                                        <th>Item Name</th>
                                        <th>Unit</th>
                                        <th>Quantity Released</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($distribution->items as $distributionItem)
                                        <tr>
                                            <td>
                                                {{ $distributionItem->item->item_code ?? 'N/A' }}
                                            </td>

                                            <td>
                                                {{ $distributionItem->item->name ?? 'N/A' }}
                                            </td>

                                            <td>
                                                {{ $distributionItem->item->unit ?? 'N/A' }}
                                            </td>

                                            <td>
                                                {{ number_format((float) $distributionItem->quantity_released, 2) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">
                                                No released items found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- Related Stock Transactions --}}
                <div class="card shadow-sm">
                    <div class="card-header">
                        <h6 class="fw-bold mb-0">Related Inventory Transactions</h6>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date Recorded</th>
                                        <th>Item</th>
                                        <th>Transaction Type</th>
                                        <th>Quantity</th>
                                        <th>Stock Before</th>
                                        <th>Stock After</th>
                                        <th>Recorded By</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($distribution->stockTransactions as $transaction)
                                        <tr>
                                            <td>
                                                {{ $transaction->created_at?->format('M d, Y h:i A') ?? 'N/A' }}
                                            </td>

                                            <td>
                                                {{ $transaction->item->name ?? 'N/A' }}
                                            </td>

                                            <td>
                                                <span class="badge bg-danger">
                                                    {{ ucwords(str_replace('_', ' ', $transaction->transaction_type)) }}
                                                </span>
                                            </td>

                                            <td>
                                                {{ number_format((float) $transaction->quantity, 2) }}
                                            </td>

                                            <td>
                                                {{ number_format((float) $transaction->stock_before, 2) }}
                                            </td>

                                            <td>
                                                {{ number_format((float) $transaction->stock_after, 2) }}
                                            </td>

                                            <td>
                                                {{ $transaction->recorder->name ?? 'N/A' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">
                                                No inventory transactions linked to this distribution.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>
            </div>

        </div>
    </div>
</div>
