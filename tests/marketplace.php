<?php
declare(strict_types=1);
require dirname(__DIR__) . '/examples/marketplace-webhook.php';
$tests['Marketplace exact public routes and explicit project scope'] = static function (): void {
    $fixture=json_decode(file_get_contents(__DIR__.'/fixtures/marketplace-v1.json'),true,512,JSON_THROW_ON_ERROR);
    same(45,count($fixture['methods']));
    $token='wc_marketplace_'.str_repeat('1',32).'_'.str_repeat('a',64);
    foreach($fixture['methods'] as $e) {
        $transport=new FakeTransport([reply($e['response'])]);
        $c=new WhollyCrypto\MarketplaceClient('https://api.example.test',$token,null,$transport);
        $args=array_merge([PROJECT],array_fill(0,count($e['ids']),PROJECT));
        $body=$e['body'];if($body!==null)$body['project_id']=PROJECT;
        if($e['method']==='POST'){$args[]=$body;$args[]='saved-marketplace-request-1042';}else{$args[]=['page'=>2];}
        check($e['response']==$c->{$e['name']}(...$args),$e['name']);
        $r=$transport->requests[0];same($e['method'],$r->method);
        same(preg_replace('/\{[^}]+\}/',PROJECT,$e['public_path']),parse_url($r->url,PHP_URL_PATH));
        same('Bearer '.$token,$r->headers()['Authorization']);
        if($body!==null){check($body==json_decode($r->body(),true));same('saved-marketplace-request-1042',$r->headers()['Idempotency-Key']);}
        else{parse_str(parse_url($r->url,PHP_URL_QUERY),$q);same(PROJECT,$q['project_id']);same('2',$q['page']);}
    }
};
$tests['Marketplace rejects monetary numbers and mismatched project IDs'] = static function (): void {
    throws(fn()=>new WhollyCrypto\MarketplaceClient('https://api.example.test',TOKEN),InvalidArgumentException::class);
    $t=new FakeTransport();$c=new WhollyCrypto\MarketplaceClient('https://api.example.test','wc_marketplace_'.str_repeat('1',32).'_'.str_repeat('a',64),null,$t);$key='saved-marketplace-request-1042';
    throws(fn()=>$c->createInvoice(PROJECT,['amount'=>0.1],$key),InvalidArgumentException::class);
    throws(fn()=>$c->createInvoice(PROJECT,['allocations'=>[['gross_amount'=>1]]],$key),InvalidArgumentException::class);
    throws(fn()=>$c->createPayout(PROJECT,['maximum_network_fee_atomic'=>10000],$key),InvalidArgumentException::class);
    throws(fn()=>$c->listVendors(PROJECT,['project_id'=>'wrong']),InvalidArgumentException::class);
    throws(fn()=>$c->getVendor(PROJECT,'../keys'),InvalidArgumentException::class);
    throws(fn()=>$c->createVendor(PROJECT,[],'short'),InvalidArgumentException::class);
    throws(fn()=>serialize($c),LogicException::class);same(0,count($t->requests));
};
$tests['Marketplace event verification binds project and event type'] = static function (): void {
    $raw=json_encode(['payload_version'=>1,'event_id'=>PROJECT,'project_id'=>PROJECT,'event_type'=>'marketplace.payout.confirmed','data'=>['payout_id'=>PROJECT]]);
    $stamp=time();$secret='synthetic-marketplace-hook-secret';$sig='t='.$stamp.',v1='.hash_hmac('sha256',$stamp.'.'.$raw,$secret);
    same(PROJECT,verifiedMarketplaceEvent($raw,$sig,$secret,[PROJECT])['data']['payout_id']);
    throws(fn()=>verifiedMarketplaceEvent($raw,$sig,$secret,[]),RuntimeException::class);
    throws(fn()=>verifiedMarketplaceEvent($raw.' ',$sig,$secret,[PROJECT]),RuntimeException::class);
};
