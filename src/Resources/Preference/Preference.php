<?php

namespace Chargebee\Resources\Preference;

class Preference  { 
    /**
    *
    * @var ?string $id
    */
    public ?string $id;
    
    /**
    *
    * @var ?string $value
    */
    public ?string $value;
    
    /**
    *
    * @var ?int $level
    */
    public ?int $level;
    
    /**
    *
    * @var ?array<Criteria> $criteria
    */
    public ?array $criteria;
    
    /**
    *
    * @var ?bool $allow_override_in_interface
    */
    public ?bool $allow_override_in_interface;
    
    /**
    *
    * @var ?bool $allow_override_in_api
    */
    public ?bool $allow_override_in_api;
    
    /**
    *
    * @var ?int $modified_at
    */
    public ?int $modified_at;
    
    /**
    *
    * @var ?\Chargebee\Enums\PreferenceGroup $preference_group
    */
    public ?\Chargebee\Enums\PreferenceGroup $preference_group;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "id" , "value" , "level" , "criteria" , "allow_override_in_interface" , "allow_override_in_api" , "modified_at"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?string $id,
        ?string $value,
        ?int $level,
        ?array $criteria,
        ?bool $allow_override_in_interface,
        ?bool $allow_override_in_api,
        ?int $modified_at,
        ?\Chargebee\Enums\PreferenceGroup $preference_group,
    )
    { 
        $this->id = $id;
        $this->value = $value;
        $this->level = $level;
        $this->criteria = $criteria;
        $this->allow_override_in_interface = $allow_override_in_interface;
        $this->allow_override_in_api = $allow_override_in_api;
        $this->modified_at = $modified_at; 
        $this->preference_group = $preference_group;  
    }

    public static function from(array $resourceAttributes): self
    { 
        $criteria = array_map(fn (array $result): Criteria =>  Criteria::from(
            $result
        ), $resourceAttributes['criteria'] ?? []);
        
        $returnData = new self( $resourceAttributes['id'] ?? null,
        $resourceAttributes['value'] ?? null,
        $resourceAttributes['level'] ?? null,
        $criteria,
        $resourceAttributes['allow_override_in_interface'] ?? null,
        $resourceAttributes['allow_override_in_api'] ?? null,
        $resourceAttributes['modified_at'] ?? null,
        
        
        isset($resourceAttributes['preference_group']) ? \Chargebee\Enums\PreferenceGroup::tryFromValue($resourceAttributes['preference_group']) : null,
          
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['id' => $this->id,
        'value' => $this->value,
        'level' => $this->level,
        
        'allow_override_in_interface' => $this->allow_override_in_interface,
        'allow_override_in_api' => $this->allow_override_in_api,
        'modified_at' => $this->modified_at,
        
        'preference_group' => $this->preference_group?->value,
        
        ], function ($value) {
            return $value !== null;
        });

        
        
        if($this->criteria !== []){
            $data['criteria'] = array_map(
                fn (Criteria $criteria): array => $criteria->toArray(),
                $this->criteria
            );
        }

        
        return $data;
    }
}
?>