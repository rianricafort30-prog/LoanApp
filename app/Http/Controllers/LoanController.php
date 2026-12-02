<?php

namespace App\Http\Controllers;

use App\Models\Loan;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with('debtor')->paginate(10);
        return view('loans.index', compact('loans'));
    }

    public function show(Loan $loan)
    {
        $loan->load('debtor', 'payments');
        return view('loans.show', compact('loan'));
    }
}