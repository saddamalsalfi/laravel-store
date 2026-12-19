<?php

test('the application boots with default laravel-store configuration', function () {
    expect(function_exists('store_asset'))->toBeTrue();
    expect(file_exists(public_path('Laravel-Store-Logo.svg')))->toBeTrue();
    expect(file_exists(public_path('Laravel-Store-Logo-Dark.svg')))->toBeTrue();
    expect(file_exists(public_path('Laravel-Store-Icon.svg')))->toBeTrue();
});
