@extends('layout')
@section('content')
@php use App\Support\Bn; @endphp
<h1 class="h4">{{ $customer->name }}</h1>
<p>{{ $customer->address }}<br><a href="tel:{{ $customer->mobile }}">{{ $customer->mobile }}</a></p>
<div class="card card-body mb-3">
    মোট কেনা: ৳{{ Bn::num($sales->sum('total')) }}<br>মোট জমা: ৳{{ Bn::num($sales->sum('paid')) }}<br>
    <strong>বাকি: ৳{{ Bn::num($sales->sum('total') - $sales->sum('paid')) }}</strong>
</div>
<h2 class="h5">বিক্রির হিসাব</h2>
<div class="table-responsive card mb-3"><table class="table mb-0 text-nowrap">
    <tr><th>তারিখ</th><th>ঘনফুট</th><th>বিল</th><th>জমা</th><th>বাকি</th><th></th></tr>
    @foreach ($sales as $s)
    <tr><td>{{ Bn::date($s->date) }}</td><td>{{ Bn::num($s->quantity) }}</td><td>{{ Bn::num($s->total) }}</td><td>{{ Bn::num($s->paid) }}</td><td>{{ Bn::num($s->due) }}</td>
        <td>@if ($s->due > 0)<a class="btn btn-sm btn-success" href="{{ route('payments.create', $s) }}">টাকা জমা</a>@endif</td></tr>
    @endforeach
</table></div>
<h2 class="h5">টাকা জমার হিসাব</h2>
<div class="table-responsive card"><table class="table mb-0 text-nowrap">
    <tr><th>তারিখ</th><th>বিল নং</th><th>টাকা</th><th>মন্তব্য</th></tr>
    @foreach ($payments as $p)
    <tr><td>{{ Bn::date($p->date) }}</td><td>{{ Bn::digits($p->sale_id) }}</td><td>{{ Bn::num($p->amount) }}</td><td>{{ $p->notes }}</td></tr>
    @endforeach
</table></div>
@endsection
