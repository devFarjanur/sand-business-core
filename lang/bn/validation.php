<?php
return [
    'required' => ':attribute লিখুন।',
    'required_without' => ':attribute লিখুন।',
    'numeric' => ':attribute সংখ্যায় লিখুন।',
    'decimal' => ':attribute-এ দশমিকের পর সর্বোচ্চ দুটি সংখ্যা দিন।',
    'gt' => ['numeric' => ':attribute :value-এর বেশি হতে হবে।'],
    'min' => ['numeric' => ':attribute :min-এর কম হতে পারবে না।'],
    'max' => ['string' => ':attribute খুব বড় হয়ে গেছে।'],
    'date' => 'সঠিক তারিখ দিন।',
    'after_or_equal' => ':attribute আগের তারিখ হতে পারবে না।',
    'regex' => 'সঠিক মোবাইল নম্বর দিন (১১ সংখ্যা)।',
    'exists' => 'ক্রেতা পাওয়া যায়নি।',
    'string' => ':attribute সঠিকভাবে লিখুন।',
    'attributes' => [
        'login' => 'ইমেইল বা নাম', 'password' => 'পাসওয়ার্ড', 'date' => 'তারিখ', 'supplier' => 'সরবরাহকারীর নাম',
        'quantity' => 'বালুর পরিমাণ', 'rate' => 'দাম', 'paid' => 'জমা টাকা', 'amount' => 'টাকার পরিমাণ',
        'name' => 'ক্রেতার নাম', 'mobile' => 'মোবাইল নম্বর', 'address' => 'ঠিকানা',
        'expected_date' => 'টাকা দেওয়ার তারিখ', 'next_date' => 'পরের তারিখ', 'notes' => 'মন্তব্য',
    ],
];
