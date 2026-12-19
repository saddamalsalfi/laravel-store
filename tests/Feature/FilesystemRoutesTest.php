<?php

test('local and private disks have distinct served routes', function () {
    $local = app('router')->getRoutes()->getByName('storage.local');
    $private = app('router')->getRoutes()->getByName('storage.private');

    expect($local)->not->toBeNull()
        ->and($private)->not->toBeNull()
        ->and($local->uri())->toBe('storage/{path}')
        ->and($private->uri())->toEndWith('private-storage/{path}')
        ->not->toBe($local->uri());
});
