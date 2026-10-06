<?php
declare(strict_types=1);
// Receiver building block; load the SDK and connect your own durable queue.
function verifiedMarketplaceEvent(string $rawBody, string $signatureHeader, string $secret, array $expectedProjectIds): array
{
    if (!WhollyCrypto\Webhook::verify($rawBody,$signatureHeader,$secret)) throw new RuntimeException('Invalid or expired signature');
    $event=json_decode($rawBody,true,64,JSON_THROW_ON_ERROR);
    $types=['marketplace.invoice.created','marketplace.allocations.available','marketplace.allocations.held','marketplace.payout.approved','marketplace.payout.broadcast','marketplace.payout.confirmed','marketplace.payout.partial','marketplace.payout.failed','marketplace.payout.cancelled','marketplace.refund.prepared','marketplace.refund.confirmed'];
    if (!is_array($event) || ($event['payload_version'] ?? null) !== 1 || !is_string($event['event_id'] ?? null)
        || !preg_match('/\A[a-f0-9]{8}-(?:[a-f0-9]{4}-){3}[a-f0-9]{12}\z/D',$event['event_id'])
        || !in_array($event['project_id'] ?? null,$expectedProjectIds,true)
        || !in_array($event['event_type'] ?? null,$types,true) || !is_array($event['data'] ?? null)) throw new RuntimeException('Unexpected Marketplace event');
    return $event;
}
// Transactionally insert authenticated event_id with a UNIQUE constraint and
// enqueue work. Return 2xx only after durable acceptance. Duplicates repeat no
// action. Invoice settlement is NOT vendor payout confirmation. Do not use
// Webhook::parse() for these envelopes or initiate new payouts from retries.
