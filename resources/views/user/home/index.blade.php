    <style>
        .slider-color,
        .slider-color * {
            color: #ffffff !important;
        }
    </style>

    <!-- Home Slider -->
    <section class="home-slider owl-carousel d-none d-lg-block">
        @foreach ($sliders as $slider)
            <div class="slider-item" style="background-image:url({{ Storage::url($slider->images ?? '') }});">
                <div class="overlay"></div>
                <div class="container">
                    <div class="row no-gutters slider-text align-items-center justify-content-center"
                        data-scrollax-parent="true">
                        <div class="col-md-8 text-center ftco-animate slider-color">
                            <h1 class="mb-4">{{ $slider->title }}</h1>
                            <p>{!! $slider->description !!}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </section>

    <!-- Hero -->
    <section class="hero-wrap mt-2 d-block d-lg-none"
        style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
           url('{{ asset('master-users/images/bg_2.jpg') }}') no-repeat center center/cover; height: 60vh;">
        <div class="container h-100 d-flex align-items-center justify-content-center">
            <div class="text-center text-white">
                <h1 class="display-4 font-weight-bold animate__animated animate__fadeInDown">
                    Selamat Datang
                </h1>
                <h2 class="mt-3 animate__animated animate__fadeInUp animate__delay-1s">
                    <span id="school-name" class="text-warning"></span>
                </h2>
            </div>
        </div>
    </section>

    {{-- <section class="ftco-services ftco-no-pb">
        <div class="container-wrap">
            <div class="row no-gutters">
                <div class="col-md-3 d-flex services align-self-stretch pb-4 px-4 ftco-animate bg-primary">
                    <div class="media block-6 d-block text-center">
                        <div class="icon d-flex justify-content-center align-items-center">
                            <span class="flaticon-teacher"></span>
                        </div>
                        <div class="media-body p-2 mt-3">
                            <h3 class="heading">Berita</h3>
                            <p>Berita dan Kegiatan Terkini Seputar SMP Negeri 5 Pp. Terselatan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 d-flex services align-self-stretch pb-4 px-4 ftco-animate bg-tertiary">
                    <div class="media block-6 d-block text-center">
                        <div class="icon d-flex justify-content-center align-items-center">
                            <span class="flaticon-reading"></span>
                        </div>
                        <div class="media-body p-2 mt-3">
                            <h3 class="heading">Prestasi Sekolah</h3>
                            <p>Temukan Prestasi Sekolah SMP Negeri 5 Pp. Terselatan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 d-flex services align-self-stretch pb-4 px-4 ftco-animate bg-fifth">
                    <div class="media block-6 d-block text-center">
                        <div class="icon d-flex justify-content-center align-items-center">
                            <span class="flaticon-books"></span>
                        </div>
                        <div class="media-body p-2 mt-3">
                            <h3 class="heading">Fasilitas</h3>
                            <p>Fasilitas SMP Negeri 5 Pp. Terselatan</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 d-flex services align-self-stretch pb-4 px-4 ftco-animate bg-quarternary">
                    <div class="media block-6 d-block text-center">
                        <div class="icon d-flex justify-content-center align-items-center">
                            <span class="flaticon-diploma"></span>
                        </div>
                        <div class="media-body p-2 mt-3">
                            <h3 class="heading">Lainnya</h3>
                            <p>Informasi Lainnya Terkait SMP Negeri 5 Pp. Terselatan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    {{-- <section class="ftco-section ftco-no-pt ftc-no-pb">
        <div class="container">
            <div class="row">
                <div class="col-md-5 order-md-last wrap-about py-5 wrap-about bg-light">
                    <div class="text px-4 ftco-animate">
                        <h2 class="mb-4">Welcome to Kiddos Learning School</h2>
                        <p>On her way she met a copy. The copy warned the Little Blind Text, that where it came from it
                            would have been rewritten a thousand times and everything that was left from its origin
                            would be the word.</p>
                        <p>Separated they live in Bookmarksgrove right at the coast of the Semantics, a large language
                            ocean. A small river named Duden flows by their place and supplies it with the necessary
                            regelialia. And if she hasn’t been rewritten, then they are still using her.</p>
                        <p><a href="#" class="btn btn-secondary px-4 py-3">Read More</a></p>
                    </div>
                </div>
                <div class="col-md-7 wrap-about py-5 pr-md-4 ftco-animate">
                    <h2 class="mb-4">What We Offer</h2>
                    <p>On her way she met a copy. The copy warned the Little Blind Text, that where it came from it
                        would have been rewritten a thousand times and everything that was left from its origin would be
                        the word.</p>
                    <div class="row mt-5">
                        <div class="col-lg-6">
                            <div class="services-2 d-flex">
                                <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span
                                        class="flaticon-security"></span></div>
                                <div class="text">
                                    <h3>Safety First</h3>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="services-2 d-flex">
                                <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span
                                        class="flaticon-reading"></span></div>
                                <div class="text">
                                    <h3>Regular Classes</h3>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="services-2 d-flex">
                                <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span
                                        class="flaticon-diploma"></span></div>
                                <div class="text">
                                    <h3>Certified Teachers</h3>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="services-2 d-flex">
                                <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span
                                        class="flaticon-education"></span></div>
                                <div class="text">
                                    <h3>Sufficient Classrooms</h3>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="services-2 d-flex">
                                <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span
                                        class="flaticon-jigsaw"></span></div>
                                <div class="text">
                                    <h3>Creative Lessons</h3>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="services-2 d-flex">
                                <div class="icon mt-2 mr-3 d-flex justify-content-center align-items-center"><span
                                        class="flaticon-kids"></span></div>
                                <div class="text">
                                    <h3>Sports Facilities</h3>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    {{-- <section class="ftco-intro" style="background-image: url({{ asset('master-users/images/bg_3.jpg') }});"
        data-stellar-background-ratio="0.5">
        <div class="overlay"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <h2>Teaching Your Child Some Good Manners</h2>
                    <p class="mb-0">A small river named Duden flows by their place and supplies it with the necessary
                        regelialia. It is a paradisematic country, in which roasted parts of sentences fly into your
                        mouth.</p>
                </div>
                <div class="col-md-3 d-flex align-items-center">
                    <p class="mb-0"><a href="#" class="btn btn-secondary px-4 py-3">Take a Course</a></p>
                </div>
            </div>
        </div>
    </section> --}}

    {{-- Teacher --}}
    {{-- <section class="ftco-section ftco-no-pb">
        <div class="container">
            <div class="row justify-content-center mb-5 pb-2">
                <div class="col-md-8 text-center heading-section ftco-animate">
                    <h2 class="mb-4">Guru</h2>
                </div>
            </div>
            <div class="row justify-content-center">
                @foreach ($teachers as $teacher)
                    <div class="col-md-6 col-lg-3 ftco-animate">
                        <div class="staff">
                            <div class="img-wrap d-flex align-items-stretch">
                                <div class="img align-self-stretch"
                                    style="background-image:url({{ Storage::url($teacher->image ?? '') }});">
                                </div>
                            </div>
                            <div class="text pt-3 text-center">
                                <h3>{{ $teacher->name }}</h3>
                                <span class="position mb-2">{{ $teacher->status }}</span>
                                <div class="faded">
                                    <p>{!! $teacher->description !!}</p>
                                    <ul class="ftco-social text-center">
                                        <li class="ftco-animate"><a href="#"><span
                                                    class="icon-twitter"></span></a>
                                        </li>
                                        <li class="ftco-animate"><a href="#"><span
                                                    class="icon-facebook"></span></a>
                                        </li>
                                        <li class="ftco-animate"><a href="#"><span
                                                    class="icon-google-plus"></span></a></li>
                                        <li class="ftco-animate"><a href="#"><span
                                                    class="icon-instagram"></span></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section> --}}

    {{-- History --}}
    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center heading-section ftco-animate">
                    <h2>Sejarah Singkat</h2>
                    <p>{!! Str::limit($histories->description, 300, '....') !!}</p>
                    {{-- <div class="d-flex align-items-center"> --}}
                    <p><a href="{{ route('user-school-history') }}" class="btn btn-secondary">Lihat Selengkapnya<span
                                class="ion-ios-arrow-round-forward"></span></a></p>
                </div>
            </div>
        </div>
    </section>

    {{-- <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center mb-5 pb-2">
                <div class="col-md-8 text-center heading-section ftco-animate">
                    <h2 class="mb-2">Artikel Terbaru</h2>
                    <p>Separated they live in. A small river named Duden flows by their place and supplies it with the
                        necessary regelialia. It is a paradisematic country</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 course d-lg-flex ftco-animate">
                    <div class="img" style="background-image: url({{ asset('master-users/images/course-1.jpg') }});">
                    </div>
                    <div class="text bg-light p-4">
                        <h3><a href="#">Arts Lesson</a></h3>
                        <p class="subheading"><span>Class time:</span> 9:00am - 10am</p>
                        <p>Separated they live in. A small river named Duden flows by their place and supplies it with
                            the necessary regelialia. It is a paradisematic country</p>
                    </div>
                </div>
                <div class="col-md-6 course d-lg-flex ftco-animate">
                    <div class="img" style="background-image: url({{ asset('master-users/images/course-2.jpg') }});">
                    </div>
                    <div class="text bg-light p-4">
                        <h3><a href="#">Language Lesson</a></h3>
                        <p class="subheading"><span>Class time:</span> 9:00am - 10am</p>
                        <p>Separated they live in. A small river named Duden flows by their place and supplies it with
                            the necessary regelialia. It is a paradisematic country</p>
                    </div>
                </div>
                <div class="col-md-6 course d-lg-flex ftco-animate">
                    <div class="img" style="background-image: url({{ asset('master-users/images/course-3.jpg') }});">
                    </div>
                    <div class="text bg-light p-4">
                        <h3><a href="#">Music Lesson</a></h3>
                        <p class="subheading"><span>Class time:</span> 9:00am - 10am</p>
                        <p>Separated they live in. A small river named Duden flows by their place and supplies it with
                            the necessary regelialia. It is a paradisematic country</p>
                    </div>
                </div>
                <div class="col-md-6 course d-lg-flex ftco-animate">
                    <div class="img" style="background-image: url({{ asset('master-users/images/course-4.jpg') }});">
                    </div>
                    <div class="text bg-light p-4">
                        <h3><a href="#">Sports Lesson</a></h3>
                        <p class="subheading"><span>Class time:</span> 9:00am - 10am</p>
                        <p>Separated they live in. A small river named Duden flows by their place and supplies it with
                            the necessary regelialia. It is a paradisematic country</p>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    {{-- <section class="ftco-section ftco-counter img" id="section-counter"
        style="background-image: url({{ asset('master-users/images/bg_4.jpg') }});"
        data-stellar-background-ratio="0.5">
        <div class="container">
            <div class="row justify-content-center mb-5 pb-2">
                <div class="col-md-8 text-center heading-section heading-section-black ftco-animate">
                    <h2 class="mb-4"><span>20 Years of</span> Experience</h2>
                    <p>Separated they live in. A small river named Duden flows by their place and supplies it with the
                        necessary regelialia. It is a paradisematic country</p>
                </div>
            </div>
            <div class="row d-md-flex align-items-center justify-content-center">
                <div class="col-lg-10">
                    <div class="row d-md-flex align-items-center">
                        <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
                            <div class="block-18">
                                <div class="icon"><span class="flaticon-doctor"></span></div>
                                <div class="text">
                                    <strong class="number" data-number="18">0</strong>
                                    <span>Certified Teachers</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
                            <div class="block-18">
                                <div class="icon"><span class="flaticon-doctor"></span></div>
                                <div class="text">
                                    <strong class="number" data-number="351">0</strong>
                                    <span>Successful Kids</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
                            <div class="block-18">
                                <div class="icon"><span class="flaticon-doctor"></span></div>
                                <div class="text">
                                    <strong class="number" data-number="564">0</strong>
                                    <span>Happy Parents</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md d-flex justify-content-center counter-wrap ftco-animate">
                            <div class="block-18">
                                <div class="icon"><span class="flaticon-doctor"></span></div>
                                <div class="text">
                                    <strong class="number" data-number="300">0</strong>
                                    <span>Awards Won</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section testimony-section bg-light">
        <div class="container">
            <div class="row justify-content-center mb-5 pb-2">
                <div class="col-md-8 text-center heading-section ftco-animate">
                    <h2 class="mb-4"><span>What Parents</span> Says About Us</h2>
                    <p>Separated they live in. A small river named Duden flows by their place and supplies it with the
                        necessary regelialia. It is a paradisematic country</p>
                </div>
            </div>
            <div class="row ftco-animate justify-content-center">
                <div class="col-md-12">
                    <div class="carousel-testimony owl-carousel">
                        <div class="item">
                            <div class="testimony-wrap d-flex">
                                <div class="user-img mr-4"
                                    style="background-image: url({{ asset('master-users/images/teacher-1.jpg') }})">
                                </div>
                                <div class="text ml-2 bg-light">
                                    <span class="quote d-flex align-items-center justify-content-center">
                                        <i class="icon-quote-left"></i>
                                    </span>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia and
                                        Consonantia, there live the blind texts.</p>
                                    <p class="name">Racky Henderson</p>
                                    <span class="position">Father</span>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimony-wrap d-flex">
                                <div class="user-img mr-4"
                                    style="background-image: url({{ asset('master-users/images/teacher-2.jpg') }})">
                                </div>
                                <div class="text ml-2 bg-light">
                                    <span class="quote d-flex align-items-center justify-content-center">
                                        <i class="icon-quote-left"></i>
                                    </span>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia and
                                        Consonantia, there live the blind texts.</p>
                                    <p class="name">Henry Dee</p>
                                    <span class="position">Mother</span>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimony-wrap d-flex">
                                <div class="user-img mr-4"
                                    style="background-image: url({{ asset('master-users/images/teacher-3.jpg') }})">
                                </div>
                                <div class="text ml-2 bg-light">
                                    <span class="quote d-flex align-items-center justify-content-center">
                                        <i class="icon-quote-left"></i>
                                    </span>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia and
                                        Consonantia, there live the blind texts.</p>
                                    <p class="name">Mark Huff</p>
                                    <span class="position">Mother</span>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimony-wrap d-flex">
                                <div class="user-img mr-4"
                                    style="background-image: url({{ asset('master-users/images/teacher-4.jpg') }})">
                                </div>
                                <div class="text ml-2 bg-light">
                                    <span class="quote d-flex align-items-center justify-content-center">
                                        <i class="icon-quote-left"></i>
                                    </span>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia and
                                        Consonantia, there live the blind texts.</p>
                                    <p class="name">Rodel Golez</p>
                                    <span class="position">Mother</span>
                                </div>
                            </div>
                        </div>
                        <div class="item">
                            <div class="testimony-wrap d-flex">
                                <div class="user-img mr-4"
                                    style="background-image: url({{ asset('master-users/images/teacher-1.jpg') }})">
                                </div>
                                <div class="text ml-2 bg-light">
                                    <span class="quote d-flex align-items-center justify-content-center">
                                        <i class="icon-quote-left"></i>
                                    </span>
                                    <p>Far far away, behind the word mountains, far from the countries Vokalia and
                                        Consonantia, there live the blind texts.</p>
                                    <p class="name">Ken Bosh</p>
                                    <span class="position">Mother</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section ftco-consult ftco-no-pt ftco-no-pb"
        style="background-image: url({{ asset('master-users/images/bg_5.jpg') }});"
        data-stellar-background-ratio="0.5">
        <div class="container">
            <div class="row justify-content-end">
                <div class="col-md-6 py-5 px-md-5 bg-primary">
                    <div class="heading-section heading-section-white ftco-animate mb-5">
                        <h2 class="mb-4">Request A Quote</h2>
                        <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia,
                            there live the blind texts.</p>
                    </div>
                    <form action="#" class="appointment-form ftco-animate">
                        <div class="d-md-flex">
                            <div class="form-group">
                                <input type="text" class="form-control" placeholder="First Name">
                            </div>
                            <div class="form-group ml-md-4">
                                <input type="text" class="form-control" placeholder="Last Name">
                            </div>
                        </div>
                        <div class="d-md-flex">
                            <div class="form-group">
                                <div class="form-field">
                                    <div class="select-wrap">
                                        <div class="icon"><span class="ion-ios-arrow-down"></span></div>
                                        <select name="" id="" class="form-control">
                                            <option value="">Select Your Course</option>
                                            <option value="">Art Lesson</option>
                                            <option value="">Language Lesson</option>
                                            <option value="">Music Lesson</option>
                                            <option value="">Sports</option>
                                            <option value="">Other Services</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group ml-md-4">
                                <input type="text" class="form-control" placeholder="Phone">
                            </div>
                        </div>
                        <div class="d-md-flex">
                            <div class="form-group">
                                <textarea name="" id="" cols="30" rows="2" class="form-control" placeholder="Message"></textarea>
                            </div>
                            <div class="form-group ml-md-4">
                                <input type="submit" value="Request A Quote" class="btn btn-secondary py-3 px-4">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center mb-5 pb-2">
                <div class="col-md-8 text-center heading-section ftco-animate">
                    <h2 class="mb-4"><span>Our</span> Pricing</h2>
                    <p>Separated they live in. A small river named Duden flows by their place and supplies it with the
                        necessary regelialia. It is a paradisematic country</p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-3 ftco-animate">
                    <div class="pricing-entry bg-light pb-4 text-center">
                        <div>
                            <h3 class="mb-3">Basic</h3>
                            <p><span class="price">$24.50</span> <span class="per">/ 5mos</span></p>
                        </div>
                        <div class="img"
                            style="background-image: url({{ asset('master-users/images/bg_1.jpg') }});"></div>
                        <div class="px-4">
                            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia,
                                there live the blind texts.</p>
                        </div>
                        <p class="button text-center"><a href="#" class="btn btn-primary px-4 py-3">Take A
                                Course</a></p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 ftco-animate">
                    <div class="pricing-entry bg-light pb-4 text-center">
                        <div>
                            <h3 class="mb-3">Standard</h3>
                            <p><span class="price">$34.50</span> <span class="per">/ 5mos</span></p>
                        </div>
                        <div class="img"
                            style="background-image: url({{ asset('master-users/images/bg_2.jpg') }});"></div>
                        <div class="px-4">
                            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia,
                                there live the blind texts.</p>
                        </div>
                        <p class="button text-center"><a href="#" class="btn btn-secondary px-4 py-3">Take A
                                Course</a></p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 ftco-animate">
                    <div class="pricing-entry bg-light active pb-4 text-center">
                        <div>
                            <h3 class="mb-3">Premium</h3>
                            <p><span class="price">$54.50</span> <span class="per">/ 5mos</span></p>
                        </div>
                        <div class="img"
                            style="background-image: url({{ asset('master-users/images/bg_3.jpg') }});"></div>
                        <div class="px-4">
                            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia,
                                there live the blind texts.</p>
                        </div>
                        <p class="button text-center"><a href="#" class="btn btn-tertiary px-4 py-3">Take A
                                Course</a></p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 ftco-animate">
                    <div class="pricing-entry bg-light pb-4 text-center">
                        <div>
                            <h3 class="mb-3">Platinum</h3>
                            <p><span class="price">$89.50</span> <span class="per">/ 5mos</span></p>
                        </div>
                        <div class="img"
                            style="background-image: url({{ asset('master-users/images/bg_5.jpg') }});"></div>
                        <div class="px-4">
                            <p>Far far away, behind the word mountains, far from the countries Vokalia and Consonantia,
                                there live the blind texts.</p>
                        </div>
                        <p class="button text-center"><a href="#" class="btn btn-quarternary px-4 py-3">Take A
                                Course</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row justify-content-center mb-5 pb-2">
                <div class="col-md-8 text-center heading-section ftco-animate">
                    <h2 class="mb-4"><span>Artikel</span> Terbaru</h2>
                    {{-- <p>Separated they live in. A small river named Duden flows by their place and supplies it with the
                        necessary regelialia. It is a paradisematic country</p> --}}
                </div>
            </div>
            <div class="row">
                @foreach ($articles as $article)
                    <div class="col-md-6 col-lg-4 ftco-animate">
                        <div class="blog-entry">
                            <a href="blog-single.html" class="block-20 d-flex align-items-end"
                                style="background-image:url({{ Storage::url($article->image ?? '') }});">
                                <div class="meta-date text-center p-2">
                                    <span class="day">{{ $article->created_at->format('d') }}</span>
                                    <span class="mos">{{ $article->created_at->format('F') }}</span>
                                    <span class="yr">{{ $article->created_at->format('Y') }}</span>
                                </div>
                            </a>
                            <div class="text bg-white p-4">
                                <h3 class="heading"><a
                                        href="{{ route('user-article-detail', ['slug' => $article->slug]) }}">{{ Str::limit($article->title, 30, '....') }}</a>
                                </h3>
                                <p>{!! Str::limit($article->description, 100, '....') !!}</p>
                                <div class="d-flex align-items-center mt-4">
                                    <p class="mb-0"><a
                                            href="{{ route('user-article-detail', ['slug' => $article->slug]) }}"
                                            class="btn btn-secondary">Read More <span
                                                class="ion-ios-arrow-round-forward"></span></a></p>
                                    {{-- <p class="ml-auto mb-0">
                                <a href="#" class="mr-2">Admin</a>
                                <a href="#" class="meta-chat"><span class="icon-chat"></span> 3</a>
                            </p> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">
            <div class="row justify-content-center mb-5 pb-2">
                <div class="col-md-8 text-center heading-section ftco-animate">
                    <h2 class="mb-4"><span>Album</span> Kami</h2>
                    {{-- <p>Separated they live in. A small river named Duden flows by their place and supplies it with the
                    necessary regelialia. It is a paradisematic country</p> --}}
                </div>
            </div>

            <div class="row">
                @foreach ($galleries as $gallery)
                    <div class="col-md-6 course d-lg-flex ftco-animate mb-4">
                        <div class="img"
                            style="background-image: url('{{ $gallery->first_image ? asset('storage/' . $gallery->first_image->image) : asset('master-users/images/default.jpg') }}');">
                        </div>
                        <div class="text bg-light p-4">
                            <h3><a href="#">{{ Str::limit($gallery->title, 18, '....') }}</a></h3>
                            <p>{!! Str::limit($gallery->note, 40, '....') !!}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Tombol Lihat Selengkapnya --}}
            <div class="row mt-4">
                <div class="col text-center">
                    <a href="{{ route('user-gallery') }}" class="btn btn-secondary px-4 py-2">
                        Lihat Selengkapnya
                        <span class="ion-ios-arrow-round-forward"></span>
                    </a>
                </div>
            </div>
        </div>
    </section>


    {{-- <section class="ftco-gallery">
        <div class="container-wrap">
            <div class="row no-gutters">
                <div class="col-md-3 ftco-animate">
                    <a href="{{ asset('master-users/images/image_1.jpg') }}"
                        class="gallery image-popup img d-flex align-items-center"
                        style="background-image: url({{ asset('master-users/images/course-1.jpg') }});">
                        <div class="icon mb-4 d-flex align-items-center justify-content-center">
                            <span class="icon-instagram"></span>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 ftco-animate">
                    <a href="{{ asset('master-users/images/image_2.jpg') }}"
                        class="gallery image-popup img d-flex align-items-center"
                        style="background-image: url({{ asset('master-users/images/image_2.jpg') }});">
                        <div class="icon mb-4 d-flex align-items-center justify-content-center">
                            <span class="icon-instagram"></span>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 ftco-animate">
                    <a href="{{ asset('master-users/images/image_3.jpg') }}"
                        class="gallery image-popup img d-flex align-items-center"
                        style="background-image: url({{ asset('master-users/images/image_3.jpg') }});">
                        <div class="icon mb-4 d-flex align-items-center justify-content-center">
                            <span class="icon-instagram"></span>
                        </div>
                    </a>
                </div>
                <div class="col-md-3 ftco-animate">
                    <a href="{{ asset('master-usersimages/image_4.jpg') }}"
                        class="gallery image-popup img d-flex align-items-center"
                        style="background-image: url({{ asset('master-users/images/image_4.jpg') }});">
                        <div class="icon mb-4 d-flex align-items-center justify-content-center">
                            <span class="icon-instagram"></span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section> --}}


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const text = "di Website SMP Negeri 5 Pp. Terselatan";
            const target = document.getElementById("school-name");
            let i = 0;

            function typeEffect() {
                if (i < text.length) {
                    target.innerHTML += text.charAt(i);
                    i++;
                    setTimeout(typeEffect, 100); // kecepatan muncul huruf (ms)
                }
            }

            setTimeout(typeEffect, 1500); // jeda setelah "Selamat Datang" muncul
        });
    </script>
