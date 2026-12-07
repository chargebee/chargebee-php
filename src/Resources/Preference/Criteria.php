<?php

namespace Chargebee\Resources\Preference;

class Criteria  { 
    /**
    *
    * @var ?string $operand
    */
    public ?string $operand;
    
    /**
    *
    * @var ?string $operator
    */
    public ?string $operator;
    
    /**
    *
    * @var ?array<string> $values
    */
    public ?array $values;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "operand" , "operator" , "values"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?string $operand,
        ?string $operator,
        ?array $values,
    )
    { 
        $this->operand = $operand;
        $this->operator = $operator;
        $this->values = $values;   
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['operand'] ?? null,
        $resourceAttributes['operator'] ?? null,
        $resourceAttributes['values'] ?? null,
        
          
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['operand' => $this->operand,
        'operator' => $this->operator,
        'values' => $this->values,
        
        ], function ($value) {
            return $value !== null;
        });

        
        

        
        return $data;
    }
}
?>