<?php
namespace Chargebee\Actions;

use Chargebee\Responses\CreditRateOverrideResponse\CancelScheduledCreditRateOverrideChangeCreditRateOverrideResponse;
use Chargebee\Responses\CreditRateOverrideResponse\RemoveCreditRateOverrideCreditRateOverrideResponse;
use Chargebee\Responses\CreditRateOverrideResponse\SetCreditRateOverrideCreditRateOverrideResponse;
use Chargebee\Actions\Contracts\CreditRateOverrideActionsInterface;
use Chargebee\Responses\CreditRateOverrideResponse\RetrieveCreditRateOverrideCreditRateOverrideResponse;
use Chargebee\ValueObjects\Encoders\URLFormEncoder;
use Chargebee\ValueObjects\Transporters\ChargebeePayload;
use Chargebee\ValueObjects\APIRequester;
use Chargebee\HttpClient\HttpClientFactory;
use Chargebee\Environment;
use Exception;
use Chargebee\Exceptions\PaymentException;
use Chargebee\Exceptions\OperationFailedException;
use Chargebee\Exceptions\APIError;
use Chargebee\Exceptions\InvalidRequestException;

final class CreditRateOverrideActions implements CreditRateOverrideActionsInterface
{
    private HttpClientFactory $httpClientFactory;
    private Environment $env;
    public function __construct(HttpClientFactory $httpClientFactory, Environment $env){
       $this->httpClientFactory = $httpClientFactory;
       $this->env = $env;
    }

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
    public function removeCreditRateOverride(string $id, array $params, array $headers = []): RemoveCreditRateOverrideCreditRateOverrideResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("post")
        ->withUriPaths(["metered_features",$id,"remove_credit_rate_override"])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withIdempotent(true)
        ->withTelemetryResource("creditRateOverride")
        ->withTelemetryOperation("removeCreditRateOverride")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return RemoveCreditRateOverrideCreditRateOverrideResponse::from($respObject->data, $respObject->headers);
    }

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
    public function setCreditRateOverride(string $id, array $params, array $headers = []): SetCreditRateOverrideCreditRateOverrideResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("post")
        ->withUriPaths(["metered_features",$id,"set_credit_rate_override"])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withIdempotent(true)
        ->withTelemetryResource("creditRateOverride")
        ->withTelemetryOperation("setCreditRateOverride")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return SetCreditRateOverrideCreditRateOverrideResponse::from($respObject->data, $respObject->headers);
    }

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
    public function retrieveCreditRateOverride(string $id, array $params, array $headers = []): RetrieveCreditRateOverrideCreditRateOverrideResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("get")
        ->withUriPaths(["metered_features",$id,"credit_rate_override"])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withTelemetryResource("creditRateOverride")
        ->withTelemetryOperation("retrieveCreditRateOverride")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return RetrieveCreditRateOverrideCreditRateOverrideResponse::from($respObject->data, $respObject->headers);
    }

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
    public function cancelScheduledCreditRateOverrideChange(string $id, array $params, array $headers = []): CancelScheduledCreditRateOverrideChangeCreditRateOverrideResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("post")
        ->withUriPaths(["metered_features",$id,"cancel_scheduled_credit_rate_override_change"])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withIdempotent(true)
        ->withTelemetryResource("creditRateOverride")
        ->withTelemetryOperation("cancelScheduledCreditRateOverrideChange")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return CancelScheduledCreditRateOverrideChangeCreditRateOverrideResponse::from($respObject->data, $respObject->headers);
    }

}
?>