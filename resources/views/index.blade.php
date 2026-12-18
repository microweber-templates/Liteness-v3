@extends('templates.base::layouts.master')

@section('content')

    <div class="edit" data-layout-container field="content" rel="content">
        <section class="section">
            <div class="container py-5">
                <div class="row align-items-center gy-4">
                    <div class="col-lg-6">
                        <h1 class="mb-3">What's new</h1>
                        <p>From the store</p>
                        <p>From the Blog</p>
                    </div>
                    <div class="col-lg-3"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/layouts/gallery-1-1.jpg') }}" alt=""/></div>
                    <div class="col-lg-3"><img loading="lazy" class="img-fluid w-100 rounded" src="{{ template_asset('img/layouts/gallery-1-6.jpg') }}" alt=""/></div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <div class="row gy-4">
                    <div class="col-md-6 col-lg-4"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-2.jpg') }}" alt=""/><h2 class="h4">Bird Lamp</h2></div>
                    <div class="col-md-6 col-lg-4"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-3.jpg') }}" alt=""/><h2 class="h4">Lamps with different colors</h2></div>
                    <div class="col-md-6 col-lg-4"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-4.jpg') }}" alt=""/><h2 class="h4">Colored vase</h2></div>
                    <div class="col-md-6 col-lg-4"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-5.jpg') }}" alt=""/><h2 class="h4">House Design</h2></div>
                    <div class="col-md-6 col-lg-4"><img loading="lazy" class="img-fluid w-100 rounded mb-3" src="{{ template_asset('img/layouts/gallery-1-2.jpg') }}" alt=""/><h2 class="h4">Art of nuts mokassar art</h2></div>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="container py-5">
                <h2 class="h4">Address</h2>
                <p>Sofia 1700, Bulgaria, My place #10 str. , bl. B, fl. 3</p>
                <p>Follow Us</p>
            </div>
        </section>
    </div>

@endsection
