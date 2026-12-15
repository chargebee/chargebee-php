<?php

namespace Chargebee\Resources\SubscriptionCreditRate;

class ScheduledCreditRate  { 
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
    * @var ?string $status
    */
    public ?string $status;
    
    /**
    *
    * @var ?string $conversion_model
    */
    public ?string $conversion_model;
    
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
    * @var ?string $change_option
    */
    public ?string $change_option;
    
    /**
    *
    * @var ?int $effective_from
    */
    public ?int $effective_from;
    
    /**
    *
    * @var ?int $effective_to
    */
    public ?int $effective_to;
    
    /**
    *
    * @var ?int $version
    */
    public ?int $version;
    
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
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "id" , "metered_feature_id" , "credit_unit_id" , "unit" , "status" , "conversion_model" , "package_size" , "credit_cost" , "change_option" , "effective_from" , "effective_to" , "version" , "updated_at" , "note" , "created_by" , "created_at" , "updated_by"  ];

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
        ?string $status,
        ?string $conversion_model,
        ?float $package_size,
        ?float $credit_cost,
        ?string $change_option,
        ?int $effective_from,
        ?int $effective_to,
        ?int $version,
        ?int $updated_at,
        ?string $note,
        ?string $created_by,
        ?int $created_at,
        ?string $updated_by,
    )
    { 
        $this->id = $id;
        $this->metered_feature_id = $metered_feature_id;
        $this->credit_unit_id = $credit_unit_id;
        $this->unit = $unit;
        $this->status = $status;
        $this->conversion_model = $conversion_model;
        $this->package_size = $package_size;
        $this->credit_cost = $credit_cost;
        $this->change_option = $change_option;
        $this->effective_from = $effective_from;
        $this->effective_to = $effective_to;
        $this->version = $version;
        $this->updated_at = $updated_at;
        $this->note = $note;
        $this->created_by = $created_by;
        $this->created_at = $created_at;
        $this->updated_by = $updated_by;   
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['id'] ?? null,
        $resourceAttributes['metered_feature_id'] ?? null,
        $resourceAttributes['credit_unit_id'] ?? null,
        $resourceAttributes['unit'] ?? null,
        $resourceAttributes['status'] ?? null,
        $resourceAttributes['conversion_model'] ?? null,
        $resourceAttributes['package_size'] ?? null,
        $resourceAttributes['credit_cost'] ?? null,
        $resourceAttributes['change_option'] ?? null,
        $resourceAttributes['effective_from'] ?? null,
        $resourceAttributes['effective_to'] ?? null,
        $resourceAttributes['version'] ?? null,
        $resourceAttributes['updated_at'] ?? null,
        $resourceAttributes['note'] ?? null,
        $resourceAttributes['created_by'] ?? null,
        $resourceAttributes['created_at'] ?? null,
        $resourceAttributes['updated_by'] ?? null,
        
          
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['id' => $this->id,
        'metered_feature_id' => $this->metered_feature_id,
        'credit_unit_id' => $this->credit_unit_id,
        'unit' => $this->unit,
        'status' => $this->status,
        'conversion_model' => $this->conversion_model,
        'package_size' => $this->package_size,
        'credit_cost' => $this->credit_cost,
        'change_option' => $this->change_option,
        'effective_from' => $this->effective_from,
        'effective_to' => $this->effective_to,
        'version' => $this->version,
        'updated_at' => $this->updated_at,
        'note' => $this->note,
        'created_by' => $this->created_by,
        'created_at' => $this->created_at,
        'updated_by' => $this->updated_by,
        
        ], function ($value) {
            return $value !== null;
        });

        
        

        
        return $data;
    }
}
?>