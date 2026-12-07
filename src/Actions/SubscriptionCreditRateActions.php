<?php
namespace Chargebee\Actions;

use Chargebee\Actions\Contracts\SubscriptionCreditRateActionsInterface;
use Chargebee\Responses\SubscriptionCreditRateResponse\ListSubscriptionCreditRatesForSubscriptionSubscriptionCreditRateResponse;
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

final class SubscriptionCreditRateActions implements SubscriptionCreditRateActionsInterface
{
    private HttpClientFactory $httpClientFactory;
    private Environment $env;
    public function __construct(HttpClientFactory $httpClientFactory, Environment $env){
       $this->httpClientFactory = $httpClientFactory;
       $this->env = $env;
    }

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
    public function listSubscriptionCreditRatesForSubscription(string $id, array $params = [], array $headers = []): ListSubscriptionCreditRatesForSubscriptionSubscriptionCreditRateResponse
    {
        $jsonKeys = [
        ];
        $payload = ChargebeePayload::builder()
        ->withEnvironment($this->env)
        ->withHttpMethod("get")
        ->withUriPaths(["subscriptions",$id,"credit_rates"])
        ->withParamEncoder(new ListParamEncoder())
        ->withSubDomain(null)
        ->withJsonKeys($jsonKeys)
        ->withHeaders($headers)
        ->withParams($params)
        ->withTelemetryResource("subscriptionCreditRate")
        ->withTelemetryOperation("listSubscriptionCreditRatesForSubscription")
        ->build();
        $apiRequester = new APIRequester($this->httpClientFactory, $this->env);
        $respObject = $apiRequester->makeRequest($payload);
        return ListSubscriptionCreditRatesForSubscriptionSubscriptionCreditRateResponse::from($respObject->data, $respObject->headers);
    }

}
?>