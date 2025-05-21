@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body text-center">
                        <h3>Selamat datang di Dashboard!</h3>
                        <p>Halo <b>{{ auth()->user()->username }}</b>, kamu sudah berhasil login.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
