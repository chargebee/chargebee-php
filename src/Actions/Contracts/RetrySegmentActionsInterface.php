<?php
namespace Chargebee\Actions\Contracts;
    
use Chargebee\Responses\RetrySegmentResponse\ListRetrySegmentResponse;
use Chargebee\Responses\RetrySegmentResponse\RetrieveRetrySegmentResponse;
use Exception;
use Chargebee\Exceptions\PaymentException;
use Chargebee\Exceptions\OperationFailedException;
use Chargebee\Exceptions\APIError;
use Chargebee\Exceptions\InvalidRequestException;

Interface RetrySegmentActionsInterface
{

    /**
    *   @see https://apidocs.chargebee.com/docs/api/retry_segments/list-retry-segments?lang=php-v4
    *   @param array{
    *     limit?: int,
    *     offset?: string,
    *     } $params Description of the parameters
    *   
    *   @param array<string, string> $headers
    *   @return ListRetrySegmentResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function all(array $params = [], array $headers = []): ListRetrySegmentResponse;

    /**
    *   @see https://apidocs.chargebee.com/docs/api/retry_segments/retrieve-a-retry-segment?lang=php-v4
    *   
    *   @param string $id  
    *   @param array<string, string> $headers
    *   @return RetrieveRetrySegmentResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function retrieve(string $id, array $headers = []): RetrieveRetrySegmentResponse;

}
?>