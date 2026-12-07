<?php
namespace Chargebee\Responses\RetrySegmentResponse;

use Chargebee\Resources\RetrySegment\RetrySegment;

class ListRetrySegmentResponseListObject
{ 
    public RetrySegment $retry_segment;
    public function __construct(
        RetrySegment $retry_segment,
    ) { 
        $this->retry_segment = $retry_segment;
    }
}
