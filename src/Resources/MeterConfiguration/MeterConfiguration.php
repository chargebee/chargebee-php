<?php

namespace Chargebee\Resources\MeterConfiguration;

class MeterConfiguration  { 
    /**
    *
    * @var ?int $created_at
    */
    public ?int $created_at;
    
    /**
    *
    * @var ?int $updated_at
    */
    public ?int $updated_at;
    
    /**
    *
    * @var mixed $value
    */
    public mixed $value;
    
    /**
    *
    * @var ?\Chargebee\Resources\MeterConfiguration\Enums\Name $name
    */
    public ?\Chargebee\Resources\MeterConfiguration\Enums\Name $name;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "created_at" , "updated_at" , "value"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?int $created_at,
        ?int $updated_at,
        mixed $value,
        ?\Chargebee\Resources\MeterConfiguration\Enums\Name $name,
    )
    { 
        $this->created_at = $created_at;
        $this->updated_at = $updated_at;
        $this->value = $value;  
        $this->name = $name; 
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['created_at'] ?? null,
        $resourceAttributes['updated_at'] ?? null,
        $resourceAttributes['value'] ?? null,
        
         
        isset($resourceAttributes['name']) ? \Chargebee\Resources\MeterConfiguration\Enums\Name::tryFromValue($resourceAttributes['name']) : null,
         
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['created_at' => $this->created_at,
        'updated_at' => $this->updated_at,
        'value' => $this->value,
        
        'name' => $this->name?->value,
        
        ], function ($value) {
            return $value !== null;
        });

        
        

        
        return $data;
    }
}
?>