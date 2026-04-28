@extends('layouts.app')

@section('content')
<div class="layout-locator">
    <div class="cards-grid">
        <div class="loc-card">
            <img src="{{ asset('images/loc1.jpg') }}" class="loc-img" alt="Coffee & Desserts">
            <div class="loc-title">Coffee & Desserts</div>
            <div class="loc-addr">ТРК "Петровский", ул. Петрова, 29</div>
        </div>
        <div class="loc-card">
            <img src="{{ asset('images/loc2.jpg') }}" class="loc-img" alt="Кофейня Чашка">
            <div class="loc-title">Кофейня "Чашка"</div>
            <div class="loc-addr">ул. 10 лет Октября, 30</div>
        </div>
        <div class="loc-card">
            <img src="{{ asset('images/loc3.jpg') }}" class="loc-img" alt="Traveler's Coffee">
            <div class="loc-title">Traveler's Coffee</div>
            <div class="loc-addr">ТРК "Петровский", ул. Петрова, 29</div>
        </div>
    </div>
</div>
@endsection
