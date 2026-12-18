<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $brand['name'] }} — {{ $brand['sub'] }} | {{ $copy['menuTitle'] }}</title>
<meta name="description" content="منيو {{ $brand['name'] }} {{ $brand['sub'] }} — مشروبات، حلويات، سلطات، سندوتشات ووجبات.">
<link rel="icon" href="{{ $logoUrl }}">
<link rel="stylesheet" href="{{ asset('css/site.css') }}">
@if (! empty($cssVars))
<style>:root{ @foreach ($cssVars as $var => $value){{ $var }}:{{ $value }};@endforeach }</style>
@endif
</head>
<body>
@php
    // Helpers mirroring site.js so the server-rendered rows match the
    // JS re-render exactly (price format, preview-link rules, images).
    $plainNum = function ($value) {
        $float = (float) ($value ?? 0);
        return floor($float) === $float ? (string) (int) $float : rtrim(rtrim(number_format($float, 2, '.', ''), '0'), '.');
    };
    $fmtPrice = function ($value) use ($plainNum, $currency) {
        $num = $plainNum($value);
        if (($currency['digits'] ?? 'west') === 'arab') {
            $num = strtr($num, ['0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩']);
        }
        $symbol = $currency['symbol'] ?? '';
        if ($symbol === '') {
            return $num;
        }
        return ($currency['placement'] ?? 'after') === 'before' ? $symbol.' '.$num : $num.' '.$symbol;
    };
    $imgUrl = function ($path) {
        $path = trim((string) $path);
        return ($path !== '' && preg_match('#\.(?:svg|png|webp|jpe?g|gif|avif)$#i', $path))
            ? asset(ltrim($path, '/'))
            : null;
    };
    $drinkOrder = $catalog['drinkOrder'] ?? null;
    $drinksEnabled = $catalog['config']['drinksEnabled'] ?? true;
@endphp

<header class="site-header">
  <a class="brand" href="#top" aria-label="{{ $brand['name'] }} — الرئيسية">
    <img class="brand-logo" src="{{ $logoUrl }}" alt="{{ $brand['name'] }}">
    <span>
      <span class="brand-name" dir="ltr">{{ $brand['name'] }}</span><br>
      <span class="brand-sub" dir="ltr">{{ $brand['sub'] }}</span>
    </span>
    <span class="brand-ar">{{ $brand['arabic'] }}</span>
  </a>
  <nav class="site-nav" aria-label="أقسام الصفحة">
    <a href="#featured">{{ $copy['featuredTitle'] }}</a><a href="#drinks">{{ $copy['drinksTitle'] }}</a><a href="#menu">{{ $copy['menuTitle'] }}</a><a class="ig-link" href="{{ $brand['instagram'] }}" target="_blank" rel="noopener">إنستغرام</a>
  </nav>
</header>

