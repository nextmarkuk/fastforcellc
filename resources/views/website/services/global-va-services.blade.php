@extends('website.layout.app')
@section('title')
<title>FastForce — Global VA Services</title>
@endsection
@section('content')
<section class="website-bg">
    <section id="case" class="case_area pt-95">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="section_title text-center pb-15">
                    <h4 class="sub_title">Case Studies</h4>
                    <h3 class="title">Recent Business<br> Case Studies</h3>
                </div> <!-- section title -->
            </div>
        </div> <!-- row -->
    </div> <!-- container -->
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4">
                <div class="single_case mt-30">
                    <div class="case_image">
                        <img src="{{ asset('assets/images/case-1.jpg') }}" alt="case">
                    </div>
                    <div class="case_content">
                        <h5 class="case_title"><a href="#">New Corporate Responsibility Metrics</a></h5>
                        <p>Lorem ipsum dolor aconsetet dorem ipsum Lorem ipsum dolor aconsetet dorem  tempor inviduntsadipscing elitr, sed diamn numy eirmod tempor invidunt empor inviduntsadipscing elitr, sed diamn numy eirmod tempor invidunt</p>
                        <a class="more" href="#">Read More <i class="lni lni-chevron-right"></i></a>
                    </div>
                </div> <!-- single case -->
            </div>
            <div class="col-lg-4">
                <div class="single_case mt-30">
                    <div class="case_image">
                        <img src="{{ asset('assets/images/case-2.jpg') }}" alt="case">
                    </div>
                    <div class="case_content">
                        <h5 class="case_title"><a href="#">Searching for a Search Fund Structure</a></h5>
                        <p>Lorem ipsum dolor aconsetet dorem ipsum Lorem ipsum dolor aconsetet dorem  tempor inviduntsadipscing elitr, sed diamn numy eirmod tempor invidunt empor inviduntsadipscing elitr, sed diamn numy eirmod tempor invidunt</p>
                        <a class="more" href="#">Read More <i class="lni lni-chevron-right"></i></a>
                    </div>
                </div> <!-- single case -->
            </div>
            <div class="col-lg-4">
                <div class="single_case mt-30">
                    <div class="case_image">
                        <img src="{{ asset('assets/images/case-3.jpg') }}" alt="case">
                    </div>
                    <div class="case_content">
                        <h5 class="case_title"><a href="#">Shake Shack IPO</a></h5>
                        <p>Lorem ipsum dolor aconsetet dorem ipsum Lorem ipsum dolor aconsetet dorem  tempor inviduntsadipscing elitr, sed diamn numy eirmod tempor invidunt empor inviduntsadipscing elitr, sed diamn numy eirmod tempor invidunt</p>
                        <a class="more" href="#">Read More <i class="lni lni-chevron-right"></i></a>
                    </div>
                </div> <!-- single case -->
            </div>
        </div> <!-- row -->
    </div> <!-- container fluid -->
</section>
</section>
@endsection