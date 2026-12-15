<?php
namespace Chargebee\Responses\LedgerEntryResponse;

use Chargebee\Resources\LedgerEntry\LedgerEntry;

class ListLedgerEntriesLedgerEntryResponseListObject
{ 
    public LedgerEntry $ledger_entry;
    public function __construct(
        LedgerEntry $ledger_entry,
    ) { 
        $this->ledger_entry = $ledger_entry;
    }
}
