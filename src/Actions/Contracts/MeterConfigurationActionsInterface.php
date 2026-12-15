<?php
namespace Chargebee\Actions\Contracts;
    
use Chargebee\Responses\MeterConfigurationResponse\MeterConfigurationsForMeteredFeatureMeterConfigurationResponse;
use Chargebee\Responses\MeterConfigurationResponse\RemoveMeterConfigurationsMeterConfigurationResponse;
use Chargebee\Responses\MeterConfigurationResponse\UpsertMeterConfigurationsMeterConfigurationResponse;
use Exception;
use Chargebee\Exceptions\PaymentException;
use Chargebee\Exceptions\OperationFailedException;
use Chargebee\Exceptions\APIError;
use Chargebee\Exceptions\InvalidRequestException;

Interface MeterConfigurationActionsInterface
{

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
    public function removeMeterConfigurations(string $id, array $params, array $headers = []): RemoveMeterConfigurationsMeterConfigurationResponse;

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
    public function meterConfigurationsForMeteredFeature(string $id, array $params = [], array $headers = []): MeterConfigurationsForMeteredFeatureMeterConfigurationResponse;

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
    public function upsertMeterConfigurations(string $id, array $params, array $headers = []): UpsertMeterConfigurationsMeterConfigurationResponse;

}
?>