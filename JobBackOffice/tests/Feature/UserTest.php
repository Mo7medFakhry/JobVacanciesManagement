<?php

use App\Models\User;
use Illuminate\Database\QueryException;

test('Create user That will pass validation', function () {

    $data = [
        'name' => 'John Doe',
        'email' => 'john.doe@example.com',
        'password' => 'password',
        'role' => 'admin',
    ];

    //Act
    $user = User::create($data);

    //Assert
    expect($user->name)->toBe($data['name']);
    expect($user->email)->toBe($data['email']);
    expect($user->role)->toBe($data['role']);
});


test('Create user That will fail validation', function () {
    $data = [
        'name' => '',
        'email' => 'john.doe@example.com'
    ];

    //Act
    try {
        $user = User::create($data);
        $failed = false;
    } catch (QueryException $e) {
        $failed = true;
    }

    //Assert
    expect($failed)->toBeTrue();
    expect(User::where('email', 'john.doe@example.com')->exists())->toBeFalse();
});

