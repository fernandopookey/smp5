<section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('master-users/images/bg_2.jpg') }}');">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <h1 class="mb-2 bread">{{ $article->title }}</h1>
                {{-- <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i
                                class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a
                            href="index.html">Blog <i class="ion-ios-arrow-forward"></i></a></span> <span>Blog Single <i
                            class="ion-ios-arrow-forward"></i></span></p> --}}
            </div>
        </div>
    </div>
</section>

<section class="ftco-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 ftco-animate">

                <!-- Judul / Hero sudah di atas -->

                <!-- Gambar -->
                <img src="{{ Storage::url($article->image ?? '') }}" alt=""
                    class="img-fluid d-block mx-auto mb-4">

                <!-- Meta Info -->
                <div class="d-flex justify-content-center mb-3 text-muted small">
                    <span class="mr-3">
                        By <i class="icon-user"></i> {{ $article->author ?? 'Admin' }}
                    </span>
                    <span class="mr-3">
                        <i class="icon-calendar"></i> {{ $article->created_at->format('d F Y') }}
                    </span>
                    <span>
                        <i class="icon-folder"></i> {{ $article->category->name ?? 'Umum' }}
                    </span>
                </div>

                <!-- Deskripsi -->
                <p>{!! $article->description !!}</p>

            </div>
        </div>
    </div>
</section>
