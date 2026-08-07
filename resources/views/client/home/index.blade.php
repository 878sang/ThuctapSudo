@extends('client.layout.main')

@section('content')

<div class="space-y-1 pb-10 bg-blue_bg min-h-screen">
    @include('client.home.partials.hero', ['categories' => $categories])

    @include('client.home.partials.flash_sale', ['flashSaleProducts' => $flashSaleProducts])

    @include('client.home.partials.promo_banners')

    @foreach($homeCategories as $index => $category)
        @include('client.home.partials.category_block', [
            'title' => $category->name,
            'categoryId' => $category->id,
            'leftImg' => $category->avatar ? $category->avatar_url : null,
            'products' => $category->products
        ])

        @if($index === 0)
            @include('client.home.partials.promo_banners')
        @endif
    @endforeach

    @include('client.home.partials.consultation_form')

    @include('client.home.partials.solutions_news')

    @include('client.home.partials.news_events')

    @include('client.home.partials.brand_carousel', ['brands' => $brands])
</div>
@endsection