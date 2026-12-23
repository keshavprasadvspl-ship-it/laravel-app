@extends("layouts.app")

@push("styles")
<style>
    /* Remove top gap between site header and hero slider */
    #content.site-content #primary.content-area {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    .elementor-136 .elementor-element.elementor-element-6dada31 {
        margin-top: 0 !important;
        padding-top: 0 !important;
    }
    /* Section 5: Facts Counters layout & inline number + suffix alignment */
    .elementor-element-425a92a3 .pp-dual-heading {
        text-align: right;
        margin: 0;
    }
    .elementor-element-425a92a3 .pp-dual-heading .pp-first-text {
        color: #000000;
        font-size: 22px;
        font-weight: 400;
    }
    .elementor-element-425a92a3 .pp-dual-heading .pp-second-text {
        color: #820024;
        font-size: 22px;
        font-weight: 700;
    }
    .elementor-element-425a92a3 .pp-counter-container {
        text-align: center !important;
    }
    .elementor-element-425a92a3 .pp-counter {
        display: block !important;
        width: 100% !important;
    }
    .elementor-element-425a92a3 .pp-counter-icon-wrap {
        display: block !important;
        margin-bottom: 14px !important;
    }
    .elementor-element-425a92a3 .pp-counter-icon-img {
        display: inline-block !important;
        line-height: 0 !important;
    }
    .elementor-element-425a92a3 .pp-counter-icon img {
        width: 80px !important;
        height: 80px !important;
        max-width: 80px !important;
        object-fit: contain !important;
        display: block !important;
        margin: 0 auto !important;
    }
    .elementor-element-425a92a3 .pp-counter-number-wrap {
        display: inline-flex !important;
        align-items: baseline !important;
        justify-content: center !important;
        white-space: nowrap !important;
        font-size: 40px !important;
        font-weight: 700 !important;
        line-height: 1.15 !important;
        color: #820024 !important;
        margin-bottom: 8px !important;
    }
    .elementor-element-425a92a3 .pp-counter-number,
    .elementor-element-425a92a3 .pp-counter-number-suffix {
        display: inline-block !important;
        color: #820024 !important;
        line-height: 1.15 !important;
    }
    .elementor-element-425a92a3 .pp-counter-num-divider-wrap {
        margin-bottom: 10px !important;
        line-height: 0 !important;
        text-align: center !important;
    }
    .elementor-element-425a92a3 .pp-counter-num-divider {
        display: inline-block !important;
        border-bottom: 2px solid #222222 !important;
        width: 50px !important;
    }
    .elementor-element-425a92a3 .pp-counter-title {
        color: #000000 !important;
        font-size: 20px !important;
        font-weight: 600 !important;
        line-height: 1.3 !important;
    }
    @media (min-width: 768px) {
        .elementor-element-425a92a3 .elementor-element-4ab342ca {
            align-self: center !important;
        }
        .elementor-element-425a92a3 .elementor-element-7d601044,
        .elementor-element-425a92a3 .elementor-element-44f13a04,
        .elementor-element-425a92a3 .elementor-element-6f06cb8f {
            align-self: flex-start !important;
        }
    }
    @media (max-width: 767px) {
        .elementor-element-425a92a3 .pp-dual-heading {
            text-align: center !important;
        }
    }
    @if(isset($heroSlides) && $heroSlides->isNotEmpty())
        @foreach($heroSlides as $idx => $sl)
            .sd-hero-slide-{{ $idx }} .swiper-slide-bg {
                background-image: url('{{ asset(ltrim($sl->image_url, '/')) }}') !important;
                background-size: cover !important;
                background-position: center center !important;
            }
        @endforeach
    @endif
</style>
@endpush

