<?php

namespace Chargebee\Resources\Transaction;

class NetworkTransactionDetail  { 
    /**
    *
    * @var ?string $network_transaction_id
    */
    public ?string $network_transaction_id;
    
    /**
    *
    * @var ?string $mastercard_transaction_link_id
    */
    public ?string $mastercard_transaction_link_id;
    
    /**
    *
    * @var ?string $original_network_transaction_id
    */
    public ?string $original_network_transaction_id;
    
    /**
    * @var array<string> $knownFields
    */
    protected static array $knownFields = [ "network_transaction_id" , "mastercard_transaction_link_id" , "original_network_transaction_id"  ];

    /**
    * dynamic properties for resources
    * @var array<mixed> $_data;
    */
    protected $_data = [];

    private function __construct(
        ?string $network_transaction_id,
        ?string $mastercard_transaction_link_id,
        ?string $original_network_transaction_id,
    )
    { 
        $this->network_transaction_id = $network_transaction_id;
        $this->mastercard_transaction_link_id = $mastercard_transaction_link_id;
        $this->original_network_transaction_id = $original_network_transaction_id;   
    }

    public static function from(array $resourceAttributes): self
    { 
        $returnData = new self( $resourceAttributes['network_transaction_id'] ?? null,
        $resourceAttributes['mastercard_transaction_link_id'] ?? null,
        $resourceAttributes['original_network_transaction_id'] ?? null,
        
          
        );
       
        return $returnData;
    }

    public function toArray(): array
    {
        
        $data = array_filter(['network_transaction_id' => $this->network_transaction_id,
        'mastercard_transaction_link_id' => $this->mastercard_transaction_link_id,
        'original_network_transaction_id' => $this->original_network_transaction_id,
        
        ], function ($value) {
            return $value !== null;
        });

        
        

        
        return $data;
    }
}
?>