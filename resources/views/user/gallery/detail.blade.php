<style>
    .gallery-img {
        width: 100%;
        height: 250px;
        /* semua gambar tinggi sama */
        object-fit: cover;
        cursor: pointer;
        border-radius: 6px;
        /* opsional biar lebih halus */
    }

    @media (max-width: 768px) {
        .gallery-img {
            height: 200px;
            /* lebih kecil kalau di mobile */
        }
    }

    @media (max-width: 576px) {
        .gallery-img {
            height: 180px;
            /* kecil lagi untuk hp kecil */
        }
    }
</style>

<section class="hero-wrap hero-wrap-2"
    style="background-image: url('{{ Storage::url($pageHeaderImage->image ?? '') }}');">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <h1 class="mb-2 bread">Album Foto</h1>
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ route('user-home') }}">Beranda <i
                                class="ion-ios-arrow-forward"></i></a></span> <span class="mr-2"><a
                            href="{{ route('user-gallery') }}">Gallery <i class="ion-ios-arrow-forward"></i></a></span>
                    <span>Album Foto</span>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- popular_causes_area_start  -->
<div class="popular_causes_area my-5">
    <div class="container">
        <hr class="my-3" style="height: 2px; background-color: black; border: none;">
        <div class="gallery-note text-center">
            {!! $gallery->note !!}
        </div>
        <hr class="my-3" style="height: 2px; background-color: black; border: none;">

        <div class="row">
            @foreach ($galleryImages as $item)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="single_cause">
                        <div class="thumb">
                            <img src="{{ Storage::url($item->image ?? '') }}" alt="Image"
                                class="img-fluid gallery-img" data-toggle="modal" data-target="#imageModal"
                                data-image="{{ Storage::url($item->image ?? '') }}">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>


<!-- Bootstrap 4 Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-body d-flex justify-content-center">
                <img src="" id="modalImage" class="img-fluid" alt="Gallery Image"
                    style="width: 250px; height: 250px; object-fit: cover;">
            </div>
        </div>
    </div>
</div>

<!-- Script untuk ganti gambar di modal -->
<script>
    $('#imageModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var imageUrl = button.data('image');
        $('#modalImage').attr('src', imageUrl);
    });
</script>
