<?php
namespace Chargebee\Actions\Contracts;
    
use Chargebee\Responses\CreditRateResponse\RetrieveCreditRateCreditRateResponse;
use Chargebee\Responses\CreditRateResponse\CreateCreditRateCreditRateResponse;
use Chargebee\Responses\CreditRateResponse\ListCreditRateVersionsForMeteredFeatureCreditRateResponse;
use Chargebee\Responses\CreditRateResponse\CancelScheduledCreditRateChangeCreditRateResponse;
use Chargebee\Responses\CreditRateResponse\UpdateCreditRateCreditRateResponse;
use Exception;
use Chargebee\Exceptions\PaymentException;
use Chargebee\Exceptions\OperationFailedException;
use Chargebee\Exceptions\APIError;
use Chargebee\Exceptions\InvalidRequestException;

Interface CreditRateActionsInterface
{

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rates/list-credit-rate-versions?lang=php-v4
    *   @param array{
    *     limit?: int,
    *     offset?: string,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return ListCreditRateVersionsForMeteredFeatureCreditRateResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function listCreditRateVersionsForMeteredFeature(string $id, array $params = [], array $headers = []): ListCreditRateVersionsForMeteredFeatureCreditRateResponse;

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rates/retrieve-a-credit-rate?lang=php-v4
    *   
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return RetrieveCreditRateCreditRateResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function retrieveCreditRate(string $id, array $headers = []): RetrieveCreditRateCreditRateResponse;

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rates/cancel-a-scheduled-credit-rate-change?lang=php-v4
    *   @param array{
    *     version?: int,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return CancelScheduledCreditRateChangeCreditRateResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function cancelScheduledCreditRateChange(string $id, array $params, array $headers = []): CancelScheduledCreditRateChangeCreditRateResponse;

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rates/update-a-credit-rate?lang=php-v4
    *   @param array{
    *     change_option?: string,
    *     effective_from?: int,
    *     conversion_model?: string,
    *     package_size?: float,
    *     credit_cost?: float,
    *     note?: string,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return UpdateCreditRateCreditRateResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function updateCreditRate(string $id, array $params, array $headers = []): UpdateCreditRateCreditRateResponse;

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rates/create-a-credit-rate?lang=php-v4
    *   @param array{
    *     credit_unit_id?: string,
    *     conversion_model?: string,
    *     package_size?: float,
    *     credit_cost?: float,
    *     note?: string,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return CreateCreditRateCreditRateResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function createCreditRate(string $id, array $params, array $headers = []): CreateCreditRateCreditRateResponse;

}
?>