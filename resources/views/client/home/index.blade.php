@extends('client.layout.main')

@section('content')

<div class="space-y-1 pb-10 bg-blue_bg min-h-screen">
    <!-- 1. Hero Banner & Category Menu Section -->
    @include('client.home.partials.hero', ['categories' => $categories])

    <!-- 2. Flash Sale Section -->
    @include('client.home.partials.flash_sale', ['flashSaleProducts' => $flashSaleProducts])

    <!-- 3. Mid-Page Promo Banners Grid -->
    @include('client.home.partials.promo_banners')

    <!-- 4. Category Block 1: Thiết bị đóng cắt -->
    @include('client.home.partials.category_block', [
    'title' => 'Thiết bị đóng cắt',
    'subtitle' => 'Aptomat, MCB, MCCB, ACB, Cầu dao tự động',
    'icon' => 'fa-plug',
    'leftBg' => 'from-[#004BB7] to-indigo-900',
    'subCategories' => ['Aptomat MCB', 'Aptomat MCCB', 'Máy cắt ACB', 'ELCB Chống rò'],
    'products' => $allProducts->take(5)
    ])

    <!-- 5. Category Block 2: Thiết bị điều khiển & Khởi động từ -->
    @include('client.home.partials.category_block', [
    'title' => 'Thiết bị điều khiển',
    'subtitle' => 'Biến tần, Khởi động mềm, Contactor, Rơ le nhiệt',
    'icon' => 'fa-sliders',
    'leftBg' => 'from-emerald-800 to-teal-950',
    'subCategories' => ['Biến tần Schneider', 'Biến tần Siemens', 'Contactor LC1D', 'Rơ le nhiệt'],
    'products' => $allProducts->skip(5)->take(5)
    ])

    <!-- 6. Category Block 3: Phích cắm & Ổ cắm công nghiệp -->
    @include('client.home.partials.category_block', [
    'title' => 'Phích cắm & Ổ cắm công nghiệp',
    'subtitle' => 'Phích cắm cố định, di động, ổ cắm âm tường IP44/IP67',
    'icon' => 'fa-ethernet',
    'leftBg' => 'from-sky-800 to-blue-950',
    'subCategories' => ['Phích cắm 3P 16A', 'Phích cắm 4P 32A', 'Ổ cắm công nghiệp IP67', 'Bộ chia nguồn'],
    'products' => $allProducts->skip(10)->take(5)
    ])

    <!-- 7. Category Block 4: Cáp điện & Phụ kiện tủ điện -->
    @include('client.home.partials.category_block', [
    'title' => 'Cáp điện & Phụ kiện tủ điện',
    'subtitle' => 'Cáp điều khiển, dây điện, thanh cái, đầu cos, máng cáp',
    'icon' => 'fa-diagram-project',
    'leftBg' => 'from-indigo-900 to-slate-900',
    'subCategories' => ['Dây cáp điều khiển', 'Cáp động lực', 'Đầu cos dây điện', 'Máng ghen tủ điện'],
    'products' => $allProducts->skip(15)->take(5)
    ])

    <!-- 8. Consultation / Direct Quote Request Form -->
    @include('client.home.partials.consultation_form')

    <!-- 9. Technical Solutions & Articles -->
    @include('client.home.partials.solutions_news')

    <!-- 10. Partner Brand Carousel -->
    @include('client.home.partials.brand_carousel', ['brands' => $brands])
</div>
@endsection