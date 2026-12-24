@extends('templates.base::layouts.master')

@section('head')
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Lato:300,400,700|Roboto+Slab:300,400|Open+Sans:300,400&display=swap">
<style>
    body.Liteness .navigation-holder,
    body.Liteness .footer-background {
        display: none !important;
    }
    .lite-page {
        background: #fff;
        color: #555566;
        font-family: Lato, "Open Sans", "Segoe UI", sans-serif;
    }
    .lite-page h1,
    .lite-page h2,
    .lite-page h3,
    .lite-page p,
    .lite-page a,
    .lite-page button,
    .lite-page input,
    .lite-page small,
    .lite-page span {
        font-family: Lato, "Open Sans", "Segoe UI", sans-serif;
    }
    .lite-page h1,
    .lite-page h2,
    .lite-page h3,
    .lite-page p {
        color: #555566;
    }
    .lite-page p.lite-cartline {
        color: #9b9ba6;
    }
    .lite-page p.lite-excerpt {
        color: #8a8a96;
    }
    .lite-page p.lite-price {
        color: #555566;
    }
    .lite-page a {
        text-decoration: none;
    }
    .lite-wrap {
        width: min(1140px, calc(100% - 40px));
        margin: 0 auto;
    }
    .lite-sr {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        border: 0;
    }
    .lite-brandbar {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 24px;
        padding: 28px 0 8px;
    }
    .lite-wordmark {
        display: inline-block;
        color: #c5c5ce;
    }
    .lite-page a.lite-wordmark,
    .lite-name {
        color: #c5c5ce;
        font-weight: 300;
        font-size: 42px;
        line-height: 1;
        letter-spacing: 0;
    }
    .lite-tag {
        display: block;
        margin-top: 6px;
        color: #c5c5ce;
        font-size: 13px;
        font-weight: 300;
    }
    .lite-cartline {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 18px 0 0;
        color: #9b9ba6;
        font-size: 13px;
    }
    .lite-navwrap {
        border-top: 1px solid #f3f3f3;
        border-bottom: 1px solid #f3f3f3;
        margin-top: 18px;
    }
    .lite-navrow {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        min-height: 64px;
    }
    .lite-nav {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px 18px;
        margin: 0;
        padding: 10px 0;
        list-style: none;
    }
    .lite-nav a {
        color: #555566;
        font-size: 12px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .lite-page a.lite-current {
        display: inline-block;
        padding: 7px 12px;
        background: #555566;
        color: #fff;
    }
    .lite-search {
        display: flex;
        align-items: center;
        width: 210px;
        max-width: 100%;
        background: #fff;
        border: 1px solid #e6e6e6;
    }
    .lite-search input {
        width: 100%;
        border: 0;
        background: transparent;
        color: #555566;
        font-size: 13px;
        padding: 7px 8px 7px 10px;
        outline: none;
    }
    .lite-search button {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border: 0;
        background: transparent;
        color: #9b9ba6;
    }
    .lite-hero {
        padding: 28px 0 10px;
    }
    .lite-slider {
        position: relative;
    }
    .lite-slider input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .lite-slide {
        display: none;
    }
    .lite-slide img {
        display: block;
        width: 100%;
        height: auto;
    }
    #lite-s1:checked ~ .lite-track .lite-slide-1,
    #lite-s2:checked ~ .lite-track .lite-slide-2,
    #lite-s3:checked ~ .lite-track .lite-slide-3 {
        display: block;
    }
    .lite-arrow,
    .lite-dot {
        display: none;
    }
    #lite-s1:checked ~ .lite-ui .for-1,
    #lite-s2:checked ~ .lite-ui .for-2,
    #lite-s3:checked ~ .lite-ui .for-3 {
        display: flex;
    }
    .lite-arrow {
        position: absolute;
        top: 46%;
        z-index: 2;
        width: 36px;
        height: 36px;
        align-items: center;
        justify-content: center;
        color: #c8c8d0;
        font-size: 34px;
        line-height: 1;
        cursor: pointer;
    }
    .lite-prev { left: 8px; }
    .lite-next { right: 8px; }
    .lite-dots {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 16px;
        display: flex;
        justify-content: center;
        gap: 7px;
    }
    .lite-dot {
        width: 8px;
        height: 8px;
        border: 1px solid #fff;
        border-radius: 50%;
        background: transparent;
        cursor: pointer;
    }
    #lite-s1:checked ~ .lite-ui .lite-dot.for-1,
    #lite-s2:checked ~ .lite-ui .lite-dot.for-2,
    #lite-s3:checked ~ .lite-ui .lite-dot.for-3 {
        background: #fff;
    }
    .lite-block {
        padding: 42px 0 10px;
    }
    .lite-section-title {
        margin: 0 0 28px;
        text-align: left;
        text-transform: uppercase;
        font-weight: 300;
    }
    .lite-section-title small {
        display: block;
        margin-bottom: 6px;
        color: #d0d0d6;
        font-size: 11px;
        font-weight: 300;
        letter-spacing: 0.08em;
    }
    .lite-section-title span {
        display: block;
        color: #c8c8d0;
        font-size: 34px;
        font-weight: 300;
        line-height: 1.1;
    }
    .lite-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 34px 28px;
    }
    .lite-card {
        text-align: center;
    }
    .lite-card img {
        display: block;
        width: 100%;
        height: 230px;
        object-fit: contain;
        background: #fff;
    }
    .lite-card h3 {
        margin: 16px 0 0;
        color: #8d8d99;
        font-size: 18px;
        font-weight: 400;
    }
    .lite-buy {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 16px;
    }
    .lite-price {
        margin: 0;
        color: #555566;
        font-size: 20px;
    }
    .lite-page a.lite-btn {
        display: inline-block;
        padding: 8px 12px;
        background: #555566;
        color: #fff;
        font-size: 11px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .lite-page a.lite-btn:hover {
        background: #41414e;
        color: #fff;
    }
    .lite-page .lite-read a.lite-btn {
        text-transform: none;
    }
    .lite-post img {
        width: 100%;
        height: 180px;
        object-fit: cover;
    }
    .lite-excerpt {
        margin: 12px 8px 0;
        color: #8a8a96;
        font-size: 13px;
        line-height: 1.45;
        text-align: left;
    }
    .lite-read {
        margin-top: 16px;
    }
    .lite-footer {
        margin-top: 54px;
        border-top: 1px solid #ececec;
    }
    .lite-footer-row {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 16px;
        padding: 18px 0 28px;
        color: #b0b0b8;
        font-size: 12px;
    }
    .lite-footer p,
    .lite-footer a {
        margin: 0;
        color: #b0b0b8;
        font-size: 12px;
    }
    .lite-footer nav {
        display: flex;
        justify-content: center;
        gap: 14px;
    }
    .lite-powered {
        text-align: right;
    }
    @media (max-width: 800px) {
        .lite-grid,
        .lite-footer-row {
            display: grid;
            grid-template-columns: 1fr;
        }
        .lite-brandbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        .lite-navrow {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: nowrap;
            gap: 8px;
        }
        .lite-nav {
            flex: 1 1 auto;
            flex-wrap: nowrap;
            gap: 0 3px;
            min-width: 0;
            padding: 8px 0;
        }
        .lite-nav a {
            font-size: 8px;
            letter-spacing: 0;
            white-space: nowrap;
        }
        .lite-page a.lite-current {
            padding: 3px 4px;
        }
        .lite-search {
            width: 64px;
            flex: 0 0 64px;
            max-width: 64px;
        }
        .lite-powered,
        .lite-footer nav {
            text-align: left;
            justify-content: flex-start;
        }
        .lite-card img,
        .lite-post img {
            height: auto;
        }
    }
</style>
@endsection

@section('content')
<div class="edit" rel="content" field="content">
<div class="lite-page">
    <header class="lite-header">
        <div class="lite-wrap lite-brandbar">
            <a class="lite-wordmark" href="{{ site_url() }}">
                <span class="lite-name">Liteness</span>
                <span class="lite-tag">Define your own Space</span>
            </a>
            <p class="lite-cartline">
                <svg width="14" height="16" viewBox="0 0 14 16" aria-hidden="true" focusable="false">
                    <rect x="1" y="6" width="12" height="9" rx="1" fill="none" stroke="#9b9ba6" stroke-width="1.2"/>
                    <path d="M4 6V4.2a3 3 0 0 1 6 0V6" fill="none" stroke="#9b9ba6" stroke-width="1.2"/>
                </svg>
                Your cart is empty
            </p>
        </div>
        <div class="lite-navwrap">
            <div class="lite-wrap lite-navrow">
                <ul class="lite-nav">
                    <li><a class="lite-current" href="{{ site_url() }}">HOME</a></li>
                    <li><a href="{{ site_url() }}shop">SHOP</a></li>
                    <li><a href="{{ site_url() }}blog">BLOG</a></li>
                    <li><a href="{{ site_url() }}gallery">GALLERY</a></li>
                    <li><a href="{{ site_url() }}contacts">CONTACT US</a></li>
                    <li><a href="{{ site_url() }}another-button">PAGE WITH VIDEO</a></li>
                </ul>
                <form class="lite-search" action="{{ site_url() }}" method="get" role="search">
                    <label class="lite-sr" for="lite-q">Search</label>
                    <input id="lite-q" name="keywords" type="search" placeholder="Search">
                    <button type="submit" aria-label="Search">
                        <svg width="14" height="14" viewBox="0 0 14 14" aria-hidden="true" focusable="false">
                            <circle cx="6" cy="6" r="4.2" fill="none" stroke="#9b9ba6" stroke-width="1.2"/>
                            <path d="M9.2 9.2L12.5 12.5" stroke="#9b9ba6" stroke-width="1.2"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <section class="lite-hero" aria-label="Dining slider">
        <div class="lite-wrap">
            <div class="lite-slider">
                <input id="lite-s1" type="radio" name="lite-slide" checked>
                <input id="lite-s2" type="radio" name="lite-slide">
                <input id="lite-s3" type="radio" name="lite-slide">
                <div class="lite-track">
                    <div class="lite-slide lite-slide-1">
                        <img src="{{ template_asset('img/store/dining.jpg') }}" alt="Dining table with wooden chairs and pendant bulbs">
                    </div>
                    <div class="lite-slide lite-slide-2">
                        <img src="{{ template_asset('img/store/sofa.jpg') }}" alt="Quilted sofa seen from above">
                    </div>
                    <div class="lite-slide lite-slide-3">
                        <img src="{{ template_asset('img/store/stool.jpg') }}" alt="Round wooden stool with books">
                    </div>
                </div>
                <div class="lite-ui">
                    <label class="lite-arrow lite-prev for-1" for="lite-s3" aria-label="Previous slide">&#8249;</label>
                    <label class="lite-arrow lite-next for-1" for="lite-s2" aria-label="Next slide">&#8250;</label>
                    <label class="lite-arrow lite-prev for-2" for="lite-s1" aria-label="Previous slide">&#8249;</label>
                    <label class="lite-arrow lite-next for-2" for="lite-s3" aria-label="Next slide">&#8250;</label>
                    <label class="lite-arrow lite-prev for-3" for="lite-s2" aria-label="Previous slide">&#8249;</label>
                    <label class="lite-arrow lite-next for-3" for="lite-s1" aria-label="Next slide">&#8250;</label>
                    <div class="lite-dots">
                        <label class="lite-dot for-1" for="lite-s1" aria-label="Slide 1"></label>
                        <label class="lite-dot for-2" for="lite-s2" aria-label="Slide 2"></label>
                        <label class="lite-dot for-3" for="lite-s3" aria-label="Slide 3"></label>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="lite-block" aria-label="What's new from the store">
        <div class="lite-wrap">
            <h2 class="lite-section-title"><small>What's new</small><span>From the store</span></h2>
            <div class="lite-grid">
                <article class="lite-card">
                    <img src="{{ template_asset('img/store/vase.jpg') }}" alt="Stacked colored glass vases">
                    <h3>Colored vase</h3>
                    <div class="lite-buy">
                        <p class="lite-price">$ 35.00</p>
                        <a class="lite-btn" href="{{ site_url() }}shop">ADD TO CART</a>
                    </div>
                </article>
                <article class="lite-card">
                    <img src="{{ template_asset('img/store/lamps.jpg') }}" alt="Pendant lamps in teal, purple, and amber">
                    <h3>Lamps with different colors</h3>
                    <div class="lite-buy">
                        <p class="lite-price">$ 250.00</p>
                        <a class="lite-btn" href="{{ site_url() }}shop">ADD TO CART</a>
                    </div>
                </article>
                <article class="lite-card">
                    <img src="{{ template_asset('img/store/bird-lamp.jpg') }}" alt="Bird-shaped pendant held beside a bulb">
                    <h3>Bird Lamp</h3>
                    <div class="lite-buy">
                        <p class="lite-price">$ 33.00</p>
                        <a class="lite-btn" href="{{ site_url() }}shop">ADD TO CART</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section class="lite-block" aria-label="What's new from the blog">
        <div class="lite-wrap">
            <h2 class="lite-section-title"><small>What's new</small><span>From the Blog</span></h2>
            <div class="lite-grid">
                <article class="lite-card lite-post">
                    <img src="{{ template_asset('img/store/infographics.jpg') }}" alt="Geometric light sphere in a dark hall">
                    <h3>100 Premium infographics</h3>
                    <p class="lite-excerpt">This text is set by default and is suitable for edit in real time. By default the drag and drop core feature will allow...</p>
                    <div class="lite-read"><a class="lite-btn" href="{{ site_url() }}blog">Continue Reading</a></div>
                </article>
                <article class="lite-card lite-post">
                    <img src="{{ template_asset('img/store/art.jpg') }}" alt="Portrait framed by a ring of lights">
                    <h3>Art of nuts mokassar art</h3>
                    <p class="lite-excerpt">This text is set by default and is suitable for edit in real time. By default the drag and drop core feature will allow...</p>
                    <div class="lite-read"><a class="lite-btn" href="{{ site_url() }}blog">Continue Reading</a></div>
                </article>
                <article class="lite-card lite-post">
                    <img src="{{ template_asset('img/store/house.jpg') }}" alt="Dark stair hall with a red figure">
                    <h3>House Design</h3>
                    <p class="lite-excerpt">This text is set by default and is suitable for edit in real time. By default the drag and drop core feature will allow...</p>
                    <div class="lite-read"><a class="lite-btn" href="{{ site_url() }}blog">Continue Reading</a></div>
                </article>
            </div>
        </div>
    </section>

    <footer class="lite-footer">
        <div class="lite-wrap lite-footer-row">
            <p>Copyright &copy; All rights reserved</p>
            <nav aria-label="Footer">
                <a href="{{ site_url() }}">Home</a>
                <a href="{{ site_url() }}blog">Blog</a>
                <a href="{{ site_url() }}shop">Shop</a>
            </nav>
            <p class="lite-powered">Website Builder by Microweber</p>
        </div>
    </footer>
</div>
</div>
@endsection
