<div class="accordion-item">
    <button type="button" class="accordion-header">
        <span>Bank Information</span>
        {{-- <i class="icon">+</i> --}}
        <span class="icon iconify" data-icon="material-symbols:expand-circle-down-outline-rounded" style="font-size: 25px;"></span>
    </button>
    <div class="accordion-body">
        <!-- Bank Account Details -->
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
            <tr>
                <td width="60%">
                    <b>Bank Account Details</b><br>
                    <b>Account Holder Name :</b> {{ $bankInformation['account_holder'] ?? 'N/A' }}<br>
                    <b>Bank :</b> {{ $bankInformation['bank_name'] ?? 'N/A' }}<br>
                    <b>Account Number :</b> {{ $bankInformation['account_number'] ?? 'N/A' }}<br>
                    <b>IFSC Code :</b> {{ $bankInformation['ifsc_code'] ?? 'N/A' }}<br>
                    @if(!empty($bankInformation['swift_code']))
                    <b>Swift Code :</b> {{ $bankInformation['swift_code'] }}<br>
                    @endif
                    @if(!empty($bankInformation['account_holder_address']))
                    <b>Account Holder Address :</b> {{ $bankInformation['account_holder_address'] }}<br>
                    @endif
                    @if(!empty($bankInformation['bank_address']))
                    <b>Bank Address :</b> {{ $bankInformation['bank_address'] }}<br>
                    @endif
                </td>
                <td width="40%"></td>
            </tr>
        </table>
    </div>
</div>
