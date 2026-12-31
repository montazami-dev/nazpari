```blade
@extends('admin.app.dashboard')

@section('title', 'تنظیمات اسلایدر')

@section('content')

<div class="max-w-4xl mx-auto space-y-5">

    {{-- عنوان صفحه --}}
    <div class="flex justify-between items-center flex-wrap gap-3">
        <div>
            <h2 class="text-xl font-bold text-gray-800">تنظیمات اسلایدر</h2>
            <p class="text-xs text-gray-500 mt-1">مدیریت اسلایدرهای صفحه اصلی</p>
        </div>

    </div>

    <form action="{{ route('setting.storeSlider') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @php
            $sliders = $sliders ?? [];
        @endphp

        <div id="slidersContainer" class="space-y-4">

            @foreach($sliders as $index => $slider)

                <div class="slider-item bg-white border border-gray-200 rounded-xl p-4">

                    <div class="flex justify-between items-center border-b border-gray-100 pb-3 mb-4">
                        <span class="slider-title text-sm font-bold text-gray-700">
                            اسلایدر {{ $index + 1 }}
                        </span>

                        <button type="button" onclick="removeSlider(this)"
                            class="text-xs text-red-500 hover:text-red-700">
                            حذف اسلایدر
                        </button>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        {{-- تصویر اسلایدر --}}
                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-2">
                                تصویر اسلایدر
                            </label>

                            <div class="slider-upload relative border border-dashed border-gray-300 rounded-xl bg-gray-50 hover:bg-blue-50 hover:border-blue-400 transition overflow-hidden">

                                <input
                                    type="file"
                                    name="homeSlider[{{ $index }}][image]"
                                    accept="image/*"
                                    onchange="previewSliderImage(this)"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                                <div class="upload-empty {{ !empty($slider['image']) ? 'hidden' : '' }} flex flex-col items-center justify-center py-8">
                                    <span class="text-2xl text-gray-400 mb-2">+</span>
                                    <p class="text-sm font-medium text-gray-600">
                                        انتخاب تصویر اسلایدر
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        برای آپلود تصویر کلیک کنید
                                    </p>
                                </div>

                                <img
                                    src="{{ !empty($slider['image']) ? asset('storage/'.$slider['image']) : '' }}"
                                    class="slider-preview {{ empty($slider['image']) ? 'hidden' : '' }} w-full h-48 object-contain p-2"
                                    alt="">

                                <input
                                    type="hidden"
                                    name="homeSlider[{{ $index }}][old_image]"
                                    value="{{ $slider['image'] ?? '' }}">
                            </div>
                        </div>

                        {{-- تایتل اول --}}
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-2">
                                تایتل اول
                            </label>

                            <input type="text"
                                name="homeSlider[{{ $index }}][title1]"
                                value="{{ $slider['title1'] ?? '' }}"
                                class="slider-input"
                                placeholder="تایتل اول">
                        </div>

                        {{-- تایتل دوم --}}
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-2">
                                تایتل دوم
                            </label>

                            <input type="text"
                                name="homeSlider[{{ $index }}][title2]"
                                value="{{ $slider['title2'] ?? '' }}"
                                class="slider-input"
                                placeholder="تایتل دوم">
                        </div>

                        {{-- ساب تایتل --}}
                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-gray-600 mb-2">
                                ساب تایتل
                            </label>

                            <textarea
                                name="homeSlider[{{ $index }}][subtitle]"
                                rows="2"
                                class="slider-input resize-y"
                                placeholder="توضیحات اسلایدر">{{ $slider['subtitle'] ?? '' }}</textarea>
                        </div>

                        {{-- عنوان دکمه --}}
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-2">
                                عنوان دکمه
                            </label>

                            <input type="text"
                                name="homeSlider[{{ $index }}][button_title]"
                                value="{{ $slider['button_title'] ?? '' }}"
                                class="slider-input"
                                placeholder="عنوان دکمه">
                        </div>

                        {{-- لینک دکمه --}}
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-2">
                                لینک دکمه
                            </label>

                            <input type="text"
                                name="homeSlider[{{ $index }}][button_link]"
                                value="{{ $slider['button_link'] ?? '' }}"
                                dir="ltr"
                                class="slider-input text-left"
                                placeholder="https://example.com">
                        </div>

                    </div>
                </div>

            @endforeach

        </div>

        {{-- حالت خالی --}}
        <div id="emptySliders" class="{{ count($sliders) ? 'hidden' : '' }} text-center bg-white border border-dashed border-gray-300 rounded-xl p-8">
            <p class="text-sm text-gray-500">
                هنوز اسلایدری اضافه نشده است.
            </p>

            <button type="button" onclick="addSlider()"
                class="text-blue-600 text-sm mt-3">
                افزودن اولین اسلایدر
            </button>
        </div>

        {{-- ذخیره --}}
        <div class="flex justify-end mt-5 gap-4">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-6 py-2.5 rounded-lg transition">
                ذخیره تنظیمات
            </button>
            
            <button type="button" onclick="addSlider()"
                class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2.5 rounded-lg transition">
                + افزودن اسلایدر
            </button>
        </div>

    </form>

</div>


{{-- قالب اسلایدر جدید --}}
<template id="sliderTemplate">

    <div class="slider-item bg-white border border-gray-200 rounded-xl p-4">

        <div class="flex justify-between items-center border-b border-gray-100 pb-3 mb-4">
            <span class="slider-title text-sm font-bold text-gray-700">
                اسلایدر جدید
            </span>

            <button type="button" onclick="removeSlider(this)"
                class="text-xs text-red-500 hover:text-red-700">
                حذف اسلایدر
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            {{-- تصویر اسلایدر --}}
            <div class="md:col-span-2">

                <label class="block text-xs font-medium text-gray-600 mb-2">
                    تصویر اسلایدر
                </label>

                <div class="slider-upload relative border border-dashed border-gray-300 rounded-xl bg-gray-50 hover:bg-blue-50 hover:border-blue-400 transition overflow-hidden">

                    <input
                        type="file"
                        name="homeSlider[INDEX][image]"
                        accept="image/*"
                        onchange="previewSliderImage(this)"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">

                    <div class="upload-empty flex flex-col items-center justify-center py-8">
                        <span class="text-2xl text-gray-400 mb-2">+</span>
                        <p class="text-sm font-medium text-gray-600">
                            انتخاب تصویر اسلایدر
                        </p>
                        <p class="text-xs text-gray-400 mt-1">
                            برای آپلود تصویر کلیک کنید
                        </p>
                    </div>

                    <img
                        src=""
                        class="slider-preview hidden w-full h-48 object-contain p-2"
                        alt="">

                    <input
                        type="hidden"
                        name="homeSlider[INDEX][old_image]"
                        value="">

                </div>
            </div>

            {{-- تایتل اول --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-2">
                    تایتل اول
                </label>

                <input type="text"
                    name="homeSlider[INDEX][title1]"
                    class="slider-input"
                    placeholder="تایتل اول">
            </div>

            {{-- تایتل دوم --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-2">
                    تایتل دوم
                </label>

                <input type="text"
                    name="homeSlider[INDEX][title2]"
                    class="slider-input"
                    placeholder="تایتل دوم">
            </div>

            {{-- ساب تایتل --}}
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-600 mb-2">
                    ساب تایتل
                </label>

                <textarea
                    name="homeSlider[INDEX][subtitle]"
                    rows="2"
                    class="slider-input resize-y"
                    placeholder="توضیحات اسلایدر"></textarea>
            </div>

            {{-- عنوان دکمه --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-2">
                    عنوان دکمه
                </label>

                <input type="text"
                    name="homeSlider[INDEX][button_title]"
                    class="slider-input"
                    placeholder="عنوان دکمه">
            </div>

            {{-- لینک دکمه --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-2">
                    لینک دکمه
                </label>

                <input type="text"
                    name="homeSlider[INDEX][button_link]"
                    dir="ltr"
                    class="slider-input text-left"
                    placeholder="https://example.com">
            </div>

        </div>
    </div>

</template>


<style>

    .slider-input {
        width: 100%;
        border: 1px solid #e5e7eb;
        background: #f9fafb;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
        outline: none;
        transition: 0.2s;
    }

    .slider-input:focus {
        border-color: #3b82f6;
        background: white;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.08);
    }

    .slider-upload:hover .upload-empty {
        color: #2563eb;
    }

</style>


<script>

    let sliderIndex = {{ count($sliders) }};

    // افزودن اسلایدر
    function addSlider() {

        let template = document.getElementById('sliderTemplate');
        let container = document.getElementById('slidersContainer');

        let html = template.innerHTML.replaceAll('INDEX', sliderIndex);

        container.insertAdjacentHTML('beforeend', html);

        sliderIndex++;

        updateSliderNumbers();

    }


    // حذف اسلایدر
    function removeSlider(button) {

        button.closest('.slider-item').remove();

        updateSliderNumbers();

    }


    // شماره گذاری اسلایدرها
    function updateSliderNumbers() {

        let sliders = document.querySelectorAll('.slider-item');

        sliders.forEach(function(slider, index) {

            slider.querySelector('.slider-title').innerText =
                'اسلایدر ' + (index + 1);

        });

        document.getElementById('emptySliders').classList.toggle(
            'hidden',
            sliders.length > 0
        );

    }


    // پیش نمایش فوری تصویر
    function previewSliderImage(input) {

        let slider = input.closest('.slider-item');

        let preview = slider.querySelector('.slider-preview');
        let empty = slider.querySelector('.upload-empty');

        if (input.files && input.files[0]) {

            let file = input.files[0];

            if (!file.type.startsWith('image/')) {
                alert('لطفاً یک فایل تصویری انتخاب کنید.');
                input.value = '';
                return;
            }

            let reader = new FileReader();

            reader.onload = function(e) {

                preview.src = e.target.result;

                preview.classList.remove('hidden');

                if (empty) {
                    empty.classList.add('hidden');
                }

            };

            reader.readAsDataURL(file);

        }

    }

    updateSliderNumbers();

</script>

@endsection
```