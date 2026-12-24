<?php
namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\History;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function addCart(Request $request)
    {
        $data = $request->validate([
            'productId'     => 'required|integer|exists:products,id',
            'size'          => 'required|in:small,medium,large',
            'count'         => 'required|integer|min:1|max:99',
            'ingredients'   => 'sometimes|array',
            'ingredients.*' => 'integer|distinct|exists:ingredients,id',
        ]);

        $userId = Auth::id();
        $cart   = Cart::firstOrCreate([
            'user_id' => $userId,
        ]);

        $product = Product::findOrFail($data['productId']);

        $multipliers = [
            'small'  => 0.90,
            'medium' => 1,
            'large'  => 1.15,
        ];
        $size       = $data['size'];
        $pizzaPrice = $product->price * $multipliers[$size];

        $ingredientIds   = $data['ingredients'] ?? [];
        $ingredientTotal = Ingredient::whereIn(
            'id',
            $ingredientIds
        )->sum('price');

        $quantity = $data['count'];

        $totalPrice = round(
            ($pizzaPrice + $ingredientTotal) * $quantity
        );

        $cartItem = CartItem::create([
            'cart_id'     => $cart->id,
            'product_id'  => $product->id,
            'quantity'    => $quantity,
            'size'        => $size,
            'total_price' => $totalPrice,
        ]);

        $cartItem->ingredients()->attach($ingredientIds);

        return to_route('user#menu');
    }

    public function list()
    {
        $cartItem = CartItem::with(['cart.user', 'product', 'ingredients'])
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->get();
        return view('user.cart.list', compact('cartItem'));
    }

    public function delete($id)
    {
        $cartItem = CartItem::whereHas('cart', function ($query) {
            $query->where('user_id', Auth::id());
        })->findOrFail($id);

        $cartItem->delete();

        return response()->json([
            'status'  => 200,
            'message' => 'Pizza removed from cart successfully!',
        ]);
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'cartItemId' => 'required|integer',
            'quantity'   => 'required|integer|min:1|max:99',
        ]);

        $item = CartItem::whereHas('cart', function ($query) {

            $query->where('user_id', Auth::id());

        })->findOrFail($request->cartItemId);

        $unitPrice = $item->total_price / max(1, $item->quantity);

        $newTotal = $unitPrice * $request->quantity;

        $item->update([
            'quantity'    => $request->quantity,
            'total_price' => $newTotal,
        ]);

        return response()->json([
            'status'      => 200,
            'quantity'    => $item->quantity,
            'total_price' => $item->total_price,
            'message'     => 'Quantity updated successfully.',
        ]);
    }

    public function checkOut()
    {
        $userId = Auth::id();

        $cart = Cart::where('user_id', $userId)
            ->with(['items.product', 'items.ingredients'])
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()
                ->back()
                ->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($cart, $userId) {

            $final       = $cart->items->sum('total_price');
            $deliveryFee = 5000;
            $orderCode   = 'Pizza-project-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

            $order = Order::create([
                'user_id'     => $userId,
                'total_price' => $final + $deliveryFee,
                'status'      => 'pending',
                'order_code'  => $orderCode,
            ]);

            foreach ($cart->items as $item) {

                $order->items()->create([

                    'product_id'   => $item->product_id,
                    'product_name' => $item->product->name,
                    'price'        => $item->total_price / $item->quantity,
                    'size'         => $item->size,
                    'quantity'     => $item->quantity,
                    'sub_total'    => $item->total_price,

                ]);
            }

            return $order;
        });

        return redirect()->route('user#payment', [
            'order' => $order->id,
        ]);
    }

    public function payment($order)
    {
        $payments = Payment::all();
        $order    = Order::findOrFail($order);

        return view('user.cart.payment', compact('payments', 'order'));
    }

    public function paymentPost(Request $request)
    {
        $request->validate([
            'phone'       => 'required',
            'address'     => 'required',
            'paymentType' => 'required',
        ]);

        $paymentHistroyData = [
            "user_id"        => Auth::user()->id,
            "phone"          => $request->phone,
            "address"        => $request->address,
            "payment_method" => $request->paymentType,
            "order_code"     => $request->orderCode,
            "total_amount"   => $request->totalAmount,
        ];

        if ($request->hasfile('image')) {
            $fileName = uniqid() . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path() . '/payslipImage/', $fileName);

            $paymentHistroyData['payslip_image'] = $fileName;
        }

        History::create($paymentHistroyData);

        Cart::where('user_id', Auth::user()->id)->delete();

        return to_route('user#orderList')->with('success', 'Order Success');
    }

    public function orderList()
    {
        $order = Order::where('user_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
        return view('user.cart.orderList', compact('order'));
    }
}
