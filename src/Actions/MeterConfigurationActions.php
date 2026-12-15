<?php
namespace Chargebee\Actions;

use Chargebee\Responses\MeterConfigurationResponse\MeterConfigurationsForMeteredFeatureMeterConfigurationResponse;
use Chargebee\Responses\MeterConfigurationResponse\RemoveMeterConfigurationsMeterConfigurationResponse;
use Chargebee\Actions\Contracts\MeterConfigurationActionsInterface;
use Chargebee\ValueObjects\Encoders\ListParamEncoder;
use Chargebee\Responses\MeterConfigurationResponse\UpsertMeterConfigurationsMeterConfigurationResponse;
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

final class MeterConfigurationActions implements MeterConfigurationActionsInterface
{
    private HttpClientFactory $httpClientFactory;
    private Environment $env;
    public function __construct(HttpClientFactory $httpClientFactory, Environment $env){
       $this->httpClientFactory = $httpClientFactory;
       $this->env = $env;
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/meter_configurations/remove-configuration-of-a-metered-feature?lang=php-v4
    *   @param array{
    *     meter_configurations?: array<array{
    *     name?: string,
    *     }>,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return RemoveMeterConfigurationsMeterConfigurationResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function removeMeterConfigurations(string $id, array $params, array $headers = []): RemoveMeterConfigurationsMeterConfigurationResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("post")
        ->withUriPaths(["metered_features",$id,"meter_configurations/remove"])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withIdempotent(true)
        ->withTelemetryResource("meterConfiguration")
        ->withTelemetryOperation("removeMeterConfigurations")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return RemoveMeterConfigurationsMeterConfigurationResponse::from($respObject->data, $respObject->headers);
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/meter_configurations/list-configurations-of-a-metered-feature?lang=php-v4
    *   @param array{
    *     limit?: int,
    *     offset?: string,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return MeterConfigurationsForMeteredFeatureMeterConfigurationResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function meterConfigurationsForMeteredFeature(string $id, array $params = [], array $headers = []): MeterConfigurationsForMeteredFeatureMeterConfigurationResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("get")
        ->withUriPaths(["metered_features",$id,"meter_configurations"])
        ->withParamEncoder(new ListParamEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withTelemetryResource("meterConfiguration")
        ->withTelemetryOperation("meterConfigurationsForMeteredFeature")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return MeterConfigurationsForMeteredFeatureMeterConfigurationResponse::from($respObject->data, $respObject->headers);
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/meter_configurations/upsert-configurations-of-a-metered-feature?lang=php-v4
    *   @param array{
    *     meter_configurations?: array<array{
    *     name?: string,
    *     value?: mixed,
    *     }>,
    *     } $params Description of the parameters
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return UpsertMeterConfigurationsMeterConfigurationResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function upsertMeterConfigurations(string $id, array $params, array $headers = []): UpsertMeterConfigurationsMeterConfigurationResponse
    {
        $jsonKeys = [
            "value" => 1,
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("post")
        ->withUriPaths(["metered_features",$id,"meter_configurations"])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withIdempotent(true)
        ->withTelemetryResource("meterConfiguration")
        ->withTelemetryOperation("upsertMeterConfigurations")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return UpsertMeterConfigurationsMeterConfigurationResponse::from($respObject->data, $respObject->headers);
    }

}
?>