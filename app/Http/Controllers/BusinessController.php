<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Payment, Purchase, Sale};
use App\Support\Bn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};
use Illuminate\Validation\ValidationException;

class BusinessController extends Controller
{
    public function login(Request $r)
    {
        if ($r->isMethod('get')) {
            return view('login');
        }

        $data = $r->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $field = str_contains($data['login'], '@') ? 'email' : 'name';

        if (!Auth::attempt([
            $field => $data['login'],
            'password' => $data['password']
        ])) {
            return back()
                ->withErrors(['login' => 'নাম বা পাসওয়ার্ড ভুল হয়েছে।'])
                ->onlyInput('login');
        }

        $r->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $r)
    {
        Auth::logout();

        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function dashboard()
    {
        $bought = Purchase::sum('quantity');
        $sold = Sale::sum('quantity');
        $today = today()->toDateString();

        return view('dashboard', [
            'stats' => [
                'মোট ক্রয় (ঘনফুট)' => $bought,
                'মোট বিক্রয় (ঘনফুট)' => $sold,
                'বর্তমান মজুত (ঘনফুট)' => $bought - $sold,
                'মোট বিক্রয় (৳)' => Sale::sum('total'),
                'মোট আদায় (৳)' => Payment::sum('amount'),
                'মোট বাকি (৳)' => Sale::sum(DB::raw('total - paid')),
                'বাকি থাকা ক্রেতা' => Sale::whereColumn('paid', '<', 'total')
                    ->distinct()
                    ->count('customer_id'),
                'আজকের বিক্রয় (৳)' => Sale::whereDate('date', $today)->sum('total'),
                'আজকের আদায় (৳)' => Payment::whereDate('date', $today)->sum('amount'),
            ]
        ]);
    }

    // Purchase List
    public function purchases()
    {
        $rows = Purchase::latest('date')->paginate(15);

        $rows->through(function ($p, $index) use ($rows) {
            return [
                Bn::digits(($rows->firstItem() ?? 1) + $index),
                Bn::date($p->date),
                $p->supplier,
                Bn::num($p->quantity),
                Bn::num($p->rate),
                Bn::num($p->total),
                Bn::num($p->paid),
                Bn::num($p->total - $p->paid),
            ];
        });

        return view('list', [
            'title' => 'বালু ক্রয়',
            'rows' => $rows,
            'add' => route('purchases.create'),
            'columns' => [
                'ক্রমিক নং',
                'তারিখ',
                'সরবরাহকারী',
                'ঘনফুট',
                'দাম',
                'মোট',
                'জমা',
                'বাকি'
            ],
        ]);
    }

    // Create Purchase
    public function createPurchase()
    {
        return view('form', [
            'title' => 'নতুন বালু ক্রয়',
            'action' => route('purchases.store'),
            'fields' => [
                ['date', 'ক্রয়ের তারিখ', 'date', today()->toDateString()],
                ['supplier', 'বালু সরবরাহকারীর নাম'],
                ['quantity', 'বালুর পরিমাণ (ঘনফুট)', 'number'],
                ['rate', 'প্রতি ঘনফুটের দাম', 'number'],
                ['paid', 'পরিশোধ করা টাকা', 'number', 0],
            ]
        ]);
    }

    // Store Purchase
    public function storePurchase(Request $r)
    {
        $d = $r->validate([
            'date' => 'required|date',
            'supplier' => 'required|string|max:255',
            'quantity' => 'required|numeric|decimal:0,2|gt:0',
            'rate' => 'required|numeric|decimal:0,2|gt:0',
            'paid' => 'required|numeric|decimal:0,2|min:0',
        ]);

        $d['total'] = round($d['quantity'] * $d['rate'], 2);

        $this->notOver($d['paid'], $d['total'], 'paid');

        DB::transaction(fn() => Purchase::create($d));

        return redirect()
            ->route('purchases')
            ->with('success', 'ক্রয় সংরক্ষণ হয়েছে।');
    }

    // Create Sale
    public function createSale()
    {
        $customers = Customer::orderBy('name')
            ->get()
            ->mapWithKeys(fn($c) => [
                $c->id => "$c->name ($c->mobile)"
            ]);

        return view('form', [
            'title' => 'বালু বিক্রয়',
            'action' => route('sales.store'),
            'fields' => [
                ['customer_id', 'পুরোনো ক্রেতা (নতুন হলে বদলাবেন না)', 'select', null, $customers],
                ['name', 'নতুন ক্রেতার নাম'],
                ['mobile', 'মোবাইল নম্বর'],
                ['address', 'ঠিকানা'],
                ['date', 'বিক্রির তারিখ', 'date', today()->toDateString()],
                ['quantity', 'বালুর পরিমাণ (ঘনফুট)', 'number'],
                ['rate', 'প্রতি ঘনফুটের দাম', 'number'],
                ['paid', 'এখন কত টাকা দিলেন', 'number', 0],
                ['expected_date', 'বাকি টাকা দেওয়ার তারিখ', 'date'],
                ['notes', 'মন্তব্য'],
            ]
        ]);
    }

    // Store Sale
    public function storeSale(Request $r)
    {
        $d = $r->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'name' => 'required_without:customer_id|nullable|string|max:255',
            'mobile' => [
                'required_without:customer_id',
                'nullable',
                'regex:/^01[0-9]{9}$/'
            ],
            'address' => 'required_without:customer_id|nullable|string|max:255',
            'date' => 'required|date',
            'quantity' => 'required|numeric|decimal:0,2|gt:0',
            'rate' => 'required|numeric|decimal:0,2|gt:0',
            'paid' => 'required|numeric|decimal:0,2|min:0',
            'expected_date' => 'nullable|date|after_or_equal:date',
            'notes' => 'nullable|string|max:1000',
        ]);

