<?php
namespace Chargebee\Responses\CreditRateResponse;

use Chargebee\Resources\CreditRate\CreditRate;

class ListCreditRateVersionsForMeteredFeatureCreditRateResponseListObject
{ 
    public CreditRate $credit_rate;
    public function __construct(
        CreditRate $credit_rate,
    ) { 
        $this->credit_rate = $credit_rate;
    }
}