<main id="top">

  <section class="hero" id="hero" tabindex="0" aria-roledescription="عارض أصناف مميزة"
           aria-label="مختارات من المنيو — استخدم الأسهم أو السحب للتنقل">
    <div class="hero-scene" aria-hidden="true"><div class="scene-rings"></div></div>
    <div class="hero-scene" aria-hidden="true"><div class="scene-rings"></div></div>
    <div class="hero-inner">
      <p class="hero-kicker">{{ $copy['kicker'] }}</p>
      <div class="headline-mask" aria-hidden="true">
        <div class="headline-track" id="headlineTrack"><span></span><span></span></div>
      </div>
      <p class="sr-only" id="heroNameSr" aria-live="polite"></p>
      <div class="hero-stage" id="heroStage">
        <svg class="orbit-arc" viewBox="0 0 920 360" preserveAspectRatio="none" aria-hidden="true">
          <path d="M20 350 A 460 340 0 0 1 900 350" fill="none" stroke="var(--gold)" stroke-width="2.5"/>
          <path d="M70 352 A 410 300 0 0 1 850 352" fill="none" stroke="var(--gold)" stroke-width="1.6" opacity=".6"/>
        </svg>
      </div>
      <div class="hero-meta">
        <p class="hero-cat" id="heroCat"></p>
        <p class="hero-price" id="heroPrice"></p>
      </div>
      <div class="hero-controls">
        <button class="arrow-btn" id="heroPrev" type="button" aria-label="الطبق السابق">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
        </button>
        <div class="dots" id="heroDots"></div>
        <button class="arrow-btn" id="heroNext" type="button" aria-label="الطبق التالي">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
        </button>
      </div>
      <div class="hero-cta">
        <a class="btn btn-gold" href="#menu">{{ $copy['heroCta'] }}</a>
        <a class="btn btn-ghost" id="heroMenuLink" href="#menu">{{ $copy['menuLinkLabel'] }}</a>
      </div>
    </div>
  </section>

  <section class="section featured" id="featured">
    <div class="section-inner">
      <div class="section-head">
        <h2>{{ $copy['featuredTitle'] }}</h2>
        <p>{{ $copy['featuredSub'] }}</p>
      </div>
      <div class="feat-grid" id="featGrid"></div>
      <noscript><p style="text-align:center;font-weight:700">المختارات تظهر مع تفعيل الجافاسكربت — المنيو الكامل موجود تحت.</p></noscript>
    </div>
  </section>

  <section class="section drinks" id="drinks">
    <div class="section-inner">
      <div class="section-head">
        <h2>{{ $copy['drinksTitle'] }}</h2>
        <p>{{ $copy['drinksSub'] }}</p>
      </div>
      <div class="group-chooser" id="drinkGroups" role="group" aria-label="مجموعات المشروبات"></div>
      <div class="drink-stage" id="drinkStage" tabindex="0" aria-roledescription="عارض مشروبات"
           aria-label="عارض المشروبات — اسحب أو استخدم الأسهم للتنقل">
        <div class="drink-scene"></div>
        <div class="drink-scene"></div>
        <div class="drink-overlay">
          <h3 class="drink-name" id="drinkName"></h3>
          <p class="drink-cat" id="drinkCat"></p>
          <p class="drink-price" id="drinkPrice"></p>
        </div>
      </div>
      <div class="drink-controls">
        <button class="arrow-btn" id="drinkPrev" type="button" aria-label="المشروب السابق">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg>
        </button>
        <span class="drink-counter" id="drinkCounter" aria-live="polite"></span>
        <button class="arrow-btn" id="drinkNext" type="button" aria-label="المشروب التالي">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg>
        </button>
      </div>
      <div class="thumbs" id="drinkThumbs" aria-label="كل المشروبات"></div>
      <noscript><p style="text-align:center;font-weight:700">عارض المشروبات يحتاج جافاسكربت — كل المشروبات وأسعارها موجودة بالمنيو تحت.</p></noscript>
    </div>
  </section>

  <section class="section menu" id="menu">
    <div class="section-inner">
      <div class="section-head">
        <h2>{{ $copy['menuTitle'] }}</h2>
        <p>{{ $copy['menuSub'] }}</p>
      </div>
      <div class="search-wrap">
        <svg class="search-icon" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.8-3.8"/></svg>
        <label class="sr-only" for="menuSearch">ابحث عن صنف بالاسم</label>
        <input id="menuSearch" type="search" placeholder="{{ $copy['searchPlaceholder'] }}" autocomplete="off">
        <button class="search-clear" id="searchClear" type="button" aria-label="مسح البحث">✕</button>
      </div>
      <p class="search-status" id="searchStatus" aria-live="polite"></p>
      <nav class="cat-bar" aria-label="أقسام المنيو"><div class="cat-bar-inner" id="catBarInner">@foreach ($categories as $cat)<a class="cat-link" href="#cat-{{ $cat->slug }}">{{ $cat->name }}</a>@endforeach</div></nav>
      <div id="menuCategories">
        @foreach ($categories as $cat)
        <section class="cat-block" id="cat-{{ $cat->slug }}" aria-labelledby="cat-h-{{ $cat->slug }}">
          <div class="cat-head">@if ($iconUrl = $imgUrl($cat->icon))<img class="cat-icon" src="{{ $iconUrl }}" alt="" aria-hidden="true">@endif<h3 id="cat-h-{{ $cat->slug }}">{{ $cat->name }}</h3></div>
          <ul class="menu-list">
            @foreach ($cat->items as $item)
            @php $soldOut = $item->status === 'sold_out'; @endphp
            <li class="menu-row{{ $soldOut ? ' is-soldout' : '' }}" id="item-{{ $item->slug }}" data-name="{{ $item->name }}{{ $item->name2 ? ' '.$item->name2 : '' }}">
              <span class="row-photo-slot" data-photo-slot="{{ $item->slug }}">@if ($imageUrl = $imgUrl($item->image))<img class="row-thumb" src="{{ $imageUrl }}" alt="{{ $item->alt ?: $item->name }}" loading="lazy">@endif</span>
              <span class="row-main">
                <span class="row-name"><bdi>{{ $item->name }}</bdi></span>
                @if ($item->name2)<span class="row-name2"><bdi>{{ $item->name2 }}</bdi></span>@endif
                @if ($soldOut)<span class="soldout-badge">{{ $copy['soldOutBadge'] }}</span>@endif
                @if ($item->description)<span class="row-desc">{{ $item->description }}</span>@endif
                @if ($item->variants->isNotEmpty())
                <span class="variant-chips" role="group" aria-label="خيارات {{ $item->name }}">
                  @foreach ($item->variants as $variant)
                  <button type="button" class="variant-chip" data-variant="{{ $variant->slug }}" data-item="{{ $item->slug }}" data-price="{{ $plainNum($variant->price) }}" data-image="{{ $imgUrl($variant->image) ?? '' }}" data-alt="{{ $variant->label }}" aria-pressed="false"><bdi>{{ $variant->label }}</bdi> · <bdi>{{ $fmtPrice($variant->price) }}</bdi></button>
                  @endforeach
                </span>
                @endif
              </span>
              <span class="row-leader" aria-hidden="true"></span>
              @if ($cat->is_drink && $drinksEnabled && ! $soldOut && ($drinkOrder === null || in_array($item->slug, $drinkOrder, true)))
              <a class="preview-link" href="#drinks" data-preview="{{ $item->slug }}" aria-label="معاينة {{ $item->name }} في قسم المشروبات">{{ $copy['previewLabel'] }}</a>
              @endif
              <span class="row-price" data-price-for="{{ $item->slug }}"><bdi>{{ $fmtPrice($item->price) }}</bdi></span>
            </li>
            @endforeach
          </ul>
        </section>
        @endforeach
      </div>
      <div class="menu-empty" id="menuEmpty">
        <p>{{ $copy['searchEmptyText'] }}</p>
        <button class="btn btn-gold" id="searchReset" type="button">عرض المنيو كامل</button>
      </div>
    </div>
  </section>
</main>

<footer class="site-footer">
  <img class="brand-logo" src="{{ $logoUrl }}" alt="{{ $brand['name'] }}">
  <div class="brand-name" dir="ltr">{{ $brand['name'] }}</div>
  <div class="brand-sub" dir="ltr">{{ $brand['sub'] }}</div>
  <p class="footer-note">{{ $copy['footerNote'] }}</p>
  <p class="ai-notice">{{ $noticeText }}</p>
  <p class="footer-ig"><a class="btn btn-ghost" href="{{ $brand['instagram'] }}" target="_blank" rel="noopener" style="color:var(--gold);border-color:var(--gold)">تابعنا على إنستغرام</a></p>
</footer>

<button class="back-top" id="backTop" type="button" aria-label="العودة للأعلى">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 15l7-7 7 7"/></svg>
</button>

<script>var CATALOG = @json($catalog);</script>
<script src="{{ asset('js/site.js') }}" defer></script>
</body>
</html>
