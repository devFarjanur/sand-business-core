@extends('layout')
@section('content')
@php use App\Support\Bn; @endphp
<h1 class="h4">হিসাব রিপোর্ট: {{ Bn::date($from) }} থেকে {{ Bn::date($to) }}</h1>
<form class="row g-2 mb-3 d-print-none">
    <div class="col-6 col-md-3"><input type="date" name="from" value="{{ $from }}" class="form-control"></div>
    <div class="col-6 col-md-3"><input type="date" name="to" value="{{ $to }}" class="form-control"></div>
    <div class="col-12 col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="ক্রেতার নাম বা মোবাইল"></div>
    <div class="col-12 col-md-3 d-flex gap-2">
        <button class="btn btn-dark">দেখুন</button>
        <a class="btn btn-outline-dark" href="{{ route('reports', ['from' => today()->startOfMonth()->toDateString()]) }}">এই মাস</a>
        <button type="button" class="btn btn-secondary" onclick="print()">প্রিন্ট করুন</button>
    </div>
</form>
<table class="table table-bordered bg-white">
    @foreach ($summary as $label => $value)<tr><th>{{ $label }}</th><td>{{ Bn::num($value) }}</td></tr>@endforeach
</table>
<div class="table-responsive"><table class="table bg-white text-nowrap">
    <tr><th>তারিখ</th><th>ক্রেতা</th><th>বিল</th><th>জমা</th><th>বাকি</th></tr>
    @foreach ($sales as $s)
    <tr><td>{{ Bn::date($s->date) }}</td><td>{{ $s->customer->name }}</td><td>{{ Bn::num($s->total) }}</td><td>{{ Bn::num($s->paid) }}</td><td>{{ Bn::num($s->due) }}</td></tr>
    @endforeach
</table></div>
@endsection
