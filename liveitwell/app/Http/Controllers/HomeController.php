<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = [
            [
                'id' => 1,
                'name' => 'Gomu Gomu Mug',
                'description' => 'High quality and affordable. Perfect for saving your money.',
                'price' => 299.99,
                'image' => 'images/gomugomu.jpg',
            ],
            [
                'id' => 2,
                'name' => 'Spiderman',
                'description' => 'Comfortable and stylish Cosplay.',
                'price' => 299.99,
                'image' => 'images/spiderman.jpg',
            ],
            [
                'id' => 3,
                'name' => 'Venom',
                'description' => 'Comfortable and stylish Cosplay.',
                'price' => 299.99,
                'image' => 'images/venom.jpg',
            ],
            [
                'id' => 4,
                'name' => 'Squid Game Mask',
                'description' => 'Comfortable and stylish Cosplay.',
                'price' => 299.99,
                'image' => 'images/squidmask.jpg',
            ],
            [
                'id' => 5,
                'name' => 'Squid Game Key',
                'description' => 'Comfortable and stylish Cosplay.',
                'price' => 299.99,
                'image' => 'images/squidgametoy.jpg',
            ],
            [
                'id' => 6,
                'name' => 'Floating Coffee Spill 3D Printed',
                'description' => 'Perfect for design.',
                'price' => 299.99,
                'image' => 'images/floatingcup.jpg',
            ],
        ];

        return view('home', compact('products'));
    }

    public function sendContact(Request $request)
    {
        // dito yung contact form logic
    }
}
