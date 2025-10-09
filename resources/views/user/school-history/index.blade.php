<style>
    .ftco-section img {
        max-width: 50%;
        height: auto;
        display: block;
        margin: 10px auto;
    }
</style>

<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ Storage::url($pageHeaderImage->image ?? '') }}');">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <h1 class="mb-2 bread">Sejarah Sekolah</h1>
                {{-- <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i
                                class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a
                            href="index.html">Blog <i class="ion-ios-arrow-forward"></i></a></span> <span>Blog
                        Single <i class="ion-ios-arrow-forward"></i></span></p> --}}
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 ftco-animate">
                {{-- <h2 class="mb-3">#2. Creative WordPress Themes</h2> --}}
                {!! $schoolHistories->description !!}
            </div>
        </div>
    </div>
</section>



<!-- loader -->
{{-- <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
        <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4"
            stroke="#eeeeee" />
        <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4"
            stroke-miterlimit="10" stroke="#F96D00" />
    </svg></div> --}}
