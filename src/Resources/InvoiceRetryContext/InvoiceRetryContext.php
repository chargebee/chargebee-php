<?php

namespace Chargebee\Resources\InvoiceRetryContext;

class InvoiceRetryContext  { 
    /**
    *
    * @var ?string $invoice_id
    */
    public ?string $invoice_id;
    
    /**
    *
    * @var ?string $retry_segment_id
    */
    public ?string $retry_segment_id;
    
    /**
    *
    * @var ?string $retry_segment_name
    */
    public ?string $retry_segment_name;
    
    /**
    *
    * @var mixed $retry_settings
    */
    public mixed $retry_settings;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "invoice_id" , "retry_segment_id" , "retry_segment_name" , "retry_settings"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?string $invoice_id,
        ?string $retry_segment_id,
        ?string $retry_segment_name,
        mixed $retry_settings,
    )
    { 
        $this->invoice_id = $invoice_id;
        $this->retry_segment_id = $retry_segment_id;
        $this->retry_segment_name = $retry_segment_name;
        $this->retry_settings = $retry_settings;   
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['invoice_id'] ?? null,
        $resourceAttributes['retry_segment_id'] ?? null,
        $resourceAttributes['retry_segment_name'] ?? null,
        $resourceAttributes['retry_settings'] ?? null,
        
          
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['invoice_id' => $this->invoice_id,
        'retry_segment_id' => $this->retry_segment_id,
        'retry_segment_name' => $this->retry_segment_name,
        'retry_settings' => $this->retry_settings,
        
        ], function ($value) {
            return $value !== null;
        });

        
        

        
        return $data;
    }
}
?>