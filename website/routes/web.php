<?php

use App\Support\SiteMap;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home', ['business' => config('business')]))->name('home');

/*
 * Every page from the workbook's canonical URL structure. Laravel matches these
 * with or without the trailing slash the site links with.
 */
foreach (SiteMap::pages() as $path => $page) {
    Route::get(trim($path, '/'), fn () => view('page', [
        'business' => config('business'),
        'page' => $page,
        'path' => $path,
    ]))->name(SiteMap::routeName($path));
}
