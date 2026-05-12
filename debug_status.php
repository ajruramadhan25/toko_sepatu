<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$order = App\Models\Order::find(1);
if (!$order) {
    echo "Order not found\n";
    exit;
}
echo "Order #{$order->id} status = {$order->status}\n";
echo "status eq completed? " . (($order->status === 'completed') ? 'YES' : 'NO') . "\n";
