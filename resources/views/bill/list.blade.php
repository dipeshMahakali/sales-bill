@extends("layout.app")
@section("content")
<div class="container">
    <table class="table" id='bildata'>
        <thead>
            <tr align='center'>
                <th colspan="6"><h1>Register</h1></th>
            </tr>
            <tr>
                <th>Vouncher No</th>
                <th>Customer Name</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Rate</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
        {{-- @foreach($groupedBillDetails as $billId => $details)
            @php
                // Get the first detail to access bill and customer data
                $firstDetail = $details->first();
                $bill = $firstDetail->bill;
                $customer = $bill->customer;
            @endphp
            <tr>
                <td class="fw-bold">{{ $bill->voucher_no }}</td>
                <td class="text-capitalize fw-bold">{{ $customer->name }}</td>
                <td class="text-capitalize">{{ $details->first()->product->name }}</td>
                <td class="text-capitalize text-end">{{ $details->first()->quantity }}</td>
                <td class="text-capitalize text-end">{{ $details->first()->rate }}</td>
                <td class="text-capitalize text-end">{{ $details->first()->amount }}</td>
            </tr>
            @foreach($details->slice(1) as $detail)
                <tr>
                    <td></td>
                    <td></td>
                    <td class="text-capitalize">{{ $detail->product->name }}</td>
                    <td class="text-capitalize text-end">{{ $detail->quantity }}</td>
                    <td class="text-capitalize text-end">{{ $detail->rate }}</td>
                    <td class="text-capitalize text-end">{{ $detail->amount }}</td>
                </tr>
            @endforeach
            <tr>
                <td></td>
                <td></td>
                <td><strong> Quantity</strong></td>
                <td><strong>{{$bill->tot_qnt}}</strong></td>
                <td><strong>Total Amount</strong></td>
                <td><strong>{{$bill->tot_amount}}</strong></td>
            </tr>
        @endforeach --}}
        </tbody>
    </table>
</div>
@endsection
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    var bilurl = '{{ route('bill.json') }}';;
    $.ajax({
        url: bilurl,
        type: "GET",
        success: function(response) {
            console.log(response);

            let html = '';
            $.each(response, function(billId, details) {
                let first = details[0];
                html += `<tr>
                    <td class="fw-bold">${first.bill.voucher_no}</td>
                    <td class="text-capitalize fw-bold">${first.bill.customer.name}</td>
                    <td class="text-capitalize">${first.product.name}</td>
                    <td class="text-capitalize text-end">${first.quantity}</td>
                    <td class="text-capitalize text-end">${first.rate}</td>
                    <td class="text-capitalize text-end">${first.amount}</td>
                </tr>`;
                for(let i=1; i<details.length; i++) {
                    html += `<tr>
                        <td class=""text-capitalize""></td>
                        <td class="text-capitalize"></td>
                        <td class="text-capitalize">${details[i].product.name}</td>
                        <td class="text-capitalize text-end">${details[i].quantity}</td>
                        <td class="text-capitalize text-end">${details[i].rate}</td>
                        <td class="text-capitalize text-end">${details[i].amount}</td>
                    </tr>`;
                }
                html += `<tr>
                    <td></td>
                    <td></td>
                    <td class="fw-bold"><strong> Quantity</strong></td>
                    <td class="fw-bold text-end"><strong>${parseInt(first.bill.tot_qnt)}</strong></td>
                    <td class="fw-bold"><strong>Total Amount</strong></td>
                    <td class="fw-bold text-end"><strong>${parseInt(first.bill.tot_amount)}</strong></td>
                </tr>`;
            });
            $('#bildata tbody').html(html);
        }
    });
});
</script>
