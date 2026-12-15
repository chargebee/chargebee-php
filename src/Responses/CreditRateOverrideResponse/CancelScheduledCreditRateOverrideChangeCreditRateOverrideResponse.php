<?php

namespace Chargebee\Responses\CreditRateOverrideResponse;
use Chargebee\Resources\CreditRateOverride\CreditRateOverride;

use Chargebee\ValueObjects\ResponseBase;

class CancelScheduledCreditRateOverrideChangeCreditRateOverrideResponse extends ResponseBase { 
    /**
    *
    * @var ?CreditRateOverride $credit_rate_override
    */
    public ?CreditRateOverride $credit_rate_override;
    

    private function __construct(
        ?CreditRateOverride $credit_rate_override,
        array $responseHeaders=[],
        array $rawResponse=[]
    )
    {
        parent::__construct($responseHeaders, $rawResponse);
        $this->credit_rate_override = $credit_rate_override;
        
    }
    public static function from(array $resourceAttributes, array $headers = []): self
    {
        return new self(
            isset($resourceAttributes['credit_rate_override']) ? CreditRateOverride::from($resourceAttributes['credit_rate_override']) : null,
             $headers, $resourceAttributes);
    }

    public function toArray(): array
    {
        $data = array_filter([ 
        ]);
         
        if($this->credit_rate_override instanceof CreditRateOverride){
            $data['credit_rate_override'] = $this->credit_rate_override->toArray();
        } 

        return $data;
    }
}
?>