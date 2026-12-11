<?php

namespace App\Services;

class OrderNotifier
{
    public function __construct(private Desk2App $desk2app) {}

    /** Call this after the order is saved, e.g. at the end of OrderController@store or in an observer. */
    public function newOrder(object $order): void
    {
        $this->desk2app->sendNotification([
            'userId' => (string) $order->owner_id,
            'title' => "New order #{$order->id}",
            'body' => "€{$order->total} from {$order->customer}",
            'deepLink' => "/orders/{$order->id}",
            'dedupeKey' => "order-{$order->id}",
        ]);
    }
}
