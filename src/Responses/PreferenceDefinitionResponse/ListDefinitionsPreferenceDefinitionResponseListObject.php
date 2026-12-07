<?php
namespace Chargebee\Responses\PreferenceDefinitionResponse;

use Chargebee\Resources\PreferenceDefinition\PreferenceDefinition;

class ListDefinitionsPreferenceDefinitionResponseListObject
{ 
    public PreferenceDefinition $preference_definition;
    public function __construct(
        PreferenceDefinition $preference_definition,
    ) { 
        $this->preference_definition = $preference_definition;
    }
}
