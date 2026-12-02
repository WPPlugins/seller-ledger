<?php

namespace SellerLedger\Vendor\GuzzleHttp;

use SellerLedger\Vendor\Psr\Http\Message\MessageInterface;
interface BodySummarizerInterface
{
    /**
     * Returns a summarized message body.
     */
    public function summarize(MessageInterface $message): ?string;
}