@section("content")
@php
    $cmsPhone = setting('phone', '+91 99206 69561');
    $cmsPhoneAlt = setting('phone_alt', '+91 98204 54441');
    $cmsLandline = setting('landline', '022 2683 6000 / 7000');
    $cmsWhatsappClean = preg_replace('/[^0-9]/', '', (string) setting('whatsapp', '919920669561')) ?: '919920669561';
    $cmsEmail = setting('email', 'info@sdinternational.com');
    $cmsAddress = setting('corporate_address', '701, Ashok heights, Off Old Nagardas Road, Near Saraswati Towers, Gundavali Hill, Andheri East, Mumbai, Maharashtra, India. Pincode: 400069');
    $activeSections = isset($homeSections) ? $homeSections : collect();
@endphp

<div id="content" class="site-content">
	<div class="ast-container">
		<div id="primary" class="content-area primary">
			<main id="main" class="site-main">
				<article class="post-136 page type-page status-publish ast-article-single" id="post-136" itemtype="https://schema.org/CreativeWork" itemscope="itemscope">
					<header class="entry-header ast-header-without-markup"></header>

					<div class="entry-content clear" itemprop="text">
						<div data-elementor-type="wp-page" data-elementor-id="136" class="elementor elementor-136">
							<div class="elementor-inner">
								<div class="elementor-section-wrap">
								@foreach($activeSections as $sec)
									@if($sec->section_key === 'hero_slider' && $heroSlides->isNotEmpty())
									<section class="elementor-section elementor-top-section elementor-element elementor-element-6dada31 elementor-section-stretched elementor-section-full_width elementor-section-content-top elementor-section-height-default elementor-section-height-default" data-id="6dada31" data-element_type="section" data-settings="{&quot;stretch_section&quot;:&quot;section-stretched&quot;,&quot;ekit_has_onepagescroll_dot&quot;:&quot;yes&quot;}">
										<div class="elementor-container elementor-column-gap-no">
											<div class="elementor-row">
												<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-e469ba1" data-id="e469ba1" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<div class="elementor-element elementor-element-c6343c8 elementor--h-position-center elementor--v-position-middle elementor-arrows-position-inside elementor-pagination-position-inside elementor-widget elementor-widget-slides" data-id="c6343c8" data-element_type="widget" data-settings="{&quot;transition&quot;:&quot;fade&quot;,&quot;navigation&quot;:&quot;both&quot;,&quot;autoplay&quot;:&quot;yes&quot;,&quot;pause_on_hover&quot;:&quot;yes&quot;,&quot;pause_on_interaction&quot;:&quot;yes&quot;,&quot;autoplay_speed&quot;:5000,&quot;infinite&quot;:&quot;yes&quot;,&quot;transition_speed&quot;:500,&quot;ekit_we_effect_on&quot;:&quot;none&quot;}" data-widget_type="slides.default">
																<div class="elementor-widget-container">
																	<div class="elementor-swiper">
																		<div class="elementor-slides-wrapper elementor-main-swiper swiper-container" dir="ltr" data-animation="fadeInUp">
																			<div class="swiper-wrapper elementor-slides">
																				@foreach($heroSlides as $idx => $sl)
																				<div class="sd-hero-slide-{{ $idx }} swiper-slide">
																					<div class="swiper-slide-bg"></div>
																					<a class="swiper-slide-inner" href="{{ $sl->link_url ?: '/' }}">
																						<div class="swiper-slide-contents">
																							<div class="elementor-slide-heading">{{ $sl->title }}</div>
																						</div>
																					</a>
																				</div>
																				@endforeach
																			</div>
																			<div class="swiper-pagination"></div>
																			<div class="elementor-swiper-button elementor-swiper-button-prev">
																				<i class="eicon-chevron-left" aria-hidden="true"></i>
																				<span class="elementor-screen-only">Previous</span>
																			</div>
																			<div class="elementor-swiper-button elementor-swiper-button-next">
																				<i class="eicon-chevron-right" aria-hidden="true"></i>
																				<span class="elementor-screen-only">Next</span>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</section>
									@elseif($sec->section_key === 'feature_boxes')
									@php $boxes = $sec->extra_json['boxes'] ?? []; @endphp
									<section class="elementor-section elementor-top-section elementor-element elementor-element-7bc0d733 elementor-section-content-middle elementor-section-stretched elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="7bc0d733" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;gradient&quot;,&quot;stretch_section&quot;:&quot;section-stretched&quot;,&quot;ekit_has_onepagescroll_dot&quot;:&quot;yes&quot;}">
										<div class="elementor-container elementor-column-gap-extended">
											<div class="elementor-row">
												@foreach($boxes as $bIdx => $box)
												<div class="elementor-column elementor-col-25 elementor-top-column elementor-element {{ ['elementor-element-59943f0a', 'elementor-element-25c7a9ed', 'elementor-element-4eb0e4fc', 'elementor-element-5eb7e9a3'][$bIdx % 4] }}" data-element_type="column" data-settings="{&quot;animation&quot;:&quot;fadeInLeft&quot;,&quot;animation_delay&quot;:600,&quot;background_background&quot;:&quot;classic&quot;}">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-background-overlay"></div>
														<div class="elementor-widget-wrap">
															<div class="elementor-element pp-info-box-top elementor-widget elementor-widget-pp-info-box" data-element_type="widget" data-widget_type="pp-info-box.default">
																<div class="elementor-widget-container">
																	<div class="pp-info-box-container">
																		<div class="pp-info-box">
																			<div class="pp-info-box-icon-wrap">
																				<span class="pp-info-box-icon pp-icon">
																					<img decoding="async" src="{{ asset(ltrim($box['icon'] ?? '', '/')) }}" title="{{ $box['title'] ?? '' }}" alt="{{ $box['title'] ?? '' }}" />
																				</span>
																			</div>
																			<div class="pp-info-box-content">
																				<div class="pp-info-box-title-wrap">
																					<h5 class="pp-info-box-subtitle">{{ $box['title'] ?? '' }}</h5>
																				</div>
																				<div class="pp-info-box-description">{{ $box['description'] ?? '' }}</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												@endforeach
											</div>
										</div>
									</section>
									@elseif($sec->section_key === 'company_intro')
									<section class="elementor-section elementor-top-section elementor-element elementor-element-45040261 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="45040261" data-element_type="section">
										<div class="elementor-container elementor-column-gap-default">
											<div class="elementor-row">
												<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-3385346e" data-id="3385346e" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<div class="elementor-element elementor-element-7fdaf685 elementor-widget elementor-widget-image" data-id="7fdaf685" data-element_type="widget">
																<div class="elementor-widget-container">
																	<div class="elementor-image">
																		<img fetchpriority="high" decoding="async" width="659" height="653" src="{{ asset(ltrim($sec->image_url ?: 'uploads/2020/10/pic_home__1603213406_103.56.236.186.jpg', '/')) }}" class="attachment-full size-full" alt="{{ $sec->title }}" />
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-411a881d" data-id="411a881d" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<div class="elementor-element elementor-element-719c1d23 elementor-widget elementor-widget-heading" data-id="719c1d23" data-element_type="widget">
																<div class="elementor-widget-container">
																	<h3 class="elementor-heading-title elementor-size-default">{{ $sec->title }}</h3>
																</div>
															</div>
															<div class="elementor-element elementor-element-31661220 elementor-widget elementor-widget-text-editor" data-id="31661220" data-element_type="widget">
																<div class="elementor-widget-container">
																	<div class="elementor-text-editor elementor-clearfix">{!! $sec->content !!}</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</section>
									@elseif($sec->section_key === 'sustainability')
									<section class="elementor-section elementor-top-section elementor-element elementor-element-1ebb905d elementor-section-full_width elementor-section-stretched elementor-section-height-default elementor-section-height-default" data-id="1ebb905d" data-element_type="section">
										<div class="elementor-container elementor-column-gap-default">
											<div class="elementor-row">
												<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-68d09637" data-id="68d09637" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<section class="elementor-section elementor-inner-section elementor-element elementor-element-768d0578 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="768d0578" data-element_type="section">
																<div class="elementor-container elementor-column-gap-default">
																	<div class="elementor-row">
																		<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-317aa8b4" data-id="317aa8b4" data-element_type="column">
																			<div class="elementor-column-wrap elementor-element-populated">
																				<div class="elementor-widget-wrap">
																					<div class="elementor-element elementor-element-1c54e440 elementor-widget elementor-widget-image" data-id="1c54e440" data-element_type="widget">
																						<div class="elementor-widget-container">
																							<div class="elementor-image">
																								<img decoding="async" width="1024" height="683" src="{{ asset(ltrim($sec->image_url ?: 'uploads/2020/07/sustainability-1024x683.jpg', '/')) }}" class="attachment-large size-large" alt="{{ $sec->title }}" />
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																		</div>
																		<div class="elementor-column elementor-col-50 elementor-inner-column elementor-element elementor-element-8d1a363" data-id="8d1a363" data-element_type="column">
																			<div class="elementor-column-wrap elementor-element-populated">
																				<div class="elementor-widget-wrap">
																					<div class="elementor-element elementor-element-2d583359 elementor-widget elementor-widget-heading" data-id="2d583359" data-element_type="widget">
																						<div class="elementor-widget-container">
																							<h2 class="elementor-heading-title elementor-size-default">{{ $sec->title }}</h2>
																						</div>
																					</div>
																					<div class="elementor-element elementor-element-8868272 elementor-widget elementor-widget-text-editor" data-id="8868272" data-element_type="widget">
																						<div class="elementor-widget-container">
																							<div class="elementor-text-editor elementor-clearfix">{!! $sec->content !!}</div>
																						</div>
																					</div>
																					@if($sec->button_text)
																					<div class="elementor-element elementor-element-72a18c85 elementor-align-center elementor-widget elementor-widget-button" data-id="72a18c85" data-element_type="widget">
																						<div class="elementor-widget-container">
																							<div class="elementor-button-wrapper">
																								<a href="{{ $sec->button_url ?: '/sustainability/' }}" class="elementor-button-link elementor-button elementor-size-sm" role="button">
																									<span class="elementor-button-content-wrapper">
																										<span class="elementor-button-icon elementor-align-icon-right"><i aria-hidden="true" class="fas fa-arrow-right"></i></span>
																										<span class="elementor-button-text">{{ $sec->button_text }}</span>
																									</span>
																								</a>
																							</div>
																						</div>
																					</div>
																					@endif
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</section>
														</div>
													</div>
												</div>
											</div>
										</div>
									</section>
									@elseif($sec->section_key === 'facts_counters')
									@php
										$counters = $sec->extra_json['counters'] ?? [];
										$firstText = $sec->extra_json['first_text'] ?? 'Some Interesting';
										$secondText = $sec->extra_json['second_text'] ?? 'Facts';
									@endphp
									<section class="elementor-section elementor-top-section elementor-element elementor-element-425a92a3 elementor-section-content-middle elementor-section-stretched elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="425a92a3" data-element_type="section">
										<div class="elementor-container elementor-column-gap-extended">
											<div class="elementor-row">
												<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-4ab342ca" data-id="4ab342ca" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<div class="elementor-element elementor-element-2116066d pp-dual-heading-inline elementor-widget elementor-widget-pp-dual-heading" data-id="2116066d" data-element_type="widget">
																<div class="elementor-widget-container">
																	<h2 class="pp-dual-heading">
																		<span class="pp-first-text">{{ $firstText }} </span>
																		<span class="pp-second-text">{{ $secondText }}</span>
																	</h2>
																</div>
															</div>
														</div>
													</div>
												</div>
												@foreach($counters as $cIdx => $cnt)
												@php
													$colId = ['7d601044', '44f13a04', '6f06cb8f'][$cIdx % 3];
													$widId = ['32890997', '127fea33', '534f0d7'][$cIdx % 3];
												@endphp
												<div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-{{ $colId }}" data-id="{{ $colId }}" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<div class="elementor-element elementor-element-{{ $widId }} elementor-widget elementor-widget-pp-counter" data-id="{{ $widId }}" data-element_type="widget" data-widget_type="pp-counter.default">
																<div class="elementor-widget-container">
																	<div class="pp-counter-container">
																		<div class="pp-counter pp-counter-{{ $widId }} pp-counter-layout-1" data-target=".pp-counter-number-{{ $widId }}">
																			<span class="pp-counter-icon-wrap">
																				<span class="pp-counter-icon pp-counter-icon-img">
																					<img loading="lazy" decoding="async" width="80" height="80" src="{{ asset(ltrim($cnt['icon'] ?? '', '/')) }}" class="attachment-full size-full" alt="{{ $cnt['label'] ?? '' }}" />
																				</span>
																			</span>
																			<div class="pp-counter-number-title-wrap">
																				<div class="pp-counter-number-wrap">
																					<div class="pp-counter-number pp-counter-number-{{ $widId }}" data-from="0" data-to="{{ $cnt['value'] ?? 0 }}" data-speed="1500" data-separator="yes" data-separator-char="">{{ $cnt['value'] ?? 0 }}</div>@if(!empty($cnt['suffix']))<span class="pp-counter-number-suffix">{{ $cnt['suffix'] }}</span>@endif
																				</div>
																				<div class="pp-counter-num-divider-wrap"><span class="pp-counter-num-divider"></span></div>
																				<div class="pp-counter-title-wrap"><div class="pp-counter-title">{{ $cnt['label'] ?? '' }}</div></div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												@endforeach
											</div>
										</div>
									</section>
									@elseif($sec->section_key === 'testimonials')
									@php $tItems = $sec->extra_json['items'] ?? []; @endphp
									<section class="elementor-section elementor-top-section elementor-element elementor-element-0dd5e11 elementor-section-stretched elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="0dd5e11" data-element_type="section">
										<div class="elementor-container elementor-column-gap-default">
											<div class="elementor-row">
												<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-3cdb332" data-id="3cdb332" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<div class="elementor-element elementor-element-1ab4e2f elementor-widget elementor-widget-heading" data-id="1ab4e2f" data-element_type="widget">
																<div class="elementor-widget-container">
																	<h2 class="elementor-heading-title elementor-size-default">{{ $sec->title }}</h2>
																</div>
															</div>
															<div class="elementor-element elementor-element-2d12514 pp-testimonials-content-default pp-testimonials-h-align-center elementor--star-style-star_fontawesome pp-slick-slider-dots-outside elementor-widget elementor-widget-pp-testimonials" data-id="2d12514" data-element_type="widget">
																<div class="elementor-widget-container">
																	<div class="pp-testimonials-wrap">
																		<div class="pp-testimonials pp-testimonials-carousel pp-testimonials-image- pp-slick-slider" data-layout="carousel">
																			@foreach($tItems as $ti)
																			<div class="pp-testimonial-slide">
																				<div class="pp-testimonial-outer">
																					<div class="pp-testimonial pp-testimonial-skin-7">
																						<div class="pp-testimonial-image">
																							<img decoding="async" src="{{ asset(ltrim($ti['image'] ?? '', '/')) }}" alt="{{ $ti['name'] ?? '' }}">
																						</div>
																						<div class="pp-testimonial-content-wrap">
																							<div class="pp-testimonial-content">
																								<div class="pp-testimonial-text">{{ $ti['quote'] ?? '' }}</div>
																							</div>
																							<div class="pp-testimonial-footer">
																								<div class="pp-testimonial-footer-inner">
																									<div class="pp-testimonial-cite">
																										<div class="pp-testimonial-name">{{ $ti['name'] ?? '' }}</div>
																										<div class="pp-testimonial-position">{{ $ti['role'] ?? 'Buyer' }}</div>
																									</div>
																								</div>
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																			@endforeach
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</section>
									@elseif($sec->section_key === 'office_contacts')
									@php $persons = array_filter(array_map('trim', explode("\n", (string) ($sec->extra_json['contact_persons'] ?? '')))); @endphp
									<section class="elementor-section elementor-top-section elementor-element elementor-element-5a5c4582 elementor-section-stretched elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="5a5c4582" data-element_type="section">
										<div class="elementor-container elementor-column-gap-default">
											<div class="elementor-row">
												<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-7514fbfe" data-id="7514fbfe" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<div class="elementor-element elementor-element-12cf1fcd elementor-widget elementor-widget-heading" data-id="12cf1fcd" data-element_type="widget">
																<div class="elementor-widget-container">
																	<h2 class="elementor-heading-title elementor-size-default">{{ $sec->title }}</h2>
																</div>
															</div>
															@if(!empty($persons))
															<div class="elementor-element elementor-element-e8466ac elementor-widget elementor-widget-heading" data-id="e8466ac" data-element_type="widget">
																<div class="elementor-widget-container">
																	<span class="elementor-heading-title elementor-size-default"><b>Contact Person</b><br>{!! implode('<br>', array_map('e', $persons)) !!}</span>
																</div>
															</div>
															@endif
															<div class="elementor-element elementor-element-6993b44 elementor-widget elementor-widget-heading" data-id="6993b44" data-element_type="widget">
																<div class="elementor-widget-container">
																	<span class="elementor-heading-title elementor-size-default"><b>Corporate Address</b><br>{{ $cmsAddress }}</span>
																</div>
															</div>
															<section class="elementor-section elementor-inner-section elementor-element elementor-element-57e6817 elementor-section-boxed elementor-section-height-default elementor-section-height-default" data-id="57e6817" data-element_type="section">
																<div class="elementor-container elementor-column-gap-default">
																	<div class="elementor-row">
																		<div class="elementor-column elementor-col-100 elementor-inner-column elementor-element elementor-element-412fd62" data-id="412fd62" data-element_type="column">
																			<div class="elementor-column-wrap elementor-element-populated">
																				<div class="elementor-widget-wrap">
																					<div class="elementor-element elementor-element-ad8a0db elementor-icon-list--layout-inline elementor-align-left elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="ad8a0db" data-element_type="widget">
																						<div class="elementor-widget-container">
																							<ul class="elementor-icon-list-items elementor-inline-items">
																								<li class="elementor-icon-list-item elementor-inline-item"><a href="tel:{{ preg_replace('/\s+/', '', $cmsPhone) }}"><span class="elementor-icon-list-icon"><i aria-hidden="true" class="fas fa-phone-square-alt"></i></span><span class="elementor-icon-list-text">{{ $cmsPhone }}</span></a></li>
																								<li class="elementor-icon-list-item elementor-inline-item"><a href="mailto:{{ $cmsEmail }}"><span class="elementor-icon-list-icon"><i aria-hidden="true" class="far fa-envelope"></i></span><span class="elementor-icon-list-text">{{ $cmsEmail }}</span></a></li>
																								<li class="elementor-icon-list-item elementor-inline-item"><a href="tel:{{ preg_replace('/\s+/', '', $cmsPhoneAlt) }}"><span class="elementor-icon-list-icon"><i aria-hidden="true" class="fas fa-phone-square-alt"></i></span><span class="elementor-icon-list-text">{{ $cmsPhoneAlt }}</span></a></li>
																							</ul>
																						</div>
																					</div>
																					<div class="elementor-element elementor-element-820d690 elementor-icon-list--layout-inline elementor-align-left elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="820d690" data-element_type="widget">
																						<div class="elementor-widget-container">
																							<ul class="elementor-icon-list-items elementor-inline-items">
																								<li class="elementor-icon-list-item elementor-inline-item"><a href="https://wa.me/{{ $cmsWhatsappClean }}" target="_blank" rel="nofollow noopener"><span class="elementor-icon-list-icon"><i aria-hidden="true" class="fab fa-whatsapp"></i></span><span class="elementor-icon-list-text">{{ $cmsPhone }}</span></a></li>
																							</ul>
																						</div>
																					</div>
																					<div class="elementor-element elementor-element-f895eee elementor-icon-list--layout-inline elementor-align-left elementor-list-item-link-full_width elementor-widget elementor-widget-icon-list" data-id="f895eee" data-element_type="widget">
																						<div class="elementor-widget-container">
																							<ul class="elementor-icon-list-items elementor-inline-items">
																								<li class="elementor-icon-list-item elementor-inline-item"><span class="elementor-icon-list-icon"><i aria-hidden="true" class="fas fa-phone-square-alt"></i></span><span class="elementor-icon-list-text">{{ $cmsLandline }}</span></li>
																							</ul>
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
												</div>
												<div class="elementor-column elementor-col-50 elementor-top-column elementor-element elementor-element-6d0db1d5" data-id="6d0db1d5" data-element_type="column">
													<div class="elementor-column-wrap elementor-element-populated">
														<div class="elementor-widget-wrap">
															<div class="elementor-element elementor-element-349690b0 elementor-widget elementor-widget-google_maps" data-id="349690b0" data-element_type="widget">
																<div class="elementor-widget-container">
																	<div class="elementor-custom-embed">
																		<iframe frameborder="0" scrolling="no" marginheight="0" marginwidth="0"
																				src="https://maps.google.com/maps?q={{ urlencode('S D INTERNATIONAL ' . $cmsAddress) }}&amp;t=m&amp;z=16&amp;output=embed&amp;iwloc=near"
																				title="SD International Map" aria-label="SD International Map"></iframe>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</section>
									@endif
								@endforeach
								</div>
							</div>
						</div>
					</div>
				</article>
			</main>
		</div>
	</div>
