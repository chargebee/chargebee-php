<?php

namespace Chargebee\Resources\Execution;

class Execution  { 
    /**
    *
    * @var ?int $created_at
    */
    public ?int $created_at;
    
    /**
    *
    * @var mixed $result
    */
    public mixed $result;
    
    /**
    *
    * @var mixed $error_detail
    */
    public mixed $error_detail;
    
    /**
    *
    * @var ?\Chargebee\Resources\Execution\Enums\Status $status
    */
    public ?\Chargebee\Resources\Execution\Enums\Status $status;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "created_at" , "result" , "error_detail"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?int $created_at,
        mixed $result,
        mixed $error_detail,
        ?\Chargebee\Resources\Execution\Enums\Status $status,
    )
    { 
        $this->created_at = $created_at;
        $this->result = $result;
        $this->error_detail = $error_detail;  
        $this->status = $status; 
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['created_at'] ?? null,
        $resourceAttributes['result'] ?? null,
        $resourceAttributes['error_detail'] ?? null,
        
         
        isset($resourceAttributes['status']) ? \Chargebee\Resources\Execution\Enums\Status::tryFromValue($resourceAttributes['status']) : null,
         
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['created_at' => $this->created_at,
        'result' => $this->result,
        'error_detail' => $this->error_detail,
        
        'status' => $this->status?->value,
        
        ], function ($value) {
            return $value !== null;
        });

        
        

        
        return $data;
    }
}
?>