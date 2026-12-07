<?php

namespace Chargebee\Responses\PreferenceResponse;
use Chargebee\Resources\Preference\Preference;

use Chargebee\ValueObjects\ResponseBase;

class ListPreferenceResponse extends ResponseBase { 
    /**
    *
    * @var array<ListPreferenceResponseListObject> $list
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
            $list = array_map(function (array $result): ListPreferenceResponseListObject {
                return new ListPreferenceResponseListObject(
                    isset($result['preference']) ? Preference::from($result['preference']) : null,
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