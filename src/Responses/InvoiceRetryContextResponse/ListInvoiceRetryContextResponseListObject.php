<?php
namespace Chargebee\Responses\InvoiceRetryContextResponse;

use Chargebee\Resources\Invoice\Invoice;
use Chargebee\Resources\InvoiceRetryContext\InvoiceRetryContext;

class ListInvoiceRetryContextResponseListObject
{ 
    public Invoice $invoice;

    public InvoiceRetryContext $invoice_retry_context;
    public function __construct(
        Invoice $invoice,
    
        InvoiceRetryContext $invoice_retry_context,
    ) { 
        $this->invoice = $invoice;
        $this->invoice_retry_context = $invoice_retry_context;
    }
}
