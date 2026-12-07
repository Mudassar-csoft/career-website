@extends('layouts.app')

@section('title', $success ? 'Request Confirmed | Career Institute' : 'Request Confirmation | Career Institute')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5 text-center">
                            <h1 class="h3 mb-3">{{ $success ? 'Request confirmed' : 'We could not confirm your request' }}</h1>
                            <p class="mb-4">{{ $message }}</p>
                            <a href="{{ route('home') }}" class="btn sm-btn">Return to home</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
