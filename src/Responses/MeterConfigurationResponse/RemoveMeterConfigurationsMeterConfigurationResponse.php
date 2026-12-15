<?php

namespace Chargebee\Responses\MeterConfigurationResponse;
use Chargebee\Resources\MeterConfiguration\MeterConfiguration;

use Chargebee\ValueObjects\ResponseBase;

class RemoveMeterConfigurationsMeterConfigurationResponse extends ResponseBase { 
    /**
    *
    * @var ?MeterConfiguration $meter_configuration
    */
    public ?MeterConfiguration $meter_configuration;
    

    private function __construct(
        ?MeterConfiguration $meter_configuration,
        array $responseHeaders=[],
        array $rawResponse=[]
    )
    {
        parent::__construct($responseHeaders, $rawResponse);
        $this->meter_configuration = $meter_configuration;
        
    }
    public static function from(array $resourceAttributes, array $headers = []): self
    {
        return new self(
            isset($resourceAttributes['meter_configuration']) ? MeterConfiguration::from($resourceAttributes['meter_configuration']) : null,
             $headers, $resourceAttributes);
    }

    public function toArray(): array
    {
        $data = array_filter([ 
        ]);
         
        if($this->meter_configuration instanceof MeterConfiguration){
            $data['meter_configuration'] = $this->meter_configuration->toArray();
        } 

        return $data;
    }
}
?>