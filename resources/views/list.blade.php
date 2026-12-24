@extends('layout')

@section('content')

    <div class="d-flex justify-content-between mb-3">
        <h1 class="h4">{{ $title }}</h1>

        @isset($add)
            <a class="btn btn-dark" href="{{ $add }}">নতুন যোগ করুন</a>
        @endisset
    </div>

    @isset($search)
        <form class="input-group mb-3 w-100" style="max-width:50%;" onsubmit="return true;">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="নাম বা মোবাইল">
            <button class="btn btn-secondary">খুঁজুন</button>
        </form>

        <style>
            @media (max-width: 767.98px) {
                form.input-group {
                    max-width: 100% !important;
                }
            }
        </style>
    @endisset

    <div class="table-responsive card">

        <table class="table table-hover mb-0 text-nowrap">

            <thead>
                <tr>
                    @foreach ($columns as $c)
                        <th>{{ $c }}</th>
                    @endforeach
                </tr>
            </thead>

            <tbody>

                @forelse ($rows as $row)
                    <tr>
                        @foreach ($row as $cell)
                            <td>
                                @if (is_array($cell))
                                    <a class="btn btn-sm btn-success" href="{{ $cell[1] }}">
                                        {{ $cell[0] }}
                                    </a>
                                @else
                                    {{ $cell }}
                                @endif
                            </td>
                        @endforeach
                    </tr>

                @empty
                    <tr>
                        <td colspan="{{ count($columns) }}" class="text-center text-secondary py-4">
                            এখনো কোনো হিসাব নেই।
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Total Records & Pagination -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

        <div class="w-100">
            {{ $rows->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>

    </div>

@endsection