        $total = round($d['quantity'] * $d['rate'], 2);

        $this->notOver($d['paid'], $total, 'paid');

        DB::transaction(function () use ($d, $total) {

            $stock = Purchase::lockForUpdate()->sum('quantity')
                - Sale::lockForUpdate()->sum('quantity');

            $this->notOver($d['quantity'], round($stock, 2), 'quantity');

            $customer = !empty($d['customer_id'])
                ? Customer::findOrFail($d['customer_id'])
                : Customer::firstOrCreate(
                    ['mobile' => $d['mobile']],
                    [
                        'name' => $d['name'],
                        'address' => $d['address']
                    ]
                );

            $sale = $customer->sales()->create([
                'date' => $d['date'],
                'quantity' => $d['quantity'],
                'rate' => $d['rate'],
                'total' => $total,
                'paid' => $d['paid'],
                'expected_date' => $d['expected_date'] ?? null,
                'notes' => $d['notes'] ?? null,
            ]);

            if ($d['paid'] > 0) {
                $sale->payments()->create([
                    'date' => $d['date'],
                    'amount' => $d['paid'],
                    'notes' => 'বিক্রির সময় জমা'
                ]);
            }
        }, 3);

        return redirect()
            ->route('due')
            ->with('success', 'বিক্রয় সংরক্ষণ হয়েছে।');
    }

    // Due & Paid List
    public function sales(Request $r)
    {
        $type = $r->route()->getName();

        $rows = Sale::with('customer')
            ->whereColumn(
                'paid',
                $type === 'due' ? '<' : '>=',
                'total'
            )
            ->when($r->q, fn($q, $s) => $q->whereHas(
                'customer',
                fn($c) => $c->where('name', 'like', "%$s%")
                    ->orWhere('mobile', 'like', "%$s%")
            ))
            ->latest('date')
            ->paginate(15)
            ->withQueryString();

        $rows->through(function ($s, $index) use ($rows, $type) {

            $serial = Bn::digits(
                ($rows->firstItem() ?? 1) + $index
            );

            if ($type === 'due') {
                return [
                    $serial,
                    $s->customer->name,
                    $s->customer->address,
                    $s->customer->mobile,
                    Bn::num($s->total),
                    Bn::num($s->paid),
                    Bn::num($s->due),
                    Bn::date($s->expected_date),
                    ['টাকা জমা', route('payments.create', $s)]
                ];
            }

            return [
                $serial,
                $s->customer->name,
                $s->customer->mobile,
                Bn::num($s->total),
                Bn::num($s->paid),
                Bn::date($s->date),
                'পরিশোধ হয়েছে'
            ];
        });

        return view('list', [
            'title' => $type === 'due'
                ? 'যাদের টাকা বাকি'
                : 'টাকা পরিশোধ করেছেন',

            'rows' => $rows,
            'search' => true,
            'add' => route('sales.create'),

            'columns' => $type === 'due'
                ? [
                    'ক্রমিক নং',
                    'ক্রেতা',
                    'ঠিকানা',
                    'মোবাইল',
                    'বিল',
                    'জমা',
                    'বাকি',
                    'সম্ভাব্য তারিখ',
                    'কাজ'
                ]
                : [
                    'ক্রমিক নং',
                    'ক্রেতা',
                    'মোবাইল',
                    'বিল',
                    'জমা',
                    'বিক্রির তারিখ',
                    'অবস্থা'
                ],
        ]);
    }

    // Create Payment
    public function createPayment(Sale $sale)
    {
        return view('form', [
            'title' => "টাকা জমা: {$sale->customer->name}, বিল নং {$sale->id}, বাকি ৳" . Bn::num($sale->due),
            'action' => route('payments.store', $sale),
            'fields' => [
                ['date', 'টাকা দেওয়ার তারিখ', 'date', today()->toDateString()],
                [
                    'amount',
                    'আজ কত টাকা দিলেন (০ = সব বাকি, ' . Bn::num($sale->due) . ' = সম্পূর্ণ পরিশোধ)',
                    'number',
                    $sale->due
                ],
                ['next_date', 'পরের টাকা দেওয়ার তারিখ', 'date'],
                ['notes', 'মন্তব্য'],
            ]
        ]);
    }

    // Store Payment
    public function storePayment(Request $r, Sale $sale)
    {
        $d = $r->validate([
            'date' => 'required|date',
            'amount' => 'required|numeric|decimal:0,2|min:0',
            'next_date' => 'nullable|date|after_or_equal:date',
            'notes' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($d, $sale) {

            $locked = Sale::lockForUpdate()->findOrFail($sale->id);

            $this->notOver($d['amount'], $locked->due, 'amount');

            $locked->payments()->create($d);

            $locked->update([
                'paid' => round($locked->paid + $d['amount'], 2),
                'expected_date' => $d['next_date'] ?? $locked->expected_date,
            ]);
        }, 3);

        return redirect()
            ->route('payments')
            ->with('success', 'টাকা জমা হয়েছে।');
    }

    // Payment List
    public function payments()
    {
        $rows = Payment::with('sale.customer')
            ->latest('date')
            ->latest('id')
            ->paginate(15);

        $rows->through(function ($p, $index) use ($rows) {
            return [
                Bn::digits(($rows->firstItem() ?? 1) + $index),
                Bn::date($p->date),
                $p->sale->customer->name,
                Bn::digits($p->sale_id),
                Bn::num($p->amount),
                Bn::date($p->next_date),
                $p->notes,
            ];
        });

        return view('list', [
            'title' => 'টাকা জমার হিসাব',
            'rows' => $rows,
            'columns' => [
                'ক্রমিক নং',
                'তারিখ',
                'ক্রেতা',
                'বিল নং',
                'টাকা',
                'পরের তারিখ',
                'মন্তব্য'
            ],
        ]);
    }

    // Amount Validation
    private function notOver(
        float|string $value,
        float|string $max,
        string $field
    ): void {
        if ((float) $value > (float) $max) {
            throw ValidationException::withMessages([
                $field => "সর্বোচ্চ " . Bn::digits($max) . " দিতে পারবেন।"
            ]);
        }
    }
}
