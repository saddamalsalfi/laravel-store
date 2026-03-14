<?php

use Diglactic\Breadcrumbs\Breadcrumbs;
use Diglactic\Breadcrumbs\Generator as BreadcrumbTrail;

/**
 * Home breadcrumb.
 */
Breadcrumbs::for('home', function (BreadcrumbTrail $trail) {
    $trail->push(trans('shop::app.components.layouts.header.desktop.bottom.categories'), route('shop.home.index'));
});

/**
 * Category breadcrumb.
 */
Breadcrumbs::for('category', function (BreadcrumbTrail $trail, $category) {
    if ($category->parent) {
        $trail->parent('category', $category->parent);
    } else {
        $trail->parent('home');
    }

    $trail->push($category->name, route('shop.product_or_category.index', $category->slug));
});

/**
 * Product breadcrumb.
 */
Breadcrumbs::for('product', function (BreadcrumbTrail $trail, $product) {
    $category = $product->categories->sortByDesc('depth')->first();

    if ($category) {
        $trail->parent('category', $category);
    } else {
        $trail->parent('home');
    }

    $trail->push($product->name, route('shop.product_or_category.index', $product->url_key));
});

/**
 * CMS page breadcrumb.
 */
Breadcrumbs::for('cms_page', function (BreadcrumbTrail $trail, $page) {
    $trail->parent('home');

    $trail->push($page->page_title, route('shop.cms.page', $page->url_key));
});

/**
 * Cart breadcrumb.
 */
Breadcrumbs::for('cart', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(trans('shop::app.checkout.cart.index.cart'), route('shop.checkout.cart.index'));
});

/**
 * Checkout breadcrumb.
 */
Breadcrumbs::for('checkout', function (BreadcrumbTrail $trail) {
    $trail->parent('cart');
    $trail->push(trans('shop::app.checkout.onepage.index.checkout'), route('shop.checkout.onepage.index'));
});

/**
 * Compare breadcrumb.
 */
Breadcrumbs::for('compare', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(trans('shop::app.compare.index.title'), route('shop.compare.index'));
});

// Customer Account Profile
Breadcrumbs::for('profile', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(trans('shop::app.customers.account.profile.index.title'), route('shop.customers.account.profile.index'));
});

Breadcrumbs::for('profile.edit', function (BreadcrumbTrail $trail) {
    $trail->parent('profile');
    $trail->push(trans('shop::app.customers.account.profile.edit.title'), route('shop.customers.account.profile.edit'));
});

// Reviews
Breadcrumbs::for('reviews', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(trans('shop::app.customers.account.reviews.index.title'), route('shop.customers.account.reviews.index'));
});

// Wishlist
Breadcrumbs::for('wishlist', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(trans('shop::app.customers.account.wishlist.index.title'), route('shop.customers.account.wishlist.index'));
});

// Orders
Breadcrumbs::for('orders', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(trans('shop::app.customers.account.orders.index.title'), route('shop.customers.account.orders.index'));
});

Breadcrumbs::for('orders.view', function (BreadcrumbTrail $trail, $id) {
    $trail->parent('orders');
    $trail->push(trans('shop::app.customers.account.orders.view.title'), route('shop.customers.account.orders.view', $id));
});

// Downloadable Products
Breadcrumbs::for('downloadable-products', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(trans('shop::app.customers.account.downloadable_products.index.title'), route('shop.customers.account.downloadable_products.index'));
});

// Addresses
Breadcrumbs::for('addresses', function (BreadcrumbTrail $trail) {
    $trail->parent('home');
    $trail->push(trans('shop::app.customers.account.addresses.index.title'), route('shop.customers.account.addresses.index'));
});

Breadcrumbs::for('addresses.create', function (BreadcrumbTrail $trail) {
    $trail->parent('addresses');
    $trail->push(trans('shop::app.customers.account.addresses.create.title'), route('shop.customers.account.addresses.create'));
});

Breadcrumbs::for('addresses.edit', function (BreadcrumbTrail $trail, $id) {
    $trail->parent('addresses');
    $trail->push(trans('shop::app.customers.account.addresses.edit.title'), route('shop.customers.account.addresses.edit', $id));
});
