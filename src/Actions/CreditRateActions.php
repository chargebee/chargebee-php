<?php
namespace Chargebee\Actions;

use Chargebee\Responses\CreditRateResponse\RetrieveCreditRateCreditRateResponse;
use Chargebee\Responses\CreditRateResponse\RetrieveCreditRateOverrideCreditRateResponse;
use Chargebee\Responses\CreditRateResponse\CreateCreditRateCreditRateResponse;
use Chargebee\Responses\CreditRateResponse\ListCreditRateVersionsForMeteredFeatureCreditRateResponse;
use Chargebee\Responses\CreditRateResponse\UpdateCreditRateCreditRateResponse;
use Chargebee\ValueObjects\Encoders\ListParamEncoder;
use Chargebee\Responses\CreditRateResponse\RemoveCreditRateOverrideCreditRateResponse;
use Chargebee\Actions\Contracts\CreditRateActionsInterface;
use Chargebee\Responses\CreditRateResponse\SetCreditRateOverrideCreditRateResponse;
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

final class CreditRateActions implements CreditRateActionsInterface
{
    private HttpClientFactory $httpClientFactory;
    private Environment $env;
    public function __construct(HttpClientFactory $httpClientFactory, Environment $env){
       $this->httpClientFactory = $httpClientFactory;
       $this->env = $env;
    }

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
    public function listCreditRateVersionsForMeteredFeature(string $id, array $params = [], array $headers = []): ListCreditRateVersionsForMeteredFeatureCreditRateResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("get")
        ->withUriPaths(["metered_features",$id,"credit_rate_versions"])
        ->withParamEncoder(new ListParamEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withTelemetryResource("creditRate")
        ->withTelemetryOperation("listCreditRateVersionsForMeteredFeature")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return ListCreditRateVersionsForMeteredFeatureCreditRateResponse::from($respObject->data, $respObject->headers);
    }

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
    public function retrieveCreditRate(string $id, array $headers = []): RetrieveCreditRateCreditRateResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("get")
        ->withUriPaths(["metered_features",$id,"credit_rate"])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withTelemetryResource("creditRate")
        ->withTelemetryOperation("retrieveCreditRate")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return RetrieveCreditRateCreditRateResponse::from($respObject->data, $respObject->headers);
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rates/remove-a-credit-rate-override?lang=php-v4
    *   @param array{
    *     subscription_id?: string,
    *     note?: string,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return RemoveCreditRateOverrideCreditRateResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function removeCreditRateOverride(string $id, array $params, array $headers = []): RemoveCreditRateOverrideCreditRateResponse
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
        ->withTelemetryResource("creditRate")
        ->withTelemetryOperation("removeCreditRateOverride")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return RemoveCreditRateOverrideCreditRateResponse::from($respObject->data, $respObject->headers);
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rates/set-a-credit-rate-override?lang=php-v4
    *   @param array{
    *     subscription_id?: string,
    *     conversion_model?: string,
    *     package_size?: float,
    *     credit_cost?: float,
    *     note?: string,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return SetCreditRateOverrideCreditRateResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function setCreditRateOverride(string $id, array $params, array $headers = []): SetCreditRateOverrideCreditRateResponse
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
        ->withTelemetryResource("creditRate")
        ->withTelemetryOperation("setCreditRateOverride")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return SetCreditRateOverrideCreditRateResponse::from($respObject->data, $respObject->headers);
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rates/update-a-credit-rate?lang=php-v4
    *   @param array{
    *     change_option?: string,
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
    public function updateCreditRate(string $id, array $params, array $headers = []): UpdateCreditRateCreditRateResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("post")
        ->withUriPaths(["metered_features",$id,"update_credit_rate"])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withIdempotent(true)
        ->withTelemetryResource("creditRate")
        ->withTelemetryOperation("updateCreditRate")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return UpdateCreditRateCreditRateResponse::from($respObject->data, $respObject->headers);
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/credit_rates/retrieve-a-credit-rate-override?lang=php-v4
    *   @param array{
    *     subscription_id?: string,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return RetrieveCreditRateOverrideCreditRateResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function retrieveCreditRateOverride(string $id, array $params, array $headers = []): RetrieveCreditRateOverrideCreditRateResponse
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
        ->withTelemetryResource("creditRate")
        ->withTelemetryOperation("retrieveCreditRateOverride")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return RetrieveCreditRateOverrideCreditRateResponse::from($respObject->data, $respObject->headers);
    }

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
    public function createCreditRate(string $id, array $params, array $headers = []): CreateCreditRateCreditRateResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("post")
        ->withUriPaths(["metered_features",$id,"create_credit_rate"])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withIdempotent(true)
        ->withTelemetryResource("creditRate")
        ->withTelemetryOperation("createCreditRate")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return CreateCreditRateCreditRateResponse::from($respObject->data, $respObject->headers);
    }

}
?>