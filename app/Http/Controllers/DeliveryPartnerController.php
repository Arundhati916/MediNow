<?php

namespace App\Http\Controllers;

use App\Models\MedicineOrder;

class DeliveryPartnerController extends Controller
{
    public function dashboard()
    {
        $deliveryPartner = auth()->user()->deliveryPartner;

        $availableDeliveries = MedicineOrder::with(['user.customer', 'items'])
            ->where('status', 'pending')
            ->whereNull('delivery_partner_id')
            ->latest()
            ->get();

        $activeDeliveries = MedicineOrder::with(['user.customer', 'items'])
            ->where('delivery_partner_id', $deliveryPartner->id)
            ->whereIn('status', ['accepted', 'in_transit'])
            ->latest()
            ->get();

        $completedDeliveries = MedicineOrder::with(['user.customer', 'items'])
            ->where('delivery_partner_id', $deliveryPartner->id)
            ->where('status', 'delivered')
            ->latest()
            ->get();

        return view('delivery.dashboard', compact(
            'availableDeliveries',
            'activeDeliveries',
            'completedDeliveries'
        ));
    }

    public function accept($id)
    {
        $deliveryPartner = auth()->user()->deliveryPartner;

        $order = MedicineOrder::findOrFail($id);

        if ($order->delivery_partner_id !== null) {
            return back()->with('error', 'Delivery already assigned.');
        }

        $order->update([
            'delivery_partner_id' => $deliveryPartner->id,
            'status' => 'accepted',
        ]);

        return back()->with('success', 'Delivery accepted.');
    }

    public function cancel($id)
    {
        $deliveryPartner = auth()->user()->deliveryPartner;

        $order = MedicineOrder::findOrFail($id);

        if ($order->delivery_partner_id !== $deliveryPartner->id) {
            return back()->with('error', 'Unauthorized.');
        }

        $order->update([
            'delivery_partner_id' => null,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Delivery released.');
    }

    public function complete($id)
    {
        $deliveryPartner = auth()->user()->deliveryPartner;

        $order = MedicineOrder::findOrFail($id);

        if ($order->delivery_partner_id !== $deliveryPartner->id) {
            return back()->with('error', 'Unauthorized.');
        }

        $order->update([
            'status' => 'delivered',
        ]);

        return back()->with('success', 'Delivery completed.');
    }
}