<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminBankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    public function index()
    {
        $account = AdminBankAccount::first();
        return view('admin.bank_account.index', compact('account'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string',
            'account_name' => 'required|string',
            'account_number' => 'required|string',
        ]);

        AdminBankAccount::updateOrCreate(['id' => 1], $request->only(['bank_name', 'account_name', 'account_number']));

        return redirect()->back()->with('success', 'Bank account details saved!');
    }
}

