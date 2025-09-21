@extends('frontend.layouts.master')

@section('content')

<!-- Carousel Start -->
    @include('frontend.home.sections.carousel')
    <!-- Carousel End -->


    <!-- Featured Start -->
    @include('frontend.home.sections.featured')
    <!-- Featured End -->


    <!-- Categories Start -->
    @include('frontend.home.sections.categories')
    <!-- Categories End -->


    <!-- Products Start -->
    @include('frontend.home.sections.products')
    <!-- Products End -->


    <!-- Offer Start -->
    @include('frontend.home.sections.offer')
    <!-- Offer End -->


    <!-- Products Start -->
    @include('frontend.home.sections.productfinal')
    <!-- Products End -->

@endsection