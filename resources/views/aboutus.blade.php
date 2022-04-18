@extends('layouts.mainweb')

@section('title')
    CEG 2022 - About Us
@endsection

@section('content')
<br><br><br><br>
@if (session('success'))
<div class='alert alert-success'>
{{session('success')}}<br>
</div>
@elseif (session('error'))
<div class='alert alert-danger'>
{{session('error')}}<br>
</div>
@endif
    <div class="container">
        <!-- INFO SECTION -->
        <section class="about full-screen d-lg-flex justify-content-center align-items-center">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12 col-lg-7 col-md-12 col-12 d-flex align-items-center">
                        <div class="about-text">
                            <h2 id="h2-cust" data-text="APA ITU CEG?" class="textceg">APA ITU CEG?</h2>
                            <p>&nbsp;</p>
                            <p class="text-about" style="text-align: justify;"><i>Chemical Engineering Games</i>
                                merupakan lomba tahunan yang diadakan oleh Jurusan Teknik
                                Kimia Universitas Surabaya yang ditujukan untuk semua siswa/i SMA/SMK Se-Indonesia
                                yang dikemas dalam bentuk <i>games</i> yang seru dan unik.</p>
                            <div class="custom-btn-group mt-4">
                                <a href="{{ url('registration') }}" class="btn mr-lg-2 custom-btn"><i
                                        class='uil uil-file-alt'></i>REGISTER NOW</a>
                                <!--<a href="{{ url('/') }}" class="btn custom-btn custom-btn-bg custom-btn-link">CONTACT US</a>-->
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5 col-md-12 col-12" id="header-image" style="text-align: right">
                        <img src="{{ asset('mainweb/images/maskot/maskotsamping.png') }}" width="80%" class="img-fluid"
                            alt="svg image">
                    </div>

                </div>
            </div>

        </section>
        <!-- CLOSE INFO SECTION -->

        <!-- DOCUMENTATION SECTION -->
        <section class="project py-5" id="project">
            <div class="container">

                <div class="row">
                    <div class="col-lg-11 text-center mx-auto col-12">

                        <div class="col-lg-8 mx-auto">
                            <h1>FOTO-FOTO</h1>
                        </div>

                        <div class="owl-carousel owl-theme">
                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto1.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto2.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto3.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto4.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto5.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto6.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto7.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto8.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto9.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto10.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto11.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>

                            <div class="item">
                                <div class="project-info">
                                    <img src="{{ asset('mainweb/images/foto/foto12.JPG') }}" class="img-fluid"
                                        alt="project image">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- CLOSE DOCUMENTATION SECTION -->
    </div>
@endsection
