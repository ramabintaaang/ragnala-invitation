<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TopupRequest;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TopupController extends Controller
{
    public function index(): View
    {
        $pending   = TopupRequest::with('user')->where('status', 'pending')->latest()->paginate(15, ['*'], 'pending_page');
        $processed = TopupRequest::with('user')->whereIn('status', ['approved', 'rejected'])->latest()->paginate(20, ['*'], 'processed_page');

        return view('admin.topups.index', compact('pending', 'processed'));
    }

    public function show(TopupRequest $topupRequest): View
    {
        $topupRequest->load('user');

        return view('admin.topups.show', compact('topupRequest'));
    }

    /**
     * Approve a pending topup: add balance to wallet, record transaction.
     */
    public function approve(Request $request, TopupRequest $topupRequest): RedirectResponse
    {
        if (! $topupRequest->isPending()) {
            return back()->withErrors(['topup' => 'Permintaan top-up ini sudah diproses.']);
        }

        DB::transaction(function () use ($topupRequest) {
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $topupRequest->user_id],
                ['balance' => 0]
            );

            // Lock for update to prevent race
            $wallet = Wallet::where('id', $wallet->id)->lockForUpdate()->first();

            $balanceBefore = $wallet->balance;
            $wallet->balance += $topupRequest->amount;
            $wallet->save();

            WalletTransaction::create([
                'wallet_id'      => $wallet->id,
                'type'           => 'topup',
                'amount'         => $topupRequest->amount,
                'balance_before' => $balanceBefore,
                'balance_after'  => $wallet->balance,
                'reference_type' => TopupRequest::class,
                'reference_id'   => $topupRequest->id,
                'description'    => "Top-up saldo disetujui. Nominal: Rp " . number_format($topupRequest->amount, 0, ',', '.'),
                'created_at'     => now(),
            ]);

            $topupRequest->update([
                'status'      => 'approved',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);
        });

        return redirect()->route('admin.topups.index')->with('success', 'Top-up berhasil disetujui dan saldo ditambahkan.');
    }

    /**
     * Reject a pending topup request.
     */
    public function reject(Request $request, TopupRequest $topupRequest): RedirectResponse
    {
        if (! $topupRequest->isPending()) {
            return back()->withErrors(['topup' => 'Permintaan top-up ini sudah diproses.']);
        }

        $validated = $request->validate([
            'admin_notes' => ['required', 'string', 'max:500'],
        ]);

        $topupRequest->update([
            'status'      => 'rejected',
            'admin_notes' => $validated['admin_notes'],
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('admin.topups.index')->with('success', 'Permintaan top-up telah ditolak.');
    }
}
