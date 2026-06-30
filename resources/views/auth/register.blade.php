@extends('adminlte::auth.register')

@section('auth_footer')
    <p class="my-0 text-center">
        <a href="{{ route('home') }}">
            <i class="fas fa-arrow-left"></i> Back to Appointment Booking
        </a>
    </p>
@stop