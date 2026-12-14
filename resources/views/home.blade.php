@extends('layouts.main.master')
@section('title')
    {{ $setting->company }}
@endsection
@section('description')
    {{ $setting->webname }}
@endsection
@section('image')
    @php
        $ogBanner = $banner->first();
        $ogImage = $ogBanner && $ogBanner->image ? url($ogBanner->image) : url($setting->logo ?? '');
    @endphp
    {{ $ogImage }}
@endsection
@section('css')
    <link href="{{ asset('frontend/css/project-page.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('frontend/css/quickviews_popup_cart.scss.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('frontend/css/quickview-popup.css') }}?v=1" rel="stylesheet" type="text/css" />
@endsection
@section('js')
    <script src="{{ asset('frontend/js/quickview.js') }}?v=3" type="text/javascript"></script>
@endsection
@section('content')
@php
	$lazyPng = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
	$homeBanners = collect($banner ?? [])->filter(function ($slide) {
		return filled(optional($slide)->image);
	})->values();
	$homeWhy = $whyChoose ?? collect();
	$homeProjects = $duan ?? collect();
	$homeSteps = $processSteps ?? collect();
	$homeFounders = $founders ?? collect();
	$homeNews = $hotnews ?? collect();
	$homePartners = $Partner ?? collect();
	$homeFaqItems = $homeFaqs ?? collect();
	$homeReviews = $ReviewCus ?? collect();
	$homeAboutHighlights = $aboutHighlights ?? collect();
	$homeAboutStats = $aboutStats ?? collect();
	$homeCats = collect($categoryhome ?? [])->filter(function ($cate) {
		return optional($cate->product)->count() > 0;
	})->values();
	$homeFeaturedCats = collect($categoryhome ?? [])->values();
	$homeFeaturedPros = collect($homePro ?? []);
	if ($homeFeaturedPros->isEmpty()) {
		$homeFeaturedPros = $homeCats->pluck('product')->flatten()->unique('id')->take(10)->values();
	}
	$aboutImages = json_decode(optional($gioithieu)->image ?? '[]', true);
	$aboutImage = is_array($aboutImages) ? ($aboutImages[0] ?? '') : (optional($gioithieu)->image ?? '');
