<?php
namespace Chargebee\Responses\PreferenceResponse;

use Chargebee\Resources\Preference\Preference;

class UpsertPreferenceResponseListObject
{ 
    public Preference $preference;
    public function __construct(
        Preference $preference,
    ) { 
        $this->preference = $preference;
    }
}
