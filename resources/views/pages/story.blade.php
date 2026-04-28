@extends('layouts.app')

@section('content')
<div class="layout-story">
    <div class="story-img-container">
        <img src="{{ asset('images/story.jpg') }}" class="story-img-main" alt="Our Story">
        <div class="story-decor"></div>
    </div>
    <div class="left-panel" style="margin-left: 50px;">
        <h2 class="section-title">Сварено на открытом огне</h2>
        <p class="section-desc">
            С 1988 года мы совершенствуем искусство обжаривания.
            Вдохновение мы черпаем в туманных горах Колумбии.
        </p>
    </div>
</div>
@endsection