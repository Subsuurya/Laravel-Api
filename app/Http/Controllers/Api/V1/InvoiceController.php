<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Invoice;
use App\Http\Requests\StoreInvoiceRequest;
use App\Http\Requests\UpdateInvoiceRequest;
use App\Http\Controllers\Controller;  
use App\Http\Resources\V1\InvoiceResource; 
use App\Http\Resources\V1\InvoiceCollection;
use App\Filters\V1\InvoicesFilter;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
   //function to get list of invoices with filters applied
    {
        $filter = new InvoicesFilter();
        $queryItems = $filter -> transform($request);

        if(count($queryItems) == 0){
                return new InvoiceCollection(Invoice::with('customer')->paginate());
            } else {
                $invoices = Invoice::with('customer')->where($queryItems)->paginate();
                // appends to keep the query string parameters in the pagination links
                return new InvoiceCollection($invoices -> appends($request->query()));
                
            }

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
    public function store(StoreInvoiceRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice)
    {
        return $invoice->load('customer');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        //
    }
}
