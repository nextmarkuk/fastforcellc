<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function index() {
        return view('website.index');
    }
    public function services() {
        return view('website.services');
    }
    public function global_va() {
        return view('website.services.global-va-services');
    }
    public function calendar_management() {
        return view('website.services.calendar-management');
    }
    public function social_media_management() {
        return view('website.services.social-media-management');
    }
    public function lead_generation() {
        return view('website.services.lead-generation');
    }
    public function customer_support() {
        return view('website.services.customer-support');
    }
    public function technical_support() {
        return view('website.services.technical-support');
    }
    public function email_management() {
        return view('website.services.email-management');
    }
    public function data_management() {
        return view('website.services.data-management');
    }
    public function content_creation() {
        return view('website.services.content-creation');
    }
    public function market_research() {
        return view('website.services.market-research');
    }
    public function ecommerce_solutions() {
        return view('website.services.ecommerce-solutions');
    }
    public function b2b_solutions() {
        return view('website.services.b2b-solutions');
    }
    public function how_it_works() {
        return view('website.how-it-works');
    }
    public function about() {
        return view('website.about');
    }
    public function blog() {
        return view('website.blog');
    }
}
