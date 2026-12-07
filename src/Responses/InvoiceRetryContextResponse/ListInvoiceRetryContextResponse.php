<?php

namespace Chargebee\Responses\InvoiceRetryContextResponse;
use Chargebee\Resources\InvoiceRetryContext\InvoiceRetryContext;
use Chargebee\Resources\Invoice\Invoice;

use Chargebee\ValueObjects\ResponseBase;

class ListInvoiceRetryContextResponse extends ResponseBase { 
    /**
    *
    * @var array<ListInvoiceRetryContextResponseListObject> $list
    */
    public array $list;
    
    /**
    *
    * @var ?string $next_offset
    */
    public ?string $next_offset;
    

    private function __construct(
        array $list,
        ?string $next_offset,
        array $responseHeaders=[],
        array $rawResponse=[]
    )
    {
        parent::__construct($responseHeaders, $rawResponse);
        $this->list = $list;
        $this->next_offset = $next_offset;
        
    }
    public static function from(array $resourceAttributes, array $headers = []): self
    {
            $list = array_map(function (array $result): ListInvoiceRetryContextResponseListObject {
                return new ListInvoiceRetryContextResponseListObject(
                    isset($result['invoice']) ? Invoice::from($result['invoice']) : null,
                
                    isset($result['invoice_retry_context']) ? InvoiceRetryContext::from($result['invoice_retry_context']) : null,
                );}, $resourceAttributes['list'] ?? []);
        
        return new self($list,
            $resourceAttributes['next_offset'] ?? null, $headers, $resourceAttributes);
    }

    public function toArray(): array
    {
        $data = array_filter([
            'list' => $this->list,
            'next_offset' => $this->next_offset,
        ]);
        return $data;
    }
}
?>