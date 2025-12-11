<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Transaction;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BankController extends Controller
{
    // helper to get logged-in user
    private function currentUser(Request $request)
    {
        return User::find($request->session()->get('user_id'));
    }

    // dashboard: show balance + recent transactions
    public function dashboard(Request $request)
    {
        $user = $this->currentUser($request);

        $transactions = $user->transactions()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('bank.dashboard', compact('user', 'transactions'));
    }

    // show send money form
    public function showSendMoney(Request $request)
    {
        $user = $this->currentUser($request);
        return view('bank.send', compact('user'));
    }

    // handle send money
    public function sendMoney(Request $request)
    {
        $user = $this->currentUser($request);

        $request->validate([
            'receiver' => 'required', // email or phone of receiver
            'amount' => 'required|numeric|min:1',
        ]);

        $amount = (float) $request->amount;

        if ($user->balance < $amount) {
            return back()->withErrors(['amount' => 'Not enough balance.']);
        }

        // find receiver
        $receiver = User::where('email', $request->receiver)
                        ->orWhere('phone', $request->receiver)
                        ->first();

        if (!$receiver) {
            return back()->withErrors(['receiver' => 'Receiver not found.']);
        }

        if ($receiver->id === $user->id) {
            return back()->withErrors(['receiver' => 'Cannot send money to yourself.']);
        }

        // Wrap updates in DB transaction to keep data consistent
        DB::transaction(function () use ($user, $receiver, $amount) {
            // update balances
            $user->balance -= $amount;
            $user->save();

            $receiver->balance += $amount;
            $receiver->save();

            // sender transaction (debit)
            Transaction::create([
                'user_id' => $user->id,
                'type' => 'debit',
                'amount' => $amount,
                'description' => 'Sent to ' . $receiver->name,
            ]);

            // receiver transaction (credit)
            Transaction::create([
                'user_id' => $receiver->id,
                'type' => 'credit',
                'amount' => $amount,
                'description' => 'Received from ' . $user->name,
            ]);

            // record transfer
            Transfer::create([
                'sender_id' => $user->id,
                'receiver_id' => $receiver->id,
                'amount' => $amount,
            ]);
        });

        return redirect()->route('dashboard')->with('success', 'Money sent successfully.');
    }

    // full transaction history for current user
    public function history(Request $request)
    {
        $user = $this->currentUser($request);

        $transactions = $user->transactions()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('bank.history', compact('user', 'transactions'));
    }

    // profile page
    public function profile(Request $request)
    {
        $user = $this->currentUser($request);
        return view('bank.profile', compact('user'));
    }
}
