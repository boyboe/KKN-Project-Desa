<section id="vision-mission" class="vision-mission section py-5">
    <div class="container section-title" data-aos="fade-up">
        <h2>Visi & Misi</h2>
        <p>Arah dan Tujuan Kami</p>
    </div>

    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="150">
                <h3>Visi</h3>
                @if(isset($visions) && $visions->vision)
                    <p>{!! $visions->vision !!}</p>
                @else
                    <p>Visi belum tersedia.</p>
                @endif
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="250">
                <h3>Misi</h3>
                @if(isset($visions) && $visions->mision)
                    <p>{!! $visions->mision !!}</p>
                @else
                    <p>Misi belum tersedia.</p>
                @endif
            </div>
        </div>
    </div>
</section>