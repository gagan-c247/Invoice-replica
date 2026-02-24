<!DOCTYPE html>
<html>
<head>
    <title>Create Invoice</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f3f3;
            padding: 20px;
        }

        .invoice {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
        }

        input, textarea {
            border: none;
            border-bottom: 1px solid #aaa;
            width: 100%;
            outline: none;
            padding: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        .text-right {
            text-align: right;
        }

        .flex {
            display: flex;
            gap: 20px;
        }

        .flex > div {
            flex: 1;
        }

        .btn {
            padding: 8px 14px;
            border: none;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-add { background: green; color: white; }
        .btn-del { background: red; color: white; }
        .btn-save { background: #007bff; color: white; }

        h3 { margin-bottom: 5px; }

        @media(max-width: 768px){
            .flex { flex-direction: column; }
        }
    </style>
</head>

<body>

<form method="POST" action="{{ route('invoices.store') }}">
@csrf

<div class="invoice">

    <!-- Company Logo -->
    <h3>Your Logo</h3>

    <div class="flex">
        <!-- FROM -->
        <div>
            <strong>FROM</strong>
            <input name="company_name" value="Chapter247 Infotech">

            <textarea name="company_address">
Apollo Gold Plaza, Indore, India
            </textarea>

            <input name="company_email" value="info@chapter247.com">
        </div>

        <!-- Invoice Info -->
        <div>
            <label>Invoice No :</label>
            <input name="invoice_no" value="C247123457">

            <label>Invoice Date :</label>
            <input type="date" name="invoice_date" value="{{ date('Y-m-d') }}">

            <label>Due Date :</label>
            <input type="date" name="due_date">
        </div>
    </div>

    <br>

    <!-- TO Section -->
    <strong>TO</strong>
    <input name="client_name" placeholder="Client Name">
    <textarea name="client_address" placeholder="Client Address"></textarea>

    <!-- Items -->
    <table id="itemsTable">
        <thead>
        <tr>
            <th>Item</th>
            <th width="100">HRS/QTY</th>
            <th width="120">Rate</th>
            <th width="150">Subtotal</th>
            <th width="80">Action</th>
        </tr>
        </thead>

        <tbody>
        <tr>
            <td>
                <input name="items[0][description]">
            </td>
            <td>
                <input type="number" class="qty" name="items[0][qty]" step="0.01">
            </td>
            <td>
                <input type="number" class="rate" name="items[0][rate]" step="0.01">
            </td>
            <td>
                <input class="rowTotal" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-del">X</button>
            </td>
        </tr>
        </tbody>
    </table>

    <button type="button" class="btn btn-add" onclick="addRow()">+ Add Item</button>

    <!-- Calculation -->
    <table style="margin-top:20px;">
        <tr>
            <td class="text-right"><strong>Subtotal</strong></td>
            <td width="200">
                <input id="subtotal" readonly>
            </td>
        </tr>

        <tr>
            <td class="text-right">Discount</td>
            <td>
                <input id="discount" value="0">
            </td>
        </tr>

        <tr>
            <td class="text-right"><strong>Total</strong></td>
            <td>
                <input id="grandTotal" readonly>
            </td>
        </tr>
    </table>

    <br>

    <button class="btn btn-save">Save Invoice</button>

</div>
</form>

<script>
let rowIndex = 1;

function addRow() {
    const tbody = document.querySelector("#itemsTable tbody");

    tbody.insertAdjacentHTML('beforeend', `
        <tr>
            <td><input name="items[${rowIndex}][description]"></td>
            <td><input type="number" class="qty" name="items[${rowIndex}][qty]" step="0.01"></td>
            <td><input type="number" class="rate" name="items[${rowIndex}][rate]" step="0.01"></td>
            <td><input class="rowTotal" readonly></td>
            <td><button type="button" class="btn btn-del">X</button></td>
        </tr>
    `);

    rowIndex++;
}

document.addEventListener("input", function(e) {
    if (e.target.classList.contains("qty") ||
        e.target.classList.contains("rate") ||
        e.target.id === "discount") {
        calculateTotals();
    }
});

document.addEventListener("click", function(e) {
    if (e.target.classList.contains("btn-del")) {
        e.target.closest("tr").remove();
        calculateTotals();
    }
});

function calculateTotals() {
    let subtotal = 0;

    document.querySelectorAll("#itemsTable tbody tr").forEach(row => {
        let qty = parseFloat(row.querySelector(".qty")?.value) || 0;
        let rate = parseFloat(row.querySelector(".rate")?.value) || 0;

        let total = qty * rate;
        row.querySelector(".rowTotal").value = total.toFixed(2);

        subtotal += total;
    });

    let discount = parseFloat(document.getElementById("discount").value) || 0;
    let grandTotal = subtotal - discount;

    document.getElementById("subtotal").value = subtotal.toFixed(2);
    document.getElementById("grandTotal").value = grandTotal.toFixed(2);
}
</script>

</body>
</html>
