<?php

namespace Chargebee\Resources\PreferenceDefinition;

class PreferenceDefinition  { 
    /**
    *
    * @var ?string $id
    */
    public ?string $id;
    
    /**
    *
    * @var ?string $main_group
    */
    public ?string $main_group;
    
    /**
    *
    * @var ?string $sub_group
    */
    public ?string $sub_group;
    
    /**
    *
    * @var ?string $description
    */
    public ?string $description;
    
    /**
    *@deprecated This attribute is deprecated and will be removed in future version.
    * @var ?string $doc_link
    */
    public ?string $doc_link;
    
    /**
    *
    * @var ?bool $overridable_in_interface
    */
    public ?bool $overridable_in_interface;
    
    /**
    *
    * @var ?bool $overridable_in_api
    */
    public ?bool $overridable_in_api;
    
    /**
    *@deprecated This attribute is deprecated and will be removed in future version.
    * @var ?bool $is_namespace
    */
    public ?bool $is_namespace;
    
    /**
    *@deprecated This attribute is deprecated and will be removed in future version.
    * @var ?string $key_internal_name
    */
    public ?string $key_internal_name;
    
    /**
    *
    * @var ?array<\Chargebee\Resources\Applicability\Applicability> $applicability
    */
    public ?array $applicability;
    
    /**
    *
    * @var ?\Chargebee\Resources\ValueSchema\ValueSchema $value_schema
    */
    public ?\Chargebee\Resources\ValueSchema\ValueSchema $value_schema;
    
    /**
    *
    * @var ?array<\Chargebee\Resources\CriteriaSchema\CriteriaSchema> $criteria_schema
    */
    public ?array $criteria_schema;
    
    /**
    *
    * @var ?\Chargebee\Enums\PreferenceGroup $preference_group
    */
    public ?\Chargebee\Enums\PreferenceGroup $preference_group;
    
    /**
    *
    * @var ?\Chargebee\Enums\AccessMode $access_mode
    */
    public ?\Chargebee\Enums\AccessMode $access_mode;
    
    /**
    *
    * @var ?\Chargebee\Resources\PreferenceDefinition\Enums\ApplicabilityOperator $applicability_operator
    */
    public ?\Chargebee\Resources\PreferenceDefinition\Enums\ApplicabilityOperator $applicability_operator;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "id" , "main_group" , "sub_group" , "description" , "doc_link" , "overridable_in_interface" , "overridable_in_api" , "is_namespace" , "key_internal_name" , "applicability" , "value_schema" , "criteria_schema"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?string $id,
        ?string $main_group,
        ?string $sub_group,
        ?string $description,
        ?string $doc_link,
        ?bool $overridable_in_interface,
        ?bool $overridable_in_api,
        ?bool $is_namespace,
        ?string $key_internal_name,
        ?array $applicability,
        ?\Chargebee\Resources\ValueSchema\ValueSchema $value_schema,
        ?array $criteria_schema,
        ?\Chargebee\Enums\PreferenceGroup $preference_group,
        ?\Chargebee\Enums\AccessMode $access_mode,
        ?\Chargebee\Resources\PreferenceDefinition\Enums\ApplicabilityOperator $applicability_operator,
    )
    { 
        $this->id = $id;
        $this->main_group = $main_group;
        $this->sub_group = $sub_group;
        $this->description = $description;
        $this->doc_link = $doc_link;
        $this->overridable_in_interface = $overridable_in_interface;
        $this->overridable_in_api = $overridable_in_api;
        $this->is_namespace = $is_namespace;
        $this->key_internal_name = $key_internal_name;
        $this->applicability = $applicability;
        $this->value_schema = $value_schema;
        $this->criteria_schema = $criteria_schema; 
        $this->preference_group = $preference_group;
        $this->access_mode = $access_mode; 
        $this->applicability_operator = $applicability_operator; 
    }

    public static function from(array $resourceAttributes): self
    { 
        $applicability = array_map(fn (array $result): \Chargebee\Resources\Applicability\Applicability =>  \Chargebee\Resources\Applicability\Applicability::from(
            $result
        ), $resourceAttributes['applicability'] ?? []);
        
        $criteria_schema = array_map(fn (array $result): \Chargebee\Resources\CriteriaSchema\CriteriaSchema =>  \Chargebee\Resources\CriteriaSchema\CriteriaSchema::from(
            $result
        ), $resourceAttributes['criteria_schema'] ?? []);
        
        $returnData = new self( $resourceAttributes['id'] ?? null,
        $resourceAttributes['main_group'] ?? null,
        $resourceAttributes['sub_group'] ?? null,
        $resourceAttributes['description'] ?? null,
        $resourceAttributes['doc_link'] ?? null,
        $resourceAttributes['overridable_in_interface'] ?? null,
        $resourceAttributes['overridable_in_api'] ?? null,
        $resourceAttributes['is_namespace'] ?? null,
        $resourceAttributes['key_internal_name'] ?? null,
        $applicability,
        isset($resourceAttributes['value_schema']) ? \Chargebee\Resources\ValueSchema\ValueSchema::from($resourceAttributes['value_schema']) : null,
        $criteria_schema,
        
        
        isset($resourceAttributes['preference_group']) ? \Chargebee\Enums\PreferenceGroup::tryFromValue($resourceAttributes['preference_group']) : null,
        
        isset($resourceAttributes['access_mode']) ? \Chargebee\Enums\AccessMode::tryFromValue($resourceAttributes['access_mode']) : null,
         
        isset($resourceAttributes['applicability_operator']) ? \Chargebee\Resources\PreferenceDefinition\Enums\ApplicabilityOperator::tryFromValue($resourceAttributes['applicability_operator']) : null,
         
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['id' => $this->id,
        'main_group' => $this->main_group,
        'sub_group' => $this->sub_group,
        'description' => $this->description,
        'doc_link' => $this->doc_link,
        'overridable_in_interface' => $this->overridable_in_interface,
        'overridable_in_api' => $this->overridable_in_api,
        'is_namespace' => $this->is_namespace,
        'key_internal_name' => $this->key_internal_name,
        
        
        
        
        'preference_group' => $this->preference_group?->value,
        
        'access_mode' => $this->access_mode?->value,
        
        'applicability_operator' => $this->applicability_operator?->value,
        
        ], function ($value) {
            return $value !== null;
        });

        
        if($this->value_schema instanceof \Chargebee\Resources\ValueSchema\ValueSchema){
            $data['value_schema'] = $this->value_schema->toArray();
        }
        
        if($this->applicability !== []){
            $data['applicability'] = array_map(
                fn (\Chargebee\Resources\Applicability\Applicability $applicability): array => $applicability->toArray(),
                $this->applicability
            );
        }
        if($this->criteria_schema !== []){
            $data['criteria_schema'] = array_map(
                fn (\Chargebee\Resources\CriteriaSchema\CriteriaSchema $criteria_schema): array => $criteria_schema->toArray(),
                $this->criteria_schema
            );
        }

        
        return $data;
    }
}
?>