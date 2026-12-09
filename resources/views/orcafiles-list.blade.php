<div class="container">
    <div class="row" id="podcast-list">

        @foreach($orcafiles as $orcafile)
            <section class="col-12 col-md-6 col-lg-4 shock-section mb-2 podcast-item"
                data-category="{{ $orcafile->category }}">

                <div class="overflow-hidden">
                    <div>
                        <div class="image-wrapper">
                            <iframe
                                src="{{ $orcafile->embed_code }}"
                                width="100%"
                                height="256"
                                loading="lazy"
                                style="border-radius:12px; border:0;"
                                allow="autoplay; encrypted-media; picture-in-picture"
                                allowfullscreen
                                title="{{ $orcafile->title }}">
                            </iframe>
                        </div>

                        <div class="holder p-0 p-md-1">
                            <div class="basic-intro mb-2">

                                <h2 class="title text-style-5">
                                    <time datetime="{{ $orcafile->created_at }}">
                                        <span class="text-1 h6 d-block gray-75">
                                            {{ \Carbon\Carbon::parse($orcafile->created_at)->format('M d, Y') }}
                                        </span>
                                    </time>

                                    <span class="text-2 txtfont2 d-block black">
                                        {{ $orcafile->title }}
                                    </span>
                                </h2>

                                <div class="description-wrapper">
                                    <div class="description-content">
                                        <p>{!! $orcafile->description !!}</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </section>
        @endforeach

        <div class="col-12 text-center py-4" id="no-podcasts" style="display:none;">
            <p>No podcasts found in this category.</p>
        </div>

    </div>
</div>