</div>

<script>
(function() {
    function initFeatureCardsAnimation() {
        var section = document.querySelector('.elementor-element-7bc0d733');
        if (!section) return;
        var cols = Array.prototype.slice.call(section.querySelectorAll('.elementor-column.elementor-col-25'));
        if (!cols.length) return;
        cols.forEach(function(col) { col.classList.add('sd-ltr-ready'); });
        function triggerAnimation() {
            cols.forEach(function(col, idx) {
                col.style.animationDelay = (idx * 160) + 'ms';
                col.classList.add('sd-ltr-animate');
            });
        }
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function(entries, obs) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) { triggerAnimation(); obs.disconnect(); }
                });
            }, { threshold: 0.15 });
            observer.observe(section);
        } else { triggerAnimation(); }
    }

    function initFactsSectionAnimation() {
        var section = document.querySelector('.elementor-element-425a92a3');
        if (!section) return;
        var cols = Array.prototype.slice.call(section.querySelectorAll('.elementor-column.elementor-col-25'));
        if (!cols.length) return;
        cols.forEach(function(col) { col.classList.add('sd-fadeup-ready'); });
        function animateCounter(counterEl) {
            if (!counterEl || counterEl.dataset.sdCounted) return;
            counterEl.dataset.sdCounted = 'true';
            var target = parseInt(counterEl.getAttribute('data-to'), 10) || 0;
            var duration = parseInt(counterEl.getAttribute('data-speed'), 10) || 1500;
            var startTime = performance.now();
            counterEl.textContent = '0';
            function step(now) {
                var elapsed = now - startTime;
                var progress = Math.min(elapsed / duration, 1);
                var easeOut = 1 - Math.pow(1 - progress, 3);
                counterEl.textContent = Math.floor(target * easeOut);
                if (progress < 1) { requestAnimationFrame(step); } else { counterEl.textContent = target; }
            }
            requestAnimationFrame(step);
        }
        function triggerAnimation() {
            cols.forEach(function(col, idx) {
                var delay = idx * 140;
                col.style.animationDelay = delay + 'ms';
                col.classList.add('sd-fadeup-animate');
                var counter = col.querySelector('.pp-counter-number[data-to]');
                if (counter) { setTimeout(function() { animateCounter(counter); }, delay); }
            });
        }
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function(entries, obs) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) { triggerAnimation(); obs.disconnect(); }
                });
            }, { threshold: 0.15 });
            observer.observe(section);
        } else { triggerAnimation(); }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            initFeatureCardsAnimation();
            initFactsSectionAnimation();
        });
    } else {
        initFeatureCardsAnimation();
        initFactsSectionAnimation();
    }
})();
</script>
@endsection
