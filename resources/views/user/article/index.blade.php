<style>
    .blog-entry .heading {
        min-height: 80px;
        /* sesuaikan dengan tinggi 2 baris misalnya */
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        /* tampil maksimal 2 baris */
        -webkit-box-orient: vertical;
    }
</style>

<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ Storage::url($pageHeaderImage->image ?? '') }}');">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <h1 class="mb-2 bread">Our Blog</h1>
                <p class="breadcrumbs"><span class="mr-2"><a href="index.html">Home <i
                                class="ion-ios-arrow-forward"></i></a></span> <span>Blog <i
                            class="ion-ios-arrow-forward"></i></span></p>
            </div>
        </div>
    </div>
</section>

<section class="ftco-section bg-light">
    <div class="container">
        <div class="row">
            @foreach ($articles as $article)
                <div class="col-md-6 col-lg-4 ftco-animate">
                    <div class="blog-entry">
                        <a href="blog-single.html" class="block-20 d-flex align-items-end"
                            style="background-image: url('{{ Storage::url($article->image ?? '') }}');">
                            <div class="meta-date text-center p-2">
                                <span class="day">{{ $article->created_at->format('d') }}</span>
                                <span class="mos">{{ $article->created_at->format('F') }}</span>
                                <span class="yr">{{ $article->created_at->format('Y') }}</span>
                            </div>
                        </a>
                        <div class="text bg-white p-4">
                            <h3 class="heading"><a
                                    href="{{ route('user-article-detail', ['slug' => $article->slug]) }}">{{ $article->title }}</a>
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
        {{-- <div class="row no-gutters my-5">
            <div class="col text-center">
                <div class="block-27">
                    <ul>
                        <li><a href="#"><i class="ion-ios-arrow-back"></i></a></li>
                        <li class="active"><span>1</span></li>
                        <li><a href="#">2</a></li>
                        <li><a href="#">3</a></li>
                        <li><a href="#">4</a></li>
                        <li><a href="#">5</a></li>
                        <li><a href="#"><i class="ion-ios-arrow-forward"></i></a></li>
                    </ul>
                </div>
            </div>
        </div> --}}
    </div>
</section>
