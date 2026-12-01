@extends('layouts.app')

@section('title', 'Ardian Kuniaki - Data Analyst ICLO')
@section('meta_description', 'Ardian Kuniaki is a data analyst with experience in dashboard development, automated reporting, and performance monitoring in healthcare and logistics.')

@section('content')
<div class="expert-profile-container">
    <div class="expert-sidebar">
        <div class="expert-photo-wrapper">
            <img src="{{ asset('images/ardian.jpg') }}" alt="Ardian Kuniaki">
        </div>
        <a href="{{ route('about') }}" class="back-link">&lt; @if(app()->getLocale() === 'id') Kembali @else Back @endif</a>
    </div>
    
    <div class="expert-main-content">
        <h1>Ardian Kuniaki</h1>
        <div class="expert-role">@if(app()->getLocale() === 'id') Analis Data @else Data Analyst @endif</div>
        
        <div class="expert-section">
            <p>
                @if(app()->getLocale() === 'id')
                Ardian Kuniaki adalah analis data yang berpengalaman dalam pengembangan dasbor, otomatisasi pelaporan, dan pemantauan kinerja program serta operasional. Ia meraih gelar Master in Imagineering dari Breda University of Applied Sciences, Belanda.
                @else
                Ardian Kuniaki is a data analyst with experience in dashboard development, automated reporting, and performance monitoring in healthcare and logistics. He holds a Master in Imagineering from Breda University of Applied Sciences, in the Netherlands.
                @endif
            </p>
        </div>
    </div>
</div>
@endsection
