<thead>
    <tr>
        <th width="50%" >Month</th>
        <th width="25%" class="text-right">Total Invoice</th>
        <th width="25%" class="text-right">Total ($)</th>
    </tr>
</thead>
<tbody>
    @forelse ($monthlyInvoices as $invoice)
        <tr>
            <td>
                <div class="d-flex gap-3">
                    <div class="info">
                        {{ $invoice->invoice_month ?? 0 }}
                    </div>
                </div>
            </td>

            <td style="text-align: right;">
                {{ $invoice->invoice_count ?? 0}}
            </td>

            <td style="text-align: right;">
                ${{ $invoice->monthly_total ? number_format($invoice->monthly_total) : 0 }}
            </td>
        </tr>
    @empty
    <tr>
        <td colspan="12">
            <div class="empty-box text-center">
                <img src="{{ asset("admin/images/empty-list.svg") }}" alt="no-data" class="my-3">
                <div class="content">
                <h5 class="m-0">Empty List </h5>
                </div>
            </div>
        </td>
    </tr>
    @endforelse

    @if(count($monthlyInvoices) > 0)
        <tr>
            <td></td>
            <td class="text-right">Total</td>
            <td class="text-right"> ${{ number_format(collect($monthlyInvoices)->sum('monthly_total')) }}</td>
        </tr>
    @endif
</tbody>
