@extends('layout')

@section('content')
    <h1 class="h4 mb-3">Dashboard</h1>

    <div class="row g-3">

        @foreach ($stats as $label => $value)
            <div class="col-6 col-md-4">
                <div class="card card-body h-100">

                    <div class="text-secondary small">
                        {{ $label }}
                    </div>

                    <div class="fs-4 fw-semibold text-break">
                        {{ \App\Support\Bn::num($value, $label === 'বাকি থাকা ক্রেতা' ? 0 : 2) }}
                    </div>

                </div>
            </div>
        @endforeach

    </div>
@endsection
