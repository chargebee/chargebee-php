<?php

namespace Chargebee\Resources\AllowedValue;

class AllowedValue  { 
    /**
    *
    * @var ?string $value
    */
    public ?string $value;
    
    /**
    *
    * @var ?string $description
    */
    public ?string $description;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "value" , "description"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?string $value,
        ?string $description,
    )
    { 
        $this->value = $value;
        $this->description = $description;   
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['value'] ?? null,
        $resourceAttributes['description'] ?? null,
        
          
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['value' => $this->value,
        'description' => $this->description,
        
        ], function ($value) {
            return $value !== null;
        });

        
        

        
        return $data;
    }
}
?>