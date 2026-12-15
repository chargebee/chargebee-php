<?php
namespace Chargebee\Responses\MeterConfigurationResponse;

use Chargebee\Resources\MeterConfiguration\MeterConfiguration;

class MeterConfigurationsForMeteredFeatureMeterConfigurationResponseListObject
{ 
    public MeterConfiguration $meter_configuration;
    public function __construct(
        MeterConfiguration $meter_configuration,
    ) { 
        $this->meter_configuration = $meter_configuration;
    }
}
