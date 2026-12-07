<?php

namespace Chargebee\Responses\PreferenceDefinitionResponse;
use Chargebee\Resources\PreferenceDefinition\PreferenceDefinition;

use Chargebee\ValueObjects\ResponseBase;

class ListDefinitionsPreferenceDefinitionResponse extends ResponseBase { 
    /**
    *
    * @var array<ListDefinitionsPreferenceDefinitionResponseListObject> $list
    */
    public array $list;
    

    private function __construct(
        array $list,
        array $responseHeaders=[],
        array $rawResponse=[]
    )
    {
        parent::__construct($responseHeaders, $rawResponse);
        $this->list = $list;
        
    }
    public static function from(array $resourceAttributes, array $headers = []): self
    {
            $list = array_map(function (array $result): ListDefinitionsPreferenceDefinitionResponseListObject {
                return new ListDefinitionsPreferenceDefinitionResponseListObject(
                    isset($result['preference_definition']) ? PreferenceDefinition::from($result['preference_definition']) : null,
                );}, $resourceAttributes['list'] ?? []);
        
        return new self($list, $headers, $resourceAttributes);
    }

    public function toArray(): array
    {
        $data = array_filter([
            'list' => $this->list,
        ]);
        return $data;
    }
}
?>