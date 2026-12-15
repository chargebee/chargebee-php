<?php

namespace Chargebee\Responses\CreditRateResponse;
use Chargebee\Resources\CreditRate\CreditRate;

use Chargebee\ValueObjects\ResponseBase;

class CancelScheduledCreditRateChangeCreditRateResponse extends ResponseBase { 
    /**
    *
    * @var ?CreditRate $credit_rate
    */
    public ?CreditRate $credit_rate;
    

    private function __construct(
        ?CreditRate $credit_rate,
        array $responseHeaders=[],
        array $rawResponse=[]
    )
    {
        parent::__construct($responseHeaders, $rawResponse);
        $this->credit_rate = $credit_rate;
        
    }
    public static function from(array $resourceAttributes, array $headers = []): self
    {
        return new self(
            isset($resourceAttributes['credit_rate']) ? CreditRate::from($resourceAttributes['credit_rate']) : null,
             $headers, $resourceAttributes);
    }

    public function toArray(): array
    {
        $data = array_filter([ 
        ]);
         
        if($this->credit_rate instanceof CreditRate){
            $data['credit_rate'] = $this->credit_rate->toArray();
        } 

        return $data;
    }
}
?>