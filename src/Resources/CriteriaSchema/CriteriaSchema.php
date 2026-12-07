<?php

namespace Chargebee\Resources\CriteriaSchema;

class CriteriaSchema  { 
    /**
    *
    * @var ?\Chargebee\Resources\CriteriaValueSchema\CriteriaValueSchema $value_schema
    */
    public ?\Chargebee\Resources\CriteriaValueSchema\CriteriaValueSchema $value_schema;
    
    /**
    *
    * @var ?\Chargebee\Enums\Operand $operand
    */
    public ?\Chargebee\Enums\Operand $operand;
    
    /**
    *
    * @var array<\Chargebee\Enums\AllowedOperator>
    */
    public  array $allowed_operator;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "value_schema"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?\Chargebee\Resources\CriteriaValueSchema\CriteriaValueSchema $value_schema,
        ?\Chargebee\Enums\Operand $operand,
        ?array $allowed_operator,
        
    )
    { 
        $this->value_schema = $value_schema; 
        $this->operand = $operand;  
        $this->allowed_operator = $allowed_operator;
        
    }

    public static function from(array $resourceAttributes): self
    { 
        $allowedOperator  = [];
        if (!empty($resourceAttributes['allowed_operator']) && is_array($resourceAttributes['allowed_operator'])) {
            foreach ($resourceAttributes['allowed_operator'] as $enumValue) {
                $enabledEvents[] = \Chargebee\Enums\AllowedOperator::tryFromValue($enumValue);
            }
        }
    
        $returnData = new self( isset($resourceAttributes['value_schema']) ? \Chargebee\Resources\CriteriaValueSchema\CriteriaValueSchema::from($resourceAttributes['value_schema']) : null,
        
        
        isset($resourceAttributes['operand']) ? \Chargebee\Enums\Operand::tryFromValue($resourceAttributes['operand']) : null,
          
            $allowedOperator,
        
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $allowedOperator = [];
        foreach ($this->allowed_operator as $enumValue) {
            if ($enumValue instanceof \Chargebee\Enums\AllowedOperator) {
                $allowedOperator[] = $enumValue->value;
            }
        }
        
        $data = array_filter([
        
        'operand' => $this->operand?->value,
        
        'allowed_operator' => $allowedOperator,
        
        ], function ($value) {
            return $value !== null;
        });

        
        if($this->value_schema instanceof \Chargebee\Resources\CriteriaValueSchema\CriteriaValueSchema){
            $data['value_schema'] = $this->value_schema->toArray();
        }
        

        
        return $data;
    }
}
?>