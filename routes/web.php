<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $items = [
        [
            'name' => 'Americano',
            'image' => 'images/americano.jpg',
            'description' => 'A classic coffee drink made with espresso and hot water.',
            'price' => 3.00,
        ],
        [
            'name'=> 'Bakso',
            'image' => 'images/bakso.jpg',
            'description' => 'A popular Indonesian meatball soup, rich in flavor and texture.',
            'price' => 2.50,
        ],
        [
            'name'=> 'Cappuccino',
            'image' => 'images/cappuchino.jpg',
            'description' => 'A rich and creamy coffee drink made with espresso, steamed milk, and foam.',
            'price' => 2.50,
        ],
        [
            'name'=> 'Espresso',
            'image' => 'images/espresso.jpg',
            'description' => 'A strong and bold coffee made by forcing steam through finely ground coffee beans.',
            'price' => 2.00,
        ],
        [
            'name'=> 'Kentang Goreng',
            'image' => 'images/kentang_goreng.jpg',
            'description' => 'A popular Indonesian fried potato snack, crispy and delicious.',
            'price' => 2.50,
        ],
        [
            'name'=> 'Machiato',
            'image' => 'images/machiato.jpg',
            'description' => 'A coffee drink made with espresso and a small amount of steamed milk, topped with foam.',
            'price' => 2.50,
        ],
        [
            'name'=> 'Mie Ayam',
            'image' => 'images/mie_ayam.jpg',
            'description' => 'A popular Indonesian chicken noodle dish, savory and flavorful.',
            'price' => 2.50,
        ],
        [
            'name'=> 'Nasi Goreng',
            'image' => 'images/nasi_goreng.jpg',
            'description' => 'A popular Indonesian fried rice dish, savory and flavorful.',
            'price' => 2.50,
        ],
        [
            'name'=> 'Seblak',
            'image' => 'images/seblak.jpg',
            'description' => 'A popular Indonesian spicy and savory snack made from wet crackers cooked with vegetables and protein.',
            'price' => 2.50,
        ],
        [
            'name'=> 'Teh Tarik',
            'image' => 'images/teh_tarik.jpg',
            'description' => 'A popular Indonesian pulled tea drink, sweet and creamy.',
            'price' => 2.50,
        ],
        

    ];
    return view('welcome', ['items' => $items]);
});
