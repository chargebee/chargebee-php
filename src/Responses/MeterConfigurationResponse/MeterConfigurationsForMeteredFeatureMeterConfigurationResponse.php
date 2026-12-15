<?php

namespace Chargebee\Responses\MeterConfigurationResponse;
use Chargebee\Resources\MeterConfiguration\MeterConfiguration;

use Chargebee\ValueObjects\ResponseBase;

class MeterConfigurationsForMeteredFeatureMeterConfigurationResponse extends ResponseBase { 
    /**
    *
    * @var array<MeterConfigurationsForMeteredFeatureMeterConfigurationResponseListObject> $list
    */
    public array $list;
    
    /**
    *
    * @var ?string $next_offset
    */
    public ?string $next_offset;
    

    private function __construct(
        array $list,
        ?string $next_offset,
        array $responseHeaders=[],
        array $rawResponse=[]
    )
    {
        parent::__construct($responseHeaders, $rawResponse);
        $this->list = $list;
        $this->next_offset = $next_offset;
        
    }
    public static function from(array $resourceAttributes, array $headers = []): self
    {
            $list = array_map(function (array $result): MeterConfigurationsForMeteredFeatureMeterConfigurationResponseListObject {
                return new MeterConfigurationsForMeteredFeatureMeterConfigurationResponseListObject(
                    isset($result['meter_configuration']) ? MeterConfiguration::from($result['meter_configuration']) : null,
                );}, $resourceAttributes['list'] ?? []);
        
        return new self($list,
            $resourceAttributes['next_offset'] ?? null, $headers, $resourceAttributes);
    }

    public function toArray(): array
    {
        $data = array_filter([
            'list' => $this->list,
            'next_offset' => $this->next_offset,
        ]);
        return $data;
    }
}
?>