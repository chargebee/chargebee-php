<?php
namespace Chargebee\Actions\Contracts;
    
use Chargebee\Responses\CreditRateOverrideResponse\CancelScheduledCreditRateOverrideChangeCreditRateOverrideResponse;
use Chargebee\Responses\CreditRateOverrideResponse\RemoveCreditRateOverrideCreditRateOverrideResponse;
use Chargebee\Responses\CreditRateOverrideResponse\SetCreditRateOverrideCreditRateOverrideResponse;
use Chargebee\Responses\CreditRateOverrideResponse\RetrieveCreditRateOverrideCreditRateOverrideResponse;
use Exception;
use Chargebee\Exceptions\PaymentException;
use Chargebee\Exceptions\OperationFailedException;
use Chargebee\Exceptions\APIError;
use Chargebee\Exceptions\InvalidRequestException;

Interface CreditRateOverrideActionsInterface
{

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rate_overrides/remove-a-credit-rate-override?lang=php-v4
    *   @param array{
    *     subscription_id?: string,
    *     note?: string,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return RemoveCreditRateOverrideCreditRateOverrideResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function removeCreditRateOverride(string $id, array $params, array $headers = []): RemoveCreditRateOverrideCreditRateOverrideResponse;

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rate_overrides/set-a-credit-rate-override?lang=php-v4
    *   @param array{
    *     subscription_id?: string,
    *     conversion_model?: string,
    *     package_size?: float,
    *     credit_cost?: float,
    *     effective_from?: int,
    *     note?: string,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return SetCreditRateOverrideCreditRateOverrideResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function setCreditRateOverride(string $id, array $params, array $headers = []): SetCreditRateOverrideCreditRateOverrideResponse;

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rate_overrides/retrieve-a-credit-rate-override?lang=php-v4
    *   @param array{
    *     subscription_id?: string,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return RetrieveCreditRateOverrideCreditRateOverrideResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function retrieveCreditRateOverride(string $id, array $params, array $headers = []): RetrieveCreditRateOverrideCreditRateOverrideResponse;

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rate_overrides/cancel-a-scheduled-credit-rate-override-change?lang=php-v4
    *   @param array{
    *     subscription_id?: string,
    *     version?: int,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return CancelScheduledCreditRateOverrideChangeCreditRateOverrideResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function cancelScheduledCreditRateOverrideChange(string $id, array $params, array $headers = []): CancelScheduledCreditRateOverrideChangeCreditRateOverrideResponse;

}
?>