    <section class="hero-wrap hero-wrap-2"
        style="background-image: url('{{ Storage::url($pageHeaderImage->image ?? '') }}');">
        <div class="overlay"></div>
        <div class="container">
            <div class="row no-gutters slider-text align-items-center justify-content-center">
                <div class="col-md-9 ftco-animate text-center">
                    <h1 class="mb-2 bread">Pricing</h1>
                    <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i
                                    class="ion-ios-arrow-forward"></i></a></span> <span>Pricing <i
                                class="ion-ios-arrow-forward"></i></span></p>
                </div>
            </div>
        </div>
    </section>

    <section class="ftco-section">
        <div class="container">
            <div class="row d-flex justify-content-center">
                @foreach ($galleries as $gallery)
                    <div class="col-md-6 col-lg-3 ftco-animate">
                        <div class="pricing-entry bg-light pb-4 text-center">
                            <div>
                                <h3 class="mb-3">{{ Str::limit($gallery->title, 15, '...') }}</h3>
                            </div>
                            <div class="img"
                                style="background-image: url('{{ $gallery->firstImage ? asset('storage/' . $gallery->firstImage->image) : asset('master-users/images/no-image.jpg') }}');">
                            </div>
                            <div class="px-4">
                                <p>{!! Str::limit($gallery->note, '28', '...') !!}</p>
                            </div>
                            <p class="button text-center"><a href="{{ route('user-gallery-detail', $gallery->slug) }}"
                                    class="btn btn-primary px-4 py-3">Lihat
                                    Semua
                                    Foto</a></p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
