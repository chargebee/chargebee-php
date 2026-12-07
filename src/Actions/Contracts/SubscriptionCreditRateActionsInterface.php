<?php
namespace Chargebee\Actions\Contracts;
    
use Chargebee\Responses\SubscriptionCreditRateResponse\ListSubscriptionCreditRatesForSubscriptionSubscriptionCreditRateResponse;
use Exception;
use Chargebee\Exceptions\PaymentException;
use Chargebee\Exceptions\OperationFailedException;
use Chargebee\Exceptions\APIError;
use Chargebee\Exceptions\InvalidRequestException;

Interface SubscriptionCreditRateActionsInterface
{

    /**
    *   @see https://apidocs.chargebee.com/docs/api/subscription_credit_rates/list-credit-rates-for-a-subscription?lang=php-v4
    *   @param array{
    *     limit?: int,
    *     offset?: string,
    *     metered_feature_id?: array{
    *     is?: mixed,
    *     in?: mixed,
    *     },
    * credit_unit_id?: array{
    *     is?: mixed,
    *     },
    * status?: array{
    *     is?: mixed,
    *     },
    * is_overridden?: array{
    *     is?: mixed,
    *     },
    * sort_by?: array{
    *     asc?: string,
    *     desc?: string,
    *     },
    * } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return ListSubscriptionCreditRatesForSubscriptionSubscriptionCreditRateResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function listSubscriptionCreditRatesForSubscription(string $id, array $params = [], array $headers = []): ListSubscriptionCreditRatesForSubscriptionSubscriptionCreditRateResponse;

}
?>