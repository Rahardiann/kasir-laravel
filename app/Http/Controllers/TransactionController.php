<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Tampilkan daftar transaksi
     */
    public function index()
    {
        $transactions = Transaction::with('items.menu')
            ->orderBy('created_at', 'desc')
            ->get();

        $menus = Menu::all();

        return view('transaction.index', compact('transactions', 'menus'));
    }

    /**
     * Form tambah transaksi
     */
    public function create()
    {
        $menus = Menu::all();

        return view('transaction.create', compact('menus'));
    }

    /**
     * Simpan transaksi baru
     */
    public function store(Request $request)
{
    $request->validate([
        'table_number' => 'nullable|string',
        'payment_place' => 'required|string|in:kasir,tenant',
        'order_type' => 'required|string|in:dine_in,take_away',
        'menus' => 'required|array|min:1',
        'quantities' => 'required|array',
    ]);

    $total = 0;

    $menuId = $request->menus[0] ?? null;

    if (!$menuId) {
        return back()->withErrors(['menus' => 'Harus memilih minimal satu menu']);
    }

    // Buat transaksi utama
    $transaction = Transaction::create([
        'user_id' => Auth::id(),
        'table_number' => $request->table_number,
        'payment_place' => $request->payment_place,
        'order_type' => strtolower(str_replace('-', '_', $request->order_type)), // Sesuaikan ENUM
        'status_paid' => false,
        'total_price' => 0,
        'menu_id' => $menuId
    ]);

    foreach ($request->menus as $index => $menu_id) {
        $menu = Menu::findOrFail($menu_id);
        $qty = (int) ($request->quantities[$index] ?? 1);
        $subtotal = $menu->price * $qty;
        $total += $subtotal;

        TransactionItem::create([
            'transaction_id' => $transaction->id,
            'menu_id' => $menu_id,
            'quantity' => $qty,
            'price' => $menu->price,
            'subtotal' => $subtotal,
        ]);
    }

    $transaction->update(['total_price' => $total]);

    return redirect()->route('transaction.index')->with('success', 'Transaksi berhasil ditambahkan!');
}


    /**
     * Update status pembayaran
     */
    public function updateStatus(Transaction $transaction)
    {
        $transaction->status_paid = true;
        $transaction->save();

        return back()->with('success', 'Status pembayaran diperbarui.');
    }

    /**
     * Hapus transaksi
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return back()->with('success', 'Transaksi dihapus.');
    }

    public function printNota(Transaction $transaction)
{
    return view('transaction.print-nota', compact('transaction'));
}

public function printRecap()
{
    $today = now()->startOfDay();

    $transactionsKasir = Transaction::whereDate('created_at', $today)
        ->where('payment_place', 'kasir')
        ->get();

    $transactionsTenant = Transaction::whereDate('created_at', $today)
        ->where('payment_place', 'tenant')
        ->get();

    $totalKasir = $transactionsKasir->sum('total_price');
    $totalTenant = $transactionsTenant->sum('total_price');

    return view('transaction.print-recap', compact(
        'transactionsKasir',
        'transactionsTenant',
        'totalKasir',
        'totalTenant',
        'today'
    ));
}


}
