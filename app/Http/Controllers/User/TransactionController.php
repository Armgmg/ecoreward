<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function create()
    {
        return view('user.transaksi.create');
    }

    public function store(Request $request)
    {
        // logic simpan transaksi
    }

    public function tukar(Request $request)
    {
        // logic tukar marketplace
    }
}
