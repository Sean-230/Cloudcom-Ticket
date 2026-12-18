<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    public function mine(Request $request)
    {
        return $this->list('Pesanan Saya', ['user_id' => 'eq.' . $request->session()->get('sb_user')['id']]);
    }

    public function admin()
    {
        return $this->list('Dashboard Admin', [], live: true);
    }

    private function list(string $title, array $filter, bool $live = false)
    {
        $cfg = config('services.supabase');

        // shortcut: latest 200 orders only, add pagination when there are more
        $orders = Http::withHeaders(['apikey' => $cfg['service_key']])
            ->withToken($cfg['service_key'])
            ->timeout(15)
            ->get($cfg['url'] . '/rest/v1/order_details', $filter + ['select' => '*', 'order' => 'created_at.desc', 'limit' => 200])
            ->throw()
            ->json();

        return view('orders.index', compact('title', 'orders', 'live'));
    }
}
