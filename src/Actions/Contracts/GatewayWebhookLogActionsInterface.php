<?php
namespace Chargebee\Actions\Contracts;
    
use Chargebee\Responses\GatewayWebhookLogResponse\RetrieveGatewayWebhookLogResponse;
use Chargebee\Responses\GatewayWebhookLogResponse\ListGatewayWebhookLogResponse;
use Exception;
use Chargebee\Exceptions\PaymentException;
use Chargebee\Exceptions\OperationFailedException;
use Chargebee\Exceptions\APIError;
use Chargebee\Exceptions\InvalidRequestException;

Interface GatewayWebhookLogActionsInterface
{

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
    public function retrieve(string $id, array $headers = []): RetrieveGatewayWebhookLogResponse;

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
    public function all(array $params = [], array $headers = []): ListGatewayWebhookLogResponse;

}
?>