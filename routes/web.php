<?php

use Illuminate\Support\Facades\Route;

Route::get('/',[App\Http\Controllers\Website\PagesController::class,'index'])->name('website.home');
Route::get('services',[App\Http\Controllers\Website\PagesController::class,'services'])->name('website.services');
Route::get('services/global-va', [App\Http\Controllers\Website\PagesController::class, 'global_va'])->name('website.global-va');
Route::get('services/calendar-management', [App\Http\Controllers\Website\PagesController::class, 'calendar_management'])->name('website.calendar-management');
Route::get('services/social-media-management', [App\Http\Controllers\Website\PagesController::class, 'social_media_management'])->name('website.social-media-management');
Route::get('services/lead-generation', [App\Http\Controllers\Website\PagesController::class, 'lead_generation'])->name('website.lead-generation');
Route::get('services/customer-support', [App\Http\Controllers\Website\PagesController::class, 'customer_support'])->name('website.customer-support');
Route::get('services/technical-support', [App\Http\Controllers\Website\PagesController::class, 'technical_support'])->name('website.technical-support');
Route::get('services/email-management', [App\Http\Controllers\Website\PagesController::class, 'email_management'])->name('website.email-management');
Route::get('services/data-management', [App\Http\Controllers\Website\PagesController::class, 'data_management'])->name('website.data-management');
Route::get('services/content-creation', [App\Http\Controllers\Website\PagesController::class, 'content_creation'])->name('website.content-creation');
Route::get('services/market-research', [App\Http\Controllers\Website\PagesController::class, 'market_research'])->name('website.market-research');
Route::get('services/ecommerce-solutions', [App\Http\Controllers\Website\PagesController::class, 'ecommerce_solutions'])->name('website.ecommerce-solutions');
Route::get('services/b2b-solutions', [App\Http\Controllers\Website\PagesController::class, 'b2b_solutions'])->name('website.b2b-solutions');
Route::get('how-it-works', [App\Http\Controllers\Website\PagesController::class, 'how_it_works'])->name('website.how-it-works');
Route::get('about',[App\Http\Controllers\Website\PagesController::class,'about'])->name('website.about');
Route::get('blog',[App\Http\Controllers\Website\PagesController::class,'blog'])->name('website.blog');