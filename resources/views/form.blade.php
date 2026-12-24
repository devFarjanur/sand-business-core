@extends('layout')

@section('content')
    <h1 class="h4 mb-3">{{ $title }}</h1>

    <form method="post" action="{{ $action }}" class="card card-body" style="width:100%"
        onsubmit="this.querySelector('button').disabled=true">

        @csrf

        <div class="row g-3">

            @foreach ($fields as $f)
                @php
                    [$name, $label] = $f;
                    $type = $f[2] ?? 'text';
                    $value = old($name, $f[3] ?? '');
                @endphp

                <div class="col-12 col-md-6">

                    <label class="form-label" for="{{ $name }}">
                        {{ $label }}
                    </label>

                    @if ($type === 'select')
                        <select class="form-select" id="{{ $name }}" name="{{ $name }}">

                            <option value="">নতুন ক্রেতা</option>

                            @foreach ($f[4] as $key => $text)
                                <option value="{{ $key }}" @selected($value == $key)>
                                    {{ $text }}
                                </option>
                            @endforeach

                        </select>
                    @else
                        <input class="form-control" id="{{ $name }}" name="{{ $name }}"
                            type="{{ $type }}" value="{{ $value }}"
                            @if ($type === 'number') step="0.01" min="0" @endif>
                    @endif

                </div>
            @endforeach

            <div class="col-12 text-end mt-4">

                <button type="submit" class="btn btn-dark px-4">
                    সংরক্ষণ করুন
                </button>

            </div>

        </div>

    </form>
@endsection
