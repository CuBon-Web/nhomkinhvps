@extends('layouts.main.master')
@section('title')
    {{ optional($gioithieu)->title ? languageName($gioithieu->title) : 'Về Chúng Tôi' }}
@endsection
@section('description')
    {{ $setting->company }}
@endsection
@section('css')
<link rel="preload" as="style" type="text/css" href="{{ asset('frontend/css/about-page.css') }}?v=2" />
<link href="{{ asset('frontend/css/about-page.css') }}?v=2" rel="stylesheet" type="text/css" />
@endsection
@section('js')
@endsection
@section('content')
@php
    $aboutTitle = optional($gioithieu)->title ? languageName($gioithieu->title) : 'Về Chúng Tôi';
    $aboutImages = json_decode(optional($gioithieu)->image ?? '[]', true);
    $aboutImage = is_array($aboutImages) ? ($aboutImages[0] ?? '') : (optional($gioithieu)->image ?? '');
    $crumbBanner = collect($banner ?? [])->first(function ($slide) {
        return filled(optional($slide)->image);
    });
    $crumbImage = $aboutImage ?: (optional($crumbBanner)->image ?: asset('frontend/images/banner1.jpg'));
    $crumbImageUrl = preg_match('#^https?://#i', (string) $crumbImage) ? $crumbImage : url($crumbImage);
    $aboutContent = optional($gioithieu)->content ?: optional($gioithieu)->description;
    $aboutHighlights = $aboutHighlights ?? collect();
    $aboutStats = $aboutStats ?? collect();
@endphp
    <div class="bodywrap about-page">
        <section class="bread-crumb">
            <div class="shop-crumb-banner" style="background-image: url('{{ $crumbImageUrl }}');">
                <div class="container">
                    <div class="shop-crumb-content">
                        <h1>{{ $aboutTitle }}</h1>
                        <ul class="breadcrumb">
                            <li class="home">
                                <a href="{{ route('home') }}"><span>Trang chủ</span></a>
                                <span class="mr_lr">&gt;</span>
                            </li>
                            <li><strong><span>Về Chúng Tôi</span></strong></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        <section class="page about-page-section">
            <div class="container">
                <div class="about-page-card">
                    <h2 class="about-page-card__title">{{ $aboutTitle }}</h2>
                    <div class="content-page rte">
                        @if ($aboutContent)
                            {!! $aboutContent !!}
                        @else
                            <p>Công ty TNHH Công nghệ và Sản xuất VPS hoạt động trong lĩnh vực tư vấn thiết kế xây dựng, sản xuất gia công và thi công các sản phẩm ngành nhôm kính. Với định hướng phát triển dựa trên chất lượng sản phẩm, năng lực kỹ thuật và sự tận tâm trong dịch vụ, VPS hướng tới mang đến cho khách hàng những giải pháp nhôm kính hiện đại, tối ưu và phù hợp với từng công trình.</p>
                            <p>Chúng tôi không ngừng cải tiến công nghệ, nâng cao chất lượng sản xuất và hoàn thiện quy trình làm việc nhằm đáp ứng đa dạng nhu cầu của khách hàng. VPS mong muốn trở thành đối tác tin cậy, đồng hành cùng chủ đầu tư, doanh nghiệp và khách hàng trong quá trình kiến tạo những công trình hiện đại, bền vững.</p>
                        @endif
                    </div>
                </div>

                @if ($aboutHighlights->isNotEmpty() || $aboutStats->isNotEmpty())
                <div class="section_about">
                    <div class="thump-content">
                        @if ($aboutHighlights->isNotEmpty())
                        <div class="thump">
                            <ul>
                                @foreach ($aboutHighlights as $highlight)
                                <li>
                                    <div class="num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                                    <div class="content">
                                        <b>{{ $highlight->title }}</b>
                                        <span>{{ $highlight->description }}</span>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        @if ($aboutStats->isNotEmpty())
                        <div class="about-stats" aria-label="Con số nổi bật">
                            @foreach ($aboutStats as $stat)
                            <div class="about-stats__item">
                                <span class="about-stats__num"><span>{{ $stat->value }}</span>@if (filled($stat->suffix))<small>{{ $stat->suffix }}</small>@endif</span>
                                <span class="about-stats__label">{{ $stat->label }}</span>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </section>
    </div>
@endsection
