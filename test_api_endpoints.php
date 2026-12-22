<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Http\Request;

$user = User::where('email', 'kasir@dom.com')->first();
if (!$user) {
    echo "ERROR: User kasir@dom.com not found.\n";
    exit(1);
}

Sanctum::actingAs($user);
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$endpoints = [
    '/api/v1/inventory/list' => 'GET',
    '/api/v1/inventory/waste' => 'GET'
];

foreach ($endpoints as $uri => $method) {
    $request = Request::create($uri, $method);
    $response = $kernel->handle($request);
    echo "=====================================\n";
    echo "Endpoint: $uri ($method)\n";
    echo "Status: " . $response->getStatusCode() . "\n";
    echo "Content Preview: " . substr($response->getContent(), 0, 300) . "...\n";
}
