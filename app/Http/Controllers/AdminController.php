<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Medicine;
use App\Models\MedicineOrder;
use App\Models\BloodTestBooking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        $totalUsers = User::count();

        $activeOrders = MedicineOrder::whereIn('status', [
            'pending',
            'accepted',
            'in_transit'
        ])->count();

        $lowStockMedicines = Medicine::where('stock', '<=', 10)->count();

        $todayTests = BloodTestBooking::whereDate('created_at', today())->count();

        $topMedicine = Medicine::withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->first();

        $topTest = BloodTestBooking::selectRaw('blood_test_id, COUNT(*) as total')
            ->groupBy('blood_test_id')
            ->orderByDesc('total')
            ->with('bloodTest')
            ->first();

        return view('admin.dashboard', compact(
            'totalUsers',
            'activeOrders',
            'lowStockMedicines',
            'todayTests',
            'topMedicine',
            'topTest'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    */
    public function users(Request $request)
    {
        $roleFilter = $request->get('role');

        $users = User::with('role')
            ->when($roleFilter, function ($query) use ($roleFilter) {
                $query->whereHas('role', function ($q) use ($roleFilter) {
                    $q->where('name', $roleFilter);
                });
            })
            ->latest()
            ->paginate(10);

        return view('admin.users', compact('users', 'roleFilter'));
    }

    /*
    |--------------------------------------------------------------------------
    | Toggle User Status
    |--------------------------------------------------------------------------
    */
    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->status === 'active') {
            $user->status = 'inactive';
        } else {
            $user->status = 'active';
        }

        $user->save();

        return back()->with('success', 'User status updated.');
    }

    /*
    |--------------------------------------------------------------------------
    | Inventory
    |--------------------------------------------------------------------------
    */
    public function inventory()
    {
        $medicines = Medicine::latest()->paginate(10);

        return view('admin.inventory', compact('medicines'));
    }

    /*
    |--------------------------------------------------------------------------
    | Toggle Medicine Status
    |--------------------------------------------------------------------------
    */
    public function toggleMedicineStatus($id)
    {
        $medicine = Medicine::findOrFail($id);

        if ($medicine->status === 'active') {
            $medicine->status = 'inactive';
        } else {
            $medicine->status = 'active';
        }

        $medicine->save();

        return back()->with('success', 'Medicine status updated.');
    }

    /*
    |--------------------------------------------------------------------------
    | Restock Medicine
    |--------------------------------------------------------------------------
    */
    public function restockMedicine(Request $request, $id)
    {
        $request->validate([
            'stock' => 'required|integer|min:1',
        ]);

        $medicine = Medicine::findOrFail($id);

        $medicine->stock += $request->stock;
        $medicine->save();

        return back()->with('success', 'Medicine restocked.');
    }

    /*
    |--------------------------------------------------------------------------
    | Orders
    |--------------------------------------------------------------------------
    */
    public function orders()
    {
        $orders = MedicineOrder::with([
            'user',
            'deliveryPartner',
            'items'
        ])->latest()->paginate(10);

        return view('admin.orders', compact('orders'));
    }

    /*
    |--------------------------------------------------------------------------
    | Cancel Order
    |--------------------------------------------------------------------------
    */
    public function cancelOrder($id)
    {
        $order = MedicineOrder::findOrFail($id);

        $order->status = 'cancelled';
        $order->save();

        return back()->with('success', 'Order cancelled.');
    }

    /*
    |--------------------------------------------------------------------------
    | Tests
    |--------------------------------------------------------------------------
    */
    public function tests()
    {
        $bookings = BloodTestBooking::with([
            'user',
            'bloodTest'
        ])->latest()->paginate(10);

        return view('admin.tests', compact('bookings'));
    }
}