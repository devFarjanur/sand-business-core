<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Payment, Purchase, Sale};
use App\Support\Bn;
use Illuminate\Http\Request;

class PageController extends Controller
{
    // Customer List
    public function customers(Request $r)
    {
        $rows = Customer::withSum('sales as total', 'total')
            ->withSum('sales as paid', 'paid')
            ->when($r->q, fn($q, $s) => $q->where(
                fn($w) => $w->where('name', 'like', "%$s%")
                    ->orWhere('mobile', 'like', "%$s%")
            ))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $rows->through(function ($c, $index) use ($rows) {
            return [
                Bn::digits(($rows->firstItem() ?? 1) + $index),
                $c->name,
                $c->mobile,
                $c->address,
                Bn::num(($c->total ?? 0) - ($c->paid ?? 0)),
                ['দেখুন', route('customers.show', $c)]
            ];
        });

        return view('list', [
            'title' => 'ক্রেতা',
            'rows' => $rows,
            'search' => true,
            'columns' => [
                'ক্রমিক নং',
                'নাম',
                'মোবাইল',
                'ঠিকানা',
                'বাকি (৳)',
                'বিস্তারিত'
            ]
        ]);
    }

    // Customer Details
    public function customer(Customer $customer)
    {
        $sales = $customer->sales()
            ->latest('date')
            ->get();

        $payments = Payment::whereIn('sale_id', $sales->pluck('id'))
            ->latest('date')
            ->get();

        return view('customer', compact(
            'customer',
            'sales',
            'payments'
        ));
    }

    // Reports
    public function reports(Request $r)
    {
        $d = $r->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
            'q' => 'nullable|string'
        ]);

        $from = $d['from'] ?? today()->toDateString();
        $to = $d['to'] ?? today()->toDateString();

        $range = fn($q) => $q
            ->whereDate('date', '>=', $from)
            ->whereDate('date', '<=', $to);

        $search = fn($q) => $q->when(
            $d['q'] ?? null,
            fn($x, $s) => $x->whereHas(
                'customer',
                fn($c) => $c->where('name', 'like', "%$s%")
                    ->orWhere('mobile', 'like', "%$s%")
            )
        );

        $sales = Sale::with('customer')
            ->tap($range)
            ->tap($search)
            ->orderBy('date')
            ->get();

        return view('reports', [
            'from' => $from,
            'to' => $to,
            'sales' => $sales,

            'summary' => [
                'বালু ক্রয় (ঘনফুট)' => $range(Purchase::query())
                    ->sum('quantity'),

                'ক্রয়ের টাকা (৳)' => $range(Purchase::query())
                    ->sum('total'),

                'বালু বিক্রয় (ঘনফুট)' => $sales->sum('quantity'),

                'বিক্রয়ের টাকা (৳)' => $sales->sum('total'),

                'টাকা আদায় (৳)' => $range(Payment::query())
                    ->sum('amount'),

                'এই বিক্রিগুলোর বাকি (৳)' =>
                $sales->sum('total') - $sales->sum('paid'),

                'বর্তমান মজুত (ঘনফুট)' =>
                Purchase::sum('quantity') - Sale::sum('quantity'),
            ],
        ]);
    }
}
