<?php

namespace Chargebee\Resources\Applicability;

class Applicability  { 
    /**
    *
    * @var ?string $preference
    */
    public ?string $preference;
    
    /**
    *
    * @var ?array<string> $values
    */
    public ?array $values;
    
    /**
    *
    * @var ?\Chargebee\Resources\Applicability\Enums\Operator $operator
    */
    public ?\Chargebee\Resources\Applicability\Enums\Operator $operator;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "preference" , "values"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?string $preference,
        ?array $values,
        ?\Chargebee\Resources\Applicability\Enums\Operator $operator,
    )
    { 
        $this->preference = $preference;
        $this->values = $values;  
        $this->operator = $operator; 
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['preference'] ?? null,
        $resourceAttributes['values'] ?? null,
        
         
        isset($resourceAttributes['operator']) ? \Chargebee\Resources\Applicability\Enums\Operator::tryFromValue($resourceAttributes['operator']) : null,
         
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['preference' => $this->preference,
        'values' => $this->values,
        
        'operator' => $this->operator?->value,
        
        ], function ($value) {
            return $value !== null;
        });

        
        

        
        return $data;
    }
}
?>