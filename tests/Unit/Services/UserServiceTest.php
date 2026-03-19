<?php

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\UserService;
use Illuminate\Pagination\LengthAwarePaginator;

beforeEach(function () {
    $this->repository = Mockery::mock(UserRepositoryInterface::class);
    $this->service = new UserService($this->repository);
});

test('listUsers delegates to repository', function () {
    $paginator = new LengthAwarePaginator([], 0, 20);

    $this->repository
        ->shouldReceive('findAll')
        ->once()
        ->with(20)
        ->andReturn($paginator);

    $result = $this->service->listUsers(20);

    expect($result)->toBe($paginator);
});

test('getUser delegates to repository', function () {
    $user = Mockery::mock(User::class);

    $this->repository
        ->shouldReceive('findById')
        ->once()
        ->with(1)
        ->andReturn($user);

    $result = $this->service->getUser(1);

    expect($result)->toBe($user);
});

test('createUser hashes password and assigns role', function () {
    $user = Mockery::mock(User::class);
    $user->shouldReceive('assignRole')->once()->with('editor');
    $user->shouldReceive('load')->once()->with('roles')->andReturnSelf();

    $this->repository
        ->shouldReceive('create')
        ->once()
        ->withArgs(function (array $data) {
            return $data['name'] === 'Test'
                && $data['email'] === 'test@example.com'
                && $data['password'] !== 'password123'; // should be hashed
        })
        ->andReturn($user);

    $result = $this->service->createUser([
        'name' => 'Test',
        'email' => 'test@example.com',
        'password' => 'password123',
        'role' => 'editor',
    ]);

    expect($result)->toBe($user);
});

test('createUser without role does not assign role', function () {
    $user = Mockery::mock(User::class);
    $user->shouldNotReceive('assignRole');
    $user->shouldReceive('load')->once()->with('roles')->andReturnSelf();

    $this->repository
        ->shouldReceive('create')
        ->once()
        ->andReturn($user);

    $this->service->createUser([
        'name' => 'Test',
        'email' => 'test@example.com',
        'password' => 'password123',
    ]);
});

test('deleteUser delegates to repository', function () {
    $user = Mockery::mock(User::class);

    $this->repository
        ->shouldReceive('delete')
        ->once()
        ->with($user)
        ->andReturn(true);

    $result = $this->service->deleteUser($user);

    expect($result)->toBeTrue();
});
