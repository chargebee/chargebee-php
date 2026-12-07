<?php
namespace Chargebee\Actions\Contracts;
    
use Chargebee\Responses\InvoiceRetryContextResponse\ListInvoiceRetryContextResponse;
use Exception;
use Chargebee\Exceptions\PaymentException;
use Chargebee\Exceptions\OperationFailedException;
use Chargebee\Exceptions\APIError;
use Chargebee\Exceptions\InvalidRequestException;

Interface InvoiceRetryContextActionsInterface
{

    /**
    *   @see https://apidocs.chargebee.com/docs/api/invoice_retry_contexts/list-invoice-retry-contexts?lang=php-v4
    *   @param array{
    *     limit?: int,
    *     offset?: string,
    *     invoice?: array{
    *     dunning_status?: array{
    *         is?: string,
    *             is_not?: string,
    *             in?: string,
    *             not_in?: string,
    *             },
    *     },
    * invoice_id?: array{
    *     is?: mixed,
    *     },
    * retry_segment_id?: array{
    *     is?: mixed,
    *     },
    * } $params Description of the parameters
    *   
    *   @param array<string, string> $headers
    *   @return ListInvoiceRetryContextResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function all(array $params = [], array $headers = []): ListInvoiceRetryContextResponse;

}
?>