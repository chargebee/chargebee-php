<?php
namespace Chargebee\Actions;

use Chargebee\Responses\GatewayWebhookLogResponse\RetrieveGatewayWebhookLogResponse;
use Chargebee\Responses\GatewayWebhookLogResponse\ListGatewayWebhookLogResponse;
use Chargebee\Actions\Contracts\GatewayWebhookLogActionsInterface;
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

final class GatewayWebhookLogActions implements GatewayWebhookLogActionsInterface
{
    private HttpClientFactory $httpClientFactory;
    private Environment $env;
    public function __construct(HttpClientFactory $httpClientFactory, Environment $env){
       $this->httpClientFactory = $httpClientFactory;
       $this->env = $env;
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/gateway_webhook_logs/retrieve-a-gateway-webhook-log?lang=php-v4
    *   
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return RetrieveGatewayWebhookLogResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function retrieve(string $id, array $headers = []): RetrieveGatewayWebhookLogResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("get")
        ->withUriPaths(["gateway_webhook_logs",$id])
        ->withParamEncoder( new URLFormEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withTelemetryResource("gatewayWebhookLog")
        ->withTelemetryOperation("retrieve")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return RetrieveGatewayWebhookLogResponse::from($respObject->data, $respObject->headers);
    }

    /**
    *   @see https://apidocs.chargebee.com/docs/api/gateway_webhook_logs/list-gateway-webhook-logs?lang=php-v4
    *   @param array{
    *     limit?: int,
    *     offset?: string,
    *     webhook_id?: array{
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
    * id_at_gateway?: array{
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
    * received_at?: array{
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
    *   @return ListGatewayWebhookLogResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function all(array $params = [], array $headers = []): ListGatewayWebhookLogResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("get")
        ->withUriPaths(["gateway_webhook_logs"])
        ->withParamEncoder(new ListParamEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withTelemetryResource("gatewayWebhookLog")
        ->withTelemetryOperation("list")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return ListGatewayWebhookLogResponse::from($respObject->data, $respObject->headers);
    }

}
?>