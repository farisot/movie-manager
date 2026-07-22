<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Movie;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cart = Cart::with('movie')->get();

        $total = $cart->sum(function($cart)
        {
            return $cart->movie->price *$cart->quantity;
        });
        return view('cart.index', compact('cart', 'total'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Movie $movie)
    {
        Cart::create([
            'movie_id'=> $movie->id,
            'quantity'=>1,

        ]);
        return redirect()->route('index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        //
    }
}
