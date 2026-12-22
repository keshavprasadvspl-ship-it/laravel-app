@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/live/post-13522.css') }}">
<style>
    /* Exact pixel-perfect blog archive styling matching SD International live site */
    .elementor-13522 .elementor-element.elementor-element-fc02641 .elementor-posts-container .elementor-post__thumbnail__link {
        position: relative !important;
        display: block !important;
        width: 100% !important;
        padding-bottom: calc(1.11 * 100%) !important;
        overflow: hidden !important;
    }
    .elementor-13522 .elementor-element.elementor-element-fc02641 .elementor-posts-container .elementor-post__thumbnail {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        padding-bottom: 0 !important;
        overflow: hidden !important;
    }
    .elementor-13522 .elementor-element.elementor-element-fc02641 .elementor-posts-container .elementor-post__thumbnail img,
    .elementor-posts-container .elementor-post__thumbnail img,
    .elementor-post__card .elementor-post__thumbnail img {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        max-width: 100% !important;
        max-height: 100% !important;
        object-fit: cover !important;
        display: block !important;
        transform: none !important;
        transition: transform 0.4s ease !important;
    }
    .elementor-post__card:hover .elementor-post__thumbnail img {
        transform: scale(1.05) !important;
    }
    .elementor-13522 .elementor-post__card {
        background: #ffffff;
        border-radius: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        box-shadow: 0 0 10px 0 rgba(0, 0, 0, 0.15);
        transition: box-shadow 0.3s ease;
    }
    .elementor-13522 .elementor-post__card:hover {
        box-shadow: 0 0 30px 0 rgba(0, 0, 0, 0.15);
    }
    .elementor-13522 .elementor-post__text {
        padding: 0 30px;
        margin-top: 46px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .elementor-13522 .elementor-post__title {
        font-family: 'Montserrat', sans-serif !important;
        font-size: 21px !important;
        font-weight: 700 !important;
        line-height: 1.35 !important;
        margin: 0 0 25px 0 !important;
    }
    .elementor-13522 .elementor-post__title a {
        color: #000000 !important;
        text-decoration: none !important;
        transition: color 0.2s ease;
    }
    .elementor-13522 .elementor-post__title a:hover {
        color: #64141f !important;
    }
    .elementor-13522 .elementor-post__excerpt {
        font-family: 'Open Sans', sans-serif;
        font-size: 14px;
        color: #7a7a7a;
        line-height: 1.6;
        margin-bottom: 25px;
        flex-grow: 1;
    }
    .elementor-13522 .elementor-post__excerpt p {
        margin: 0;
        color: #7a7a7a;
        font-size: 14px;
        line-height: 1.6;
    }
    .elementor-13522 .elementor-post__read-more {
        font-family: 'Open Sans', sans-serif;
        font-size: 14px;
        font-weight: 700;
        color: #64141f !important;
        text-decoration: none;
        display: inline-block;
        margin-bottom: 25px;
        transition: color 0.2s ease;
    }
    .elementor-13522 .elementor-post__read-more:hover {
        color: #000000 !important;
    }
    .elementor-13522 .elementor-post__meta-data {
        border-top: 1px solid #eaeaea;
        padding: 15px 30px;
        font-family: 'Open Sans', sans-serif;
        font-size: 12px;
        color: #adadad;
    }
    .elementor-13522 .elementor-post__meta-data span {
        color: #adadad;
    }
    .elementor-13522 .elementor-post__meta-data span + span:before {
        content: "•";
        margin: 0 8px;
    }
    .elementor-13522 .elementor-pagination,
    .elementor-pagination {
        text-align: center;
        margin-top: 45px;
        margin-bottom: 25px;
    }
    .elementor-13522 .elementor-pagination .page-numbers,
    .elementor-pagination .page-numbers {
        display: inline-block;
        font-family: 'Open Sans', sans-serif;
        font-size: 16px;
        font-weight: 600;
        color: #64141F !important;
        text-decoration: none;
        padding: 4px 10px;
        margin: 0 4px;
        transition: color 0.2s ease;
        line-height: 1.5;
    }
    .elementor-13522 .elementor-pagination a.page-numbers:hover,
    .elementor-pagination a.page-numbers:hover {
        color: #000000 !important;
    }
    .elementor-13522 .elementor-pagination .page-numbers.current,
    .elementor-pagination .page-numbers.current {
        color: #000000 !important;
        font-weight: 700 !important;
        cursor: default;
    }
    .elementor-screen-only {
        position: absolute;
        top: -10000em;
        width: 1px;
        height: 1px;
        margin: -1px;
        padding: 0;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        border: 0;
    }
    @media (max-width: 767px) {
        .elementor-13522 {
            padding: 14px 12px 24px 12px !important;
        }
        .elementor-13522 .elementor-element.elementor-element-fc02641 > .elementor-widget-container {
            margin: 0 !important;
            padding: 0 !important;
        }
        .elementor-13522 .elementor-element.elementor-element-fc02641 .elementor-posts-container,
        .elementor-13522 .elementor-posts-container {
            grid-template-columns: 1fr !important;
            gap: 18px !important;
        }
        .elementor-13522 .elementor-post__text {
            padding: 0 18px !important;
            margin-top: 20px !important;
        }
        .elementor-13522 .elementor-post__title {
            font-size: 18px !important;
            margin-bottom: 12px !important;
        }
        .elementor-13522 .elementor-post__excerpt {
            margin-bottom: 14px !important;
        }
        .elementor-13522 .elementor-post__read-more {
            margin-bottom: 16px !important;
        }
        .elementor-13522 .elementor-post__meta-data {
            padding: 12px 18px !important;
        }
        .elementor-13522 .elementor-pagination {
            margin-top: 24px !important;
            margin-bottom: 10px !important;
        }
    }
</style>
@endpush

@section('content')
<div id="content" class="site-content">
    <div class="ast-container">
        <div data-elementor-type="archive" data-elementor-id="13522" class="elementor elementor-13522 elementor-location-archive">
            <div class="elementor-section-wrap">
                <section class="elementor-section elementor-top-section elementor-element elementor-element-425c4d7 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="425c4d7" data-element_type="section" data-settings='{"ekit_has_onepagescroll_dot":"yes"}'>
                    <div class="elementor-container elementor-column-gap-default">
                        <div class="elementor-row">
                            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-b5e1a1b" data-id="b5e1a1b" data-element_type="column">
                                <div class="elementor-column-wrap elementor-element-populated">
                                    <div class="elementor-widget-wrap">
                                        <div class="elementor-element elementor-element-fc02641 elementor-grid-3 elementor-grid-tablet-2 elementor-grid-mobile-1 elementor-posts--thumbnail-top elementor-card-shadow-yes elementor-posts__hover-gradient elementor-widget elementor-widget-archive-posts" data-id="fc02641" data-element_type="widget" data-settings='{"archive_cards_columns":"3","archive_cards_columns_tablet":"2","archive_cards_columns_mobile":"1","archive_cards_row_gap":{"unit":"px","size":35,"sizes":[]},"ekit_we_effect_on":"none"}' data-widget_type="archive-posts.archive_cards">
                                            <div class="elementor-widget-container">
                                                <div class="elementor-posts-container elementor-posts elementor-posts--skin-cards elementor-grid elementor-has-item-ratio">
                                                    @foreach($posts as $post)
                                                    @php
                                                        $cardExcerpt = trim($post->excerpt ?? '');
                                                        if ($cardExcerpt === '') {
                                                            $cardExcerpt = \Illuminate\Support\Str::limit(
                                                                trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($post->content ?? ''), ENT_QUOTES, 'UTF-8'))),
                                                                165
                                                            );
                                                        }
                                                        $blogImgSrc = $post->image_url
                                                            ? (str_starts_with($post->image_url, 'http') ? $post->image_url : asset($post->image_url))
                                                            : asset('uploads/2020/07/logo.png');
                                                        $blogImgFallback = $post->image_url
                                                            ? (str_starts_with($post->image_url, 'http') ? $post->image_url : 'https://sdinternational.com/wp-content' . (str_starts_with($post->image_url, '/') ? '' : '/') . $post->image_url)
                                                            : asset('uploads/2020/07/logo.png');
                                                    @endphp
                                                    <article class="elementor-post elementor-grid-item post-{{ $post->id }} post type-post status-publish format-standard has-post-thumbnail hentry category-blogs">
                                                        <div class="elementor-post__card">
                                                            <a class="elementor-post__thumbnail__link" href="{{ url('/blogs/' . $post->slug) }}" target="_blank" rel="noopener noreferrer">
                                                                <div class="elementor-post__thumbnail">
                                                                    <img src="{{ $blogImgSrc }}" alt="{{ $post->title }}" decoding="async" loading="lazy" onerror="this.onerror=null;this.src='{{ $blogImgFallback }}';" />
                                                                </div>
                                                            </a>
                                                            <div class="elementor-post__text">
                                                                <h1 class="elementor-post__title">
                                                                    <a href="{{ url('/blogs/' . $post->slug) }}" target="_blank" rel="noopener noreferrer">
                                                                        {{ $post->title }}
                                                                    </a>
                                                                </h1>
                                                                <div class="elementor-post__excerpt">
                                                                    <p>{{ $cardExcerpt }}</p>
                                                                </div>
                                                                <a class="elementor-post__read-more" href="{{ url('/blogs/' . $post->slug) }}" target="_blank" rel="noopener noreferrer">
                                                                    Read More »
                                                                </a>
                                                            </div>
                                                            @if(setting('show_blog_dates', '1') === '1')
                                                            <div class="elementor-post__meta-data">
                                                                <span class="elementor-post-date">
                                                                    {{ $post->created_at ? $post->created_at->format('F d, Y') : 'October 27, 2026' }}
                                                                </span>
                                                                <span class="elementor-post-avatar">
                                                                    No Comments
                                                                </span>
                                                            </div>
                                                            @endif
                                                        </div>
                                                    </article>
                                                    @endforeach
                                                </div>

                                                <nav class="elementor-pagination" role="navigation" aria-label="Pagination">
                                                    @for ($i = 1; $i <= min(5, $posts->lastPage()); $i++)
                                                        @if ($i == $posts->currentPage())
                                                            <span aria-current="page" class="page-numbers current"><span class="elementor-screen-only">Page</span>{{ $i }}</span>
                                                        @else
                                                            <a class="page-numbers" href="{{ $i == 1 ? url('/blogs') : url('/blogs/page/' . $i) }}"><span class="elementor-screen-only">Page</span>{{ $i }}</a>
                                                        @endif
                                                    @endfor
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div> <!-- ast-container -->
</div><!-- #content -->
@endsection
