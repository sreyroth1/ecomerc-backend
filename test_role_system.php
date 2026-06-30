<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== Testing Role-Based Authentication System ===\n\n";

// Test 1: Check if admin user exists
echo "1. Checking admin user...\n";
$admin = User::where('email', 'admin@example.com')->first();
if ($admin) {
    echo "   ✓ Admin user found\n";
    echo "   - Name: {$admin->name}\n";
    echo "   - Email: {$admin->email}\n";
    echo "   - Role: {$admin->role}\n";
    echo "   - isAdmin(): " . ($admin->isAdmin() ? 'true' : 'false') . "\n";
    echo "   - isCustomer(): " . ($admin->isCustomer() ? 'true' : 'false') . "\n\n";
} else {
    echo "   ✗ Admin user not found\n\n";
}

// Test 2: Check if customer user exists
echo "2. Checking customer user...\n";
$customer = User::where('email', 'test@example.com')->first();
if ($customer) {
    echo "   ✓ Customer user found\n";
    echo "   - Name: {$customer->name}\n";
    echo "   - Email: {$customer->email}\n";
    echo "   - Role: {$customer->role}\n";
    echo "   - isAdmin(): " . ($customer->isAdmin() ? 'true' : 'false') . "\n";
    echo "   - isCustomer(): " . ($customer->isCustomer() ? 'true' : 'false') . "\n\n";
} else {
    echo "   ✗ Customer user not found\n\n";
}

// Test 3: Verify password works
echo "3. Testing password verification...\n";
if ($admin && Hash::check('password', $admin->password)) {
    echo "   ✓ Admin password correct\n";
} else {
    echo "   ✗ Admin password incorrect\n";
}

if ($customer && Hash::check('password', $customer->password)) {
    echo "   ✓ Customer password correct\n\n";
} else {
    echo "   ✗ Customer password incorrect\n\n";
}

// Test 4: Check role constants
echo "4. Checking role constants...\n";
echo "   - ROLE_ADMIN: " . User::ROLE_ADMIN . "\n";
echo "   - ROLE_CUSTOMER: " . User::ROLE_CUSTOMER . "\n\n";

// Test 5: Count users by role
echo "5. User statistics...\n";
$adminCount = User::where('role', 'admin')->count();
$customerCount = User::where('role', 'customer')->count();
$totalCount = User::count();
echo "   - Total users: {$totalCount}\n";
echo "   - Admin users: {$adminCount}\n";
echo "   - Customer users: {$customerCount}\n\n";

// Test 6: Check if middleware exists
echo "6. Checking AdminMiddleware...\n";
if (class_exists('App\Http\Middleware\AdminMiddleware')) {
    echo "   ✓ AdminMiddleware class exists\n";
} else {
    echo "   ✗ AdminMiddleware class not found\n";
}

// Test 7: Check if AdminApiController exists
echo "\n7. Checking AdminApiController...\n";
if (class_exists('App\Http\Controllers\Api\AdminApiController')) {
    echo "   ✓ AdminApiController class exists\n";
    $controller = new App\Http\Controllers\Api\AdminApiController();
    $methods = get_class_methods($controller);
    echo "   - Available methods: " . implode(', ', array_slice($methods, 0, 5)) . "...\n";
} else {
    echo "   ✗ AdminApiController class not found\n";
}

echo "\n=== Test Complete ===\n";
echo "\nNext steps:\n";
echo "1. Run 'php artisan migrate' to ensure database is ready\n";
echo "2. Run 'php artisan db:seed' to create test users\n";
echo "3. Test login with admin@example.com / password\n";
echo "4. Test login with test@example.com / password\n";
echo "5. Verify role-based access in frontend\n";