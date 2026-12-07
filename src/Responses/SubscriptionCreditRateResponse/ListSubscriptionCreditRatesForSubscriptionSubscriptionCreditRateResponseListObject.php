<?php
namespace Chargebee\Responses\SubscriptionCreditRateResponse;

use Chargebee\Resources\SubscriptionCreditRate\SubscriptionCreditRate;

class ListSubscriptionCreditRatesForSubscriptionSubscriptionCreditRateResponseListObject
{ 
    public SubscriptionCreditRate $subscription_credit_rate;
    public function __construct(
        SubscriptionCreditRate $subscription_credit_rate,
    ) { 
        $this->subscription_credit_rate = $subscription_credit_rate;
    }
}
