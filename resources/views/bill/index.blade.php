@extends("layout.app")
@section("content")
<div class="frmcontainer container">
    <h1 class="text-center">Bill Detail</h1>
    <form method="post" action="{{route('bill.store')}}">
    @csrf
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
        <div class="row mb-3">
            <label for="voucher" class="col-sm-1 col-form-label" @disabled(true)>Voucher No</label>
            <div class="col-sm-1">
                <input type="text" name="voucherNo" class="form-control" id="voucher" readonly>
            </div>
            <label for="exampleDatepicker1" class="form-label col-sm-2">Select a date</label>
            <div class="col-sm-2 mb-3">
                <input type="date" name='dat' class="form-control " id="exampleDatepicker1" data-mdb-toggle="datepicker">
            </div>
            <label for="CustomerName" class="col-sm-2 col-form-label">Customer Name</label>
            <div class="col-md-4 mb-2">
                <select name="customerId" class="form-select" id="CustomerName">
                    {{-- <option value="">Customer Name</option> --}}

                </select>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
            <table class="table table-bordered align-middle mb-0" id='producttable'>
                <thead>
                <tr align='right'>
                    <th colspan=8 ><button class="btn btn-primary" id='addRow'><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus" viewBox="0 0 16 16">
                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                    </svg></button></th>
                </tr>
                <tr>
                    <th>Product Name</th>
                    <th>Unit Name</th>
                    <th>Quantity</th>
                    <th>Rate</th>
                    <th>Amount</th>
                    <th>Delete</th>
                </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <select name="productId[]" class="form-select productName">
                                {{-- <option value="">Product Name</option> --}}
                            </select>
                        </td>
                        <td>
                            <input name="unitname[]" class="form-control unitName">
                            {{-- <select name="unitname[]" class="form-select unitName" > --}}
                                {{-- <option value="">Unit Name</option> --}}
                            {{-- </select> --}}
                        </td>
                        <td><input type="number" name="quantity[]" class="form-control quantity"></td>
                        <td><input type="number" name="rate[]" class="form-control rate"></td>
                        <td><input type="text" name="amount[]" class="form-control amount" readonly></td>
                        <td>
                            <button type="button" class="btn btn-danger delete-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-trash" viewBox="0 0 16 16">
                                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1
                                            .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0
                                            1 0z"/>
                                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2
                                            2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1
                                            0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1
                                            1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1
                                            0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882
                                            4zM2.5 3h11V2h-11z"/>
                                </svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2">Total Quantity</td>
                        <td colspan="1"><input type="text" name="totqnty" class="form-control totqnty" readonly></td>
                        <td colspan="1">Total Amount</td>
                        <td colspan="2"><input type="text" name="totamount" class="form-control totamount" readonly></td>
                    </tr>
                </tfoot>
            </table>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-10 offset-sm-2">
                <button type="submit" name="sbt" class="btn btn-primary">Store Bill</button>
            </div>
        </div>

    </form>
</div>
@endsection

@push('js')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
// let products = []; // store product list with unit names
const bilurl = '{{ route('bill.show') }}';
const customerSearchUrl = '{{ route('customer.search') }}';
const producturl='{{route('product.search')}}'
function loadname() {
    $.ajax({
        url: bilurl,
        type: "GET",
        success: function (response) {
            $('#voucher').val(response.voucherNo);
            // Save products globally
            // products = response.product;
        }
    });
}
loadname();
$(document).ready(function() {
    $('#CustomerName').select2({
        theme:'bootstrap-5',
        placeholder: 'Select a customer',
        ajax: {
            url: customerSearchUrl,
            processResults: function (data) {
            return {
                    results:  $.map(data , function (item) {
                // console.log(item);

                return {
                    text: item.name,
                    id: item.id
                };
            })
            }
            }
        }
    });
});
$(document).ready(function(){
    $('.productName').select2({
    theme:'bootstrap-5',
    placeholder: 'Select a Product',
    ajax: {
        url: producturl,
        processResults: function (data) {
        return {
            results:  $.map(data , function (item) {
            // console.log(item);
            return {
                text: item.name,
                id: item.id,
                unit:item.unit_name
            };
        })
        }
        }
    }
}).on('select2:select', function (e) {
    var selectedData = e.params.data;
    var selectedUnit = selectedData.unit;
    console.log(selectedUnit);
    $(this).closest('tr').find('.unitName').val(selectedUnit);
  });
})


// When product changes, set unit name in same row
// $(document).on('change', '.productName', function () {
//     let row = $(this).closest('tr');
//     let productId = $(this).val();

//     let product = products.find(p => p.id == productId);
//     if (product) {
//         // set unit select in the same row
//         row.find('.unitName').val(product.unit_name);
//     } else {
//         row.find('.unitName').attr("placeholder", "Unit Name");;
//     }
// });

//  Calculate row amount
$(document).on('input', '.quantity, .rate', function() {
    let row = $(this).closest('tr');
    calculateAmount(row);
});

function calculateAmount(row) {
    let quantity = parseFloat(row.find('.quantity').val()) || 0;
    let rate = parseFloat(row.find('.rate').val()) || 0;
    let amount = quantity * rate;

    row.find('.amount').val(amount.toFixed(2));
    // Calculate total quantity and total amount for all rows
    let totalQuantity = 0;
    let totalAmount = 0;
    $('#producttable tbody tr').each(function() {
        let q = parseFloat($(this).find('.quantity').val()) || 0;
        let a = parseFloat($(this).find('.amount').val()) || 0;
        totalQuantity += q;
        totalAmount += a;
    });
    $('.totqnty').val(totalQuantity);
    $('.totamount').val(totalAmount.toFixed(2));
}

//  Add row
$("#addRow").click(function(event) {
    event.preventDefault();

    let newRow = `<tr>
        <td>
            <select name="productId[]" class="form-select productName">

            </select>
        </td>
        <td>
                <input name="unitname[]" class="form-control unitName" >
        </td>
        <td><input type="number" name="quantity[]" class="form-control quantity"></td>
        <td><input type="number" name="rate[]" class="form-control rate"></td>
        <td><input type="text" name="amount[]" class="form-control amount" readonly></td>
        <td>
            <button type="button" class="btn btn-danger delete-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-trash" viewBox="0 0 16 16">
                    <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1
                            .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0
                            1 0z"/>
                    <path d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2
                            2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1
                            0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1
                            1h3.5a1 1 0 0 1 1 1zM4.118 4 4 4.059V13a1 1
                            0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882
                            4zM2.5 3h11V2h-11z"/>
                </svg>
            </button>
        </td>
    </tr>`;

    $("#producttable tbody").append(newRow);
    $("#producttable tbody .productName").select2({
    theme:'bootstrap-5',
    placeholder: 'Select a customer',
    ajax: {
        url: producturl,
        processResults: function (data) {
        return {
            results:  $.map(data , function (item) {
            console.log(item);

            return {
                text: item.name,
                id: item.id,
                unit:item.unit_name
            };
        })
        }
        }
    }
}).on('select2:select', function (e) {
    var selectedData = e.params.data;
    var selectedUnit = selectedData.unit;
    console.log(selectedUnit);
    $(this).closest('tr').find('.unitName').val(selectedUnit);
  });
});

// Delete row
$(document).on('click', '.delete-btn', function(){
    $(this).closest('tr').remove();
});
</script>

@endpush
