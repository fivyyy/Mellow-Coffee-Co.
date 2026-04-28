@extends('layouts.app')

@section('content')
<div class="layout-split">
    <div class="left-panel">
        {{-- Левая панель — можно добавить текст или цену --}}
    </div>
    <div class="right-panel">
        <img src="{{ asset('images/cup.jpg') }}" alt="Cup" class="main-img-cup">
    </div>
</div>
@endsection
