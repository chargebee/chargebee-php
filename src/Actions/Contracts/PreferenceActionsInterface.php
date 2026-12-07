<?php
namespace Chargebee\Actions\Contracts;
    
use Chargebee\Responses\PreferenceResponse\UpsertPreferenceResponse;
use Chargebee\Responses\PreferenceResponse\ListPreferenceResponse;
use Exception;
use Chargebee\Exceptions\PaymentException;
use Chargebee\Exceptions\OperationFailedException;
use Chargebee\Exceptions\APIError;
use Chargebee\Exceptions\InvalidRequestException;

Interface PreferenceActionsInterface
{

    /**
    *   @see https://apidocs.chargebee.com/docs/api/preferences/list-preferences?lang=php-v4
    *   @param array{
    *     preference_group?: array{
    *     is?: mixed,
    *     in?: mixed,
    *     },
    * } $params Description of the parameters
    *   
    *   @param array<string, string> $headers
    *   @return ListPreferenceResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function all(array $params, array $headers = []): ListPreferenceResponse;

    /**
    *   @see https://apidocs.chargebee.com/docs/api/preferences/update-preferences?lang=php-v4
    *   @param array{
    *     preferences?: array<array{
    *     id?: string,
    *     value?: string,
    *     allow_override_in_interface?: bool,
    *     level?: int,
    *     criteria?: mixed,
    *     }>,
    *     } $params Description of the parameters
    *   
    *   @param array<string, string> $headers
    *   @return UpsertPreferenceResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function upsert(array $params, array $headers = []): UpsertPreferenceResponse;

}
?>