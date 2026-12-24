<?php
namespace App\Http\Controllers;

use App\Models\History;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function list($state = '')
    {
        $orderlist = Order::with('user')
            ->when(request('orderCode'), function ($query) {
                $query->where('order_code', 'like', '%' . request('orderCode') . '%');
            });

        if ($state == 'rejected') {
            $orderlist->where('status', 'rejected');
        } else {
            $orderlist->where('status', '!=', 'rejected');
        }

        $orderlist = $orderlist
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('admin.order.list', compact('orderlist'));
    }

    public function detail($orderCode)
    {
        $orderData = Order::with('user')
            ->where('order_code', $orderCode)
            ->firstOrFail();

        $historyData = History::select('histories.total_amount','histories.phone','histories.address','histories.created_at','histories.payslip_image','payments.account_type')
                                ->leftJoin('payments','histories.payment_method','payments.id')
                                ->where('histories.order_code',$orderCode)
                                ->get();

        $orderBoard = OrderItem::with('product')
            ->where('order_id', $orderData->id)
            ->get();

        return view('admin.order.detail', compact('orderData','historyData','orderBoard'));
    }

        public function orderReject(Request $request){
        Order::where('order_code', $request->orderCode)
            ->update([
                "status" => "rejected"
            ]);
        return response()->json([
            'status' => 'rejected',
            'message' => 'order Rejected'
        ]);
    }

    public function orderAccept(Request $request){
        Order::where('order_code', $request->orderCode)
            ->update([
                "status" => "success"
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'order Confirmed'
        ]);
    }
}
