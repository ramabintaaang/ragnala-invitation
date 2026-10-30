<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\TopupRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TopupController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $wallet = $user->wallet;
        $transactions = $user->wallet?->transactions()->latest()->paginate(15);
        $topupRequests = $user->topupRequests()->latest()->paginate(10);

        return view('customer.wallet.index', compact('user', 'wallet', 'transactions', 'topupRequests'));
    }

    public function create(): View
    {
        return view('customer.wallet.topup');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount'      => ['required', 'integer', 'min:10000', 'max:10000000'],
            'proof_image' => ['required', 'file', 'mimes:jpeg,jpg,png,webp', 'max:3072'],
        ]);

        // Store proof image to private disk
        $uuid = Str::uuid();
        $extension = $request->file('proof_image')->getClientOriginalExtension();
        $path = $request->file('proof_image')->storeAs(
            'topups',
            "{$uuid}.{$extension}",
            'private'
        );

        TopupRequest::create([
            'user_id'     => Auth::id(),
            'amount'      => $validated['amount'],
            'proof_image' => $path,
            'status'      => 'pending',
        ]);

        return redirect()->route('customer.wallet.index')
            ->with('success', 'Permintaan top-up berhasil dikirim. Silakan tunggu verifikasi admin.');
    }
}
