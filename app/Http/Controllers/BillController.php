<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Bill;
use App\Models\Billdetail;


class BillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('bill.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        // dd($request->all());

        $bilData=Bill::create([
            "voucher_no"=>$request->voucherNo,
            "date"=>$request->dat,
            "customer_id"=>$request->customerId,
            "tot_qnt"=>$request->totqnty,
            "tot_amount"=>$request->totamount,
            "net_total"=>0
        ]);

        $lastInsterId=$bilData->id;

        $billdetails=[
            "bill_id"=>$lastInsterId,
            "Products"=>$request->productId,
            "Unit names"=>$request->unitname,
            "quantity"=>$request->quantity,
            "Rate"=>$request->rate,
            "Amount"=>$request->amount
        ];
        // dd($billdetails);
        $bil=[];
        for ($i = 0; $i < count($billdetails["Products"]); $i++) {
            $bil=[
            "bill_id"=>$lastInsterId,
            "product_id"=>$billdetails["Products"][$i],
            "unit_names"=>$billdetails["Unit names"][$i],
            "quantity"=>$billdetails["quantity"][$i],
            "rate"=>$billdetails["Rate"][$i],
            "amount"=>$billdetails["Amount"][$i],
            ];
            Billdetail::create($bil);
        }
        return redirect('/bill')->with('success', 'Product Added Successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show()
    {
        //
        $pname = Product::groupBy('name', 'unit_name')->selectRaw('MIN(id) as id, name, unit_name')->get();
        $invoice = new Bill();
        $lastInvoiceID = $invoice->orderBy('voucher_no', 'DESC')->pluck('voucher_no')->first();
        $newInvoiceID = $lastInvoiceID + 1;
        $res=response()->json([
            'voucherNo'=>$newInvoiceID,
            // 'customer' => $cname,
            'product' => $pname,
        ]);
        return $res;
    }
    public function getdata(){
        $billDetails = Billdetail::with(['bill.customer', 'product'])->get();
        // dd($billDetails->toArray());
        $groupedBillDetails = $billDetails->groupBy('bill_id');
        // dd($groupedBillDetails->toArray());
        return view('bill.list', compact('groupedBillDetails'));
    }
    public function sendjson(){
        $billDetails = Billdetail::with(['bill.customer', 'product'])->get();
        // dd($billDetails->toArray());
        $groupedBillDetails = $billDetails->groupBy('bill_id');
        return response()->json($groupedBillDetails);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
