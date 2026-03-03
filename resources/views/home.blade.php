@extends('layouts.app')

@section('title', 'Future BEK | الرئيسية')

@section('content')
<section class="hero">
    <div class="container">
        <h1>حلول البناء الميكانيكي</h1>
        <p>تم ربط الواجهة الأمامية Blade مباشرة مع بيانات الـ Backend من Laravel.</p>
    </div>
</section>

<section id="products">
    <div class="container">
        <h2>المنتجات</h2>
        <div class="grid">
            @forelse ($products as $product)
                <article class="card">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ $product->description }}</p>
                </article>
            @empty
                <p>لا توجد منتجات حالياً.</p>
            @endforelse
        </div>
    </div>
</section>

<section id="services">
    <div class="container">
        <h2>الخدمات</h2>
        <div class="grid">
            @forelse ($services as $service)
                <article class="card">
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->description }}</p>
                </article>
            @empty
                <p>لا توجد خدمات حالياً.</p>
            @endforelse
        </div>
    </div>
</section>

<section id="projects">
    <div class="container">
        <h2>المشاريع</h2>
        <div class="grid">
            @forelse ($projects as $project)
                <article class="card">
                    <h3>{{ $project->title }}</h3>
                    <p>{{ $project->description }}</p>
                    @if ($project->location)
                        <small>الموقع: {{ $project->location }}</small>
                    @endif
                </article>
            @empty
                <p>لا توجد مشاريع حالياً.</p>
            @endforelse
        </div>
    </div>
</section>

<section id="contact">
    <div class="container">
        <h2>تواصل معنا</h2>
        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('contact.store') }}" class="card">
            @csrf
            <label>الاسم
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
            <label>البريد الإلكتروني
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>الهاتف
                <input type="text" name="phone" value="{{ old('phone') }}">
            </label>
            <label>الموضوع
                <input type="text" name="subject" value="{{ old('subject') }}" required>
            </label>
            <label>الرسالة
                <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
            </label>
            <br>
            <button type="submit">إرسال</button>
        </form>
    </div>
</section>
@endsection
