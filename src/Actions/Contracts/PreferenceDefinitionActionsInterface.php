<?php
namespace Chargebee\Actions\Contracts;
    
use Chargebee\Responses\PreferenceDefinitionResponse\ListDefinitionsPreferenceDefinitionResponse;
use Exception;
use Chargebee\Exceptions\PaymentException;
use Chargebee\Exceptions\OperationFailedException;
use Chargebee\Exceptions\APIError;
use Chargebee\Exceptions\InvalidRequestException;

Interface PreferenceDefinitionActionsInterface
{

    /**
    *   @see https://apidocs.chargebee.com/docs/api/preference_definitions/list-preference-definitions?lang=php-v4
    *   @param array{
    *     preference_group?: array{
    *     is?: mixed,
    *     in?: mixed,
    *     },
    * } $params Description of the parameters
    *   
    *   @param array<string, string> $headers
    *   @return ListDefinitionsPreferenceDefinitionResponse
    *   @throws PaymentException
    *   @throws OperationFailedException
    *   @throws APIError
    *   @throws InvalidRequestException
    *   @throws Exception
    */
    public function listDefinitions(array $params, array $headers = []): ListDefinitionsPreferenceDefinitionResponse;

}
?>