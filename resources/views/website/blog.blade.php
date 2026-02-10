@extends('website.layout.app')
@section('title')
<title>Blog - FastForce</title>
@endsection
@section('content')
<section class="website-bg">
    <!--====== PAGE TITLE PART START ======-->
    <section class="page_title_area pt-120 pb-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section_title text-center">
                        <!-- <h4 class="sub_title">Blog</h4> -->
                        <h3 class="title">Recently Published<br> Blog Posts</h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--====== PAGE TITLE PART ENDS ======-->

    <!--====== BLOG PART START ======-->
    @include('website.partials.blog')
    <!--====== BLOG PART ENDS ======-->
</section>
@endsection