@endphp
<h1 class="d-none"> - </h1>
	<section class="section_slider section1">
		<div class="home-slider swiper-container">
			<div class="swiper-wrapper">
				@forelse ($homeBanners as $slide)
				@php
					$slideImg = $slide->image ?: 'images/banner1.jpg';
					$slideTitle = trim((string) ($slide->title ?? ''));
					$slideDesc = trim((string) ($slide->description ?? ''));
					$slideLink = trim((string) ($slide->link ?? ''));
					$slideHref = $slideLink !== '' && $slideLink !== '#' && $slideLink !== 'a' ? $slideLink : route('baogia');
				@endphp
				<div class="swiper-slide">
					<div class="thumb-image">
						<picture>
							<source media="(min-width: 1200px)" srcset="{{ $slideImg }}">
							<source media="(min-width: 992px)" srcset="{{ $slideImg }}">
							<source media="(min-width: 569px)" srcset="{{ $slideImg }}">
							<source media="(max-width: 567px)" srcset="{{ $slideImg }}">
							<img width="1920" height="727" src="{{ $slideImg }}" alt="{{ $slideTitle ?: ($setting->webname ?? '') }}"
								class="img-responsive" />
						</picture>
					</div>
					@if ($slideTitle !== '' || $slideDesc !== '')
					<div class="thumb-slider-text">
						<div class="slider-text">
							@if ($slideTitle !== '')
							<span class="title1">{{ $slideTitle }}</span>
							@endif
							@if ($slideDesc !== '')
							<span class="content">{!! $slideDesc !!}</span>
							@endif
							<a class="button" href="{{ $slideHref }}" title="Nhận báo giá">
								Nhận báo giá
								<div class="icon">
									<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
										style="enable-background:new 0 0 50 50;" xml:space="preserve">
										<g>
											<path
												d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
											</path>
											<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
										</g>
									</svg>
								</div>
							</a>
						</div>
					</div>
					@endif
				</div>
				@empty
				@endforelse
			</div>
			<div class="swiper-pagination"></div>
		</div>
	</section>
	<script>
		var swiper = new Swiper('.home-slider', {
			slidesPerView: 1,
			autoplay: true,
		});
	</script>
	<section class="section_about section2">
		<div class="container">

			<div class="row">
				<div class="col-12 col-lg-6 col-xl-5" style="    text-align: center;" data-aos="fade-right">
					<div class="image">
						<img width="1349" height="626" class="lazyload image-about"
							src="{{ $lazyPng }}"
							data-src="{{ $aboutImage ?: 'images/ab.jpg' }}" alt="{{ optional($gioithieu)->title ?: 'Công ty TNHH Công nghệ và Sản xuất VPS' }}">
					</div>


				</div>
				<div class="col-12 col-lg-6 col-xl-7 thump-content" data-aos="fade-left">
					<div class="title-index p-5">
						<div class="title-name">
							<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">'
								<rect y="11" width="50" height="1"></rect>
								<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
							</svg>
							Về chúng tôi
						</div>
						<span class="title-content">{{ in_array(trim((string) optional($gioithieu)->title), ['', 'Giới thiệu'], true) ? 'Công ty TNHH Công nghệ và Sản xuất VPS' : $gioithieu->title }}
						</span>
					</div>

					<div class="content-about">
						@if (!empty($gioithieu) && ($gioithieu->description || $gioithieu->content))
							{!! $gioithieu->description ?: $gioithieu->content !!}
						@else
							<p>Công ty TNHH Công nghệ và Sản xuất VPS hoạt động trong lĩnh vực tư vấn thiết kế xây dựng, sản xuất gia công và thi công các sản phẩm ngành nhôm kính. Với định hướng phát triển dựa trên chất lượng sản phẩm, năng lực kỹ thuật và sự tận tâm trong dịch vụ, VPS hướng tới mang đến cho khách hàng những giải pháp nhôm kính hiện đại, tối ưu và phù hợp với từng công trình.</p>
							<p>Chúng tôi không ngừng cải tiến công nghệ, nâng cao chất lượng sản xuất và hoàn thiện quy trình làm việc nhằm đáp ứng đa dạng nhu cầu của khách hàng. VPS mong muốn trở thành đối tác tin cậy, đồng hành cùng chủ đầu tư, doanh nghiệp và khách hàng trong quá trình kiến tạo những công trình hiện đại, bền vững.</p>
						@endif
					</div>
					<div class="thump">
						<ul>
							@forelse ($homeAboutHighlights as $highlight)
							<li>
								<div class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
								<div class="content">
									<b>{{ $highlight->title }}</b>
									<span>{{ $highlight->description }}</span>
								</div>
							</li>
							@empty
							<li>
								<div class="num">01</div>
								<div class="content">
									<b>Tư vấn thiết kế xây dựng</b>
									<span>Khảo sát hiện trạng và đưa ra giải pháp nhôm kính hiện đại, tối ưu, phù hợp với từng công trình.</span>
								</div>
							</li>

							<li>
								<div class="num">02</div>
								<div class="content">
									<b>Sản xuất gia công tại xưởng</b>
									<span>Cải tiến công nghệ, kiểm soát chất lượng sản xuất để đảm bảo độ chính xác, thẩm mỹ và độ bền sản phẩm.</span>
								</div>
							</li>

							<li>
								<div class="num">03</div>
								<div class="content">
									<b>Thi công nhôm kính chuyên nghiệp</b>
									<span>Đội ngũ kỹ thuật thi công cửa, vách kính, mặt dựng nhôm kính đúng kỹ thuật và đúng tiến độ.</span>
								</div>
							</li>

							<li>
								<div class="num">04</div>
								<div class="content">
									<b>Đồng hành bền vững</b>
									<span>Tận tâm trong dịch vụ, đồng hành cùng chủ đầu tư, doanh nghiệp từ thiết kế đến hoàn thiện và bảo trì công trình.</span>
								</div>
							</li>
							@endforelse
						</ul>

					</div>
					<div class="about-stats" aria-label="Con số nổi bật">
						@forelse ($homeAboutStats as $stat)
						<div class="about-stats__item">
							<span class="about-stats__num"><span class="numjs">{{ $stat->value }}</span>@if (filled($stat->suffix))<small>{{ $stat->suffix }}</small>@endif</span>
							<span class="about-stats__label">{{ $stat->label }}</span>
						</div>
						@empty
						<div class="about-stats__item">
							<span class="about-stats__num"><span class="numjs">2010</span></span>
							<span class="about-stats__label">Năm thành lập</span>
						</div>
						<div class="about-stats__item">
							<span class="about-stats__num"><span class="numjs">16</span><small>+</small></span>
							<span class="about-stats__label">Năm kinh nghiệm</span>
						</div>
						<div class="about-stats__item">
							<span class="about-stats__num"><span class="numjs">4</span></span>
							<span class="about-stats__label">Nhóm sản phẩm</span>
						</div>
						<div class="about-stats__item">
							<span class="about-stats__num"><span class="numjs">2</span></span>
							<span class="about-stats__label">Cơ sở tại Hà Nội</span>
						</div>
						@endforelse
					</div>
				</div>

			</div>
		</div>
	</section>
	<section class="section_product_tab section11">
		<div class="container">

			<div class=" e-tabs not-dqtab ajax-tab-1 margin-bt-0" data-section="ajax-tab-1" data-view="grid_4">
				<div class="title-index p-5">
					<div class="title-name">
						<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">'
							<rect y="11" width="50" height="1"></rect>
							<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
						</svg>
						Sản phẩm nổi bật
					</div>
					<span class="title-content">Sản phẩm đang được quan tâm, giá theo báo giá.
					</span>
				</div>
				@if ($homeFeaturedPros->count())
				<div class="tab-content current product-featured-grid">
					<div class="row row-fix">
						@foreach ($homeFeaturedPros as $pro)
							@include('layouts.product.home_tab_card', ['pro' => $pro])
						@endforeach
					</div>
					<div style="    text-align: center;">
						<a class="button-style" href="{{ route('allProduct') }}" title="Xem tất cả">
							Xem tất cả
							<div class="icon">
								<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
									style="enable-background:new 0 0 50 50;" xml:space="preserve">
									<g>
										<path
											d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
										</path>
										<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
									</g>
								</svg>
							</div>
						</a>
					</div>
				</div>
				@else
				@php
					$staticPros = collect($categoryhome ?? [])
						->flatMap(function ($cate) {
							return collect(optional($cate)->product ?? []);
						})
						->filter()
						->values();
				@endphp
				@if ($staticPros->count())
				<div class="tab-content current product-featured-grid">
					<div class="row row-fix">
						@foreach ($staticPros->take(10) as $pro)
							@include('layouts.product.home_tab_card', ['pro' => $pro])
						@endforeach
					</div>
					<div style="text-align: center;">
						<a class="button-style" href="{{ route('allProduct') }}" title="Xem tất cả">
							Xem tất cả
							<div class="icon">
								<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
									style="enable-background:new 0 0 50 50;" xml:space="preserve">
									<g>
										<path
											d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
										</path>
										<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
									</g>
								</svg>
							</div>
						</a>
					</div>
				</div>
				@else
				<ul class="tabs tabs-title tab-desktop ajax">
					<li class="tab-link has-content" data-tab="tab-1" data-url="cua-nhom">
						Cửa nhôm
					</li>
					<li class="tab-link has-content" data-tab="tab-2" data-url="vach-kinh">
						Vách kính
					</li>
					<li class="tab-link has-content" data-tab="tab-3" data-url="mat-dung">
						Mặt dựng
					</li>
					<li class="tab-link has-content" data-tab="tab-4" data-url="mai-kinh">
						Mái kính
					</li>
					<li class="tab-link has-content" data-tab="tab-5" data-url="cabin-tam">
						Cabin tắm
					</li>
				</ul>

				<div class="tab-1 tab-content">
					<div class="row row-fix">
						<div class="col-xl-20 col-lg-4 col-sm-5 col-7 col-fix">














							<form action="/cart/add" method="post" class="variants product-action form-nut-grid"
								data-id="product-actions-1074139875" enctype="multipart/form-data">
								<input type="hidden" name="id" value="1168220682" />
								<div class="product-thumbnail">
									<a class="image_thumb scale_hover" href="{{ route('allProduct') }}" title="Cửa nhôm Xingfa mở quay">

										<img width="234" height="234" class="lazyload image1"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/san-pham/epiroc-1.jpg" alt="Cửa nhôm Xingfa mở quay">

										<img width="234" height="234" class="lazyload image2"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/san-pham/epiroc-2.jpg" alt="Cửa nhôm Xingfa mở quay" />



									</a>


									<a href="{{ route('allProduct') }}" class="setWishlist btn-wishlist btn-views" data-wish="cua-nhom-xingfa"
										tabindex="0" title="Thêm vào yêu thích">
										<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M12 6.00019C10.2006 3.90317 7.19377 3.2551 4.93923 5.17534C2.68468 7.09558 2.36727 10.3061 4.13778 12.5772C5.60984 14.4654 10.0648 18.4479 11.5249 19.7369C11.6882 19.8811 11.7699 19.9532 11.8652 19.9815C11.9483 20.0062 12.0393 20.0062 12.1225 19.9815C12.2178 19.9532 12.2994 19.8811 12.4628 19.7369C13.9229 18.4479 18.3778 14.4654 19.8499 12.5772C21.6204 10.3061 21.3417 7.07538 19.0484 5.17534C16.7551 3.2753 13.7994 3.90317 12 6.00019Z"
												stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
										</svg>
									</a>



									<div class="sticker">






									</div>
								</div>

								<div class="product-info">


									<h3 class="product-name"><a class="line-clamp line-clamp-1" href="{{ route('allProduct') }}"
											title="Cửa nhôm Xingfa mở quay">Cửa nhôm Xingfa mở quay</a></h3>
									<div class="price-box">
										<span class="price">Liên hệ</span>
									</div>
									<div class="group-button">

										<button class="btn-cart btn-views" title="Xem chi tiết" type="button"
											onclick="window.location.href='{{ route('allProduct') }}'">
											<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
												<path fill="none"
													d="M3.86376 16.4552C3.00581 13.0234 2.57684 11.3075 3.47767 10.1538C4.3785 9 6.14721 9 9.68462 9H14.3153C17.8527 9 19.6214 9 20.5222 10.1538C21.4231 11.3075 20.9941 13.0234 20.1362 16.4552C19.5905 18.6379 19.3176 19.7292 18.5039 20.3646C17.6901 21 16.5652 21 14.3153 21H9.68462C7.43476 21 6.30983 21 5.49605 20.3646C4.68227 19.7292 4.40943 18.6379 3.86376 16.4552Z"
													stroke-width="1.5"></path>
												<path fill="none"
													d="M19.5 9.5L18.7896 6.89465C18.5157 5.89005 18.3787 5.38775 18.0978 5.00946C17.818 4.63273 17.4378 4.34234 17.0008 4.17152C16.5619 4 16.0413 4 15 4M4.5 9.5L5.2104 6.89465C5.48432 5.89005 5.62128 5.38775 5.90221 5.00946C6.18199 4.63273 6.56216 4.34234 6.99922 4.17152C7.43808 4 7.95872 4 9 4"
													stroke-width="1.5"></path>
												<path
													d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4C15 4.55228 14.5523 5 14 5H10C9.44772 5 9 4.55228 9 4Z"
													stroke-width="1.5"></path>
												<path d="M8 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
												<path d="M16 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
												<path d="M12 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
											</svg>
										</button>

										<a title="Xem nhanh" href="{{ route('allProduct') }}" data-handle="cua-nhom-xingfa" class="btn-views">
											Xem nhanh
										</a>

									</div>
								</div>
							</form>

						</div>
						<div class="col-xl-20 col-lg-4 col-sm-5 col-7 col-fix">














							<form action="/cart/add" method="post" class="variants product-action form-nut-grid"
								data-id="product-actions-1074139822" enctype="multipart/form-data">
								<input type="hidden" name="id" value="1168220595" />
								<div class="product-thumbnail">
									<a class="image_thumb scale_hover" href="{{ route('allProduct') }}" title="Cửa nhôm Xingfa mở trượt">

										<img width="234" height="234" class="lazyload image1"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/san-pham/sandvik-1.jpg" alt="Cửa nhôm Xingfa mở trượt">

										<img width="234" height="234" class="lazyload image2"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/san-pham/sandvik-2.jpg" alt="Cửa nhôm Xingfa mở trượt" />



									</a>


									<a href="{{ route('allProduct') }}" class="setWishlist btn-wishlist btn-views" data-wish="cua-nhom-truot"
										tabindex="0" title="Thêm vào yêu thích">
										<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M12 6.00019C10.2006 3.90317 7.19377 3.2551 4.93923 5.17534C2.68468 7.09558 2.36727 10.3061 4.13778 12.5772C5.60984 14.4654 10.0648 18.4479 11.5249 19.7369C11.6882 19.8811 11.7699 19.9532 11.8652 19.9815C11.9483 20.0062 12.0393 20.0062 12.1225 19.9815C12.2178 19.9532 12.2994 19.8811 12.4628 19.7369C13.9229 18.4479 18.3778 14.4654 19.8499 12.5772C21.6204 10.3061 21.3417 7.07538 19.0484 5.17534C16.7551 3.2753 13.7994 3.90317 12 6.00019Z"
												stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
										</svg>
									</a>



									<div class="sticker">






									</div>
								</div>

								<div class="product-info">


									<h3 class="product-name"><a class="line-clamp line-clamp-1" href="{{ route('allProduct') }}"
											title="Cửa nhôm Xingfa mở trượt">Cửa nhôm Xingfa mở trượt</a></h3>
									<div class="price-box">
										<span class="price">Liên hệ</span>
									</div>
									<div class="group-button">

										<button class="btn-cart btn-views" title="Xem chi tiết" type="button"
											onclick="window.location.href='{{ route('allProduct') }}'">
											<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
												<path fill="none"
													d="M3.86376 16.4552C3.00581 13.0234 2.57684 11.3075 3.47767 10.1538C4.3785 9 6.14721 9 9.68462 9H14.3153C17.8527 9 19.6214 9 20.5222 10.1538C21.4231 11.3075 20.9941 13.0234 20.1362 16.4552C19.5905 18.6379 19.3176 19.7292 18.5039 20.3646C17.6901 21 16.5652 21 14.3153 21H9.68462C7.43476 21 6.30983 21 5.49605 20.3646C4.68227 19.7292 4.40943 18.6379 3.86376 16.4552Z"
													stroke-width="1.5"></path>
												<path fill="none"
													d="M19.5 9.5L18.7896 6.89465C18.5157 5.89005 18.3787 5.38775 18.0978 5.00946C17.818 4.63273 17.4378 4.34234 17.0008 4.17152C16.5619 4 16.0413 4 15 4M4.5 9.5L5.2104 6.89465C5.48432 5.89005 5.62128 5.38775 5.90221 5.00946C6.18199 4.63273 6.56216 4.34234 6.99922 4.17152C7.43808 4 7.95872 4 9 4"
													stroke-width="1.5"></path>
												<path
													d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4C15 4.55228 14.5523 5 14 5H10C9.44772 5 9 4.55228 9 4Z"
													stroke-width="1.5"></path>
												<path d="M8 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
												<path d="M16 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
												<path d="M12 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
											</svg>
										</button>

										<a title="Xem nhanh" href="{{ route('allProduct') }}" data-handle="cua-nhom-truot" class="btn-views">
											Xem nhanh
										</a>

									</div>
								</div>
							</form>

						</div>
						<div class="col-xl-20 col-lg-4 col-sm-5 col-7 col-fix">














							<form action="/cart/add" method="post" class="variants product-action form-nut-grid"
								data-id="product-actions-1074139701" enctype="multipart/form-data">
								<input type="hidden" name="id" value="1168220410" />
								<div class="product-thumbnail">
									<a class="image_thumb scale_hover" href="{{ route('allProduct') }}" title="Cửa nhôm Việt Pháp">

										<img width="234" height="234" class="lazyload image1"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/san-pham/junjin-1.jpg" alt="Cửa nhôm Việt Pháp">

										<img width="234" height="234" class="lazyload image2"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/san-pham/junjin-2.jpg" alt="Cửa nhôm Việt Pháp" />



									</a>


									<a href="{{ route('allProduct') }}" class="setWishlist btn-wishlist btn-views" data-wish="cua-nhom-viet-phap"
										tabindex="0" title="Thêm vào yêu thích">
										<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M12 6.00019C10.2006 3.90317 7.19377 3.2551 4.93923 5.17534C2.68468 7.09558 2.36727 10.3061 4.13778 12.5772C5.60984 14.4654 10.0648 18.4479 11.5249 19.7369C11.6882 19.8811 11.7699 19.9532 11.8652 19.9815C11.9483 20.0062 12.0393 20.0062 12.1225 19.9815C12.2178 19.9532 12.2994 19.8811 12.4628 19.7369C13.9229 18.4479 18.3778 14.4654 19.8499 12.5772C21.6204 10.3061 21.3417 7.07538 19.0484 5.17534C16.7551 3.2753 13.7994 3.90317 12 6.00019Z"
												stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
										</svg>
									</a>



									<div class="sale-off">
										- 23%
									</div>
									<div class="sticker">






									</div>
								</div>

								<div class="product-info">


									<h3 class="product-name"><a class="line-clamp line-clamp-1" href="{{ route('allProduct') }}"
											title="Cửa nhôm Việt Pháp">Cửa nhôm Việt Pháp</a></h3>
									<div class="price-box">

										<span class="price">Liên hệ</span>
										<span class="compare-price"></span>
									</div>
									<div class="group-button">

										<button class="btn-cart btn-views" title="Xem chi tiết" type="button"
											onclick="window.location.href='{{ route('allProduct') }}'">
											<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
												<path fill="none"
													d="M3.86376 16.4552C3.00581 13.0234 2.57684 11.3075 3.47767 10.1538C4.3785 9 6.14721 9 9.68462 9H14.3153C17.8527 9 19.6214 9 20.5222 10.1538C21.4231 11.3075 20.9941 13.0234 20.1362 16.4552C19.5905 18.6379 19.3176 19.7292 18.5039 20.3646C17.6901 21 16.5652 21 14.3153 21H9.68462C7.43476 21 6.30983 21 5.49605 20.3646C4.68227 19.7292 4.40943 18.6379 3.86376 16.4552Z"
													stroke-width="1.5"></path>
												<path fill="none"
													d="M19.5 9.5L18.7896 6.89465C18.5157 5.89005 18.3787 5.38775 18.0978 5.00946C17.818 4.63273 17.4378 4.34234 17.0008 4.17152C16.5619 4 16.0413 4 15 4M4.5 9.5L5.2104 6.89465C5.48432 5.89005 5.62128 5.38775 5.90221 5.00946C6.18199 4.63273 6.56216 4.34234 6.99922 4.17152C7.43808 4 7.95872 4 9 4"
													stroke-width="1.5"></path>
												<path
													d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4C15 4.55228 14.5523 5 14 5H10C9.44772 5 9 4.55228 9 4Z"
													stroke-width="1.5"></path>
												<path d="M8 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
												<path d="M16 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
												<path d="M12 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
											</svg>
										</button>

										<a title="Xem nhanh" href="{{ route('allProduct') }}" data-handle="cua-nhom-viet-phap" class="btn-views">
											Xem nhanh
										</a>

									</div>
								</div>
							</form>

						</div>
						<div class="col-xl-20 col-lg-4 col-sm-5 col-7 col-fix">














							<form action="/cart/add" method="post" class="variants product-action form-nut-grid"
								data-id="product-actions-1074139759" enctype="multipart/form-data">
								<input type="hidden" name="id" value="1168220479" />
								<div class="product-thumbnail">
									<a class="image_thumb scale_hover" href="{{ route('allProduct') }}" title="Cửa nhôm hệ PMA">

										<img width="234" height="234" class="lazyload image1"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/san-pham/everdigm-1.jpg" alt="Cửa nhôm hệ PMA">

										<img width="234" height="234" class="lazyload image2"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/san-pham/everdigm-2.jpg" alt="Cửa nhôm hệ PMA" />



									</a>


									<a href="{{ route('allProduct') }}" class="setWishlist btn-wishlist btn-views" data-wish="cua-nhom-pma"
										tabindex="0" title="Thêm vào yêu thích">
										<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M12 6.00019C10.2006 3.90317 7.19377 3.2551 4.93923 5.17534C2.68468 7.09558 2.36727 10.3061 4.13778 12.5772C5.60984 14.4654 10.0648 18.4479 11.5249 19.7369C11.6882 19.8811 11.7699 19.9532 11.8652 19.9815C11.9483 20.0062 12.0393 20.0062 12.1225 19.9815C12.2178 19.9532 12.2994 19.8811 12.4628 19.7369C13.9229 18.4479 18.3778 14.4654 19.8499 12.5772C21.6204 10.3061 21.3417 7.07538 19.0484 5.17534C16.7551 3.2753 13.7994 3.90317 12 6.00019Z"
												stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
										</svg>
									</a>



									<div class="sticker">






									</div>
								</div>

								<div class="product-info">


									<h3 class="product-name"><a class="line-clamp line-clamp-1" href="{{ route('allProduct') }}"
											title="Cửa nhôm hệ PMA">Cửa nhôm hệ PMA</a></h3>
									<div class="price-box">
										<span class="price">Liên hệ</span>
									</div>
									<div class="group-button">

										<button class="btn-cart btn-views" title="Xem chi tiết" type="button"
											onclick="window.location.href='{{ route('allProduct') }}'">
											<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
												<path fill="none"
													d="M3.86376 16.4552C3.00581 13.0234 2.57684 11.3075 3.47767 10.1538C4.3785 9 6.14721 9 9.68462 9H14.3153C17.8527 9 19.6214 9 20.5222 10.1538C21.4231 11.3075 20.9941 13.0234 20.1362 16.4552C19.5905 18.6379 19.3176 19.7292 18.5039 20.3646C17.6901 21 16.5652 21 14.3153 21H9.68462C7.43476 21 6.30983 21 5.49605 20.3646C4.68227 19.7292 4.40943 18.6379 3.86376 16.4552Z"
													stroke-width="1.5"></path>
												<path fill="none"
													d="M19.5 9.5L18.7896 6.89465C18.5157 5.89005 18.3787 5.38775 18.0978 5.00946C17.818 4.63273 17.4378 4.34234 17.0008 4.17152C16.5619 4 16.0413 4 15 4M4.5 9.5L5.2104 6.89465C5.48432 5.89005 5.62128 5.38775 5.90221 5.00946C6.18199 4.63273 6.56216 4.34234 6.99922 4.17152C7.43808 4 7.95872 4 9 4"
													stroke-width="1.5"></path>
												<path
													d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4C15 4.55228 14.5523 5 14 5H10C9.44772 5 9 4.55228 9 4Z"
													stroke-width="1.5"></path>
												<path d="M8 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
												<path d="M16 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
												<path d="M12 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
											</svg>
										</button>

										<a title="Xem nhanh" href="{{ route('allProduct') }}" data-handle="cua-nhom-pma" class="btn-views">
											Xem nhanh
										</a>

									</div>
								</div>
							</form>

						</div>
						<div class="col-xl-20 col-lg-4 col-sm-5 col-7 col-fix">














							<form action="/cart/add" method="post" class="variants product-action form-nut-grid"
								data-id="product-actions-1074139888" enctype="multipart/form-data">
								<input type="hidden" name="id" value="1168220715" />
								<div class="product-thumbnail">
									<a class="image_thumb scale_hover" href="{{ route('allProduct') }}" title="Phụ kiện cửa nhôm Kinh Bắc">

										<img width="234" height="234" class="lazyload image1"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/san-pham/bigstone-1.jpg" alt="Phụ kiện cửa nhôm Kinh Bắc">

										<img width="234" height="234" class="lazyload image2"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/san-pham/bigstone-2.jpg"
											alt="Phụ kiện cửa nhôm Kinh Bắc" />



									</a>


									<a href="{{ route('allProduct') }}" class="setWishlist btn-wishlist btn-views" data-wish="phu-kien-cua-nhom"
										tabindex="0" title="Thêm vào yêu thích">
										<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M12 6.00019C10.2006 3.90317 7.19377 3.2551 4.93923 5.17534C2.68468 7.09558 2.36727 10.3061 4.13778 12.5772C5.60984 14.4654 10.0648 18.4479 11.5249 19.7369C11.6882 19.8811 11.7699 19.9532 11.8652 19.9815C11.9483 20.0062 12.0393 20.0062 12.1225 19.9815C12.2178 19.9532 12.2994 19.8811 12.4628 19.7369C13.9229 18.4479 18.3778 14.4654 19.8499 12.5772C21.6204 10.3061 21.3417 7.07538 19.0484 5.17534C16.7551 3.2753 13.7994 3.90317 12 6.00019Z"
												stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
										</svg>
									</a>



									<div class="sticker">






									</div>
								</div>

								<div class="product-info">


									<h3 class="product-name"><a class="line-clamp line-clamp-1" href="{{ route('allProduct') }}"
											title="Phụ kiện cửa nhôm Kinh Bắc">Phụ kiện cửa nhôm Kinh Bắc</a></h3>
									<div class="price-box">
										<span class="price">Liên hệ</span>
									</div>
									<div class="group-button">

										<button
											class="tt-btn-addtocart btn-buy btn-cart btn btn-gray left-to btn-cart btn-views add_to_cart_detail btn-views"
											title="Cho vào giỏ hàng">
											<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
												<path fill="none"
													d="M3.86376 16.4552C3.00581 13.0234 2.57684 11.3075 3.47767 10.1538C4.3785 9 6.14721 9 9.68462 9H14.3153C17.8527 9 19.6214 9 20.5222 10.1538C21.4231 11.3075 20.9941 13.0234 20.1362 16.4552C19.5905 18.6379 19.3176 19.7292 18.5039 20.3646C17.6901 21 16.5652 21 14.3153 21H9.68462C7.43476 21 6.30983 21 5.49605 20.3646C4.68227 19.7292 4.40943 18.6379 3.86376 16.4552Z"
													stroke-width="1.5"></path>
												<path fill="none"
													d="M19.5 9.5L18.7896 6.89465C18.5157 5.89005 18.3787 5.38775 18.0978 5.00946C17.818 4.63273 17.4378 4.34234 17.0008 4.17152C16.5619 4 16.0413 4 15 4M4.5 9.5L5.2104 6.89465C5.48432 5.89005 5.62128 5.38775 5.90221 5.00946C6.18199 4.63273 6.56216 4.34234 6.99922 4.17152C7.43808 4 7.95872 4 9 4"
													stroke-width="1.5"></path>
												<path
													d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4C15 4.55228 14.5523 5 14 5H10C9.44772 5 9 4.55228 9 4Z"
													stroke-width="1.5"></path>
												<path d="M8 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
												<path d="M16 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
												<path d="M12 13V17" stroke-width="1.5" stroke-linecap="round"
													stroke-linejoin="round"></path>
											</svg>
										</button>

										<a title="Xem nhanh" href="{{ route('allProduct') }}" data-handle="phu-kien-cua-nhom" class="btn-views">
											Xem nhanh
										</a>

									</div>
								</div>
							</form>

						</div>
					</div>
					<div style="    text-align: center;">
						<a class="button-style" href="{{ route('allProduct') }}" title="Xem tất cả sản phẩm">
							Xem tất cả
							<div class="icon">
								<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
									style="enable-background:new 0 0 50 50;" xml:space="preserve">
									<g>
										<path
											d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
										</path>
										<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
									</g>
								</svg>
							</div>
						</a>
					</div>

				</div>
				<div class="tab-2 tab-content">
					<div style="    text-align: center;">
						<a class="button-style" href="{{ route('allProduct') }}" title="Xem tất cả sản phẩm">
							Xem tất cả
							<div class="icon">
								<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
									style="enable-background:new 0 0 50 50;" xml:space="preserve">
									<g>
										<path
											d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
										</path>
										<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
									</g>
								</svg>
							</div>
						</a>
					</div>

				</div>
				<div class="tab-3 tab-content">
					<div style="    text-align: center;">
						<a class="button-style" href="{{ route('allProduct') }}" title="Xem tất cả sản phẩm">
							Xem tất cả
							<div class="icon">
								<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
									style="enable-background:new 0 0 50 50;" xml:space="preserve">
									<g>
										<path
											d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
										</path>
										<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
									</g>
								</svg>
							</div>
						</a>
					</div>

				</div>
				<div class="tab-4 tab-content">
					<div style="    text-align: center;">
						<a class="button-style" href="{{ route('allProduct') }}" title="Xem tất cả sản phẩm">
							Xem tất cả
							<div class="icon">
								<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
									style="enable-background:new 0 0 50 50;" xml:space="preserve">
									<g>
										<path
											d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
										</path>
										<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
									</g>
								</svg>
							</div>
						</a>
					</div>

				</div>
				<div class="tab-5 tab-content">
					<div style="    text-align: center;">
						<a class="button-style" href="{{ route('allProduct') }}" title="Xem tất cả sản phẩm">
							Xem tất cả
							<div class="icon">
								<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
									style="enable-background:new 0 0 50 50;" xml:space="preserve">
									<g>
										<path
											d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
										</path>
										<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
									</g>
								</svg>
							</div>
						</a>
					</div>

				</div>
				@endif {{-- end staticPros empty fallback markup --}}
				@endif {{-- end homeFeaturedPros --}}
			</div>
		</div>
	</section>
	<section class="section_dichvu section4">
		<div class="dichvu-thumb lazyload" data-src="/frontend/images/backnhomkinh.jpg">
			<div class="dichvu-thumb__overlay" aria-hidden="true"></div>
			<div class="container">
				<div class="title-index p-5">
					<div class="title-name">
						<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">'
							<rect y="11" width="50" height="1"></rect>
							<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
						</svg>
						Danh mục sản phẩm nổi bật
					</div>
					<span class="title-content">Cửa nhôm kính, vách kính, mặt dựng và mái kính gia công theo công trình.
					</span>
				</div>
				@if ($homeFeaturedCats->count())
				<div class="row">
					<div class="col-lg-3 ">
						<ul class="title-dv">
							@foreach ($homeFeaturedCats as $cate)
							@php $cateName = languageName($cate->name); @endphp
							<li data-index="{{ $loop->index }}">
								<span>{{ $cateName }}</span>
							</li>
							@endforeach
						</ul>
						<div class="image d-none d-lg-block">
							<img src="{{ optional($setting)->home_cate_image ?: '/frontend/images/banner1.jpg' }}" alt="Danh mục sản phẩm nổi bật">
						</div>
					</div>
					<div class="col-lg-9 content_section_dichvu">
						@foreach ($homeFeaturedCats as $cate)
						@php
							$cateName = languageName($cate->name);
							$cateUrl = route('allListProCate', ['danhmuc' => $cate->slug]);
							$cateImgs = json_decode($cate->imagehome ?? '[]', true);
							$cateImg = (is_array($cateImgs) && !empty($cateImgs[0]) && is_string($cateImgs[0]))
								? $cateImgs[0]
								: ($cate->avatar ?: '/frontend/images/1.jpg');
							$cateTypes = collect($cate->typeCate ?? []);
						@endphp
						<div class="dv-item" data-index="{{ $loop->index }}">
							<div class="row">
								<div class="col-lg-6 ">
									<div class="image">
										<a href="{{ $cateUrl }}" title="{{ $cateName }}">
											<img src="{{ $cateImg }}" alt="{{ $cateName }}">
										</a>
									</div>
								</div>
								<div class="col-lg-6 ">
									<div class="title-content-dv">
										<a href="{{ $cateUrl }}" title="{{ $cateName }}">{{ $cateName }}</a>
									</div>
									<div class="content-dv">
										<ul>
											@forelse ($cateTypes as $type)
											@php
												$typeName = languageName($type->name);
												$typeUrl = route('allListType', ['danhmuc' => $cate->slug, 'loaidanhmuc' => $type->slug]);
											@endphp
											<li>
												<span></span>
												<a href="{{ $typeUrl }}" title="{{ $typeName }}">{{ $typeName }}</a>
											</li>
											@empty
											<li>
												<span></span>
												Khám phá sản phẩm trong danh mục {{ $cateName }}
											</li>
											@endforelse
										</ul>
									</div>
									<a class="button-style" href="{{ $cateUrl }}" title="Xem danh mục">
										Xem danh mục
										<div class="icon">
											<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
												style="enable-background:new 0 0 50 50;" xml:space="preserve">
												<g>
													<path
														d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
													</path>
													<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
												</g>
											</svg>
										</div>
									</a>
								</div>
							</div>
						</div>
						@endforeach
					</div>
				</div>
				@else
				<div class="row">
					<div class="col-lg-3 ">
						<ul class="title-dv">
							<li data-index="0">
								<span>Cửa nhôm</span>
							</li>
							<li data-index="1">
								<span>Vách kính & mặt dựng</span>
							</li>
							<li data-index="2">
								<span>Mái kính & cabin tắm</span>
							</li>
						</ul>
						<div class="image d-none d-lg-block">
							<img src="/frontend/images/ab2.jpg" alt="">
						</div>
					</div>
					<div class="col-lg-9 content_section_dichvu">


						<div class="dv-item" data-index="0">
							<div class="row">
								<div class="col-lg-6 ">
									<div class="image">
										<img src="/frontend/images/1.jpg" alt="Cửa nhôm VPS">
									</div>
								</div>
								<div class="col-lg-6 ">
									<div class="title-content-dv">
										Cửa nhôm
									</div>
									<div class="content-dv">
										<ul>


											<li> <span></span> Cửa nhôm Xingfa, Việt Pháp, PMA và Kinh Bắc
											</li>

											<li> <span></span> Cửa mở quay, mở trượt, xếp trượt và cửa đi
											</li>

											<li> <span></span> Phụ kiện khóa, bản lề, gioăng chính hãng
											</li>

											<li> <span></span> Đo hiện trạng, thiết kế theo bản vẽ công trình
											</li>

											<li> <span></span> Gia công nhà phố, biệt thự, cao ốc văn phòng
											</li>

											<li> <span></span> Xưởng tại km10 QL3, Nghĩa Lại, Xã Đông Anh, Hà Nội
											</li>

										</ul>
									</div>
								</div>
							</div>
						</div>

						<div class="dv-item" data-index="1">
							<div class="row">
								<div class="col-lg-6 ">
									<div class="image">
										<img src="/frontend/images/1.jpg" alt="Vách kính và mặt dựng">
									</div>
								</div>
								<div class="col-lg-6 ">
									<div class="title-content-dv">
										Vách kính & mặt dựng
									</div>
									<div class="content-dv">
										<ul>


											<li> <span></span> Vách kính cường lực, kính hộp và kính Low-E
											</li>

											<li> <span></span> Mặt dựng nhôm kính, lam nhôm che nắng
											</li>

											<li> <span></span> Lan can kính, vách ngăn văn phòng
											</li>

											<li> <span></span> Thi công an toàn, tiêu chuẩn kỹ thuật rõ ràng
											</li>

											<li> <span></span> Tối ưu cách âm, chống nóng cho mặt tiền
											</li>

											<li> <span></span> Báo giá sau khảo sát hiện trạng
											</li>

											<li> <span></span> Hotline 0979064857 / 097 3852261
											</li>

										</ul>
									</div>
								</div>
							</div>
						</div>

						<div class="dv-item" data-index="2">
							<div class="row">
								<div class="col-lg-6 ">
									<div class="image">
										<img src="/frontend/images/1.jpg" alt="Mái kính và cabin tắm">
									</div>
								</div>
								<div class="col-lg-6 ">
									<div class="title-content-dv">
										Mái kính & cabin tắm
									</div>
									<div class="content-dv">
										<ul>


											<li> <span></span> Mái kính giếng trời, skylight lấy sáng tự nhiên
											</li>

											<li> <span></span> Cabin tắm kính cường lực, phụ kiện inox
											</li>

											<li> <span></span> VPS tư vấn vật liệu phù hợp từng không gian
											</li>

											<li> <span></span> Gia công tại xưởng, lắp đặt tận công trình
											</li>

											<li> <span></span> Bảo hành theo hạng mục trên hợp đồng
											</li>

											<li> <span></span> Hỗ trợ bảo trì, điều chỉnh sau bàn giao
											</li>

											<li> <span></span> Liên hệ báo giá: vps@gmail.com — hotline 0979064857
											</li>

										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				@endif
			</div>
		</div>
	</section>
	<script>
		$(document).ready(function () {
			var $tabs = $(".title-dv li");
			var $contents = $(".dv-item");

			function setActive(index) {
				$tabs.removeClass("active");
				$contents.removeClass("active");

				$tabs.eq(index).addClass("active");
				$contents.eq(index).addClass("active");
			}

			// click tab
			$tabs.on("click", function () {
				var index = $(this).index();
				setActive(index);
			});

			// mặc định active cái đầu tiên
			if ($tabs.length) {
				setActive(0);
			}
		});
	</script>
	<section class="section_why section5">
		<div class="container">
			<div class="title-index p-5">
				<div class="title-name">
					<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">'
						<rect y="11" width="50" height="1"></rect>
						<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
					</svg>
					Vì sao chọn VPS?
				</div>
				<span class="title-content">Chất lượng sản phẩm, năng lực kỹ thuật, sự tận tâm trong dịch vụ
				</span>
			</div>
			<div class="row row-fix">
				@if ($homeWhy->count())
				@foreach ($homeWhy as $why)
				<div class="col-md-6 col-12 col-lg-4 col-fix">
					<div class="item">
						<div class="image">
							<img class="lazyload"
								src="{{ $lazyPng }}"
								data-src="{{ $why->image }}" alt="{{ $why->title }}">
						</div>
						{{-- <div class="icon">
							<img width="80" height="80" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="{{ $why->image }}" alt="{{ $why->title }}">
						</div> --}}
						<div class="text">
							<span class="title">{{ $why->title }}</span>
							<span class="des" style="display: none;">{{ $why->description }}</span>
						</div>
					</div>
				</div>
				@endforeach
				@else
				<div class="col-md-6 col-12 col-lg-4 col-fix">
					<div class="item">
						<div class="image">
							<img class="lazyload"
								src="{{ $lazyPng }}"
								data-src="https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/cd288e7f-aa8e-46e2-fa2e-fc3936959200/public" alt="Tư vấn thiết kế">
						</div>
						<div class="icon">
							<img width="80" height="80" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/why/icon-ma.svg" alt="Tư vấn thiết kế">
						</div>
						<div class="text">
							<span class="title">Tư vấn thiết kế</span>
							<span class="des" style="display: none;">Khảo sát hiện trạng và đưa ra giải pháp nhôm kính hiện đại, tối ưu cho nhà phố, biệt thự và công trình.</span>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-12 col-lg-4 col-fix">
					<div class="item">
						<div class="image">
							<img class="lazyload"
								src="{{ $lazyPng }}"
								data-src="https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/0bfc2f25-fcbe-42f9-2e07-e9cce7701100/public" alt="Gia công tại xưởng">
						</div>
						<div class="icon">
							<img width="80" height="80" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/why/icon-chungtu.svg" alt="Gia công tại xưởng">
						</div>
						<div class="text">
							<span class="title">Gia công tại xưởng</span>
							<span class="des" style="display: none;">Sản xuất gia công cửa, vách kính, mặt dựng theo bản vẽ, kiểm soát chất lượng từng công đoạn.</span>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-12 col-lg-4 col-fix">
					<div class="item">
						<div class="image">
							<img class="lazyload"
								src="{{ $lazyPng }}"
								data-src="https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/efe311d7-d62c-43c2-41ac-3d45a087a400/public" alt="Thi công chuyên nghiệp">
						</div>
						<div class="icon">
							<img width="80" height="80" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/why/icon-doitac.svg" alt="Thi công chuyên nghiệp">
						</div>
						<div class="text">
							<span class="title">Thi công chuyên nghiệp</span>
							<span class="des" style="display: none;">Đội ngũ kỹ thuật lắp đặt cửa nhôm kính, vách kính, mái kính đúng kỹ thuật và đúng tiến độ.</span>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-12 col-lg-4 col-fix">
					<div class="item">
						<div class="image">
							<img class="lazyload"
								src="{{ $lazyPng }}"
								data-src="https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/b4ac4ed2-bc57-4620-9ccf-402f3968c400/public" alt="Vật liệu chuẩn hệ">
						</div>
						<div class="icon">
							<img width="80" height="80" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/why/icon-kho.svg" alt="Vật liệu chuẩn hệ">
						</div>
						<div class="text">
							<span class="title">Vật liệu chuẩn hệ</span>
							<span class="des" style="display: none;">Sử dụng nhôm hệ Xingfa, kính cường lực, gioăng EPDM và phụ kiện đồng bộ cho độ bền công trình.</span>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-12 col-lg-4 col-fix">
					<div class="item">
						<div class="image">
							<img class="lazyload"
								src="{{ $lazyPng }}"
								data-src="https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/6a64bd8b-aec6-4a99-1214-787aabd48200/public" alt="Theo từng công trình">
						</div>
						<div class="icon">
							<img width="80" height="80" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/why/icon-nganh.svg" alt="Theo từng công trình">
						</div>
						<div class="text">
							<span class="title">Theo từng công trình</span>
							<span class="des" style="display: none;">Gia công theo kích thước thực tế, tối ưu lấy sáng, cách âm và thẩm mỹ mặt tiền.</span>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-12 col-lg-4 col-fix">
					<div class="item">
						<div class="image">
							<img class="lazyload"
								src="{{ $lazyPng }}"
								data-src="https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/b67bff80-1dfd-4485-52c4-0d8610b05200/public" alt="Bảo hành đồng hành">
						</div>
						<div class="icon">
							<img width="80" height="80" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/why/icon-daitu.svg" alt="Bảo hành đồng hành">
						</div>
						<div class="text">
							<span class="title">Bảo hành đồng hành</span>
							<span class="des" style="display: none;">Hỗ trợ bảo trì, bảo hành sau thi công, đồng hành cùng chủ đầu tư, doanh nghiệp lâu dài.</span>
						</div>
					</div>
				</div>
				@endif
			</div>
		</div>
	</section>
	<script>

		$('.section_why .item').on('mouseenter', function () {
			$(this).addClass('active');
			$(this).find('.des').stop().slideToggle(200);
		});

		$('.section_why .item').on('mouseleave', function () {
			$(this).removeClass('active');
			$(this).find('.des').stop().slideToggle(200);
		});
	</script>
	<section class="section_4_banner section7">
		<div class="container">
			<div class="title-index">
				<div class="title-name">
					<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">
						<rect y="11" width="50" height="1"></rect>
						<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
					</svg>
					Công trình đã triển khai
				</div>
				<span class="title-content">Dự án của chúng tôi</span>
			</div>
			<div class="project-grid">
				@forelse ($homeProjects as $item)
				@php
					$projectThumb = firstBeforeAfterImage($item->images ?? '') ?: 'images/du-an/lop-mo.jpg';
					$projectUrl = route('duanTieuBieuDetail', ['slug' => $item->slug]);
				@endphp
				<a class="project-card" href="{{ $projectUrl }}" title="{{ $item->name }}">
					<span class="project-card__media">
						<img class="lazyload"
							src="{{ $lazyPng }}"
							data-src="{{ $projectThumb }}" alt="{{ $item->name }}">
					</span>
					<span class="project-card__content">
						<span class="project-card__title">{{ $item->name }}</span>
						<span class="button-style">Xem dự án<span class="icon"><svg xmlns="http://www.w3.org/2000/svg"
									viewBox="0 0 50 50">
									<g>
										<path
											d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
										</path>
										<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7"></polygon>
									</g>
								</svg></span></span>
					</span>
				</a>
				@empty
				@php
					$projectFallbackArrow = '<span class="button-style">Xem dự án<span class="icon"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50"><g><path d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z"></path><polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7"></polygon></g></svg></span></span>';
					$projectFallbacks = [
						['title' => 'Cửa nhôm Xingfa nhà phố Tân Bình', 'img' => 'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/cd288e7f-aa8e-46e2-fa2e-fc3936959200/public'],
						['title' => 'Lan can kính biệt thự Thủ Đức', 'img' => 'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/0bfc2f25-fcbe-42f9-2e07-e9cce7701100/public'],
						['title' => 'Vách kính văn phòng quận 7', 'img' => 'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/efe311d7-d62c-43c2-41ac-3d45a087a400/public'],
						['title' => 'Mặt dựng nhôm kính Stick', 'img' => 'https://imagedelivery.net/XP6SKQ-NzRtLXs1fzgn4HA/b4ac4ed2-bc57-4620-9ccf-402f3968c400/public'],
					];
				@endphp
				@foreach ($projectFallbacks as $fb)
				<a class="project-card" href="{{ route('duanTieuBieu') }}" title="{{ $fb['title'] }}">
					<span class="project-card__media">
						<img class="lazyload"
							src="{{ $lazyPng }}"
							data-src="{{ $fb['img'] }}" alt="{{ $fb['title'] }}">
					</span>
					<span class="project-card__content">
						<span class="project-card__title">{{ $fb['title'] }}</span>
						{!! $projectFallbackArrow !!}
					</span>
				</a>
				@endforeach
				@endforelse
			</div>
		</div>
	</section>
	<section class="section_quytrinh section9">
		<div class="quytrinh-thumb  lazyload" data-src="/frontend/images/banner1.jpg">
			<div class="container ">
				<div class="title-index p-5">
					<div class="title-name">
						<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">'
							<rect y="11" width="50" height="1"></rect>
							<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
						</svg>
						Quy trình làm việc
					</div>
					<span class="title-content">Từ tiếp nhận yêu cầu đến bàn giao và hỗ trợ
					</span>
				</div>
				<div class="row row-fix">
					@if ($homeSteps->count())
					@foreach ($homeSteps as $step)
					@if ($loop->index === 1)
					<div class="col-xl-2 col-fix d-none d-xl-block  margin-0"></div>
					@elseif ($loop->index === 2)
					<div class="col-xl-2 col-fix d-none d-xl-block margin-0"></div>
					<div class="col-xl-2 col-fix d-none d-xl-block margin-0"></div>
					@elseif ($loop->index === 3)
					<div class="col-xl-2 col-fix d-none d-xl-block margin-0"></div>
					@endif
					<div class="col-lg-6 col-xl-4 col-fix margin-0 col{{ $loop->iteration }}">
						<div class="item item{{ $loop->iteration }}">
							<span class="num">{{ $loop->iteration }}</span>
							<div class="icon">
								<img width="80" height="80" class="lazyload"
									src="{{ $lazyPng }}"
									data-src="{{ $step->image }}" alt="{{ $step->title }}">
							</div>
							<div class="des">
								<span class="title">{{ $step->title }}</span>
								{{ $step->description }}
							</div>
						</div>
					</div>
					@endforeach
					@else
					<div class="col-lg-6 col-xl-4 col-fix margin-0 col1">
						<div class="item item1">
							<span class="num">1</span>
							<div class="icon">
								<img width="80" height="80" class="lazyload"
									src="{{ $lazyPng }}"
									data-src="/frontend/images/quytrinh/gui-ma.svg" alt="Khảo sát & tư vấn">
							</div>
							<div class="des">
								<span class="title">Khảo sát & tư vấn</span>
								Khảo sát hiện trạng, tư vấn hệ nhôm kính phù hợp nhà phố, biệt thự và công trình.
							</div>
						</div>
					</div>

					<div class="col-xl-2 col-fix d-none d-xl-block  margin-0"></div>
					<div class="col-lg-6  col-xl-4 col-fix  margin-0  col2">
						<div class="item item2">
							<span class="num">2</span>
							<div class="icon">
								<img width="80" height="80" class="lazyload"
									src="{{ $lazyPng }}"
									data-src="/frontend/images/quytrinh/bao-gia.svg" alt="Thiết kế & báo giá">
							</div>
							<div class="des">
								<span class="title">Thiết kế & báo giá</span>
								Lên phương án, bản vẽ gia công và báo giá rõ ràng theo kích thước thực tế.
							</div>
						</div>
					</div>
					<div class="col-xl-2 col-fix d-none d-xl-block margin-0"></div>
					<div class="col-xl-2 col-fix d-none d-xl-block margin-0"></div>
					<div class="col-lg-6  col-xl-4 col-fix  margin-0  col3">
						<div class="item item3">
							<span class="num">3</span>
							<div class="icon">
								<img width="80" height="80" class="lazyload"
									src="{{ $lazyPng }}"
									data-src="/frontend/images/quytrinh/giao-hang.svg" alt="Gia công tại xưởng">
							</div>
							<div class="des">
								<span class="title">Gia công tại xưởng</span>
								Sản xuất cửa, vách kính, mặt dựng theo bản vẽ, kiểm soát chất lượng từng công đoạn.
							</div>
						</div>
					</div>

					<div class="col-xl-2 col-fix d-none d-xl-block margin-0"></div>
					<div class="col-lg-6 col-xl-4 col-fix  margin-0  col4">
						<div class="item item4">
							<span class="num">4</span>
							<div class="icon">
								<img width="80" height="80" class="lazyload"
									src="{{ $lazyPng }}"
									data-src="/frontend/images/quytrinh/ban-giao.svg" alt="Thi công & bàn giao">
							</div>
							<div class="des">
								<span class="title">Thi công & bàn giao</span>
								Lắp đặt tại công trình đúng kỹ thuật, bàn giao và hỗ trợ bảo hành, bảo trì.
							</div>
						</div>
					</div>
					@endif
				</div>
			</div>
		</div>
	</section>
	<script>
		$(document).ready(function () {
			function setEqualHeight() {
				let maxHeight = 0;
				$('.section_quytrinh .item').css('min-height', 'auto');

				$('.section_quytrinh .item').each(function () {
					let h = $(this).outerHeight();
					if (h > maxHeight) {
						maxHeight = h;
					}
				});

				// set min-height cho tất cả
				$('.section_quytrinh .item').css('min-height', maxHeight + 'px');
			}

			setEqualHeight();

			// nếu có resize (responsive)
			$(window).on('resize', function () {
				setEqualHeight();
			});
		});


	</script>
	
	<section class="section_1_banner section12">
		<div class="thumb-image">
			<img width="1920" height="168" class="lazyload"
				src="{{ $lazyPng }}"
				data-src="/frontend/images/du-an/volvo.jpg" alt="Công trình nhôm kính VPS tại Hà Nội">
			<div class="thumb-text">
				<div class="section_1_banner_title">
					Gửi yêu cầu thiết kế, sản xuất hoặc thi công
				</div>
				<div class="section_1_banner_content">
					Gửi yêu cầu thiết kế, sản xuất hoặc thi công. VPS tư vấn và báo giá.
				</div>
				<div>
					<a class="button-style" href="{{ route('lienHe') }}" title="Liên hệ ngay">
						Liên hệ ngay
						<div class="icon">
							<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
								style="enable-background:new 0 0 50 50;" xml:space="preserve">
								<g>
									<path
										d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
									</path>
									<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
								</g>
							</svg>
						</div>
					</a>

				</div>

			</div>
		</div>
	</section>
	<section class="section_doingu section13">
		<div class="container">
			<div class="title-index p-5">
				<a class="title-name" href="" title="Đội ngũ">
					<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">'
						<rect y="11" width="50" height="1"></rect>
						<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
					</svg>
					Đội ngũ
				</a>
				<span class="title-content">Kinh doanh và kỹ thuật
				</span>
			</div>
			<div class="doingu-swiper swiper_pro swiper-container">
				<div class="swiper-wrapper ">
				@forelse ($homeFounders as $founder)
					<div class="swiper-slide">
						<div class="item-doingu">
							<div class="block-thumb">
								<div class="thumb">
									<img width="1000" height="700" class="lazyload"
										src="{{ $lazyPng }}"
										data-src="{{ $founder->image }}"
										alt="{{ $founder->name }}">
								</div>
							</div>
							<div class="block-content">
								<h3>
									<a class="line-clamp line-clamp-1" href="javascript:void(0)" title="{{ $founder->name }}">{{ $founder->name }}</a>
								</h3>
								<div class="cv">
									{{ $founder->position }}
								</div>
							</div>
						</div>
					</div>
				@empty

					<div class="swiper-slide">































































						<div class="item-doingu">
							<div class="block-thumb">

								<div class="thumb">
									<img width="1000" height="700" class="lazyload"
										src="{{ $lazyPng }}"
										data-src="https://images.pexels.com/photos/26336874/pexels-photo-26336874.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop"
										alt="Nguyễn Văn Hùng">
								</div>


								<div class="doingu-social">
									<div class="icon-share">
										<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M14 6C14 3.79086 15.7909 2 18 2C20.2091 2 22 3.79086 22 6C22 8.20914 20.2091 10 18 10C16.7961 10 15.7164 9.46813 14.9831 8.62655L9.91209 11.1621C9.96969 11.4323 10 11.7126 10 12C10 12.2874 9.96969 12.5678 9.91208 12.838L14.9831 15.3735C14.9831 15.3735 16.7961 14 18 14C20.2091 14 22 15.7909 22 18C22 20.2091 20.2091 22 18 22C15.7909 22 14 20.2091 14 18C14 17.7126 14.0303 17.4322 14.0879 17.162L9.01694 14.6265C8.28363 15.4681 7.20393 16 6 16C3.79086 16 2 14.2091 2 12C2 9.79086 3.79086 8 6 8C7.20395 8 8.28367 8.53191 9.01698 9.37354L14.0879 6.83807C14.0303 6.56781 14 6.28744 14 6Z">
											</path>
										</svg>
									</div>
									<div class="icon-social">
										<ul>

											<li><a href="" title="Điện thoại">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M6.00745 3.40686C7.68752 1.72679 10.5227 1.85451 11.6925 3.95063L12.3415 5.11356C13.1054 6.48238 12.7799 8.20946 11.6616 9.34143C11.6467 9.36184 11.5677 9.47677 11.5579 9.67758C11.5454 9.93391 11.6364 10.5267 12.5548 11.4451C13.4729 12.3632 14.0656 12.4545 14.3221 12.442C14.5231 12.4322 14.6381 12.3533 14.6585 12.3383C15.7905 11.2201 17.5176 10.8945 18.8864 11.6584L20.0493 12.3075C22.1454 13.4773 22.2731 16.3124 20.5931 17.9925C19.6944 18.8911 18.4995 19.6896 17.0953 19.7429C15.0144 19.8218 11.5591 19.2844 8.13735 15.8626C4.71556 12.4408 4.17818 8.98556 4.25706 6.90463C4.3103 5.50044 5.10879 4.30552 6.00745 3.40686ZM10.3827 4.68163C9.78363 3.60828 8.17394 3.36169 7.06811 4.46752C6.29276 5.24287 5.7887 6.09868 5.75599 6.96146C5.6902 8.6968 6.11864 11.7226 9.19801 14.8019C12.2774 17.8813 15.3031 18.3097 17.0385 18.2439C17.9013 18.2112 18.7571 17.7072 19.5324 16.9318C20.6382 15.826 20.3916 14.2163 19.3183 13.6173L18.1554 12.9683C17.432 12.5645 16.4158 12.7023 15.7025 13.4156L15.7023 13.4158C15.6322 13.4858 15.1864 13.9018 14.395 13.9403C13.5847 13.9797 12.604 13.6156 11.4942 12.5058C10.384 11.3956 10.02 10.4146 10.0597 9.60423C10.0985 8.81271 10.5147 8.36711 10.5843 8.29746L10.5844 8.29743C11.2977 7.58411 11.4354 6.56797 11.0317 5.84456L10.3827 4.68163Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Email">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M3.75 5.25L3 6V18L3.75 18.75H20.25L21 18V6L20.25 5.25H3.75ZM4.5 7.6955V17.25H19.5V7.69525L11.9999 14.5136L4.5 7.6955ZM18.3099 6.75H5.68986L11.9999 12.4864L18.3099 6.75Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Facebook">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M2 6C2 3.79086 3.79086 2 6 2H18C20.2091 2 22 3.79086 22 6V18C22 20.2091 20.2091 22 18 22H6C3.79086 22 2 20.2091 2 18V6ZM6 4C4.89543 4 4 4.89543 4 6V18C4 19.1046 4.89543 20 6 20H12V13H11C10.4477 13 10 12.5523 10 12C10 11.4477 10.4477 11 11 11H12V9.5C12 7.567 13.567 6 15.5 6H16.1C16.6523 6 17.1 6.44772 17.1 7C17.1 7.55228 16.6523 8 16.1 8H15.5C14.6716 8 14 8.67157 14 9.5V11H16.1C16.6523 11 17.1 11.4477 17.1 12C17.1 12.5523 16.6523 13 16.1 13H14V20H18C19.1046 20 20 19.1046 20 18V6C20 4.89543 19.1046 4 18 4H6Z">
														</path>
													</svg>
												</a></li>

										</ul>
									</div>
								</div>

							</div>
							<div class="block-content">
								<h3>
									<a class="line-clamp line-clamp-1" href="" title="Nguyễn Văn Hùng">Nguyễn Văn
										Hùng</a>
								</h3>

								<div class="cv">
									Giám đốc
								</div>


							</div>
						</div>
					</div>
					<div class="swiper-slide">































































						<div class="item-doingu">
							<div class="block-thumb">

								<div class="thumb">
									<img width="1000" height="700" class="lazyload"
										src="{{ $lazyPng }}"
										data-src="https://images.pexels.com/photos/26425549/pexels-photo-26425549.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop"
										alt="Trần Thu Hà">
								</div>


								<div class="doingu-social">
									<div class="icon-share">
										<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M14 6C14 3.79086 15.7909 2 18 2C20.2091 2 22 3.79086 22 6C22 8.20914 20.2091 10 18 10C16.7961 10 15.7164 9.46813 14.9831 8.62655L9.91209 11.1621C9.96969 11.4323 10 11.7126 10 12C10 12.2874 9.96969 12.5678 9.91208 12.838L14.9831 15.3735C14.9831 15.3735 16.7961 14 18 14C20.2091 14 22 15.7909 22 18C22 20.2091 20.2091 22 18 22C15.7909 22 14 20.2091 14 18C14 17.7126 14.0303 17.4322 14.0879 17.162L9.01694 14.6265C8.28363 15.4681 7.20393 16 6 16C3.79086 16 2 14.2091 2 12C2 9.79086 3.79086 8 6 8C7.20395 8 8.28367 8.53191 9.01698 9.37354L14.0879 6.83807C14.0303 6.56781 14 6.28744 14 6Z">
											</path>
										</svg>
									</div>
									<div class="icon-social">
										<ul>

											<li><a href="" title="Điện thoại">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M6.00745 3.40686C7.68752 1.72679 10.5227 1.85451 11.6925 3.95063L12.3415 5.11356C13.1054 6.48238 12.7799 8.20946 11.6616 9.34143C11.6467 9.36184 11.5677 9.47677 11.5579 9.67758C11.5454 9.93391 11.6364 10.5267 12.5548 11.4451C13.4729 12.3632 14.0656 12.4545 14.3221 12.442C14.5231 12.4322 14.6381 12.3533 14.6585 12.3383C15.7905 11.2201 17.5176 10.8945 18.8864 11.6584L20.0493 12.3075C22.1454 13.4773 22.2731 16.3124 20.5931 17.9925C19.6944 18.8911 18.4995 19.6896 17.0953 19.7429C15.0144 19.8218 11.5591 19.2844 8.13735 15.8626C4.71556 12.4408 4.17818 8.98556 4.25706 6.90463C4.3103 5.50044 5.10879 4.30552 6.00745 3.40686ZM10.3827 4.68163C9.78363 3.60828 8.17394 3.36169 7.06811 4.46752C6.29276 5.24287 5.7887 6.09868 5.75599 6.96146C5.6902 8.6968 6.11864 11.7226 9.19801 14.8019C12.2774 17.8813 15.3031 18.3097 17.0385 18.2439C17.9013 18.2112 18.7571 17.7072 19.5324 16.9318C20.6382 15.826 20.3916 14.2163 19.3183 13.6173L18.1554 12.9683C17.432 12.5645 16.4158 12.7023 15.7025 13.4156L15.7023 13.4158C15.6322 13.4858 15.1864 13.9018 14.395 13.9403C13.5847 13.9797 12.604 13.6156 11.4942 12.5058C10.384 11.3956 10.02 10.4146 10.0597 9.60423C10.0985 8.81271 10.5147 8.36711 10.5843 8.29746L10.5844 8.29743C11.2977 7.58411 11.4354 6.56797 11.0317 5.84456L10.3827 4.68163Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Email">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M3.75 5.25L3 6V18L3.75 18.75H20.25L21 18V6L20.25 5.25H3.75ZM4.5 7.6955V17.25H19.5V7.69525L11.9999 14.5136L4.5 7.6955ZM18.3099 6.75H5.68986L11.9999 12.4864L18.3099 6.75Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Facebook">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M2 6C2 3.79086 3.79086 2 6 2H18C20.2091 2 22 3.79086 22 6V18C22 20.2091 20.2091 22 18 22H6C3.79086 22 2 20.2091 2 18V6ZM6 4C4.89543 4 4 4.89543 4 6V18C4 19.1046 4.89543 20 6 20H12V13H11C10.4477 13 10 12.5523 10 12C10 11.4477 10.4477 11 11 11H12V9.5C12 7.567 13.567 6 15.5 6H16.1C16.6523 6 17.1 6.44772 17.1 7C17.1 7.55228 16.6523 8 16.1 8H15.5C14.6716 8 14 8.67157 14 9.5V11H16.1C16.6523 11 17.1 11.4477 17.1 12C17.1 12.5523 16.6523 13 16.1 13H14V20H18C19.1046 20 20 19.1046 20 18V6C20 4.89543 19.1046 4 18 4H6Z">
														</path>
													</svg>
												</a></li>

										</ul>
									</div>
								</div>

							</div>
							<div class="block-content">
								<h3>
									<a class="line-clamp line-clamp-1" href="" title="Trần Thu Hà">Trần Thu Hà</a>
								</h3>

								<div class="cv">
									Phụ trách thiết kế cửa nhôm
								</div>


							</div>
						</div>
					</div>
					<div class="swiper-slide">































































						<div class="item-doingu">
							<div class="block-thumb">

								<div class="thumb">
									<img width="1000" height="700" class="lazyload"
										src="{{ $lazyPng }}"
										data-src="https://images.pexels.com/photos/26524772/pexels-photo-26524772.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop"
										alt="Hoàng Đức Long">
								</div>


								<div class="doingu-social">
									<div class="icon-share">
										<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M14 6C14 3.79086 15.7909 2 18 2C20.2091 2 22 3.79086 22 6C22 8.20914 20.2091 10 18 10C16.7961 10 15.7164 9.46813 14.9831 8.62655L9.91209 11.1621C9.96969 11.4323 10 11.7126 10 12C10 12.2874 9.96969 12.5678 9.91208 12.838L14.9831 15.3735C14.9831 15.3735 16.7961 14 18 14C20.2091 14 22 15.7909 22 18C22 20.2091 20.2091 22 18 22C15.7909 22 14 20.2091 14 18C14 17.7126 14.0303 17.4322 14.0879 17.162L9.01694 14.6265C8.28363 15.4681 7.20393 16 6 16C3.79086 16 2 14.2091 2 12C2 9.79086 3.79086 8 6 8C7.20395 8 8.28367 8.53191 9.01698 9.37354L14.0879 6.83807C14.0303 6.56781 14 6.28744 14 6Z">
											</path>
										</svg>
									</div>
									<div class="icon-social">
										<ul>

											<li><a href="" title="Điện thoại">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M6.00745 3.40686C7.68752 1.72679 10.5227 1.85451 11.6925 3.95063L12.3415 5.11356C13.1054 6.48238 12.7799 8.20946 11.6616 9.34143C11.6467 9.36184 11.5677 9.47677 11.5579 9.67758C11.5454 9.93391 11.6364 10.5267 12.5548 11.4451C13.4729 12.3632 14.0656 12.4545 14.3221 12.442C14.5231 12.4322 14.6381 12.3533 14.6585 12.3383C15.7905 11.2201 17.5176 10.8945 18.8864 11.6584L20.0493 12.3075C22.1454 13.4773 22.2731 16.3124 20.5931 17.9925C19.6944 18.8911 18.4995 19.6896 17.0953 19.7429C15.0144 19.8218 11.5591 19.2844 8.13735 15.8626C4.71556 12.4408 4.17818 8.98556 4.25706 6.90463C4.3103 5.50044 5.10879 4.30552 6.00745 3.40686ZM10.3827 4.68163C9.78363 3.60828 8.17394 3.36169 7.06811 4.46752C6.29276 5.24287 5.7887 6.09868 5.75599 6.96146C5.6902 8.6968 6.11864 11.7226 9.19801 14.8019C12.2774 17.8813 15.3031 18.3097 17.0385 18.2439C17.9013 18.2112 18.7571 17.7072 19.5324 16.9318C20.6382 15.826 20.3916 14.2163 19.3183 13.6173L18.1554 12.9683C17.432 12.5645 16.4158 12.7023 15.7025 13.4156L15.7023 13.4158C15.6322 13.4858 15.1864 13.9018 14.395 13.9403C13.5847 13.9797 12.604 13.6156 11.4942 12.5058C10.384 11.3956 10.02 10.4146 10.0597 9.60423C10.0985 8.81271 10.5147 8.36711 10.5843 8.29746L10.5844 8.29743C11.2977 7.58411 11.4354 6.56797 11.0317 5.84456L10.3827 4.68163Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Email">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M3.75 5.25L3 6V18L3.75 18.75H20.25L21 18V6L20.25 5.25H3.75ZM4.5 7.6955V17.25H19.5V7.69525L11.9999 14.5136L4.5 7.6955ZM18.3099 6.75H5.68986L11.9999 12.4864L18.3099 6.75Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Facebook">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M2 6C2 3.79086 3.79086 2 6 2H18C20.2091 2 22 3.79086 22 6V18C22 20.2091 20.2091 22 18 22H6C3.79086 22 2 20.2091 2 18V6ZM6 4C4.89543 4 4 4.89543 4 6V18C4 19.1046 4.89543 20 6 20H12V13H11C10.4477 13 10 12.5523 10 12C10 11.4477 10.4477 11 11 11H12V9.5C12 7.567 13.567 6 15.5 6H16.1C16.6523 6 17.1 6.44772 17.1 7C17.1 7.55228 16.6523 8 16.1 8H15.5C14.6716 8 14 8.67157 14 9.5V11H16.1C16.6523 11 17.1 11.4477 17.1 12C17.1 12.5523 16.6523 13 16.1 13H14V20H18C19.1046 20 20 19.1046 20 18V6C20 4.89543 19.1046 4 18 4H6Z">
														</path>
													</svg>
												</a></li>

										</ul>
									</div>
								</div>

							</div>
							<div class="block-content">
								<h3>
									<a class="line-clamp line-clamp-1" href="" title="Hoàng Đức Long">Hoàng Đức Long</a>
								</h3>

								<div class="cv">
									Phụ trách vách kính & mặt dựng
								</div>


							</div>
						</div>
					</div>
					<div class="swiper-slide">































































						<div class="item-doingu">
							<div class="block-thumb">

								<div class="thumb">
									<img width="1000" height="700" class="lazyload"
										src="{{ $lazyPng }}"
										data-src="https://images.pexels.com/photos/26425564/pexels-photo-26425564.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop"
										alt="Phạm Thị Lan">
								</div>


								<div class="doingu-social">
									<div class="icon-share">
										<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M14 6C14 3.79086 15.7909 2 18 2C20.2091 2 22 3.79086 22 6C22 8.20914 20.2091 10 18 10C16.7961 10 15.7164 9.46813 14.9831 8.62655L9.91209 11.1621C9.96969 11.4323 10 11.7126 10 12C10 12.2874 9.96969 12.5678 9.91208 12.838L14.9831 15.3735C14.9831 15.3735 16.7961 14 18 14C20.2091 14 22 15.7909 22 18C22 20.2091 20.2091 22 18 22C15.7909 22 14 20.2091 14 18C14 17.7126 14.0303 17.4322 14.0879 17.162L9.01694 14.6265C8.28363 15.4681 7.20393 16 6 16C3.79086 16 2 14.2091 2 12C2 9.79086 3.79086 8 6 8C7.20395 8 8.28367 8.53191 9.01698 9.37354L14.0879 6.83807C14.0303 6.56781 14 6.28744 14 6Z">
											</path>
										</svg>
									</div>
									<div class="icon-social">
										<ul>

											<li><a href="" title="Điện thoại">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M6.00745 3.40686C7.68752 1.72679 10.5227 1.85451 11.6925 3.95063L12.3415 5.11356C13.1054 6.48238 12.7799 8.20946 11.6616 9.34143C11.6467 9.36184 11.5677 9.47677 11.5579 9.67758C11.5454 9.93391 11.6364 10.5267 12.5548 11.4451C13.4729 12.3632 14.0656 12.4545 14.3221 12.442C14.5231 12.4322 14.6381 12.3533 14.6585 12.3383C15.7905 11.2201 17.5176 10.8945 18.8864 11.6584L20.0493 12.3075C22.1454 13.4773 22.2731 16.3124 20.5931 17.9925C19.6944 18.8911 18.4995 19.6896 17.0953 19.7429C15.0144 19.8218 11.5591 19.2844 8.13735 15.8626C4.71556 12.4408 4.17818 8.98556 4.25706 6.90463C4.3103 5.50044 5.10879 4.30552 6.00745 3.40686ZM10.3827 4.68163C9.78363 3.60828 8.17394 3.36169 7.06811 4.46752C6.29276 5.24287 5.7887 6.09868 5.75599 6.96146C5.6902 8.6968 6.11864 11.7226 9.19801 14.8019C12.2774 17.8813 15.3031 18.3097 17.0385 18.2439C17.9013 18.2112 18.7571 17.7072 19.5324 16.9318C20.6382 15.826 20.3916 14.2163 19.3183 13.6173L18.1554 12.9683C17.432 12.5645 16.4158 12.7023 15.7025 13.4156L15.7023 13.4158C15.6322 13.4858 15.1864 13.9018 14.395 13.9403C13.5847 13.9797 12.604 13.6156 11.4942 12.5058C10.384 11.3956 10.02 10.4146 10.0597 9.60423C10.0985 8.81271 10.5147 8.36711 10.5843 8.29746L10.5844 8.29743C11.2977 7.58411 11.4354 6.56797 11.0317 5.84456L10.3827 4.68163Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Email">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M3.75 5.25L3 6V18L3.75 18.75H20.25L21 18V6L20.25 5.25H3.75ZM4.5 7.6955V17.25H19.5V7.69525L11.9999 14.5136L4.5 7.6955ZM18.3099 6.75H5.68986L11.9999 12.4864L18.3099 6.75Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Facebook">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M2 6C2 3.79086 3.79086 2 6 2H18C20.2091 2 22 3.79086 22 6V18C22 20.2091 20.2091 22 18 22H6C3.79086 22 2 20.2091 2 18V6ZM6 4C4.89543 4 4 4.89543 4 6V18C4 19.1046 4.89543 20 6 20H12V13H11C10.4477 13 10 12.5523 10 12C10 11.4477 10.4477 11 11 11H12V9.5C12 7.567 13.567 6 15.5 6H16.1C16.6523 6 17.1 6.44772 17.1 7C17.1 7.55228 16.6523 8 16.1 8H15.5C14.6716 8 14 8.67157 14 9.5V11H16.1C16.6523 11 17.1 11.4477 17.1 12C17.1 12.5523 16.6523 13 16.1 13H14V20H18C19.1046 20 20 19.1046 20 18V6C20 4.89543 19.1046 4 18 4H6Z">
														</path>
													</svg>
												</a></li>

										</ul>
									</div>
								</div>

							</div>
							<div class="block-content">
								<h3>
									<a class="line-clamp line-clamp-1" href="" title="Phạm Thị Lan">Phạm Thị Lan</a>
								</h3>

								<div class="cv">
									Kinh doanh dự án nhôm kính
								</div>


							</div>
						</div>
					</div>
					<div class="swiper-slide">































































						<div class="item-doingu">
							<div class="block-thumb">

								<div class="thumb">
									<img width="1000" height="700" class="lazyload"
										src="{{ $lazyPng }}"
										data-src="https://images.pexels.com/photos/5646547/pexels-photo-5646547.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop"
										alt="Đỗ Quang Huy">
								</div>


								<div class="doingu-social">
									<div class="icon-share">
										<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M14 6C14 3.79086 15.7909 2 18 2C20.2091 2 22 3.79086 22 6C22 8.20914 20.2091 10 18 10C16.7961 10 15.7164 9.46813 14.9831 8.62655L9.91209 11.1621C9.96969 11.4323 10 11.7126 10 12C10 12.2874 9.96969 12.5678 9.91208 12.838L14.9831 15.3735C14.9831 15.3735 16.7961 14 18 14C20.2091 14 22 15.7909 22 18C22 20.2091 20.2091 22 18 22C15.7909 22 14 20.2091 14 18C14 17.7126 14.0303 17.4322 14.0879 17.162L9.01694 14.6265C8.28363 15.4681 7.20393 16 6 16C3.79086 16 2 14.2091 2 12C2 9.79086 3.79086 8 6 8C7.20395 8 8.28367 8.53191 9.01698 9.37354L14.0879 6.83807C14.0303 6.56781 14 6.28744 14 6Z">
											</path>
										</svg>
									</div>
									<div class="icon-social">
										<ul>

											<li><a href="" title="Điện thoại">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M6.00745 3.40686C7.68752 1.72679 10.5227 1.85451 11.6925 3.95063L12.3415 5.11356C13.1054 6.48238 12.7799 8.20946 11.6616 9.34143C11.6467 9.36184 11.5677 9.47677 11.5579 9.67758C11.5454 9.93391 11.6364 10.5267 12.5548 11.4451C13.4729 12.3632 14.0656 12.4545 14.3221 12.442C14.5231 12.4322 14.6381 12.3533 14.6585 12.3383C15.7905 11.2201 17.5176 10.8945 18.8864 11.6584L20.0493 12.3075C22.1454 13.4773 22.2731 16.3124 20.5931 17.9925C19.6944 18.8911 18.4995 19.6896 17.0953 19.7429C15.0144 19.8218 11.5591 19.2844 8.13735 15.8626C4.71556 12.4408 4.17818 8.98556 4.25706 6.90463C4.3103 5.50044 5.10879 4.30552 6.00745 3.40686ZM10.3827 4.68163C9.78363 3.60828 8.17394 3.36169 7.06811 4.46752C6.29276 5.24287 5.7887 6.09868 5.75599 6.96146C5.6902 8.6968 6.11864 11.7226 9.19801 14.8019C12.2774 17.8813 15.3031 18.3097 17.0385 18.2439C17.9013 18.2112 18.7571 17.7072 19.5324 16.9318C20.6382 15.826 20.3916 14.2163 19.3183 13.6173L18.1554 12.9683C17.432 12.5645 16.4158 12.7023 15.7025 13.4156L15.7023 13.4158C15.6322 13.4858 15.1864 13.9018 14.395 13.9403C13.5847 13.9797 12.604 13.6156 11.4942 12.5058C10.384 11.3956 10.02 10.4146 10.0597 9.60423C10.0985 8.81271 10.5147 8.36711 10.5843 8.29746L10.5844 8.29743C11.2977 7.58411 11.4354 6.56797 11.0317 5.84456L10.3827 4.68163Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Email">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M3.75 5.25L3 6V18L3.75 18.75H20.25L21 18V6L20.25 5.25H3.75ZM4.5 7.6955V17.25H19.5V7.69525L11.9999 14.5136L4.5 7.6955ZM18.3099 6.75H5.68986L11.9999 12.4864L18.3099 6.75Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Facebook">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M2 6C2 3.79086 3.79086 2 6 2H18C20.2091 2 22 3.79086 22 6V18C22 20.2091 20.2091 22 18 22H6C3.79086 22 2 20.2091 2 18V6ZM6 4C4.89543 4 4 4.89543 4 6V18C4 19.1046 4.89543 20 6 20H12V13H11C10.4477 13 10 12.5523 10 12C10 11.4477 10.4477 11 11 11H12V9.5C12 7.567 13.567 6 15.5 6H16.1C16.6523 6 17.1 6.44772 17.1 7C17.1 7.55228 16.6523 8 16.1 8H15.5C14.6716 8 14 8.67157 14 9.5V11H16.1C16.6523 11 17.1 11.4477 17.1 12C17.1 12.5523 16.6523 13 16.1 13H14V20H18C19.1046 20 20 19.1046 20 18V6C20 4.89543 19.1046 4 18 4H6Z">
														</path>
													</svg>
												</a></li>

										</ul>
									</div>
								</div>

							</div>
							<div class="block-content">
								<h3>
									<a class="line-clamp line-clamp-1" href="" title="Đỗ Quang Huy">Đỗ Quang Huy</a>
								</h3>

								<div class="cv">
									Kỹ thuật thi công lắp đặt
								</div>


							</div>
						</div>
					</div>
					<div class="swiper-slide">































































						<div class="item-doingu">
							<div class="block-thumb">

								<div class="thumb">
									<img width="1000" height="700" class="lazyload"
										src="{{ $lazyPng }}"
										data-src="https://images.pexels.com/photos/25884720/pexels-photo-25884720.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop"
										alt="Ngô Đức Thắng">
								</div>


								<div class="doingu-social">
									<div class="icon-share">
										<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M14 6C14 3.79086 15.7909 2 18 2C20.2091 2 22 3.79086 22 6C22 8.20914 20.2091 10 18 10C16.7961 10 15.7164 9.46813 14.9831 8.62655L9.91209 11.1621C9.96969 11.4323 10 11.7126 10 12C10 12.2874 9.96969 12.5678 9.91208 12.838L14.9831 15.3735C14.9831 15.3735 16.7961 14 18 14C20.2091 14 22 15.7909 22 18C22 20.2091 20.2091 22 18 22C15.7909 22 14 20.2091 14 18C14 17.7126 14.0303 17.4322 14.0879 17.162L9.01694 14.6265C8.28363 15.4681 7.20393 16 6 16C3.79086 16 2 14.2091 2 12C2 9.79086 3.79086 8 6 8C7.20395 8 8.28367 8.53191 9.01698 9.37354L14.0879 6.83807C14.0303 6.56781 14 6.28744 14 6Z">
											</path>
										</svg>
									</div>
									<div class="icon-social">
										<ul>

											<li><a href="" title="Điện thoại">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M6.00745 3.40686C7.68752 1.72679 10.5227 1.85451 11.6925 3.95063L12.3415 5.11356C13.1054 6.48238 12.7799 8.20946 11.6616 9.34143C11.6467 9.36184 11.5677 9.47677 11.5579 9.67758C11.5454 9.93391 11.6364 10.5267 12.5548 11.4451C13.4729 12.3632 14.0656 12.4545 14.3221 12.442C14.5231 12.4322 14.6381 12.3533 14.6585 12.3383C15.7905 11.2201 17.5176 10.8945 18.8864 11.6584L20.0493 12.3075C22.1454 13.4773 22.2731 16.3124 20.5931 17.9925C19.6944 18.8911 18.4995 19.6896 17.0953 19.7429C15.0144 19.8218 11.5591 19.2844 8.13735 15.8626C4.71556 12.4408 4.17818 8.98556 4.25706 6.90463C4.3103 5.50044 5.10879 4.30552 6.00745 3.40686ZM10.3827 4.68163C9.78363 3.60828 8.17394 3.36169 7.06811 4.46752C6.29276 5.24287 5.7887 6.09868 5.75599 6.96146C5.6902 8.6968 6.11864 11.7226 9.19801 14.8019C12.2774 17.8813 15.3031 18.3097 17.0385 18.2439C17.9013 18.2112 18.7571 17.7072 19.5324 16.9318C20.6382 15.826 20.3916 14.2163 19.3183 13.6173L18.1554 12.9683C17.432 12.5645 16.4158 12.7023 15.7025 13.4156L15.7023 13.4158C15.6322 13.4858 15.1864 13.9018 14.395 13.9403C13.5847 13.9797 12.604 13.6156 11.4942 12.5058C10.384 11.3956 10.02 10.4146 10.0597 9.60423C10.0985 8.81271 10.5147 8.36711 10.5843 8.29746L10.5844 8.29743C11.2977 7.58411 11.4354 6.56797 11.0317 5.84456L10.3827 4.68163Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Email">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M3.75 5.25L3 6V18L3.75 18.75H20.25L21 18V6L20.25 5.25H3.75ZM4.5 7.6955V17.25H19.5V7.69525L11.9999 14.5136L4.5 7.6955ZM18.3099 6.75H5.68986L11.9999 12.4864L18.3099 6.75Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Facebook">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M2 6C2 3.79086 3.79086 2 6 2H18C20.2091 2 22 3.79086 22 6V18C22 20.2091 20.2091 22 18 22H6C3.79086 22 2 20.2091 2 18V6ZM6 4C4.89543 4 4 4.89543 4 6V18C4 19.1046 4.89543 20 6 20H12V13H11C10.4477 13 10 12.5523 10 12C10 11.4477 10.4477 11 11 11H12V9.5C12 7.567 13.567 6 15.5 6H16.1C16.6523 6 17.1 6.44772 17.1 7C17.1 7.55228 16.6523 8 16.1 8H15.5C14.6716 8 14 8.67157 14 9.5V11H16.1C16.6523 11 17.1 11.4477 17.1 12C17.1 12.5523 16.6523 13 16.1 13H14V20H18C19.1046 20 20 19.1046 20 18V6C20 4.89543 19.1046 4 18 4H6Z">
														</path>
													</svg>
												</a></li>

										</ul>
									</div>
								</div>

							</div>
							<div class="block-content">
								<h3>
									<a class="line-clamp line-clamp-1" href="" title="Ngô Đức Thắng">Ngô Đức Thắng</a>
								</h3>

								<div class="cv">
									Phụ trách kho và chứng từ
								</div>


							</div>
						</div>
					</div>
					<div class="swiper-slide">































































						<div class="item-doingu">
							<div class="block-thumb">

								<div class="thumb">
									<img width="1000" height="700" class="lazyload"
										src="{{ $lazyPng }}"
										data-src="https://images.pexels.com/photos/26953810/pexels-photo-26953810.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop"
										alt="Vũ Mai Chi">
								</div>


								<div class="doingu-social">
									<div class="icon-share">
										<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M14 6C14 3.79086 15.7909 2 18 2C20.2091 2 22 3.79086 22 6C22 8.20914 20.2091 10 18 10C16.7961 10 15.7164 9.46813 14.9831 8.62655L9.91209 11.1621C9.96969 11.4323 10 11.7126 10 12C10 12.2874 9.96969 12.5678 9.91208 12.838L14.9831 15.3735C14.9831 15.3735 16.7961 14 18 14C20.2091 14 22 15.7909 22 18C22 20.2091 20.2091 22 18 22C15.7909 22 14 20.2091 14 18C14 17.7126 14.0303 17.4322 14.0879 17.162L9.01694 14.6265C8.28363 15.4681 7.20393 16 6 16C3.79086 16 2 14.2091 2 12C2 9.79086 3.79086 8 6 8C7.20395 8 8.28367 8.53191 9.01698 9.37354L14.0879 6.83807C14.0303 6.56781 14 6.28744 14 6Z">
											</path>
										</svg>
									</div>
									<div class="icon-social">
										<ul>

											<li><a href="" title="Điện thoại">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M6.00745 3.40686C7.68752 1.72679 10.5227 1.85451 11.6925 3.95063L12.3415 5.11356C13.1054 6.48238 12.7799 8.20946 11.6616 9.34143C11.6467 9.36184 11.5677 9.47677 11.5579 9.67758C11.5454 9.93391 11.6364 10.5267 12.5548 11.4451C13.4729 12.3632 14.0656 12.4545 14.3221 12.442C14.5231 12.4322 14.6381 12.3533 14.6585 12.3383C15.7905 11.2201 17.5176 10.8945 18.8864 11.6584L20.0493 12.3075C22.1454 13.4773 22.2731 16.3124 20.5931 17.9925C19.6944 18.8911 18.4995 19.6896 17.0953 19.7429C15.0144 19.8218 11.5591 19.2844 8.13735 15.8626C4.71556 12.4408 4.17818 8.98556 4.25706 6.90463C4.3103 5.50044 5.10879 4.30552 6.00745 3.40686ZM10.3827 4.68163C9.78363 3.60828 8.17394 3.36169 7.06811 4.46752C6.29276 5.24287 5.7887 6.09868 5.75599 6.96146C5.6902 8.6968 6.11864 11.7226 9.19801 14.8019C12.2774 17.8813 15.3031 18.3097 17.0385 18.2439C17.9013 18.2112 18.7571 17.7072 19.5324 16.9318C20.6382 15.826 20.3916 14.2163 19.3183 13.6173L18.1554 12.9683C17.432 12.5645 16.4158 12.7023 15.7025 13.4156L15.7023 13.4158C15.6322 13.4858 15.1864 13.9018 14.395 13.9403C13.5847 13.9797 12.604 13.6156 11.4942 12.5058C10.384 11.3956 10.02 10.4146 10.0597 9.60423C10.0985 8.81271 10.5147 8.36711 10.5843 8.29746L10.5844 8.29743C11.2977 7.58411 11.4354 6.56797 11.0317 5.84456L10.3827 4.68163Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Email">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M3.75 5.25L3 6V18L3.75 18.75H20.25L21 18V6L20.25 5.25H3.75ZM4.5 7.6955V17.25H19.5V7.69525L11.9999 14.5136L4.5 7.6955ZM18.3099 6.75H5.68986L11.9999 12.4864L18.3099 6.75Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Facebook">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M2 6C2 3.79086 3.79086 2 6 2H18C20.2091 2 22 3.79086 22 6V18C22 20.2091 20.2091 22 18 22H6C3.79086 22 2 20.2091 2 18V6ZM6 4C4.89543 4 4 4.89543 4 6V18C4 19.1046 4.89543 20 6 20H12V13H11C10.4477 13 10 12.5523 10 12C10 11.4477 10.4477 11 11 11H12V9.5C12 7.567 13.567 6 15.5 6H16.1C16.6523 6 17.1 6.44772 17.1 7C17.1 7.55228 16.6523 8 16.1 8H15.5C14.6716 8 14 8.67157 14 9.5V11H16.1C16.6523 11 17.1 11.4477 17.1 12C17.1 12.5523 16.6523 13 16.1 13H14V20H18C19.1046 20 20 19.1046 20 18V6C20 4.89543 19.1046 4 18 4H6Z">
														</path>
													</svg>
												</a></li>

										</ul>
									</div>
								</div>

							</div>
							<div class="block-content">
								<h3>
									<a class="line-clamp line-clamp-1" href="" title="Vũ Mai Chi">Vũ Mai Chi</a>
								</h3>

								<div class="cv">
									Chăm sóc khách hàng
								</div>


							</div>
						</div>
					</div>
					<div class="swiper-slide">































































						<div class="item-doingu">
							<div class="block-thumb">

								<div class="thumb">
									<img width="1000" height="700" class="lazyload"
										src="{{ $lazyPng }}"
										data-src="https://images.pexels.com/photos/25884444/pexels-photo-25884444.jpeg?auto=compress&cs=tinysrgb&w=900&h=1280&fit=crop"
										alt="Bùi Anh Dũng">
								</div>


								<div class="doingu-social">
									<div class="icon-share">
										<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
											<path fill-rule="evenodd" clip-rule="evenodd"
												d="M14 6C14 3.79086 15.7909 2 18 2C20.2091 2 22 3.79086 22 6C22 8.20914 20.2091 10 18 10C16.7961 10 15.7164 9.46813 14.9831 8.62655L9.91209 11.1621C9.96969 11.4323 10 11.7126 10 12C10 12.2874 9.96969 12.5678 9.91208 12.838L14.9831 15.3735C14.9831 15.3735 16.7961 14 18 14C20.2091 14 22 15.7909 22 18C22 20.2091 20.2091 22 18 22C15.7909 22 14 20.2091 14 18C14 17.7126 14.0303 17.4322 14.0879 17.162L9.01694 14.6265C8.28363 15.4681 7.20393 16 6 16C3.79086 16 2 14.2091 2 12C2 9.79086 3.79086 8 6 8C7.20395 8 8.28367 8.53191 9.01698 9.37354L14.0879 6.83807C14.0303 6.56781 14 6.28744 14 6Z">
											</path>
										</svg>
									</div>
									<div class="icon-social">
										<ul>

											<li><a href="" title="Điện thoại">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M6.00745 3.40686C7.68752 1.72679 10.5227 1.85451 11.6925 3.95063L12.3415 5.11356C13.1054 6.48238 12.7799 8.20946 11.6616 9.34143C11.6467 9.36184 11.5677 9.47677 11.5579 9.67758C11.5454 9.93391 11.6364 10.5267 12.5548 11.4451C13.4729 12.3632 14.0656 12.4545 14.3221 12.442C14.5231 12.4322 14.6381 12.3533 14.6585 12.3383C15.7905 11.2201 17.5176 10.8945 18.8864 11.6584L20.0493 12.3075C22.1454 13.4773 22.2731 16.3124 20.5931 17.9925C19.6944 18.8911 18.4995 19.6896 17.0953 19.7429C15.0144 19.8218 11.5591 19.2844 8.13735 15.8626C4.71556 12.4408 4.17818 8.98556 4.25706 6.90463C4.3103 5.50044 5.10879 4.30552 6.00745 3.40686ZM10.3827 4.68163C9.78363 3.60828 8.17394 3.36169 7.06811 4.46752C6.29276 5.24287 5.7887 6.09868 5.75599 6.96146C5.6902 8.6968 6.11864 11.7226 9.19801 14.8019C12.2774 17.8813 15.3031 18.3097 17.0385 18.2439C17.9013 18.2112 18.7571 17.7072 19.5324 16.9318C20.6382 15.826 20.3916 14.2163 19.3183 13.6173L18.1554 12.9683C17.432 12.5645 16.4158 12.7023 15.7025 13.4156L15.7023 13.4158C15.6322 13.4858 15.1864 13.9018 14.395 13.9403C13.5847 13.9797 12.604 13.6156 11.4942 12.5058C10.384 11.3956 10.02 10.4146 10.0597 9.60423C10.0985 8.81271 10.5147 8.36711 10.5843 8.29746L10.5844 8.29743C11.2977 7.58411 11.4354 6.56797 11.0317 5.84456L10.3827 4.68163Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Email">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M3.75 5.25L3 6V18L3.75 18.75H20.25L21 18V6L20.25 5.25H3.75ZM4.5 7.6955V17.25H19.5V7.69525L11.9999 14.5136L4.5 7.6955ZM18.3099 6.75H5.68986L11.9999 12.4864L18.3099 6.75Z">
														</path>
													</svg>
												</a></li>


											<li><a href="" title="Facebook">
													<svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
														<path fill-rule="evenodd" clip-rule="evenodd"
															d="M2 6C2 3.79086 3.79086 2 6 2H18C20.2091 2 22 3.79086 22 6V18C22 20.2091 20.2091 22 18 22H6C3.79086 22 2 20.2091 2 18V6ZM6 4C4.89543 4 4 4.89543 4 6V18C4 19.1046 4.89543 20 6 20H12V13H11C10.4477 13 10 12.5523 10 12C10 11.4477 10.4477 11 11 11H12V9.5C12 7.567 13.567 6 15.5 6H16.1C16.6523 6 17.1 6.44772 17.1 7C17.1 7.55228 16.6523 8 16.1 8H15.5C14.6716 8 14 8.67157 14 9.5V11H16.1C16.6523 11 17.1 11.4477 17.1 12C17.1 12.5523 16.6523 13 16.1 13H14V20H18C19.1046 20 20 19.1046 20 18V6C20 4.89543 19.1046 4 18 4H6Z">
														</path>
													</svg>
												</a></li>

										</ul>
									</div>
								</div>

							</div>
							<div class="block-content">
								<h3>
									<a class="line-clamp line-clamp-1" href="" title="Bùi Anh Dũng">Bùi Anh Dũng</a>
								</h3>

								<div class="cv">
									Tư vấn vật tư nhôm kính
								</div>


							</div>
						</div>
					</div>

				</div>
				@endforelse
				<div class="swiper-button-next"></div>
				<div class="swiper-button-prev"></div>
			</div>
			<div style="    text-align: center;">
				<a class="button-style" href="{{ route('aboutUs') }}" title="Xem đội ngũ VPS">
					Xem tất cả
					<div class="icon">
						<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
							style="enable-background:new 0 0 50 50;" xml:space="preserve">
							<g>
								<path
									d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
								</path>
								<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
							</g>
						</svg>
					</div>
				</a>
			</div>
		</div>
	</section>
	<script>
		var swiper_doingu = new Swiper('.doingu-swiper', {
			slidesPerView: 3,
			loop: false,
			grabCursor: true,
			spaceBetween: 30,
			roundLengths: true,
			slideToClickedSlide: false,
			autoplay: false,
			navigation: {
				nextEl: '.doingu-swiper .swiper-button-next',
				prevEl: '.doingu-swiper .swiper-button-prev',
			},
			breakpoints: {
				300: {
					slidesPerView: 1,
					spaceBetween: 20
				},
				500: {
					slidesPerView: 1,
					spaceBetween: 20
				},
				640: {
					slidesPerView: 1,
					spaceBetween: 20
				},
				768: {
					slidesPerView: 2,
					spaceBetween: 20
				},
				991: {
					slidesPerView: 3,
					spaceBetween: 20
				},
				1200: {
					slidesPerView: 4,
					spaceBetween: 20
				}
			}
		});
	</script>
	<section class="section_review section14">
		<div class="container">


			<div class="row row-fix">
				<div class=" col-xl-4 d-none d-xl-block col-fix">
					<img width="800" height="800" class="lazyload image-review"
						src="{{ $lazyPng }}"
						data-src="/frontend/images/kysunhoimkinhvps.jpg" alt="Đánh giá từ khách hàng">
				</div>
				<div class="col-12 col-xl-8 col-fix">
					<div class="title-index p-5">
						<div class="title-name">
							<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">'
								<rect y="11" width="50" height="1"></rect>
								<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
							</svg>
							Đánh giá từ khách hàng
						</div>
						<span class="title-content">Sự tin tưởng của khách hàng là sự nỗ lực không ngừng của chúng tôi
						</span>
					</div>
					<div class="review-swiper swiper-container">
						<div class="swiper-wrapper">
							@forelse ($homeReviews as $review)
							@php
								$reviewName = languageName($review->name);
								$reviewPos = languageName($review->position);
								$reviewText = languageName($review->content);
							@endphp
							<div class="swiper-slide">
								<div class="review-thumb">
									<div class="review-info">
										<div class="info-image">
											<img width="120" height="120" class="lazyload"
												src="{{ $lazyPng }}"
												data-src="{{ $review->avatar }}"
												alt="{{ $reviewName }}">
										</div>
										<div class="info-content">
											<div class="content-name">{{ $reviewName }}</div>
											<div class="content-type">{{ $reviewPos }}</div>
											<span class="star-rating" style="--rating: 5"></span>
										</div>
									</div>
									<div class="review-content">{{ $reviewText }}</div>
								</div>
							</div>
							@empty
							@php
								$reviewFallbacks = [
									[
										'name' => 'Nguyễn Minh Tuấn',
										'position' => 'Chủ nhà phố Tân Bình',
										'content' => 'VPS tư vấn hệ Xingfa rõ ràng, gia công đúng kích thước. Cửa đi và cửa sổ lắp đẹp, kín gió, đúng tiến độ bàn giao.',
										'avatar' => 'https://images.pexels.com/photos/2379004/pexels-photo-2379004.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
									],
									[
										'name' => 'Trần Thu Trang',
										'position' => 'Chủ biệt thự Thủ Đức',
										'content' => 'Lan can kính và cầu thang làm chắc chắn, thẩm mỹ. Đội thi công gọn gàng, hỗ trợ chỉnh sửa chi tiết sau lắp rất tận tâm.',
										'avatar' => 'https://images.pexels.com/photos/774909/pexels-photo-774909.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
									],
									[
										'name' => 'Lê Quốc Huy',
										'position' => 'Quản lý văn phòng quận 7',
										'content' => 'Vách kính văn phòng và cửa thủy lực hoàn thiện nhanh. Không gian sáng, cách âm tốt, báo giá minh bạch từ đầu.',
										'avatar' => 'https://images.pexels.com/photos/220453/pexels-photo-220453.jpeg?auto=compress&cs=tinysrgb&w=240&h=240&fit=crop',
									],
								];
							@endphp
							@foreach ($reviewFallbacks as $fb)
							<div class="swiper-slide">
								<div class="review-thumb">
									<div class="review-info">
										<div class="info-image">
											<img width="120" height="120" class="lazyload"
												src="{{ $lazyPng }}"
												data-src="{{ $fb['avatar'] }}"
												alt="{{ $fb['name'] }}">
										</div>
										<div class="info-content">
											<div class="content-name">{{ $fb['name'] }}</div>
											<div class="content-type">{{ $fb['position'] }}</div>
											<span class="star-rating" style="--rating: 5"></span>
										</div>
									</div>
									<div class="review-content">{{ $fb['content'] }}</div>
								</div>
							</div>
							@endforeach
							@endforelse
						</div>
						<div class="swiper-button-next">
						</div>
						<div class="swiper-button-prev">
						</div>
					</div>
				</div>
			</div>

		</div>
	</section>
	<script>
		var swiperreview = new Swiper('.review-swiper', {
			slidesPerView: 1,
			loop: false,
			grabCursor: true,
			spaceBetween: 0,
			roundLengths: true,
			slideToClickedSlide: false,
			autoplay: false,
			navigation: {
				nextEl: '.review-swiper .swiper-button-next',
				prevEl: '.review-swiper .swiper-button-prev',
			},


		});
	</script>
	<section class="section_faq section15">
		<div class="container">
			<div class="row ">
				<div class="col-lg-6 col-xl-5" style="    text-align: center;">
					<img width="620" height="880" class="lazyload"
						src="{{ $lazyPng }}"
						data-src="/frontend/images/ab2.jpg" alt="Tư vấn thiết kế nhôm kính VPS">
				</div>
				<div class="col-lg-6 col-xl-7">
					<div class="title-index p-5">
						<div class="title-name">
							<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">'
								<rect y="11" width="50" height="1"></rect>
								<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
							</svg>
							Câu hỏi thường gặp
						</div>
						<span class="title-content">Báo giá, thời gian thi công, vật liệu và bảo hành
						</span>
					</div>

					@if ($homeFaqItems->count())
					<ul class="faq">
						@foreach ($homeFaqItems as $faq)
						<li>
							<h3>
								{{ $faq->question }}
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
									<path
										d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z" />
								</svg>
							</h3>
							<div class="content-faq" style="display:none">
								{!! $faq->answer !!}
							</div>
						</li>
						@endforeach
					</ul>
					@else
					@php
						$faqFallbacks = [
							['q' => 'VPS cung cấp những sản phẩm nhôm kính nào?', 'a' => 'VPS tư vấn, gia công và thi công cửa nhôm kính, cửa kính cường lực, vách kính, mặt dựng nhôm kính, lan can cầu thang kính và mái kính giếng trời theo công trình.'],
							['q' => 'Làm sao để nhận báo giá?', 'a' => 'Gửi kích thước, bản vẽ hoặc ảnh hiện trạng qua form liên hệ, Zalo hoặc hotline. VPS khảo sát khi cần và báo giá rõ ràng theo từng hạng mục.'],
							['q' => 'Thời gian gia công và thi công khoảng bao lâu?', 'a' => 'Tùy quy mô công trình. Cửa, vách nhà phố thường hoàn thiện trong vài ngày đến 1–2 tuần sau khi chốt bản vẽ. Mặt dựng và hạng mục lớn có tiến độ riêng trong báo giá.'],
							['q' => 'VPS dùng hệ nhôm và kính nào?', 'a' => 'Chúng tôi gia công theo hệ nhôm phổ biến như Xingfa, kính cường lực, kính hộp và kính Low-E tùy nhu cầu cách âm, chống nóng và thẩm mỹ mặt tiền.'],
							['q' => 'Có hỗ trợ khảo sát và lắp đặt tận nơi không?', 'a' => 'Có. VPS khảo sát hiện trạng, gia công tại xưởng và thi công lắp đặt tại công trình, bàn giao đúng kỹ thuật kèm hướng dẫn sử dụng, bảo hành.'],
							['q' => 'Chính sách bảo hành như thế nào?', 'a' => 'Sản phẩm được bảo hành theo hạng mục đã thỏa thuận trên hợp đồng/báo giá. VPS hỗ trợ bảo trì, điều chỉnh sau bàn giao khi khách hàng có nhu cầu.'],
						];
					@endphp
					<ul class="faq">
						@foreach ($faqFallbacks as $faq)
						<li>
							<h3>
								{{ $faq['q'] }}
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
									<path
										d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z" />
								</svg>
							</h3>
							<div class="content-faq" style="display:none">
								<p>{{ $faq['a'] }}</p>
							</div>
						</li>
						@endforeach
					</ul>
					@endif
				</div>
			</div>
		</div>
	</section>
	<script>
		$('.faq li h3').on('click', function (e) {
			e.preventDefault(); var $this = $(this);
			$this.parents('li').find('.content-faq').slideToggle();
			$this.parents('li').toggleClass('active');
			return false;
		});
	</script>
	<section class="section_blog section16 section_blog1">
		<div class="container">
			<div class="title-index p-5">
				<a class="title-name" href="{{ route('allListBlog') }}" title="Tin tức mới nhất">
					<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">'
						<rect y="11" width="50" height="1"></rect>
						<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
					</svg>
					Tin tức mới nhất
				</a>
				<span class="title-content">Tin tức và hoạt động mới nhất tại VPS
				</span>
			</div>
			@if ($homeNews->count())
			<div class="row row-fix">
				@foreach ($homeNews as $news)
				@php
					$newsTitle = languageName($news->title);
					$newsDesc = languageName($news->description);
					$newsUrl = route('detailBlog', ['slug' => $news->slug]);
					$newsDate = optional($news->created_at)->format('d/m/Y');
				@endphp
				<div class="col-12 col-lg-6 col-fix">
					<div class="item-blog">
						<div class=" row row-fix     align-items-center">
							<div class=" col-12 col-md-6 col-fix margin-0">
								<div class="block-thumb">
									<a class="thumb" href="{{ $newsUrl }}" title="{{ $newsTitle }}">
										<img width="1000" height="700" class="lazyload"
											src="{{ $lazyPng }}"
											data-src="{{ $news->image }}"
											alt="{{ $newsTitle }}">
										<div class="time-post">
											{{ $newsDate }}
										</div>
									</a>
								</div>
							</div>
							<div class=" col-12 col-md-6 col-fix  margin-0">
								<div class="block-content">
									<h3>
										<a class="line-clamp line-clamp-2" href="{{ $newsUrl }}" title="{{ $newsTitle }}">{{ $newsTitle }}</a>
									</h3>
									<div class="content line-clamp line-clamp-3">
										{{ $newsDesc }}
									</div>
									<div class="button-more-style">
										<a href="{{ $newsUrl }}" title="Đọc tiếp">Đọc tiếp
											<span class="icon">
												<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M7 12H17M17 12L13 8M17 12L13 16" stroke-width="2"
														stroke-linecap="round" stroke-linejoin="round"></path>
												</svg>
											</span>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				@endforeach
			</div>
			@else
			<div class="row row-fix">
				<div class="col-12 col-lg-6 col-fix">
					<div class="item-blog">
						<div class=" row row-fix     align-items-center">
							<div class=" col-12 col-md-6 col-fix margin-0">
								<div class="block-thumb">

									<a class="thumb" href="{{ route('duanTieuBieu') }}" title="Hoàn thiện cửa nhôm Xingfa biệt thự Đông Anh">
										<img width="1000" height="700" class="lazyload"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/du-an/lop-kho.jpg"
											alt="Hoàn thiện cửa nhôm Xingfa biệt thự Đông Anh">
										<div class="time-post">
											27/07/2025
										</div>
										<ul class="info-post">
											<li>
												<svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
													fill="#000000">
													<path fill="#000000"
														d="M512 512a192 192 0 1 0 0-384 192 192 0 0 0 0 384zm0 64a256 256 0 1 1 0-512 256 256 0 0 1 0 512zm320 320v-96a96 96 0 0 0-96-96H288a96 96 0 0 0-96 96v96a32 32 0 1 1-64 0v-96a160 160 0 0 1 160-160h448a160 160 0 0 1 160 160v96a32 32 0 1 1-64 0z">
													</path>
												</svg>
												VPS
											</li>
											<li>
												<svg viewBox="0 -0.5 25 25" fill="none"
													xmlns="http://www.w3.org/2000/svg">
													<path
														d="M9.0001 8.517C8.58589 8.517 8.2501 8.85279 8.2501 9.267C8.2501 9.68121 8.58589 10.017 9.0001 10.017V8.517ZM16.0001 10.017C16.4143 10.017 16.7501 9.68121 16.7501 9.267C16.7501 8.85279 16.4143 8.517 16.0001 8.517V10.017ZM9.8751 11.076C9.46089 11.076 9.1251 11.4118 9.1251 11.826C9.1251 12.2402 9.46089 12.576 9.8751 12.576V11.076ZM15.1251 12.576C15.5393 12.576 15.8751 12.2402 15.8751 11.826C15.8751 11.4118 15.5393 11.076 15.1251 11.076V12.576ZM9.1631 5V4.24998L9.15763 4.25002L9.1631 5ZM15.8381 5L15.8438 4.25H15.8381V5ZM19.5001 8.717L18.7501 8.71149V8.717H19.5001ZM19.5001 13.23H18.7501L18.7501 13.2355L19.5001 13.23ZM18.4384 15.8472L17.9042 15.3207L17.9042 15.3207L18.4384 15.8472ZM15.8371 16.947V17.697L15.8426 17.697L15.8371 16.947ZM9.1631 16.947V16.197C9.03469 16.197 8.90843 16.23 8.79641 16.2928L9.1631 16.947ZM5.5001 19H4.7501C4.7501 19.2662 4.89125 19.5125 5.12097 19.6471C5.35068 19.7817 5.63454 19.7844 5.86679 19.6542L5.5001 19ZM5.5001 8.717H6.25012L6.25008 8.71149L5.5001 8.717ZM6.56175 6.09984L6.02756 5.5734H6.02756L6.56175 6.09984ZM9.0001 10.017H16.0001V8.517H9.0001V10.017ZM9.8751 12.576H15.1251V11.076H9.8751V12.576ZM9.1631 5.75H15.8381V4.25H9.1631V5.75ZM15.8324 5.74998C17.4559 5.76225 18.762 7.08806 18.7501 8.71149L20.2501 8.72251C20.2681 6.2708 18.2955 4.26856 15.8438 4.25002L15.8324 5.74998ZM18.7501 8.717V13.23H20.2501V8.717H18.7501ZM18.7501 13.2355C18.7558 14.0153 18.4516 14.7653 17.9042 15.3207L18.9726 16.3736C19.7992 15.5348 20.2587 14.4021 20.2501 13.2245L18.7501 13.2355ZM17.9042 15.3207C17.3569 15.8761 16.6114 16.1913 15.8316 16.197L15.8426 17.697C17.0201 17.6884 18.1461 17.2124 18.9726 16.3736L17.9042 15.3207ZM15.8371 16.197H9.1631V17.697H15.8371V16.197ZM8.79641 16.2928L5.13341 18.3458L5.86679 19.6542L9.52979 17.6012L8.79641 16.2928ZM6.2501 19V8.717H4.7501V19H6.2501ZM6.25008 8.71149C6.24435 7.93175 6.54862 7.18167 7.09595 6.62627L6.02756 5.5734C5.20098 6.41216 4.74147 7.54494 4.75012 8.72251L6.25008 8.71149ZM7.09595 6.62627C7.64328 6.07088 8.38882 5.75566 9.16857 5.74998L9.15763 4.25002C7.98006 4.2586 6.85413 4.73464 6.02756 5.5734L7.09595 6.62627Z"
														fill="#000000"></path>
												</svg>
												0 bình luận
											</li>
										</ul>
									</a>

								</div>

							</div>
							<div class=" col-12 col-md-6 col-fix  margin-0">
								<div class="block-content">
									<h3>
										<a class="line-clamp line-clamp-2" href="{{ route('duanTieuBieu') }}"
											title="Hoàn thiện cửa nhôm Xingfa biệt thự Đông Anh">Hoàn thiện cửa nhôm Xingfa
											biệt thự Đông Anh</a>
									</h3>
									<div class="content line-clamp line-clamp-3">
										VPS bàn giao bộ cửa nhôm Xingfa mở quay, phụ kiện đồng bộ cho biệt thự tại Đông Anh, Hà Nội.
									</div>
									<div class="button-more-style">
										<a href="{{ route('duanTieuBieu') }}" title="Đọc tiếp">Đọc tiếp
											<span class="icon">
												<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M7 12H17M17 12L13 8M17 12L13 16" stroke-width="2"
														stroke-linecap="round" stroke-linejoin="round"></path>
												</svg>
											</span>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-6 col-fix">
					<div class="item-blog">
						<div class=" row row-fix     align-items-center">
							<div class=" col-12 col-md-6 col-fix margin-0">
								<div class="block-thumb">

									<a class="thumb" href="{{ route('duanTieuBieu') }}"
										title="Thi công vách kính văn phòng tại Hà Nội">
										<img width="1000" height="700" class="lazyload"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/du-an/lop-mo.jpg"
											alt="Thi công vách kính văn phòng tại Hà Nội">
										<div class="time-post">
											20/07/2025
										</div>
										<ul class="info-post">
											<li>
												<svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
													fill="#000000">
													<path fill="#000000"
														d="M512 512a192 192 0 1 0 0-384 192 192 0 0 0 0 384zm0 64a256 256 0 1 1 0-512 256 256 0 0 1 0 512zm320 320v-96a96 96 0 0 0-96-96H288a96 96 0 0 0-96 96v96a32 32 0 1 1-64 0v-96a160 160 0 0 1 160-160h448a160 160 0 0 1 160 160v96a32 32 0 1 1-64 0z">
													</path>
												</svg>
												VPS
											</li>
											<li>
												<svg viewBox="0 -0.5 25 25" fill="none"
													xmlns="http://www.w3.org/2000/svg">
													<path
														d="M9.0001 8.517C8.58589 8.517 8.2501 8.85279 8.2501 9.267C8.2501 9.68121 8.58589 10.017 9.0001 10.017V8.517ZM16.0001 10.017C16.4143 10.017 16.7501 9.68121 16.7501 9.267C16.7501 8.85279 16.4143 8.517 16.0001 8.517V10.017ZM9.8751 11.076C9.46089 11.076 9.1251 11.4118 9.1251 11.826C9.1251 12.2402 9.46089 12.576 9.8751 12.576V11.076ZM15.1251 12.576C15.5393 12.576 15.8751 12.2402 15.8751 11.826C15.8751 11.4118 15.5393 11.076 15.1251 11.076V12.576ZM9.1631 5V4.24998L9.15763 4.25002L9.1631 5ZM15.8381 5L15.8438 4.25H15.8381V5ZM19.5001 8.717L18.7501 8.71149V8.717H19.5001ZM19.5001 13.23H18.7501L18.7501 13.2355L19.5001 13.23ZM18.4384 15.8472L17.9042 15.3207L17.9042 15.3207L18.4384 15.8472ZM15.8371 16.947V17.697L15.8426 17.697L15.8371 16.947ZM9.1631 16.947V16.197C9.03469 16.197 8.90843 16.23 8.79641 16.2928L9.1631 16.947ZM5.5001 19H4.7501C4.7501 19.2662 4.89125 19.5125 5.12097 19.6471C5.35068 19.7817 5.63454 19.7844 5.86679 19.6542L5.5001 19ZM5.5001 8.717H6.25012L6.25008 8.71149L5.5001 8.717ZM6.56175 6.09984L6.02756 5.5734H6.02756L6.56175 6.09984ZM9.0001 10.017H16.0001V8.517H9.0001V10.017ZM9.8751 12.576H15.1251V11.076H9.8751V12.576ZM9.1631 5.75H15.8381V4.25H9.1631V5.75ZM15.8324 5.74998C17.4559 5.76225 18.762 7.08806 18.7501 8.71149L20.2501 8.72251C20.2681 6.2708 18.2955 4.26856 15.8438 4.25002L15.8324 5.74998ZM18.7501 8.717V13.23H20.2501V8.717H18.7501ZM18.7501 13.2355C18.7558 14.0153 18.4516 14.7653 17.9042 15.3207L18.9726 16.3736C19.7992 15.5348 20.2587 14.4021 20.2501 13.2245L18.7501 13.2355ZM17.9042 15.3207C17.3569 15.8761 16.6114 16.1913 15.8316 16.197L15.8426 17.697C17.0201 17.6884 18.1461 17.2124 18.9726 16.3736L17.9042 15.3207ZM15.8371 16.197H9.1631V17.697H15.8371V16.197ZM8.79641 16.2928L5.13341 18.3458L5.86679 19.6542L9.52979 17.6012L8.79641 16.2928ZM6.2501 19V8.717H4.7501V19H6.2501ZM6.25008 8.71149C6.24435 7.93175 6.54862 7.18167 7.09595 6.62627L6.02756 5.5734C5.20098 6.41216 4.74147 7.54494 4.75012 8.72251L6.25008 8.71149ZM7.09595 6.62627C7.64328 6.07088 8.38882 5.75566 9.16857 5.74998L9.15763 4.25002C7.98006 4.2586 6.85413 4.73464 6.02756 5.5734L7.09595 6.62627Z"
														fill="#000000"></path>
												</svg>
												0 bình luận
											</li>
										</ul>
									</a>

								</div>

							</div>
							<div class=" col-12 col-md-6 col-fix  margin-0">
								<div class="block-content">
									<h3>
										<a class="line-clamp line-clamp-2" href="{{ route('duanTieuBieu') }}"
											title="Thi công vách kính văn phòng tại Hà Nội">Thi công vách kính
											văn phòng tại Hà Nội</a>
									</h3>
									<div class="content line-clamp line-clamp-3">
										Lắp vách kính cường lực, khung nhôm cho tầng làm việc — đảm bảo ánh sáng và cách âm theo thiết kế.
									</div>
									<div class="button-more-style">
										<a href="{{ route('duanTieuBieu') }}" title="Đọc tiếp">Đọc tiếp
											<span class="icon">
												<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M7 12H17M17 12L13 8M17 12L13 16" stroke-width="2"
														stroke-linecap="round" stroke-linejoin="round"></path>
												</svg>
											</span>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-6 col-fix">
					<div class="item-blog">
						<div class=" row row-fix     align-items-center">
							<div class=" col-12 col-md-6 col-fix margin-0">
								<div class="block-thumb">

									<a class="thumb" href="{{ route('duanTieuBieu') }}" title="Lắp mái kính giếng trời nhà phố">
										<img width="1000" height="700" class="lazyload"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/du-an/lop-cang.jpg"
											alt="Lắp mái kính giếng trời nhà phố">
										<div class="time-post">
											13/06/2025
										</div>
										<ul class="info-post">
											<li>
												<svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
													fill="#000000">
													<path fill="#000000"
														d="M512 512a192 192 0 1 0 0-384 192 192 0 0 0 0 384zm0 64a256 256 0 1 1 0-512 256 256 0 0 1 0 512zm320 320v-96a96 96 0 0 0-96-96H288a96 96 0 0 0-96 96v96a32 32 0 1 1-64 0v-96a160 160 0 0 1 160-160h448a160 160 0 0 1 160 160v96a32 32 0 1 1-64 0z">
													</path>
												</svg>
												VPS
											</li>
											<li>
												<svg viewBox="0 -0.5 25 25" fill="none"
													xmlns="http://www.w3.org/2000/svg">
													<path
														d="M9.0001 8.517C8.58589 8.517 8.2501 8.85279 8.2501 9.267C8.2501 9.68121 8.58589 10.017 9.0001 10.017V8.517ZM16.0001 10.017C16.4143 10.017 16.7501 9.68121 16.7501 9.267C16.7501 8.85279 16.4143 8.517 16.0001 8.517V10.017ZM9.8751 11.076C9.46089 11.076 9.1251 11.4118 9.1251 11.826C9.1251 12.2402 9.46089 12.576 9.8751 12.576V11.076ZM15.1251 12.576C15.5393 12.576 15.8751 12.2402 15.8751 11.826C15.8751 11.4118 15.5393 11.076 15.1251 11.076V12.576ZM9.1631 5V4.24998L9.15763 4.25002L9.1631 5ZM15.8381 5L15.8438 4.25H15.8381V5ZM19.5001 8.717L18.7501 8.71149V8.717H19.5001ZM19.5001 13.23H18.7501L18.7501 13.2355L19.5001 13.23ZM18.4384 15.8472L17.9042 15.3207L17.9042 15.3207L18.4384 15.8472ZM15.8371 16.947V17.697L15.8426 17.697L15.8371 16.947ZM9.1631 16.947V16.197C9.03469 16.197 8.90843 16.23 8.79641 16.2928L9.1631 16.947ZM5.5001 19H4.7501C4.7501 19.2662 4.89125 19.5125 5.12097 19.6471C5.35068 19.7817 5.63454 19.7844 5.86679 19.6542L5.5001 19ZM5.5001 8.717H6.25012L6.25008 8.71149L5.5001 8.717ZM6.56175 6.09984L6.02756 5.5734H6.02756L6.56175 6.09984ZM9.0001 10.017H16.0001V8.517H9.0001V10.017ZM9.8751 12.576H15.1251V11.076H9.8751V12.576ZM9.1631 5.75H15.8381V4.25H9.1631V5.75ZM15.8324 5.74998C17.4559 5.76225 18.762 7.08806 18.7501 8.71149L20.2501 8.72251C20.2681 6.2708 18.2955 4.26856 15.8438 4.25002L15.8324 5.74998ZM18.7501 8.717V13.23H20.2501V8.717H18.7501ZM18.7501 13.2355C18.7558 14.0153 18.4516 14.7653 17.9042 15.3207L18.9726 16.3736C19.7992 15.5348 20.2587 14.4021 20.2501 13.2245L18.7501 13.2355ZM17.9042 15.3207C17.3569 15.8761 16.6114 16.1913 15.8316 16.197L15.8426 17.697C17.0201 17.6884 18.1461 17.2124 18.9726 16.3736L17.9042 15.3207ZM15.8371 16.197H9.1631V17.697H15.8371V16.197ZM8.79641 16.2928L5.13341 18.3458L5.86679 19.6542L9.52979 17.6012L8.79641 16.2928ZM6.2501 19V8.717H4.7501V19H6.2501ZM6.25008 8.71149C6.24435 7.93175 6.54862 7.18167 7.09595 6.62627L6.02756 5.5734C5.20098 6.41216 4.74147 7.54494 4.75012 8.72251L6.25008 8.71149ZM7.09595 6.62627C7.64328 6.07088 8.38882 5.75566 9.16857 5.74998L9.15763 4.25002C7.98006 4.2586 6.85413 4.73464 6.02756 5.5734L7.09595 6.62627Z"
														fill="#000000"></path>
												</svg>
												0 bình luận
											</li>
										</ul>
									</a>

								</div>

							</div>
							<div class=" col-12 col-md-6 col-fix  margin-0">
								<div class="block-content">
									<h3>
										<a class="line-clamp line-clamp-2" href="{{ route('duanTieuBieu') }}"
											title="Lắp mái kính giếng trời nhà phố">Lắp mái kính
											giếng trời nhà phố</a>
									</h3>
									<div class="content line-clamp line-clamp-3">
										Thi công mái kính lấy sáng, khung nhôm chắc chắn, chống thấm cho nhà phố tại Hà Nội.
									</div>
									<div class="button-more-style">
										<a href="{{ route('duanTieuBieu') }}" title="Đọc tiếp">Đọc tiếp
											<span class="icon">
												<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M7 12H17M17 12L13 8M17 12L13 16" stroke-width="2"
														stroke-linecap="round" stroke-linejoin="round"></path>
												</svg>
											</span>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-6 col-fix">
					<div class="item-blog">
						<div class=" row row-fix     align-items-center">
							<div class=" col-12 col-md-6 col-fix margin-0">
								<div class="block-thumb">

									<a class="thumb" href="{{ route('duanTieuBieu') }}" title="Bàn giao cabin tắm kính cường lực">
										<img width="1000" height="700" class="lazyload"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/du-an/lop-cau.jpg"
											alt="Bàn giao cabin tắm kính cường lực">
										<div class="time-post">
											27/05/2025
										</div>
										<ul class="info-post">
											<li>
												<svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
													fill="#000000">
													<path fill="#000000"
														d="M512 512a192 192 0 1 0 0-384 192 192 0 0 0 0 384zm0 64a256 256 0 1 1 0-512 256 256 0 0 1 0 512zm320 320v-96a96 96 0 0 0-96-96H288a96 96 0 0 0-96 96v96a32 32 0 1 1-64 0v-96a160 160 0 0 1 160-160h448a160 160 0 0 1 160 160v96a32 32 0 1 1-64 0z">
													</path>
												</svg>
												VPS
											</li>
											<li>
												<svg viewBox="0 -0.5 25 25" fill="none"
													xmlns="http://www.w3.org/2000/svg">
													<path
														d="M9.0001 8.517C8.58589 8.517 8.2501 8.85279 8.2501 9.267C8.2501 9.68121 8.58589 10.017 9.0001 10.017V8.517ZM16.0001 10.017C16.4143 10.017 16.7501 9.68121 16.7501 9.267C16.7501 8.85279 16.4143 8.517 16.0001 8.517V10.017ZM9.8751 11.076C9.46089 11.076 9.1251 11.4118 9.1251 11.826C9.1251 12.2402 9.46089 12.576 9.8751 12.576V11.076ZM15.1251 12.576C15.5393 12.576 15.8751 12.2402 15.8751 11.826C15.8751 11.4118 15.5393 11.076 15.1251 11.076V12.576ZM9.1631 5V4.24998L9.15763 4.25002L9.1631 5ZM15.8381 5L15.8438 4.25H15.8381V5ZM19.5001 8.717L18.7501 8.71149V8.717H19.5001ZM19.5001 13.23H18.7501L18.7501 13.2355L19.5001 13.23ZM18.4384 15.8472L17.9042 15.3207L17.9042 15.3207L18.4384 15.8472ZM15.8371 16.947V17.697L15.8426 17.697L15.8371 16.947ZM9.1631 16.947V16.197C9.03469 16.197 8.90843 16.23 8.79641 16.2928L9.1631 16.947ZM5.5001 19H4.7501C4.7501 19.2662 4.89125 19.5125 5.12097 19.6471C5.35068 19.7817 5.63454 19.7844 5.86679 19.6542L5.5001 19ZM5.5001 8.717H6.25012L6.25008 8.71149L5.5001 8.717ZM6.56175 6.09984L6.02756 5.5734H6.02756L6.56175 6.09984ZM9.0001 10.017H16.0001V8.517H9.0001V10.017ZM9.8751 12.576H15.1251V11.076H9.8751V12.576ZM9.1631 5.75H15.8381V4.25H9.1631V5.75ZM15.8324 5.74998C17.4559 5.76225 18.762 7.08806 18.7501 8.71149L20.2501 8.72251C20.2681 6.2708 18.2955 4.26856 15.8438 4.25002L15.8324 5.74998ZM18.7501 8.717V13.23H20.2501V8.717H18.7501ZM18.7501 13.2355C18.7558 14.0153 18.4516 14.7653 17.9042 15.3207L18.9726 16.3736C19.7992 15.5348 20.2587 14.4021 20.2501 13.2245L18.7501 13.2355ZM17.9042 15.3207C17.3569 15.8761 16.6114 16.1913 15.8316 16.197L15.8426 17.697C17.0201 17.6884 18.1461 17.2124 18.9726 16.3736L17.9042 15.3207ZM15.8371 16.197H9.1631V17.697H15.8371V16.197ZM8.79641 16.2928L5.13341 18.3458L5.86679 19.6542L9.52979 17.6012L8.79641 16.2928ZM6.2501 19V8.717H4.7501V19H6.2501ZM6.25008 8.71149C6.24435 7.93175 6.54862 7.18167 7.09595 6.62627L6.02756 5.5734C5.20098 6.41216 4.74147 7.54494 4.75012 8.72251L6.25008 8.71149ZM7.09595 6.62627C7.64328 6.07088 8.38882 5.75566 9.16857 5.74998L9.15763 4.25002C7.98006 4.2586 6.85413 4.73464 6.02756 5.5734L7.09595 6.62627Z"
														fill="#000000"></path>
												</svg>
												0 bình luận
											</li>
										</ul>
									</a>

								</div>

							</div>
							<div class=" col-12 col-md-6 col-fix  margin-0">
								<div class="block-content">
									<h3>
										<a class="line-clamp line-clamp-2" href="{{ route('duanTieuBieu') }}"
											title="Bàn giao cabin tắm kính cường lực">Bàn giao cabin tắm kính
											cường lực</a>
									</h3>
									<div class="content line-clamp line-clamp-3">
										Hoàn thiện cabin tắm kính 10mm, phụ kiện inox 304, kín gió và thẩm mỹ cho căn hộ cao cấp.
									</div>
									<div class="button-more-style">
										<a href="{{ route('duanTieuBieu') }}" title="Đọc tiếp">Đọc tiếp
											<span class="icon">
												<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M7 12H17M17 12L13 8M17 12L13 16" stroke-width="2"
														stroke-linecap="round" stroke-linejoin="round"></path>
												</svg>
											</span>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-6 col-fix">
					<div class="item-blog">
						<div class=" row row-fix     align-items-center">
							<div class=" col-12 col-md-6 col-fix margin-0">
								<div class="block-thumb">

									<a class="thumb" href="{{ route('duanTieuBieu') }}" title="Thi công mặt dựng nhôm kính tòa nhà">
										<img width="1000" height="700" class="lazyload"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/du-an/junjin.jpg"
											alt="Thi công mặt dựng nhôm kính tòa nhà">
										<div class="time-post">
											18/04/2025
										</div>
										<ul class="info-post">
											<li>
												<svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
													fill="#000000">
													<path fill="#000000"
														d="M512 512a192 192 0 1 0 0-384 192 192 0 0 0 0 384zm0 64a256 256 0 1 1 0-512 256 256 0 0 1 0 512zm320 320v-96a96 96 0 0 0-96-96H288a96 96 0 0 0-96 96v96a32 32 0 1 1-64 0v-96a160 160 0 0 1 160-160h448a160 160 0 0 1 160 160v96a32 32 0 1 1-64 0z">
													</path>
												</svg>
												VPS
											</li>
											<li>
												<svg viewBox="0 -0.5 25 25" fill="none"
													xmlns="http://www.w3.org/2000/svg">
													<path
														d="M9.0001 8.517C8.58589 8.517 8.2501 8.85279 8.2501 9.267C8.2501 9.68121 8.58589 10.017 9.0001 10.017V8.517ZM16.0001 10.017C16.4143 10.017 16.7501 9.68121 16.7501 9.267C16.7501 8.85279 16.4143 8.517 16.0001 8.517V10.017ZM9.8751 11.076C9.46089 11.076 9.1251 11.4118 9.1251 11.826C9.1251 12.2402 9.46089 12.576 9.8751 12.576V11.076ZM15.1251 12.576C15.5393 12.576 15.8751 12.2402 15.8751 11.826C15.8751 11.4118 15.5393 11.076 15.1251 11.076V12.576ZM9.1631 5V4.24998L9.15763 4.25002L9.1631 5ZM15.8381 5L15.8438 4.25H15.8381V5ZM19.5001 8.717L18.7501 8.71149V8.717H19.5001ZM19.5001 13.23H18.7501L18.7501 13.2355L19.5001 13.23ZM18.4384 15.8472L17.9042 15.3207L17.9042 15.3207L18.4384 15.8472ZM15.8371 16.947V17.697L15.8426 17.697L15.8371 16.947ZM9.1631 16.947V16.197C9.03469 16.197 8.90843 16.23 8.79641 16.2928L9.1631 16.947ZM5.5001 19H4.7501C4.7501 19.2662 4.89125 19.5125 5.12097 19.6471C5.35068 19.7817 5.63454 19.7844 5.86679 19.6542L5.5001 19ZM5.5001 8.717H6.25012L6.25008 8.71149L5.5001 8.717ZM6.56175 6.09984L6.02756 5.5734H6.02756L6.56175 6.09984ZM9.0001 10.017H16.0001V8.517H9.0001V10.017ZM9.8751 12.576H15.1251V11.076H9.8751V12.576ZM9.1631 5.75H15.8381V4.25H9.1631V5.75ZM15.8324 5.74998C17.4559 5.76225 18.762 7.08806 18.7501 8.71149L20.2501 8.72251C20.2681 6.2708 18.2955 4.26856 15.8438 4.25002L15.8324 5.74998ZM18.7501 8.717V13.23H20.2501V8.717H18.7501ZM18.7501 13.2355C18.7558 14.0153 18.4516 14.7653 17.9042 15.3207L18.9726 16.3736C19.7992 15.5348 20.2587 14.4021 20.2501 13.2245L18.7501 13.2355ZM17.9042 15.3207C17.3569 15.8761 16.6114 16.1913 15.8316 16.197L15.8426 17.697C17.0201 17.6884 18.1461 17.2124 18.9726 16.3736L17.9042 15.3207ZM15.8371 16.197H9.1631V17.697H15.8371V16.197ZM8.79641 16.2928L5.13341 18.3458L5.86679 19.6542L9.52979 17.6012L8.79641 16.2928ZM6.2501 19V8.717H4.7501V19H6.2501ZM6.25008 8.71149C6.24435 7.93175 6.54862 7.18167 7.09595 6.62627L6.02756 5.5734C5.20098 6.41216 4.74147 7.54494 4.75012 8.72251L6.25008 8.71149ZM7.09595 6.62627C7.64328 6.07088 8.38882 5.75566 9.16857 5.74998L9.15763 4.25002C7.98006 4.2586 6.85413 4.73464 6.02756 5.5734L7.09595 6.62627Z"
														fill="#000000"></path>
												</svg>
												0 bình luận
											</li>
										</ul>
									</a>

								</div>

							</div>
							<div class=" col-12 col-md-6 col-fix  margin-0">
								<div class="block-content">
									<h3>
										<a class="line-clamp line-clamp-2" href="{{ route('duanTieuBieu') }}"
											title="Thi công mặt dựng nhôm kính tòa nhà">Thi công mặt dựng nhôm
											kính tòa nhà</a>
									</h3>
									<div class="content line-clamp line-clamp-3">
										Lắp lam nhôm, kính Low-E cho mặt dựng — tối ưu chống nóng và thẩm mỹ kiến trúc.
									</div>
									<div class="button-more-style">
										<a href="{{ route('duanTieuBieu') }}" title="Đọc tiếp">Đọc tiếp
											<span class="icon">
												<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M7 12H17M17 12L13 8M17 12L13 16" stroke-width="2"
														stroke-linecap="round" stroke-linejoin="round"></path>
												</svg>
											</span>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-lg-6 col-fix">
					<div class="item-blog">
						<div class=" row row-fix     align-items-center">
							<div class=" col-12 col-md-6 col-fix margin-0">
								<div class="block-thumb">

									<a class="thumb" href="{{ route('aboutUs') }}" title="Khảo sát và báo giá nhôm kính tại xưởng VPS">
										<img width="1000" height="700" class="lazyload"
											src="{{ $lazyPng }}"
											data-src="/frontend/images/why/dai-tu.jpg"
											alt="Khảo sát và báo giá nhôm kính tại xưởng VPS">
										<div class="time-post">
											31/10/2024
										</div>
										<ul class="info-post">
											<li>
												<svg viewBox="0 0 1024 1024" xmlns="http://www.w3.org/2000/svg"
													fill="#000000">
													<path fill="#000000"
														d="M512 512a192 192 0 1 0 0-384 192 192 0 0 0 0 384zm0 64a256 256 0 1 1 0-512 256 256 0 0 1 0 512zm320 320v-96a96 96 0 0 0-96-96H288a96 96 0 0 0-96 96v96a32 32 0 1 1-64 0v-96a160 160 0 0 1 160-160h448a160 160 0 0 1 160 160v96a32 32 0 1 1-64 0z">
													</path>
												</svg>
												VPS
											</li>
											<li>
												<svg viewBox="0 -0.5 25 25" fill="none"
													xmlns="http://www.w3.org/2000/svg">
													<path
														d="M9.0001 8.517C8.58589 8.517 8.2501 8.85279 8.2501 9.267C8.2501 9.68121 8.58589 10.017 9.0001 10.017V8.517ZM16.0001 10.017C16.4143 10.017 16.7501 9.68121 16.7501 9.267C16.7501 8.85279 16.4143 8.517 16.0001 8.517V10.017ZM9.8751 11.076C9.46089 11.076 9.1251 11.4118 9.1251 11.826C9.1251 12.2402 9.46089 12.576 9.8751 12.576V11.076ZM15.1251 12.576C15.5393 12.576 15.8751 12.2402 15.8751 11.826C15.8751 11.4118 15.5393 11.076 15.1251 11.076V12.576ZM9.1631 5V4.24998L9.15763 4.25002L9.1631 5ZM15.8381 5L15.8438 4.25H15.8381V5ZM19.5001 8.717L18.7501 8.71149V8.717H19.5001ZM19.5001 13.23H18.7501L18.7501 13.2355L19.5001 13.23ZM18.4384 15.8472L17.9042 15.3207L17.9042 15.3207L18.4384 15.8472ZM15.8371 16.947V17.697L15.8426 17.697L15.8371 16.947ZM9.1631 16.947V16.197C9.03469 16.197 8.90843 16.23 8.79641 16.2928L9.1631 16.947ZM5.5001 19H4.7501C4.7501 19.2662 4.89125 19.5125 5.12097 19.6471C5.35068 19.7817 5.63454 19.7844 5.86679 19.6542L5.5001 19ZM5.5001 8.717H6.25012L6.25008 8.71149L5.5001 8.717ZM6.56175 6.09984L6.02756 5.5734H6.02756L6.56175 6.09984ZM9.0001 10.017H16.0001V8.517H9.0001V10.017ZM9.8751 12.576H15.1251V11.076H9.8751V12.576ZM9.1631 5.75H15.8381V4.25H9.1631V5.75ZM15.8324 5.74998C17.4559 5.76225 18.762 7.08806 18.7501 8.71149L20.2501 8.72251C20.2681 6.2708 18.2955 4.26856 15.8438 4.25002L15.8324 5.74998ZM18.7501 8.717V13.23H20.2501V8.717H18.7501ZM18.7501 13.2355C18.7558 14.0153 18.4516 14.7653 17.9042 15.3207L18.9726 16.3736C19.7992 15.5348 20.2587 14.4021 20.2501 13.2245L18.7501 13.2355ZM17.9042 15.3207C17.3569 15.8761 16.6114 16.1913 15.8316 16.197L15.8426 17.697C17.0201 17.6884 18.1461 17.2124 18.9726 16.3736L17.9042 15.3207ZM15.8371 16.197H9.1631V17.697H15.8371V16.197ZM8.79641 16.2928L5.13341 18.3458L5.86679 19.6542L9.52979 17.6012L8.79641 16.2928ZM6.2501 19V8.717H4.7501V19H6.2501ZM6.25008 8.71149C6.24435 7.93175 6.54862 7.18167 7.09595 6.62627L6.02756 5.5734C5.20098 6.41216 4.74147 7.54494 4.75012 8.72251L6.25008 8.71149ZM7.09595 6.62627C7.64328 6.07088 8.38882 5.75566 9.16857 5.74998L9.15763 4.25002C7.98006 4.2586 6.85413 4.73464 6.02756 5.5734L7.09595 6.62627Z"
														fill="#000000"></path>
												</svg>
												0 bình luận
											</li>
										</ul>
									</a>

								</div>

							</div>
							<div class=" col-12 col-md-6 col-fix  margin-0">
								<div class="block-content">
									<h3>
										<a class="line-clamp line-clamp-2" href="{{ route('aboutUs') }}"
											title="Khảo sát và báo giá nhôm kính tại xưởng VPS">Khảo sát và báo giá nhôm
											kính tại xưởng VPS</a>
									</h3>
									<div class="content line-clamp line-clamp-3">
										Đón khách tham quan xưởng km10 QL3, Đông Anh — tư vấn hệ nhôm, kính và tiến độ thi công.
									</div>
									<div class="button-more-style">
										<a href="{{ route('aboutUs') }}" title="Đọc tiếp">Đọc tiếp
											<span class="icon">
												<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path d="M7 12H17M17 12L13 8M17 12L13 16" stroke-width="2"
														stroke-linecap="round" stroke-linejoin="round"></path>
												</svg>
											</span>
										</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

			</div>
			@endif
			<div style="    text-align: center;">
				<a class="button-style" href="{{ route('allListBlog') }}" title="Xem tất cả">
					Xem tất cả
					<div class="icon">
						<svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="0 0 50 50"
							style="enable-background:new 0 0 50 50;" xml:space="preserve">
							<g>
								<path
									d="M49.5,4.7c0-2.3-1.9-4.2-4.2-4.2l-38.1,0C4.9,0.5,3,2.4,3,4.7C3,7.1,4.9,9,7.2,9H41v33.8c0,2.3,1.9,4.2,4.2,4.2  c2.3,0,4.2-1.9,4.2-4.2V4.7z">
								</path>
								<polygon points="48.3,7.7 6.5,49.5 0.5,43.5 42.3,1.7  "></polygon>
							</g>
						</svg>
					</div>
				</a>
			</div>
		</div>
	</section>
	<section class="section_thuonghieu section17">
		<div class="container">

			<div class="title-index p-5">
				<div class="title-name">
					<svg width="52" height="20" viewBox="0 0 52 20" xmlns="http://www.w3.org/2000/svg">'
						<rect y="11" width="50" height="1"></rect>
						<rect class="pxl-move-rect spin" x="40" y="6" width="10" height="10"></rect>
					</svg>
					Đối tác hãng
				</div>
			</div>

			<div class="thuonghieu-swiper swiper-container">
				<div class="swiper-wrapper">
					@forelse ($homePartners as $brand)
					<div class="swiper-slide">
						<a href="{{ $brand->link ?: 'javascript:void(0)' }}" title="{{ $brand->name ?: 'Thương hiệu' }}">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="{{ $brand->image }}" alt="{{ $brand->name ?: 'Thương hiệu' }}">
						</a>
					</div>
					@empty


					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="Nhôm Xingfa">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/epiroc.jpg" alt="Nhôm Xingfa">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="Nhôm Việt Pháp">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/volvo.png" alt="Nhôm Việt Pháp">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="Nhôm PMA">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/sandvik.jpg" alt="Nhôm PMA">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="Kinh Bắc">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/sullair.png" alt="Kinh Bắc">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="EuroWindow">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/alatco.jpg" alt="EuroWindow">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="Kính Guardian">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/site.png" alt="Kính Guardian">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="Nhôm Xingfa">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/epiroc.jpg" alt="Nhôm Xingfa">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="Nhôm Việt Pháp">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/volvo.png" alt="Nhôm Việt Pháp">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="Nhôm PMA">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/sandvik.jpg" alt="Nhôm PMA">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="Kinh Bắc">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/sullair.png" alt="Kinh Bắc">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="EuroWindow">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/alatco.jpg" alt="EuroWindow">
						</a>
					</div>

					<div class="swiper-slide">
						<a href="{{ route('allProduct') }}" title="Kính Guardian">
							<img width="225" height="113" class="lazyload"
								src="{{ $lazyPng }}"
								data-src="/frontend/images/logo-hang/site.png" alt="Kính Guardian">
						</a>
					</div>








				</div>
					@endforelse
				<div class="swiper-button-next"></div>
				<div class="swiper-button-prev"></div>
			</div>


		</div>
	</section>
	<script>
		var swiperthuonghieu = new Swiper('.thuonghieu-swiper', {
			slidesPerView: 3,
			spaceBetween: 20,
			navigation: {
				nextEl: '.section_thuonghieu .swiper-button-next',
				prevEl: '.section_thuonghieu .swiper-button-prev',
			},
			breakpoints: {
				300: {
					slidesPerView: 2,
					spaceBetween: 10
				},
				500: {
					slidesPerView: 2,
					spaceBetween: 10
				},
				768: {
					slidesPerView: 4,
					spaceBetween: 20
				},
				991: {
					slidesPerView: 6,
					spaceBetween: 20
				},
				1200: {
					slidesPerView: 6,
					spaceBetween: 20
				}
			}
		});
	</script>
	@include('layouts.product.quickview-popup')
@endsection
