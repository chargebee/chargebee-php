<?php

namespace Chargebee\Responses\LedgerEntryResponse;
use Chargebee\Resources\LedgerEntry\LedgerEntry;

use Chargebee\ValueObjects\ResponseBase;

class ListLedgerEntriesLedgerEntryResponse extends ResponseBase { 
    /**
    *
    * @var array<ListLedgerEntriesLedgerEntryResponseListObject> $list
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
            $list = array_map(function (array $result): ListLedgerEntriesLedgerEntryResponseListObject {
                return new ListLedgerEntriesLedgerEntryResponseListObject(
                    isset($result['ledger_entry']) ? LedgerEntry::from($result['ledger_entry']) : null,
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