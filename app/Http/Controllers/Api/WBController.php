<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Stock;
use App\Models\Order;
use App\Models\Sale;
use App\Models\Income;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WBController extends Controller
{
    public function getStocks(): JsonResponse 
    {
        return response()->json(Stock::all());
    }
    public function getOrders(): JsonResponse
    {
        return response()->json(Order::paginate(50));
    }
    public function getSales(): JsonResponse
    {
        return response()->json(Sale::all());
    }
    public function getIncomes(): JsonResponse
    {
        return response()->json(Income::all());
    }

}
