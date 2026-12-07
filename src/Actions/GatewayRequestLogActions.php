<?php
namespace Chargebee\Actions;

use Chargebee\Responses\GatewayRequestLogResponse\RetrieveGatewayRequestLogResponse;
use Chargebee\Actions\Contracts\GatewayRequestLogActionsInterface;
use Chargebee\Responses\GatewayRequestLogResponse\ListGatewayRequestLogResponse;
use Chargebee\ValueObjects\Encoders\ListParamEncoder;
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

final class GatewayRequestLogActions implements GatewayRequestLogActionsInterface
{
    private HttpClientFactory $httpClientFactory;
    private Environment $env;
    public function __construct(HttpClientFactory $httpClientFactory, Environment $env){
       $this->httpClientFactory = $httpClientFactory;
       $this->env = $env;
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/gateway_request_logs/retrieve-a-gateway-request-log?lang=php-v4
    *   
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return RetrieveGatewayRequestLogResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function retrieve(string $id, array $headers = []): RetrieveGatewayRequestLogResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("get")
        ->withUriPaths(["gateway_request_logs",$id])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withTelemetryResource("gatewayRequestLog")
        ->withTelemetryOperation("retrieve")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return RetrieveGatewayRequestLogResponse::from($respObject->data, $respObject->headers);
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/gateway_request_logs/list-gateway-request-logs?lang=php-v4
    *   @param array{
    *     limit?: int,
    *     offset?: string,
    *     log_id?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * gateway?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * status_code?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * method?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * url?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * customer_handle?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * invoice_handle?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * transaction_handle?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * payment_method_handle?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * gateway_credential_handle?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * payment_attempt_handle?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * payment_intent_handle?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * operation_name?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * operation_type?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * source?: array{
    *     is?: mixed,
    *     not_in?: mixed,
    *     in?: mixed,
    *     is_not?: mixed,
    *     },
    * invocation_time?: array{
    *     after?: mixed,
    *     before?: mixed,
    *     on?: mixed,
    *     between?: mixed,
    *     },
    * response_received_at?: array{
    *     after?: mixed,
    *     before?: mixed,
    *     on?: mixed,
    *     between?: mixed,
    *     },
    * sort_by?: array{
    *     asc?: string,
    *     desc?: string,
    *     },
    * } $params Description of the parameters
    *   
    *   @param array<string, string> $headers
    *   @return ListGatewayRequestLogResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function all(array $params = [], array $headers = []): ListGatewayRequestLogResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("get")
        ->withUriPaths(["gateway_request_logs"])
        ->withParamEncoder(new ListParamEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withTelemetryResource("gatewayRequestLog")
        ->withTelemetryOperation("list")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return ListGatewayRequestLogResponse::from($respObject->data, $respObject->headers);
    }

}
?>