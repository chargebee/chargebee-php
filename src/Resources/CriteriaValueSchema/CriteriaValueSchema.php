<?php

namespace Chargebee\Resources\CriteriaValueSchema;

class CriteriaValueSchema  { 
    /**
    *
    * @var ?int $min_value
    */
    public ?int $min_value;
    
    /**
    *
    * @var ?int $max_value
    */
    public ?int $max_value;
    
    /**
    *
    * @var ?int $min_chars
    */
    public ?int $min_chars;
    
    /**
    *
    * @var ?int $max_chars
    */
    public ?int $max_chars;
    
    /**
    *
    * @var ?int $min_size
    */
    public ?int $min_size;
    
    /**
    *
    * @var ?int $max_size
    */
    public ?int $max_size;
    
    /**
    *
    * @var ?array<\Chargebee\Resources\AllowedValue\AllowedValue> $allowed_values
    */
    public ?array $allowed_values;
    
    /**
    *
    * @var ?\Chargebee\Resources\Item\Item $items
    */
    public ?\Chargebee\Resources\Item\Item $items;
    
    /**
    *
    * @var ?\Chargebee\Enums\Type $type
    */
    public ?\Chargebee\Enums\Type $type;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "min_value" , "max_value" , "min_chars" , "max_chars" , "min_size" , "max_size" , "allowed_values" , "items"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?int $min_value,
        ?int $max_value,
        ?int $min_chars,
        ?int $max_chars,
        ?int $min_size,
        ?int $max_size,
        ?array $allowed_values,
        ?\Chargebee\Resources\Item\Item $items,
        ?\Chargebee\Enums\Type $type,
    )
    { 
        $this->min_value = $min_value;
        $this->max_value = $max_value;
        $this->min_chars = $min_chars;
        $this->max_chars = $max_chars;
        $this->min_size = $min_size;
        $this->max_size = $max_size;
        $this->allowed_values = $allowed_values;
        $this->items = $items; 
        $this->type = $type;  
    }

    public static function from(array $resourceAttributes): self
    { 
        $allowed_values = array_map(fn (array $result): \Chargebee\Resources\AllowedValue\AllowedValue =>  \Chargebee\Resources\AllowedValue\AllowedValue::from(
            $result
        ), $resourceAttributes['allowed_values'] ?? []);
        
        $returnData = new self( $resourceAttributes['min_value'] ?? null,
        $resourceAttributes['max_value'] ?? null,
        $resourceAttributes['min_chars'] ?? null,
        $resourceAttributes['max_chars'] ?? null,
        $resourceAttributes['min_size'] ?? null,
        $resourceAttributes['max_size'] ?? null,
        $allowed_values,
        isset($resourceAttributes['items']) ? \Chargebee\Resources\Item\Item::from($resourceAttributes['items']) : null,
        
        
        isset($resourceAttributes['type']) ? \Chargebee\Enums\Type::tryFromValue($resourceAttributes['type']) : null,
          
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['min_value' => $this->min_value,
        'max_value' => $this->max_value,
        'min_chars' => $this->min_chars,
        'max_chars' => $this->max_chars,
        'min_size' => $this->min_size,
        'max_size' => $this->max_size,
        
        
        
        'type' => $this->type?->value,
        
        ], function ($value) {
            return $value !== null;
        });

        
        if($this->items instanceof \Chargebee\Resources\Item\Item){
            $data['items'] = $this->items->toArray();
        }
        
        if($this->allowed_values !== []){
            $data['allowed_values'] = array_map(
                fn (\Chargebee\Resources\AllowedValue\AllowedValue $allowed_values): array => $allowed_values->toArray(),
                $this->allowed_values
            );
        }

        
        return $data;
    }
}
?>