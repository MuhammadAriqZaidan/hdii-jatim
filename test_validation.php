<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$req = new \Illuminate\Http\Request();
$req->merge([
    'name' => 'test2', 
    'email' => 'testadmin9@example.com', 
    'password' => '12345678', 
    'role' => 'Sponsor'
]);

$validator = \Illuminate\Support\Facades\Validator::make($req->all(), [
    'name' => 'required|string|max:255', 
    'email' => 'required|string|email|max:255|unique:users', 
    'password' => 'required|string|min:8', 
    'role' => 'required|in:Admin,Sponsor'
]);

if ($validator->fails()) { 
    dump($validator->errors()); 
} else { 
    echo "Valid\n";
    $user = \App\Models\User::create([
        'name' => $req->name,
        'email' => $req->email,
        'password' => \Illuminate\Support\Facades\Hash::make($req->password),
        'is_admin' => $req->role === 'Admin',
        'is_sponsor' => $req->role === 'Sponsor',
    ]);
    echo "User created with ID: " . $user->id . "\n";
}
