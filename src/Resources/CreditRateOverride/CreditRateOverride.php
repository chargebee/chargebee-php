<?php

namespace Chargebee\Resources\CreditRateOverride;

class CreditRateOverride  { 
    /**
    *
    * @var ?string $id
    */
    public ?string $id;
    
    /**
    *
    * @var ?string $metered_feature_id
    */
    public ?string $metered_feature_id;
    
    /**
    *
    * @var ?string $credit_unit_id
    */
    public ?string $credit_unit_id;
    
    /**
    *
    * @var ?string $unit
    */
    public ?string $unit;
    
    /**
    *
    * @var ?float $package_size
    */
    public ?float $package_size;
    
    /**
    *
    * @var ?float $credit_cost
    */
    public ?float $credit_cost;
    
    /**
    *
    * @var ?int $effective_from
    */
    public ?int $effective_from;
    
    /**
    *
    * @var ?int $version
    */
    public ?int $version;
    
    /**
    *
    * @var ?int $resource_version
    */
    public ?int $resource_version;
    
    /**
    *
    * @var ?int $updated_at
    */
    public ?int $updated_at;
    
    /**
    *
    * @var ?string $note
    */
    public ?string $note;
    
    /**
    *
    * @var ?string $created_by
    */
    public ?string $created_by;
    
    /**
    *
    * @var ?int $created_at
    */
    public ?int $created_at;
    
    /**
    *
    * @var ?string $updated_by
    */
    public ?string $updated_by;
    
    /**
    *
    * @var ?bool $deleted
    */
    public ?bool $deleted;
    
    /**
    *
    * @var ?string $subscription_id
    */
    public ?string $subscription_id;
    
    /**
    *
    * @var ?int $credit_rate_version
    */
    public ?int $credit_rate_version;
    
    /**
    *
    * @var ?ScheduledOverride $scheduled_override
    */
    public ?ScheduledOverride $scheduled_override;
    
    /**
    *
    * @var ?\Chargebee\Resources\CreditRateOverride\Enums\ConversionModel $conversion_model
    */
    public ?\Chargebee\Resources\CreditRateOverride\Enums\ConversionModel $conversion_model;
    
    /**
    *
    * @var ?\Chargebee\Resources\CreditRateOverride\Enums\VersionStatus $version_status
    */
    public ?\Chargebee\Resources\CreditRateOverride\Enums\VersionStatus $version_status;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "id" , "metered_feature_id" , "credit_unit_id" , "unit" , "package_size" , "credit_cost" , "effective_from" , "version" , "resource_version" , "updated_at" , "note" , "created_by" , "created_at" , "updated_by" , "deleted" , "subscription_id" , "credit_rate_version" , "scheduled_override"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?string $id,
        ?string $metered_feature_id,
        ?string $credit_unit_id,
        ?string $unit,
        ?float $package_size,
        ?float $credit_cost,
        ?int $effective_from,
        ?int $version,
        ?int $resource_version,
        ?int $updated_at,
        ?string $note,
        ?string $created_by,
        ?int $created_at,
        ?string $updated_by,
        ?bool $deleted,
        ?string $subscription_id,
        ?int $credit_rate_version,
        ?ScheduledOverride $scheduled_override,
        ?\Chargebee\Resources\CreditRateOverride\Enums\ConversionModel $conversion_model,
        ?\Chargebee\Resources\CreditRateOverride\Enums\VersionStatus $version_status,
    )
    { 
        $this->id = $id;
        $this->metered_feature_id = $metered_feature_id;
        $this->credit_unit_id = $credit_unit_id;
        $this->unit = $unit;
        $this->package_size = $package_size;
        $this->credit_cost = $credit_cost;
        $this->effective_from = $effective_from;
        $this->version = $version;
        $this->resource_version = $resource_version;
        $this->updated_at = $updated_at;
        $this->note = $note;
        $this->created_by = $created_by;
        $this->created_at = $created_at;
        $this->updated_by = $updated_by;
        $this->deleted = $deleted;
        $this->subscription_id = $subscription_id;
        $this->credit_rate_version = $credit_rate_version;
        $this->scheduled_override = $scheduled_override;  
        $this->conversion_model = $conversion_model;
        $this->version_status = $version_status; 
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['id'] ?? null,
        $resourceAttributes['metered_feature_id'] ?? null,
        $resourceAttributes['credit_unit_id'] ?? null,
        $resourceAttributes['unit'] ?? null,
        $resourceAttributes['package_size'] ?? null,
        $resourceAttributes['credit_cost'] ?? null,
        $resourceAttributes['effective_from'] ?? null,
        $resourceAttributes['version'] ?? null,
        $resourceAttributes['resource_version'] ?? null,
        $resourceAttributes['updated_at'] ?? null,
        $resourceAttributes['note'] ?? null,
        $resourceAttributes['created_by'] ?? null,
        $resourceAttributes['created_at'] ?? null,
        $resourceAttributes['updated_by'] ?? null,
        $resourceAttributes['deleted'] ?? null,
        $resourceAttributes['subscription_id'] ?? null,
        $resourceAttributes['credit_rate_version'] ?? null,
        isset($resourceAttributes['scheduled_override']) ? ScheduledOverride::from($resourceAttributes['scheduled_override']) : null,
        
         
        isset($resourceAttributes['conversion_model']) ? \Chargebee\Resources\CreditRateOverride\Enums\ConversionModel::tryFromValue($resourceAttributes['conversion_model']) : null,
        
        isset($resourceAttributes['version_status']) ? \Chargebee\Resources\CreditRateOverride\Enums\VersionStatus::tryFromValue($resourceAttributes['version_status']) : null,
         
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['id' => $this->id,
        'metered_feature_id' => $this->metered_feature_id,
        'credit_unit_id' => $this->credit_unit_id,
        'unit' => $this->unit,
        'package_size' => $this->package_size,
        'credit_cost' => $this->credit_cost,
        'effective_from' => $this->effective_from,
        'version' => $this->version,
        'resource_version' => $this->resource_version,
        'updated_at' => $this->updated_at,
        'note' => $this->note,
        'created_by' => $this->created_by,
        'created_at' => $this->created_at,
        'updated_by' => $this->updated_by,
        'deleted' => $this->deleted,
        'subscription_id' => $this->subscription_id,
        'credit_rate_version' => $this->credit_rate_version,
        
        
        'conversion_model' => $this->conversion_model?->value,
        
        'version_status' => $this->version_status?->value,
        
        ], function ($value) {
            return $value !== null;
        });

        
        if($this->scheduled_override instanceof ScheduledOverride){
            $data['scheduled_override'] = $this->scheduled_override->toArray();
        }
        

        
        return $data;
    }
}
?>