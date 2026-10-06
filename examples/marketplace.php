<?php
declare(strict_types=1);
// Load vendor/autoload.php, or the manual SDK autoloader documented in README.
// Functions only: nothing runs or sends money just by loading this example.
function marketplaceInvoice(WhollyCrypto\MarketplaceClient $client, string $projectId, string $storeId, array $vendorIds, string $savedKey): array
{
    if (count($vendorIds) !== 3) throw new InvalidArgumentException('Use three approved vendors.');
    return $client->createInvoice($projectId, [
        'store_id' => $storeId, 'amount' => '300.00', 'currency' => 'USD',
        // For a variable use (string) $amount from an exact decimal source, not a float calculation.
        'order_id' => 'marketplace-cart-1042',
        'allocations' => array_map(static fn(string $id): array => ['vendor_id' => $id, 'gross_amount' => '100.00'], $vendorIds),
    ], $savedKey); // Persist this key and payload before the call. Reuse both on timeout.
    // Save data.invoice_id and redirect the customer to TOP-LEVEL links.checkout.
}
function prepareMarketplacePayout(WhollyCrypto\MarketplaceClient $client, string $projectId, array $allocationIds, string $feeCapAtomic, string $gasCapAtomic, string $savedKey): array
{
    // Use available allocations from ONE asset. BTC requires all unpaid shares of each invoice.
    // Fee/gas caps are strings in the NATIVE coin's atomic units. This does not send funds.
    return $client->createPayout($projectId, ['allocation_ids'=>$allocationIds,
        'maximum_network_fee_atomic'=>$feeCapAtomic,'maximum_gas_funding_atomic'=>$gasCapAtomic], $savedKey);
}
// Inspect getPayout() recipients, amounts, plan_hash, revision and caps first.
// Only after explicit authorization:
// $client->approvePayout($projectId, $payoutId, [
//     'revision'=>$reviewedRevision, 'expected_plan_hash'=>$reviewedHash, 'confirm'=>true
// ], $separatelyPersistedApprovalKey);
// Follow getPayout() to state=paid; a broadcast is not a confirmation.
