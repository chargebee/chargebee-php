<?php

namespace Chargebee\Resources\RetrySegment;

class RetrySegment  { 
    /**
    *
    * @var ?string $id
    */
    public ?string $id;
    
    /**
    *
    * @var ?string $name
    */
    public ?string $name;
    
    /**
    *
    * @var ?bool $enabled
    */
    public ?bool $enabled;
    
    /**
    *
    * @var ?int $priority
    */
    public ?int $priority;
    
    /**
    *
    * @var mixed $criteria
    */
    public mixed $criteria;
    
    /**
    *
    * @var mixed $retry_settings
    */
    public mixed $retry_settings;
    
    /**
    *
    * @var ?\Chargebee\Enums\RetryType $retry_type
    */
    public ?\Chargebee\Enums\RetryType $retry_type;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "id" , "name" , "enabled" , "priority" , "criteria" , "retry_settings"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?string $id,
        ?string $name,
        ?bool $enabled,
        ?int $priority,
        mixed $criteria,
        mixed $retry_settings,
        ?\Chargebee\Enums\RetryType $retry_type,
    )
    { 
        $this->id = $id;
        $this->name = $name;
        $this->enabled = $enabled;
        $this->priority = $priority;
        $this->criteria = $criteria;
        $this->retry_settings = $retry_settings; 
        $this->retry_type = $retry_type;  
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['id'] ?? null,
        $resourceAttributes['name'] ?? null,
        $resourceAttributes['enabled'] ?? null,
        $resourceAttributes['priority'] ?? null,
        $resourceAttributes['criteria'] ?? null,
        $resourceAttributes['retry_settings'] ?? null,
        
        
        isset($resourceAttributes['retry_type']) ? \Chargebee\Enums\RetryType::tryFromValue($resourceAttributes['retry_type']) : null,
          
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['id' => $this->id,
        'name' => $this->name,
        'enabled' => $this->enabled,
        'priority' => $this->priority,
        'criteria' => $this->criteria,
        'retry_settings' => $this->retry_settings,
        
        'retry_type' => $this->retry_type?->value,
        
        ], function ($value) {
            return $value !== null;
        });

        
        

        
        return $data;
    }
}
?>