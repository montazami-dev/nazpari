@extends('app.document')

@section('title', 'فروشگاه نازپری')

@section('content')
<script>window.footerPhone = @json($setting['footerPhone'] ?? '');</script>
    <link rel="stylesheet" href="{{ asset('css/storyStyles.css') }}">

    @session('clearStorage')
        <script>
            localStorage.clear();
        </script>
    @endsession

    <div id="messageBox"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-[#fdb4d0]
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           invisible opacity-0 -translate-y-4">
        {{-- <div
            class="w-10 h-10 shrink-0 rounded-xl bg-[#fde6f1]
                flex items-center justify-center text-[#ec4899]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div> --}}

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-[#16306c] text-center" id="messageTitle"></p>
        </div>

        <button type="button"
            onclick="this.closest('#messageBox').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-[#16306c]/50 hover:bg-[#fde6f1] hover:text-[#16306c] transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="contactMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-[#fdb4d0]
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('contactMessage')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-[#fde6f1]
                flex items-center justify-center text-[#ec4899]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-[#16306c]">
                {{ session('contactMessage') }}
            </p>
           
        </div>

        <button type="button"
            onclick="this.closest('#contactMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-[#16306c]/50 hover:bg-[#fde6f1] hover:text-[#16306c] transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
    <div id="setOrderMessage"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-[#fdb4d0]
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('clearStorage')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-[#fde6f1]
                flex items-center justify-center text-[#ec4899]">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-[#16306c]">
                سفارش با موفقیت ثبت شد
            </p>
            <p class="text-xs text-[#16306c]/60 mt-1">
                سفارش شما با موفقیت در سیستم ثبت گردید.
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#setOrderMessage').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-[#16306c]/50 hover:bg-[#fde6f1] hover:text-[#16306c] transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div id="passwordUpdate"
        class="fixed z-[9999] top-6 left-1/2 -translate-x-1/2
           w-[calc(100%-2rem)] sm:w-auto sm:min-w-[320px]
           flex items-center gap-3 px-4 py-3
           rounded-2xl bg-white border border-[#fdb4d0]
           shadow-[0_10px_40px_rgba(0,0,0,0.10)]
           transition-all duration-500
           @if (!session('success')) invisible opacity-0 -translate-y-4 @endif">

        <div
            class="w-10 h-10 shrink-0 rounded-xl bg-[#fde6f1]
                flex items-center justify-center text-[#ec4899]">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <p class="text-sm font-bold text-[#16306c]">
                عملیات موفقیت‌آمیز بود
            </p>

            <p class="text-xs text-[#16306c]/60 mt-1">
                {{ session('success') }}
            </p>
        </div>

        <button type="button"
            onclick="this.closest('#passwordUpdate').classList.add('invisible','opacity-0','-translate-y-4')"
            class="shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
               text-[#16306c]/50 hover:bg-[#fde6f1] hover:text-[#16306c] transition">

            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>


    <main class="w-full overflow-x-clip text-[#16306c]">

        {{-- HERO SLIDER: ظاهر جدید نازپری؛ منطق فقط از اسلایدر app.js --}}
@php
    $sliders = $setting['homeSlider'] ?? [];

    if (is_string($sliders)) {
        $sliders = json_decode($sliders, true) ?? [];
    }

    if (!is_array($sliders)) {
        $sliders = [];
    }
@endphp

<section id="slider" aria-roledescription="carousel" aria-label="معرفی فروشگاه"
    class="relative isolate h-[620px] touch-pan-y overflow-hidden bg-gradient-to-l from-[#e9d9f1] via-[#c4d6f5] to-[#b4cbf1] sm:h-[550px]">

    {{-- تزئینات پس‌زمینه --}}
    <span class="pointer-events-none absolute right-[4%] top-28 h-4 w-7 rotate-45 rounded-[100%_0] bg-[#fdb4d0]"></span>
    <span class="pointer-events-none absolute left-[60%] top-24 h-5 w-9 rotate-12 rounded-[100%_0] bg-[#b4cbf1]"></span>
    <span class="pointer-events-none absolute left-[12%] top-[18%] h-3 w-6 -rotate-12 rounded-[100%_0] bg-[#fdb4d0]/80"></span>
    <span class="pointer-events-none absolute right-[18%] top-[35%] h-5 w-8 rotate-[65deg] rounded-[100%_0] bg-[#b4cbf1]/80"></span>
    <span class="pointer-events-none absolute left-[42%] top-[48%] h-3 w-5 rotate-45 rounded-[100%_0] bg-[#fdb4d0]/70"></span>
    <span class="pointer-events-none absolute right-[8%] bottom-[22%] h-4 w-7 -rotate-12 rounded-[100%_0] bg-[#b4cbf1]"></span>
    <span class="pointer-events-none absolute left-[22%] bottom-[15%] h-5 w-8 rotate-45 rounded-[100%_0] bg-[#fdb4d0]/80"></span>
    <span class="pointer-events-none absolute right-[38%] bottom-[12%] h-3 w-5 rotate-[25deg] rounded-[100%_0] bg-[#b4cbf1]/70"></span>
    <span class="pointer-events-none absolute left-[75%] top-[12%] h-3 w-5 rotate-90 rounded-[100%_0] bg-[#fdb4d0]/60"></span>
    <span class="pointer-events-none absolute left-[5%] bottom-[35%] h-4 w-7 rotate-12 rounded-[100%_0] bg-[#b4cbf1]/70"></span>

    @if(count($sliders) > 0)

        {{-- اسلایدر داینامیک --}}
        @foreach($sliders as $index => $slider)

            <article data-slide
                aria-label="اسلاید {{ $index + 1 }} از {{ count($sliders) }}"
                class="group invisible absolute inset-0 opacity-0 transition-all duration-700 data-[active]:visible data-[active]:opacity-100"
                @if($index == 0) data-active @endif>

                <div class="absolute inset-x-0 top-20 md:top-10 flex h-[300px] items-center justify-center md:inset-y-0 md:left-[5%] md:right-auto md:h-auto md:w-1/2">

                    @if(!empty($slider['image']))
                        <img src="{{ asset('storage/' . $slider['image']) }}"
                            alt="{{ $slider['title1'] ?? '' }}"
                            class="h-full max-h-150 w-full object-contain [mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)]">
                    @endif

                </div>

                <div class="absolute inset-x-0 bottom-14 px-5 text-center md:inset-y-0 md:left-auto md:right-0 md:flex md:w-[45%] md:flex-col md:items-center md:justify-center md:pt-12 lg:pr-8">

                    <div class="translate-y-5 transition duration-700 delay-200 group-data-[active]:translate-y-0">

                        <p class="flex items-center justify-center gap-3 text-sm font-medium text-[#ec4899] md:text-lg">
                            <span class="h-px w-8 bg-[#ec4899]/50 lg:w-14"></span>
                            {{ $slider['title1'] ?? '' }}
                            <span class="h-px w-8 bg-[#ec4899]/50 lg:w-14"></span>
                        </p>

                        <h2 class="my-3 text-3xl font-black text-[#16306c] md:my-6 lg:text-5xl">
                            {{ $slider['title2'] ?? '' }}
                        </h2>

                        <p class="mb-5 text-base font-medium md:mb-7 md:text-xl">
                            {{ $slider['subtitle'] ?? '' }}
                        </p>

                        @if(!empty($slider['button_title']))
                            <a href="{{ $slider['button_link'] ?? '#' }}"
                                class="inline-flex items-center gap-3 rounded-full bg-[#fdb4d0] px-7 py-3 text-sm font-bold text-[#16306c] shadow-lg transition hover:-translate-y-0.5 hover:bg-[#ec4899] hover:text-white">

                                {{ $slider['button_title'] }}

                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M19 12H5m6-6-6 6 6 6"/>
                                </svg>

                            </a>
                        @endif

                    </div>
                </div>
            </article>

        @endforeach

    @else

        {{-- اسلایدر استاتیک اول --}}
        <article data-slide aria-label="اسلاید 1 از ۳"
            class="group invisible absolute inset-0 opacity-0 transition-all duration-700 data-[active]:visible data-[active]:opacity-100"
            data-active>

            <div class="absolute inset-x-0 top-20 md:top-10 flex h-[300px] items-center justify-center md:inset-y-0 md:left-[5%] md:right-auto md:h-auto md:w-1/2">

                <img src="{{ asset('img/banner/slide1.webp') }}" alt="عطر و ادکلن"
                    class="h-full max-h-150 w-full object-contain [mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)]">

            </div>

            <div class="absolute inset-x-0 bottom-14 px-5 text-center md:inset-y-0 md:left-auto md:right-0 md:flex md:w-[45%] md:flex-col md:items-center md:justify-center md:pt-12 lg:pr-8">

                <div class="translate-y-5 transition duration-700 delay-200 group-data-[active]:translate-y-0">

                    <p class="flex items-center justify-center gap-3 text-sm font-medium text-[#ec4899] md:text-lg">
                        <span class="h-px w-8 bg-[#ec4899]/50 lg:w-14"></span>
                        رایحه‌ای که می‌ماند
                        <span class="h-px w-8 bg-[#ec4899]/50 lg:w-14"></span>
                    </p>

                    <h2 class="my-3 text-3xl font-black text-[#16306c] md:my-6 lg:text-5xl">
                        عطر و ادکلن
                    </h2>

                    <p class="mb-5 text-base font-medium md:mb-7 md:text-xl">
                        امضای خوش‌بوی خودت را پیدا کن
                    </p>

                    <a href="{{ route('product.index') }}"
                        class="inline-flex items-center gap-3 rounded-full bg-[#fdb4d0] px-7 py-3 text-sm font-bold text-[#16306c] shadow-lg transition hover:-translate-y-0.5 hover:bg-[#ec4899] hover:text-white">

                        مشاهده محصول

                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5m6-6-6 6 6 6"/>
                        </svg>

                    </a>

                </div>
            </div>
        </article>

        {{-- اسلایدر استاتیک دوم --}}
        <article data-slide aria-label="اسلاید ۲ از ۳"
            class="group invisible absolute inset-0 opacity-0 transition-all duration-700 data-[active]:visible data-[active]:opacity-100">

            <div class="absolute inset-x-0 top-20 md:top-10 flex h-[300px] items-center justify-center md:inset-y-0 md:left-[5%] md:right-auto md:h-auto md:w-1/2">

                <img src="{{ asset('img/banner/slide2.webp') }}" alt="عطر و ادکلن"
                    class="h-full max-h-150 w-full object-contain [mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)]">

            </div>

            <div class="absolute inset-x-0 bottom-14 px-5 text-center md:inset-y-0 md:left-auto md:right-0 md:flex md:w-[45%] md:flex-col md:items-center md:justify-center md:pt-12 lg:pr-8">

                <div class="translate-y-5 transition duration-700 delay-200 group-data-[active]:translate-y-0">

                    <p class="flex items-center justify-center gap-3 text-sm font-medium text-[#ec4899] md:text-lg">
                        <span class="h-px w-8 bg-[#ec4899]/50 lg:w-14"></span>
                        لوازم آرایشی
                        <span class="h-px w-8 bg-[#ec4899]/50 lg:w-14"></span>
                    </p>

                    <h2 class="my-3 text-3xl font-black text-[#16306c] md:my-6 lg:text-5xl">
                        میکاپ و زیبایی
                    </h2>

                    <p class="mb-5 text-base font-medium md:mb-7 md:text-xl">
                        زیباییتو بسپر به نازپری
                    </p>

                    <a href="{{ route('product.index') }}"
                        class="inline-flex items-center gap-3 rounded-full bg-[#fdb4d0] px-7 py-3 text-sm font-bold text-[#16306c] shadow-lg transition hover:-translate-y-0.5 hover:bg-[#ec4899] hover:text-white">

                        دیدن محصول

                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5m6-6-6 6 6 6"/>
                        </svg>

                    </a>

                </div>
            </div>
        </article>

        {{-- اسلایدر استاتیک سوم --}}
        <article data-slide aria-label="اسلاید ۳ از ۳"
            class="group invisible absolute inset-0 opacity-0 transition-all duration-700 data-[active]:visible data-[active]:opacity-100">

            <div class="absolute inset-x-0 top-20 md:top-10 flex h-[300px] items-center justify-center md:inset-y-0 md:left-[5%] md:right-auto md:h-auto md:w-1/2">

                <img src="{{ asset('img/banner/slide3.webp') }}" alt="هدیه‌های زیبایی"
                    class="h-full max-h-150 w-full object-contain [mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)] [-webkit-mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)]">

            </div>

            <div class="absolute inset-x-0 bottom-14 px-5 text-center md:inset-y-0 md:left-auto md:right-0 md:flex md:w-[45%] md:flex-col md:items-center md:justify-center md:pt-12 lg:pr-8">

                <div class="translate-y-5 transition duration-700 delay-200 group-data-[active]:translate-y-0">

                    <p class="flex items-center justify-center gap-3 text-sm font-medium text-[#ec4899] md:text-lg">
                        <span class="h-px w-8 bg-[#ec4899]/50 lg:w-14"></span>
                        برای خودت یا عزیزانت
                        <span class="h-px w-8 bg-[#ec4899]/50 lg:w-14"></span>
                    </p>

                    <h2 class="my-3 text-3xl font-black text-[#16306c] md:my-6 lg:text-5xl">
                        هدیه‌های دوست‌داشتنی
                    </h2>

                    <p class="mb-5 text-base font-medium md:mb-7 md:text-xl">
                        با نازپری، زیبایی هدیه بده
                    </p>

                    <a href="{{ route('product.index') }}"
                        class="inline-flex items-center gap-3 rounded-full bg-[#fdb4d0] px-7 py-3 text-sm font-bold text-[#16306c] shadow-lg transition hover:-translate-y-0.5 hover:bg-[#ec4899] hover:text-white">

                        مشاهده محصول

                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 12H5m6-6-6 6 6 6"/>
                        </svg>

                    </a>

                </div>
            </div>
        </article>

    @endif

    {{-- دکمه قبلی --}}
    <button type="button" data-prev aria-label="اسلاید قبلی"
        class="absolute right-3 top-[45%] z-10 hidden h-10 w-10 place-items-center rounded-full bg-white/80 text-[#16306c] shadow transition hover:bg-white hover:text-[#ec4899] md:grid">

        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="m9 5 7 7-7 7"/>
        </svg>

    </button>

    {{-- دکمه بعدی --}}
    <button type="button" data-next aria-label="اسلاید بعدی"
        class="absolute left-3 top-[45%] z-10 hidden h-10 w-10 place-items-center rounded-full bg-white/80 text-[#16306c] shadow transition hover:bg-white hover:text-[#ec4899] md:grid">

        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="m15 5-7 7 7 7"/>
        </svg>

    </button>

    {{-- نقطه‌های اسلایدر --}}
    <div data-dots class="absolute inset-x-0 bottom-7 z-10 flex justify-center gap-2"></div>

</section>




        <!-- story start section -->
        @if(count($main_stories)>0)
            <div class='w-11/12 mx-auto flex justify-center mt-5'>
                <div class="flex items-center gap-3 mb-5 sm:mb-6">
                    <span class="w-8 sm:w-11 h-1 rounded-full bg-[#E8D9F1]"></span>
                    <h2 class="sm:text-xl lg:text-2xl font-black text-[#16306c]">
                        استوری ها
                    </h2>
                    <span class=" w-8 sm:w-11 h-1 rounded-full bg-[#B9CFF3]"></span>
                </div>
            </div>
            <div class="relative w-full md:pt-0 mb-6">

                <div class="w-11/12 mx-auto flex gap-5 pt-10 max-lg:pt-5 max-lg:gap-3 items-center max-lg:justify-start rounded-[10px] overflow-x-auto [&::-webkit-scrollbar]:w-[2px] [&::-webkit-scrollbar-thumb]:bg-[#0E2E48] [&::-webkit-scrollbar-thumb]:rounded-full">

                @foreach($main_stories as $main_story)
                @if(count($main_story->story) >= 1)
                    <section class="project-stories">
                        <div class="main_story-card" onclick="openStory({{$main_story->id}})">
                            <div class="main_story-ring">
                                <img src="{{ asset('/storage/main_story/' . $main_story->img) }}" alt=" ">
                            </div>
                            <span >{{$main_story->title}}</span>
                        </div>
                    </section>
                    
                    <!-- Story Viewer -->
                    <div class="main_story-modal" id="storyModal">
                        
                        <div class="main_story-container">

                            <div class="main_story-progress" id="storyProgress"></div>

                        <div class="main_story-header">
                            <div class="main_story-user">
                                <img src="{{ asset('/storage/main_story/' . $main_story->img) }}" alt="لوگو">
                                <div>
                                    <strong id="storyTitle"> هنوان سایت </strong>
                                    <small id="storyTime">{{$main_story->summry}}</small>
                                </div>
                            </div>

                            <button class="main_story-close" onclick="closeStory()">×</button>
                        </div>

                        <div class="main_story-content">
                            <div class="main_story-background" id="storyBackground"></div>

                            <img id="storyImage" src="" alt=" ">
                                <video
                                    id="storyVideo"
                                    playsinline
                                    preload="auto"
                                    style="display:none; position:absolute; inset:0; width:100%; height:100%; object-fit:cover; z-index:1;">
                                </video>
                            <div class="main_story-caption">
                                <h3 id="storyCaption"></h3>
                                <p id="storyDescription"></p>
                            </div>
                            
                            <button class="main_story-prev" onclick="prevStory({{$main_story->id}})"></button>
                            <button class="main_story-next" onclick="nextStory({{$main_story->id}})"></button>
                        </div>
                        
                    </div>
                </div>
                    @endif
                @endforeach

                
            </div>
            </div>
        @endif

        <!-- story end section -->






        {{-- CATEGORIES --}}
        @if(count($categories) > 0)
            <div class='w-11/12 mx-auto flex justify-center '>
                <div class="flex items-center gap-3 ">
                    <span class="w-8 sm:w-11 h-1 rounded-full bg-[#E8D9F1]"></span>
                    <h2 class="sm:text-xl lg:text-2xl font-black text-[#16306c]">
                        دسته بندی ها 
                    </h2>
                    <span class=" w-8 sm:w-11 h-1 rounded-full bg-[#B9CFF3]"></span>
                </div>
            </div>
            <section id="category" class="py-7 w-full ">
                <div class="w-11/12 mx-auto">

                    {{-- Categories --}}
                    <div class="flex gap-2 overflow-x-auto pb-4 snap-x snap-mandatory py-6 overflow-y-auto [&::-webkit-scrollbar]:h-0 [&::-webkit-scrollbar]:w-0 [&::-webkit-scrollbar-thumb]:rounded-full">

                        @foreach ($categories as $cat)
                            @if ($cat->title != 'بدون دسته بندی' && $cat->show_in_home==1)
                                    <a href="{{ route('category.relatedProducts', $cat->id) }}"
                                        class="group flex w-36 shrink-0 snap-start flex-col items-center gap-3 rounded-2xl bg-transparent p-2 text-center transition duration-300 hover:-translate-y-1 sm:w-48 border-none outline-none">

                                        <div class="relative size-28 overflow-hidden rounded-xl bg-[#eae6f4] ring-2 ring-white ring-offset-2 ring-offset-[#fde6f1] shadow-md transition duration-500 group-hover:scale-105 group-hover:ring-[#ec4899] sm:size-36 lg:size-40">
                                            <img src="{{ asset('storage/' . $cat->image ?? 'default.png') }}"
                                                alt="{{ $cat->title }}"
                                                loading="lazy"
                                                class="h-full w-full object-cover">
                                        </div>

                                        <h3 class="max-w-full text-xs font-bold leading-6 text-[#16306c] transition group-hover:text-[#ec4899] sm:text-sm">
                                            {{ $cat->title }}
                                        </h3>

                                    </a>
                            @endif
                        @endforeach

                    </div>
                </div>
            </section>
        @endif
        
        {{-- packs --}}
        @if(count($packs) > 0)
            <div class='w-11/12 mx-auto flex justify-center '>
                <div class="flex items-center gap-3 ">
                    <span class="w-8 sm:w-11 h-1 rounded-full bg-[#E8D9F1]"></span>
                    <h2 class="sm:text-xl lg:text-2xl font-black text-[#16306c]">
                        پک های محصول
                    </h2>
                    <span class=" w-8 sm:w-11 h-1 rounded-full bg-[#B9CFF3]"></span>
                </div>
            </div>
        <section id="category" class="py-7 w-full sm:py-9 lg:py-10">
            <div class="w-11/12 mx-auto">

                {{-- packs --}}
                <div
                    class="flex gap-3 overflow-x-auto pb-4 snap-x snap-mandatory
                    sm:gap-4
                    lg:grid lg:grid-cols-4 lg:gap-5 lg:overflow-visible lg:pb-0
                    overflow-y-auto
              [&::-webkit-scrollbar]:h-1.5
              [&::-webkit-scrollbar-thumb]:bg-[#16306c]
              [&::-webkit-scrollbar-thumb]:rounded-full">

                    @foreach ($packs as $pack)
                        @if ($pack->show_in_home ==1)
                            <a href="{{ route('pack.single', $pack->id) }}"
                                class="group flex w-[65%] shrink-0 snap-start h-[155px]
                               flex-col overflow-hidden rounded-2xl border border-[#fde6f1]
                               bg-white transition duration-300 hover:-translate-y-1
                               hover:shadow-lg hover:shadow-[#16306c]/10
                               sm:w-[45%] sm:h-[175px]
                               lg:w-auto lg:shrink">

                                <div class="relative min-h-0 flex-1 overflow-hidden bg-[#fde6f1]">
                                    <img src="{{ asset('storage/' . ($pack->image ?? 'default.png')) }}" alt="{{ $pack->title }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                </div>

                                <div
                                    class="flex h-11 shrink-0 items-center justify-between gap-2 bg-[#E6D9F1] px-3 sm:px-4">
                                    <h3 class="truncate text-xs sm:text-sm font-bold text-[#16306c]">
                                        {{ $pack->title }}
                                    </h3>

                                    <span
                                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#B5CCF1] text-white transition group-hover:-translate-x-1">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2">
                                            <path d="M19 12H5M12 19l-7-7 7-7" />
                                        </svg>
                                    </span>
                                </div>

                            </a>
                        @endif
                    @endforeach

                </div>
            </div>
        </section>
        @endif


        {{-- SERVICES --}}
        <div class='w-11/12 mx-auto flex justify-center '>
            <div class="flex items-center gap-3 mb-5 sm:mb-6">
                <span class="w-8 sm:w-11 h-1 rounded-full bg-[#E8D9F1]"></span>
                <h2 class="sm:text-xl lg:text-2xl font-black text-[#16306c]">
                    خدمات 
                </h2>
                <span class=" w-8 sm:w-11 h-1 rounded-full bg-[#B9CFF3]"></span>
            </div>
        </div>
         <section id="خدمات" class="w-full py-2 sm:py-4 bg-gradient-to-l from-[#e9d9f1] via-[#c4d6f5] to-[#b4cbf1]">
            <div class="w-11/12 mx-auto overflow-hidden rounded-2xl px-3 py-5 sm:px-6 sm:py-6">

                <div class="flex flex-col sm:grid sm:grid-cols-2 sm:lg:grid-cols-4 gap-3 lg:gap-5 items-start justify-start text-center">

                    @for ($i = 1; $i <= 4; $i++)

                        <div class="w-full flex items-center justify-evenly sm:justify-center gap-3 sm:gap-4 min-w-0 p-2 sm:p-3">

                            <div class="flex h-11 w-11 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-xl sm:rounded-2xl bg-white p-2.5 shadow-sm">
                                <img
                                    src="{{ asset('storage/'.$setting['serviceImage'.$i]) }}"
                                    alt=""
                                    loading="lazy"
                                    class="w-full h-full object-contain"
                                >
                            </div>

                            <div class="min-w-0 sm:max-w-full max-w-20">
                                <h3 class="text-xs sm:text-sm font-bold text-[#16306c] leading-6">
                                    {{ $setting['serviceTitle'.$i] }}
                                </h3>

                                <p class="mt-1 text-[10px] sm:text-xs leading-6 text-[#16306c]/60">
                                    {{ $setting['serviceSubTitle'.$i] }}
                                </p>
                            </div>

                        </div>

                    @endfor

                </div>
            </div>
        </section> 


        {{-- PRODUCTS --}}
        @if(count($newProducts) > 0)
        <section id="products" class="w-full py-12 lg:py-16">

            <div class="w-11/12 mx-auto">

                {{-- Title --}}
                <div class="text-center mb-9">
                    <div class="flex items-center justify-center gap-5">
                        <span class="w-8 sm:w-11 h-1 rounded-full bg-[#E8D9F1]"></span>

                        <h2 class="text-2xl md:text-3xl font-black">
                            محصولات محبوب
                        </h2>

                        <span class="w-8 sm:w-11 h-1 rounded-full bg-[#B9CFF3]"></span>
                    </div>

                    <p class="text-sm mt-3 text-[#16306c]">
                        انتخابی برتر از میان محصولات
                    </p>
                </div>

                {{-- Products Grid --}}
                <div
                    class="flex gap-4 overflow-x-auto pb-4 snap-x snap-mandatory
                    overflow-y-auto
                    [&::-webkit-scrollbar]:h-1.5
                    [&::-webkit-scrollbar-thumb]:bg-[#16306c]
                    [&::-webkit-scrollbar-thumb]:rounded-full
                    md:grid md:grid-cols-3 md:gap-4 md:overflow-visible md:pb-0
                    lg:grid-cols-5 lg:gap-5">

                    @foreach ($newProducts as $product)
                        @php
                            $defaultValueIds = $product->default_value_ids ?? [];

                            $defaultFeatureValueId = !empty($defaultValueIds) ? end($defaultValueIds) : null;

                            // قیمت‌ها و موجودی (برای محصول ساده: خود محصول)
                            $displayPrimaryPrice = $product->primary_price;
                            $displaySpecialPrice = $product->secondary_price;
                            $displayThirdPrice = $product->third_price;
                            $displayCount = $product->count;

                            // محصول متغیر: قیمت و موجودی از خود ترکیب پیش‌فرض خوانده می‌شود
                            $featureTree = json_decode(json_encode($product->product_features ?? []), true) ?: [];
                            $defaultLeaf = null;
                            $defaultSelectedFeatures = [];

                            // مسیر کامل ویژگی‌های ترکیب پیش‌فرض را دقیقاً با ساختار سینگل می‌سازیم.
                            // cart.js این آرایه را از data-selected-features می‌خواند.
                            if (!empty($featureTree) && $defaultFeatureValueId) {
                                $findLeafWithPath = function ($features, $selectedPath = []) use (&$findLeafWithPath, $defaultFeatureValueId) {
                                    foreach ($features as $feature) {
                                        foreach (($feature['values'] ?? []) as $value) {
                                            $currentPath = $selectedPath;
                                            $currentPath[] = [
                                                'feature' => $feature['name'] ?? $feature['title'] ?? '',
                                                'value' => $value['name'] ?? $value['title'] ?? '',
                                                'id' => $value['id'] ?? null,
                                            ];

                                            $children = $value['children'] ?? [];

                                            if (empty($children)) {
                                                if ((string) ($value['id'] ?? '') === (string) $defaultFeatureValueId) {
                                                    return [
                                                        'leaf' => $value,
                                                        'path' => $currentPath,
                                                    ];
                                                }
                                            } else {
                                                $found = $findLeafWithPath($children, $currentPath);
                                                if ($found) return $found;
                                            }
                                        }
                                    }

                                    return null;
                                };

                                $defaultResult = $findLeafWithPath($featureTree);
                                if ($defaultResult) {
                                    $defaultLeaf = $defaultResult['leaf'];
                                    $defaultSelectedFeatures = $defaultResult['path'];
                                }
                            }

                            if ($defaultLeaf) {
                                $displayPrimaryPrice = $defaultLeaf['original_price'] ?? null;
                                $displaySpecialPrice = $defaultLeaf['special_price'] ?? null;
                                $displayThirdPrice = $defaultLeaf['third_price'] ?? null;
                                $displayCount = $defaultLeaf['count'] ?? 0;
                            }

                            // محصول متغیر بدون ترکیب پیش‌فرض: قیمتش مشخص نیست و مستقیم قابل خرید نیست
                            $needsSelection = !empty($featureTree) && !$defaultLeaf;

                            // قیمت نهایی قابل پرداخت
                            $hasThirdPrice = $displayThirdPrice !== null && $displayThirdPrice !== '';
                            $isFreeByThirdPrice = $hasThirdPrice && (float) $displayThirdPrice === 0.0;
                            $displayFinalPrice = $hasThirdPrice
                                ? (float) $displayThirdPrice
                                : (((float) $displaySpecialPrice > 0) ? $displaySpecialPrice : $displayPrimaryPrice);
                            $needsPriceInquiry = !$hasThirdPrice && (float) $displayFinalPrice <= 0;
                            // قیمت اصلی هر وقت قیمت ویژه (حتی رایگان) کمتر از آن باشد خط می‌خورد
                            $hasDiscountedPrice = !$needsPriceInquiry && (float) $displayPrimaryPrice > 0 && (float) $displayFinalPrice < (float) $displayPrimaryPrice;
                        @endphp

                        <div class="products group flex flex-col h-full min-w-0
                            w-[65%] shrink-0 snap-start
                            md:w-auto md:shrink
                            bg-white rounded-[22px] border border-[#f4d9e7]
                            p-3 shadow-md shadow-[#16306c]/5 hover:shadow-xl hover:-translate-y-1
                            transition duration-300"
                            data-product-id="{{ $product->id }}">

                            {{-- Product Image + Favorite --}}
                            <div class="relative">
                                @if ($hasThirdPrice && $hasDiscountedPrice)
                                    <span class="absolute top-2 right-2 z-10 inline-flex items-center gap-1.5 rounded-full border border-amber-200/90 bg-gradient-to-l from-amber-500 to-orange-400 px-3 py-1.5 text-[11px] font-black text-white shadow-lg shadow-amber-900/20 ring-2 ring-white/80">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="m12 2 2.35 6.65L21 11l-6.65 2.35L12 20l-2.35-6.65L3 11l6.65-2.35L12 2Z" />
                                            <path d="m19 15 .9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9L19 15Z" />
                                        </svg>
                                        تخفیف ویژه
                                    </span>
                                @endif
                                <a href="{{ route('product.show', $product->id) }}">
                                    <div class="overflow-hidden rounded-[15px] bg-[#eae6f4]">
                                        <img src="{{ asset('storage/' . ($product->image ?? 'default.png')) }}" alt="{{ $product->title }}"
                                            loading="lazy"
                                            class="w-full aspect-square object-cover group-hover:scale-105 transition duration-500">
                                    </div>
                                </a>

                                    @php
                                        $isFavorite = in_array(
                                            (int) $product->id,
                                            array_map('intval', $favoriteProductIds ?? []),
                                            true
                                        );
                                    @endphp

                                    <button type="button"
                                        class="favorite-btn absolute top-2 left-2 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/95 text-[#16306c]/60 shadow-md transition-all duration-200 hover:scale-110 disabled:cursor-wait disabled:opacity-60 active:scale-75"
                                        data-product-id="{{ $product->id }}"
                                        data-add-url="{{ route('favoriteProduct.add', $product->id) }}"
                                        data-remove-url="{{ route('favoriteProduct.remove', $product->id) }}"
                                        data-favorited="{{ $isFavorite ? '1' : '0' }}"
                                        aria-label="{{ $isFavorite ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول' }}"
                                        aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">

                                        <svg class="favorite-icon h-5 w-5 transition-colors duration-200 {{ $isFavorite ? 'text-red-500' : 'text-[#16306c]/60' }}"
                                            viewBox="0 0 24 24" fill="{{ $isFavorite ? 'currentColor' : 'none' }}"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>
                                    </button>
                            </div>

                            {{-- Product Title --}}
                            <a href="{{ route('product.show', $product->id) }}">
                                <h3 class="font-bold text-sm mt-4 text-center line-clamp-1 text-[#16306c]">
                                    {{ $product->title }}
                                </h3>
                                <h4 class="mt-2 text-center text-xs leading-6 text-[#746b7c] line-clamp-2 min-h-[48px]">
                                    {{ $product->summary }}
                                </h4>
                            </a>

                            {{-- Price --}}
                            {{-- Price --}}
                            <div class="flex flex-wrap justify-center items-center gap-2 mt-4 min-h-8">

                                @if ($isFreeByThirdPrice)
                                    @if ($hasDiscountedPrice)
                                        <del class="text-xs text-[#16306c]/50">{{ number_format($displayPrimaryPrice) }}</del>
                                    @endif
                                    <span class="font-black text-emerald-700 text-sm">رایگان</span>
                                @elseif ($needsPriceInquiry)
                                    {{-- متن «جهت استعلام قیمت» فقط یک بار و روی دکمه نمایش داده می‌شود --}}
                                @elseif ($hasDiscountedPrice)
                                    <del class="text-xs text-[#16306c]/50">{{ number_format($displayPrimaryPrice) }}</del>
                                    <span class="font-black text-[#16306c] text-sm">
                                        {{ number_format($displayFinalPrice) }} <span class="text-xs">تومان</span>
                                    </span>
                                @else
                                    <span class="font-black text-[#16306c] text-sm">
                                        {{ number_format($displayFinalPrice) }} <span class="text-xs">تومان</span>
                                    </span>
                                @endif

                            </div>

                            {{-- Add To Cart --}}
                            <div class="addToCartBtns mt-auto h-11 shrink-0" data-product-id="{{ $product->id }}"
                                data-count="{{ $displayCount }}" data-value-ids='@json($defaultValueIds)'
                                data-feature-value-id="{{ $defaultFeatureValueId }}"
                                data-selected-features='@json($defaultSelectedFeatures)'
                                data-original-price="{{ $displayPrimaryPrice }}"
                                data-special-price="{{ $displaySpecialPrice }}"
                                data-third-price="{{ $displayThirdPrice }}">

                                @if ($needsSelection)
                                    {{-- محصول متغیر بدون ترکیب پیش‌فرض: قیمت و موجودی بعد از انتخاب ویژگی مشخص می‌شود --}}
                                    <a href="{{ route('product.show', $product->id) }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-[#fde6f1] text-xs font-bold text-[#16306c]/80">
                                        انتخاب ویژگی
                                    </a>
                                @elseif ($needsPriceInquiry)
                                    <a href="tel:{{ $setting['footerPhone'] ?? '' }}"
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-[#fde6f1] text-xs font-bold text-[#16306c]/80">
                                        استعلام قیمت
                                    </a>
                                @elseif ((int) $displayCount < 1)
                                    <button type="button" disabled
                                        class="flex w-full h-full items-center justify-center rounded-xl bg-[#fde6f1] text-xs font-bold text-[#16306c]/50 cursor-not-allowed">
                                        ناموجود
                                    </button>
                                @else
                                    <button type="button" onclick="addToCart(this)"
                                        class="w-full h-full flex items-center justify-center gap-2 text-xs cursor-pointer rounded-full bg-[#fdb4d0] text-[#16306c] font-bold transition-all duration-300 hover:bg-[#ec4899] hover:text-white disabled:hover:bg-[#fdb4d0] disabled:hover:text-[#16306c]">

                                        <span class="font-bold">افزودن به سبد خرید</span>

                                        {{-- <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7"
                                            viewBox="0 0 24 24">

                                            <path d="M3 3h2l2.5 12.5a2 2 0 002 1.5h8.8a2 2 0 002-1.6L22 8H6" />

                                        </svg> --}}

                                    </button>
                                @endif

                            </div>

                        </div>
                    @endforeach

                </div>

            </div>

        </section>
        @endif

@if(count($brands) > 0)
    <div class="w-11/12 mx-auto flex justify-center">
        <div class="flex items-center gap-3">
            <span class="w-8 sm:w-11 h-1 rounded-full bg-[#E8D9F1]"></span>
            <h2 class="sm:text-xl lg:text-2xl font-black text-[#16306c]">
                برندهای ما
            </h2>
            <span class="w-8 sm:w-11 h-1 rounded-full bg-[#B9CFF3]"></span>
        </div>
    </div>

    <section id="brands" class="w-full py-8">
        <div class="w-11/12 mx-auto">
            <div class="flex gap-5 overflow-x-auto px-2 py-6 snap-x snap-mandatory
                        [&::-webkit-scrollbar]:h-0">

                @foreach ($brands as $brand)
                    @if ($brand->show_in_home == 1 && $brand->is_active == 1)

                        <a href="{{ route('brand.relatedProducts',['brand'=>$brand->id]) }}"
                           class="group flex w-52 shrink-0 snap-start flex-col items-center
                                  gap-3 overflow-hidden rounded-3xl border border-[#e8d9f1]
                                  bg-white shadow-[0_5px_20px_rgba(190,180,220,0.13)]
                                  transition-all duration-300
                                  hover:-translate-y-2 hover:border-[#c4d6f5]
                                  hover:shadow-[0_12px_28px_rgba(190,180,220,0.25)]
                                  sm:w-64 lg:w-72">

                            {{-- Brand Logo --}}
                            <div class="flex h-24 w-full items-center justify-center
                                        overflow-hidden rounded-2xl bg-gradient-to-br
                                        from-[#f9f4fb] to-[#edf3fc] p-3
                                        sm:h-28 lg:h-32">

                                @if(!empty($brand->logo_path))
                                    <img src="{{ asset('storage/' . $brand->logo_path) }}"
                                         alt="{{ $brand->title }}"
                                         loading="lazy"
                                         class="h-full w-full object-contain">
                                @else
                                    <span class="text-lg font-black text-[#16306c]">
                                        {{ $brand->title }}
                                    </span>
                                @endif

                            </div>

                            <h3 class="text-sm font-extrabold text-[#16306c]
                                       transition-colors duration-300
                                       group-hover:text-[#ec4899]">
                                {{ $brand->title }}
                            </h3>

                            <span class="h-1 w-8 rounded-full bg-gradient-to-l
                                         from-[#B9CFF3] to-[#E8D9F1]
                                         transition-all duration-300 group-hover:w-14">
                            </span>

                        </a>

                    @endif
                @endforeach

            </div>
        </div>
    </section>
@endif





        {{-- PROMOTIONAL BANNER + SERVICE BENEFITS (new homepage visual) --}}
<section data-reveal
    class="relative mx-auto my-10 flex w-11/12 flex-col overflow-hidden rounded-3xl bg-[#bdd1f3] shadow-lg md:min-h-44 md:flex-row">

    @if($setting['secondBanner'])
        <img
            src="{{ asset('storage/'.$setting['secondBanner']) }}"
            @if($setting['secondBannerTitle'])
                alt="{{ $setting['secondBannerTitle'] }}"
            @else
                alt="پیشنهادهای زیبایی نازپری"
            @endif
            loading="lazy"
            class="h-48 w-full shrink-0 object-cover
            [mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)]
            [-webkit-mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)]
            md:h-44 md:w-[42%] md:max-w-[42%]
            md:[mask-image:linear-gradient(to_left,black_0%,black_65%,transparent_100%)]
            md:[-webkit-mask-image:linear-gradient(to_left,black_0%,black_65%,transparent_100%)]"
        >
    @else
        <img
            src="{{ asset('img/banner/banner.jpg') }}"
            alt="پیشنهادهای زیبایی نازپری"
            loading="lazy"
            class="h-48 w-full shrink-0 object-cover
            [mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)]
            [-webkit-mask-image:linear-gradient(to_bottom,black_0%,black_65%,transparent_100%)]
            md:h-44 md:w-[42%] md:max-w-[42%]
            md:[mask-image:linear-gradient(to_left,black_0%,black_65%,transparent_100%)]
            md:[-webkit-mask-image:linear-gradient(to_left,black_0%,black_65%,transparent_100%)]"
        >
    @endif

    <div class="flex min-w-0 flex-1 items-center justify-center p-6 text-center">
        <div>

            @if($setting['secondBannerTitle'])
                <h2 class="text-2xl font-black text-[#16306c] md:text-3xl">
                    {{ $setting['secondBannerTitle'] }}
                </h2>
            @else
                <h2 class="text-2xl font-black text-[#16306c] md:text-3xl">
                    تجربه خریدی لذت‌بخش
                </h2>
            @endif

            @if($setting['secondBannerSubtitle'])
                <p class="my-3 text-sm text-[#16306c] md:text-base">
                    {{ $setting['secondBannerSubtitle'] }}
                </p>
            @else
                <p class="my-3 text-sm text-[#16306c] md:text-base">
                    با نازپری، زیبایی رو به خودت هدیه بده!
                </p>
            @endif

            <a
                @if($setting['secondBannerButtonLink'])
                    href="{{ url($setting['secondBannerButtonLink']) }}"
                @else
                    href="{{ route('aboutUs.clientList') }}"
                @endif
                class="inline-flex items-center gap-2 rounded-full bg-[#16306c] px-7 py-3 text-xs font-bold text-white transition hover:bg-[#ec4899]"
            >
                @if($setting['secondBannerButton'])
                    {{ $setting['secondBannerButton'] }}
                @else
                    مشاهده راهنمای خرید
                @endif

                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5m6-6-6 6 6 6"/>
                </svg>
            </a>

        </div>
    </div>

</section>


        {{-- CUSTOMER REVIEWS --}}
        @if(count($staticUsers) > 0)
            <section id="reviews" dir="rtl"
                class="relative isolate overflow-hidden
                w-11/12 mx-auto my-10
                py-9 sm:py-12
                rounded-[30px]
                bg-gradient-to-br from-[#F9EAF2] via-[#F1F0FA] to-[#E5EEFC]">

                {{-- Decorative Background --}}
                <div class="absolute inset-0 -z-10 pointer-events-none overflow-hidden">
                    <span class="absolute -top-16 -right-12 w-56 h-56 rounded-full bg-[#FDB4D0]/40 blur-3xl"></span>
                    <span class="absolute -bottom-20 -left-10 w-64 h-64 rounded-full bg-[#B4CBF1]/50 blur-3xl"></span>
                    <span class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-40 rounded-full bg-white/40 blur-3xl"></span>
                </div>

                <div class="w-full mx-auto px-5 lg:px-8">

                    {{-- Heading --}}
                    <div class="text-center mb-8 sm:mb-10">

                        <span class="inline-flex items-center gap-2 rounded-full
                            bg-white/75 border border-white px-4 py-1.5
                            text-[10px] sm:text-xs font-bold text-[#EC4899] mb-3">
                            <span class="w-2 h-2 rounded-full bg-[#EC4899]"></span>
                            تجربه خرید از نازپری
                        </span>

                        <h2 class="text-xl sm:text-2xl lg:text-3xl font-black text-[#16306c]">
                            رضایت مشتریان ما
                        </h2>

                        <p class="mt-2 text-xs sm:text-sm text-[#667394]">
                            اعتماد شما، بزرگ‌ترین انگیزه ما برای بهتر شدن است.
                        </p>

                        <div class="flex items-center justify-center gap-1.5 mt-4">
                            <span class="w-8 h-1 rounded-full bg-[#FDB4D0]"></span>
                            <span class="w-3 h-1 rounded-full bg-[#B4CBF1]"></span>
                            <span class="w-3 h-1 rounded-full bg-[#EC4899]/60"></span>
                        </div>

                    </div>

                    {{-- Reviews --}}
                    <div class="flex gap-3 sm:gap-4 overflow-x-auto w-full pb-4 snap-x snap-mandatory [&::-webkit-scrollbar]:h-1 [&::-webkit-scrollbar-track]:bg-white/40 [&::-webkit-scrollbar-track]:rounded-full [&::-webkit-scrollbar-thumb]:bg-[#B4CBF1] [&::-webkit-scrollbar-thumb]:rounded-full">

                        @foreach ($staticUsers as $staticUser)
                            <div class="relative group bg-white/90 backdrop-blur-sm rounded-[24px] border border-white px-4 py-5 sm:px-5 w-full max-w-[240px] min-w-[240px] md:max-w-[280px] md:min-w-[280px] lg:max-w-[300px] lg:min-w-[300px] h-[260px] md:h-[250px] flex flex-col items-center justify-center snap-center shadow-[0_8px_28px_rgba(22,48,108,0.07)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_14px_35px_rgba(22,48,108,0.12)]">

                                {{-- Quote Decoration --}}
                                <span class="absolute top-3 right-4text-4xl leading-none font-seriftext-[#FDB4D0] opacity-80">“</span>

                                {{-- User Image --}}
                                <div class="relative shrink-0">
                                    <div class="absolute -inset-1 rounded-full bg-gradient-to-br from-[#FDB4D0] to-[#B4CBF1]"></div>

                                    <img src="{{ asset('img/user.png') }}" alt="{{ $staticUser->name }}" class="relative w-14 h-14 md:w-16 md:h-16 lg:w-[72px] lg:h-[72px] rounded-full object-cover border-[3px] border-white">
                                </div>

                                {{-- User Name --}}
                                <h3 class="mt-3 text-xs md:text-sm font-black text-[#16306c] shrink-0">
                                    {{ $staticUser->name }}
                                </h3>

                                {{-- Small Accent --}}
                                <div class="flex items-center gap-1 mt-2 mb-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#FDB4D0]"></span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#B4CBF1]"></span>
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#EC4899]/70"></span>
                                </div>

                                {{-- Review Text --}}
                                <p class="mt-1 text-[11px] md:text-xs lg:text-sm
                                    text-[#596783] leading-6 md:leading-7
                                    text-center line-clamp-3 overflow-hidden">
                                    {{ $staticUser->message }}
                                </p>

                            </div>
                        @endforeach

                    </div>

                </div>
            </section>
        @endif


        {{-- ABOUT BANNER --}}
        {{-- <section id="about" class="pb-8 sm:pb-10">

    <div class="relative mx-auto min-h-[150px] sm:min-h-[165px] w-[92%] max-w-[1440px] overflow-hidden rounded-2xl bg-[#fde6f1]">

        <img
            src="{{ asset('storage/'.$setting['secondBanner']) }}"
            alt="درباره نازپری"
            loading="lazy"
            class="absolute inset-0 h-full w-full object-cover object-left"
        >

        <div class="absolute inset-0 bg-gradient-to-l from-[#fde6f1] via-[#fde6f1]/95 to-transparent"></div>

        <div class="absolute right-0 top-0 z-10 flex h-full w-[52%] flex-col items-start justify-center gap-2 px-4 sm:px-8 text-right">

            <span class="text-xs font-bold text-[#16306c]/60">
                درباره نازپری
            </span>

            <h2 class="text-lg sm:text-2xl font-black leading-relaxed text-[#16306c]">
                {{ $setting['secondBannerTitle'] }}
            </h2>

            <p class="line-clamp-2 text-[10px] sm:text-xs leading-6 text-[#16306c]">
                {{ $setting['secondBannerSubtitle'] }}
            </p>

            <a href="{{ route('aboutUs.list') }}"
            class="mt-1 inline-flex items-center gap-2 rounded-lg bg-[#16306c] px-4 py-2 text-[10px] sm:text-xs font-bold text-white transition hover:bg-[#ec4899]">

                {{ $setting['secondBannerButton'] }}

                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>

            </a>
        </div>

    </div>
</section> --}}

    </main>
    <script>
        const contactMessage = document.getElementById('contactMessage')
        let timeout

        if (contactMessage && !contactMessage.classList.contains('invisible')) {
            setTimeout(() => {
                contactMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        
        const setOrderMessage = document.getElementById('setOrderMessage')

        function showMessage(content){
            document.getElementById('messageBox').classList.remove('invisible', 'opacity-0', '-translate-y-4')
            document.getElementById('messageTitle').innerText = content
            clearTimeout(timeout)
            timeout = setTimeout(()=>{
                document.getElementById('messageBox').classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }

        if (setOrderMessage && !setOrderMessage.classList.contains('invisible')) {
            setTimeout(() => {
                setOrderMessage.classList.add('invisible', 'opacity-0', '-translate-y-4')
            }, 3000)
        }
        // Favorite products: add / remove with AJAX
        document.addEventListener('click', function (event) {
            const button = event.target.closest('.favorite-btn');

            if (!button || button.disabled) return;

            const isFavorite = button.dataset.favorited === '1';
            const url = isFavorite ? button.dataset.removeUrl : button.dataset.addUrl;
            const icon = button.querySelector('.favorite-icon');
            const previousIcon = icon.innerHTML;

            button.disabled = true;

            // نمایش لودر روی قلب
            icon.innerHTML = `
                <circle cx="12" cy="12" r="9" fill="none" stroke="currentColor" stroke-width="2" opacity=".25"></circle>
                <path d="M21 12a9 9 0 0 0-9-9" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"></path>
            `;
            icon.classList.add('animate-spin');

            $.ajax({
                url: url,
                type: 'GET',
                dataType: 'json',

                success: function (response) {
                    if (response.success) {
                        const newState = !isFavorite;

                        button.dataset.favorited = newState ? '1' : '0';
                        button.setAttribute('aria-pressed', newState ? 'true' : 'false');
                        button.setAttribute(
                            'aria-label',
                            newState ? 'حذف از پسندیده‌ها' : 'پسندیدن محصول'
                        );

                        icon.innerHTML = `
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                        `;

                        icon.setAttribute('fill', newState ? 'currentColor' : 'none');
                        icon.classList.toggle('text-red-500', newState);
                        icon.classList.toggle('text-[#16306c]/60', !newState);
                    } else {
                        icon.innerHTML = previousIcon;
                        // alert(response.message || 'عملیات انجام نشد.');
                        showMessage(response.message || 'عملیات انجام نشد.');
                    }
                },

                error: function (xhr) {
                    icon.innerHTML = previousIcon;
                    // alert(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                    showMessage(xhr.responseJSON?.message || 'خطا در ثبت علاقه‌مندی');
                },

                complete: function () {
                    icon.classList.remove('animate-spin');
                    button.disabled = false;
                }
            });
        });

        const passwordUpdate = document.getElementById('passwordUpdate')

        if (passwordUpdate && !passwordUpdate.classList.contains('invisible')) {
            setTimeout(() => {
                passwordUpdate.classList.add(
                    'invisible',
                    'opacity-0',
                    '-translate-y-4'
                )
            }, 3000)
        }







    //////////////////////////////////////////        story section \\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\
        let datas 
        let id_main_story
        let currentStory = 0;
        let animationFrame;
        let startTime = 0;
        let elapsed = 0;
        let paused = false;
        const duration = 5000;
        const modal = document.getElementById("storyModal");
        const image = document.getElementById("storyImage");
        const video = document.getElementById("storyVideo");
        const background = document.getElementById("storyBackground");
        const progress = document.getElementById("storyProgress");

        function openStory(id) {
            $.ajax({
                url: "{{route('main_story.add_store')}}",
                type: "POST",
                dataType: "json",
                data: {'_token' : "{{csrf_token()}}" , 'id' : id},
                success: function(data){
                    datas = data
                    id_main_story = id
                    currentStory = 0;
                    modal.classList.add("active");
                    document.body.style.overflow = "hidden";
                    console.log(datas)
                    console.log(id_main_story)
                    showStory(data);
                }
            })
        }
        function closeStory() {
            cancelAnimationFrame(animationFrame);

            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;

            modal.classList.remove("active");
            document.body.style.overflow = "";
        }
        function showStory(data) {
            cancelAnimationFrame(animationFrame);
            video.pause();
            video.onended = null;
            video.onloadedmetadata = null;
            paused = false;
            elapsed = 0;
            const story = data[currentStory];
            document.getElementById("storyTitle").textContent = story.title;
            document.getElementById("storyCaption").textContent = story.title;
            document.getElementById("storyDescription").textContent = story.summry;
            background.style.backgroundImage = `bg-[url("asset('storage/story/')")]` + story.path;
            console.log(background)
            progress.innerHTML = "";
            data.forEach((item, index) => {
                const bar = document.createElement("div");
                bar.className = "progress-item";

                const fill = document.createElement("div");
                fill.className = "progress-fill";

                if (index < currentStory) {
                    fill.style.width = "100%";
                }

                bar.appendChild(fill);
                progress.appendChild(bar);
            });
            if (story.format === "mp4") {
                image.style.display = "none";
                video.style.display = "block";
                video.controls = false;
                video.muted = false;
                video.src = `{{asset('storage/story')}}`+ '/' + story.path;
                video.load();
                // console.log(video.src)
                video.onloadedmetadata = () => {
                    if (!modal.classList.contains("active")) return;

                    video.play().then(() => {
                        startProgress(data);
                    }).catch(() => {
                        // اگر مرورگر پخش خودکار با صدا را مسدود کرد
                        video.controls = true;
                    });
                };

                video.onended = () => {
                    nextStory(data);
                };

            } else {
                console.log("img")
                video.style.display = "none";
                video.removeAttribute("src");
                video.load();

                image.style.display = "block";
                image.src = `{{asset('/storage/story')}}`+ '/' + story.path;
                console.log(image.src)
                startProgress(data);
            }
        }
        function startProgress(data) {
            paused = false;
            startTime = performance.now() - elapsed;

            function update(now) {
                if (paused || !modal.classList.contains("active")) return;

                let percentage;

                if (data[currentStory].format === "mp4") {
                    if (!video.duration || !isFinite(video.duration)) {
                        animationFrame = requestAnimationFrame(update);
                        return;
                    }

                    percentage = (video.currentTime / video.duration) * 100;

                } else {
                    elapsed = now - startTime;
                    percentage = (elapsed / duration) * 100;
                }

                const fill = progress.children[currentStory]
                    .querySelector(".progress-fill");

                fill.style.width = Math.min(percentage, 100) + "%";

                if (
                    data[currentStory].format !== "mp4" &&
                    elapsed >= duration
                ) {
                    nextStory();
                    return;
                }

                animationFrame = requestAnimationFrame(update);
            }

            animationFrame = requestAnimationFrame(update);
        }
        function nextStory() {

            if (currentStory < datas.length - 1) {
                currentStory++;
                showStory(datas);
            } else {
                closeStory();
            }

        }
        function prevStory() {

            if (currentStory > 0) {
                currentStory--;
                showStory(datas);
            }

        }
        function pauseStory() {

            if (paused) return;

            paused = true;
            cancelAnimationFrame(animationFrame);

            if (datas[currentStory].format === "mp4") {
                video.pause();
            } else {
                elapsed = performance.now() - startTime;
            }

        }
        function resumeStory() {

            if (!paused) return;

            if (datas[currentStory].format === "mp4") {

                video.play().then(() => {
                    startProgress(datas);
                }).catch(() => {});

            } else {

                paused = false;
                startProgress(datas);

            }

        }
        if(modal !== null){
            modal.addEventListener("mouseenter", () => {
                pauseStory()
            });
            modal.addEventListener("mouseleave", () => {
                resumeStory();
            });
        }

        document.addEventListener("keydown", (e) => {
            if (modal !== null && !modal.classList.contains("active")) return;

            if (e.key === "ArrowRight") prevStory(id_main_story);
            if (e.key === "ArrowLeft") nextStory(id_main_story);
            if (e.key === "Escape") closeStory();
        });

        // اتصال توابع به دکمه‌های HTML
        window.openStory = openStory;
        window.closeStory = closeStory;
        window.nextStory = nextStory;
        window.prevStory = prevStory;

        // اسلایدر قدیمی (.slides / .slide) حذف شد؛ ساختار فعلی صفحه با #slider و [data-slide] کنترل می‌شود.
        // حذف کد قدیمی از خطای null و توقف اجرای اسکریپت‌های بعدی جلوگیری می‌کند.
        // اسلایدر صفحه اصلی: منطق مستقل؛ سایر اسکریپت‌های پروژه بدون تغییر
        (() => {
            const slider = document.querySelector('#slider');
            if (!slider) return;

            const slides = [...slider.querySelectorAll('[data-slide]')];
            const dotsBox = slider.querySelector('[data-dots]');
            const nextButton = slider.querySelector('[data-next]');
            const prevButton = slider.querySelector('[data-prev]');
            if (!slides.length || !dotsBox || !nextButton || !prevButton) return;

            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let current = 0;
            let timer;

            const dots = slides.map((slide, index) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'h-2.5 w-2.5 rounded-full bg-white shadow transition-all';
                button.setAttribute('aria-label', 'اسلاید ' + (index + 1));
                button.addEventListener('click', () => go(index));
                dotsBox.appendChild(button);
                return button;
            });

            function stop() {
                window.clearTimeout(timer);
            }

            function play() {
                stop();
                if (!reducedMotion && !document.hidden) {
                    timer = window.setTimeout(() => go(current + 1), 5500);
                }
            }

            function go(index) {
                current = (index + slides.length) % slides.length;

                slides.forEach((slide, slideIndex) => {
                    const active = slideIndex === current;
                    slide.toggleAttribute('data-active', active);
                    slide.inert = !active;
                });

                dots.forEach((dot, dotIndex) => {
                    const active = dotIndex === current;
                    dot.setAttribute('aria-current', active ? 'true' : 'false');
                    dot.classList.toggle('w-7', active);
                    dot.classList.toggle('bg-[#ec4899]', active);
                });

                play();
            }

            nextButton.addEventListener('click', () => go(current + 1));
            prevButton.addEventListener('click', () => go(current - 1));
            slider.addEventListener('mouseenter', stop);
            slider.addEventListener('mouseleave', play);
            document.addEventListener('visibilitychange', () => document.hidden ? stop() : play());

            let startX = null;
            slider.addEventListener('pointerdown', event => {
                startX = event.clientX;
            });
            slider.addEventListener('pointerup', event => {
                if (startX === null) return;
                const distance = event.clientX - startX;
                if (Math.abs(distance) > 50) go(current + (distance > 0 ? 1 : -1));
                startX = null;
            });
            slider.addEventListener('pointercancel', () => {
                startX = null;
            });
            slider.addEventListener('keydown', event => {
                if (event.key === 'ArrowLeft') go(current + 1);
                if (event.key === 'ArrowRight') go(current - 1);
            });

            slider.querySelectorAll('img').forEach(image => {
                image.draggable = false;
            });

            go(0);
        })();

    </script>
@endsection
