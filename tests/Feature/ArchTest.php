<?php

arch('controllers should extend base controller')
    ->expect('App\Http\Controllers')
    ->toExtend('App\Http\Controllers\Controller');

arch('models should extend eloquent model or authenticatable')
    ->expect('App\Models')
    ->toExtend('Illuminate\Database\Eloquent\Model');

arch('no debugging functions left in code')
    ->expect(['dd', 'dump', 'var_dump', 'ray'])
    ->not->toBeUsed();

arch('services should not depend on controllers')
    ->expect('App\Services')
    ->not->toUse('App\Http\Controllers');

arch('repositories should not depend on controllers')
    ->expect('App\Repositories')
    ->not->toUse('App\Http\Controllers');
