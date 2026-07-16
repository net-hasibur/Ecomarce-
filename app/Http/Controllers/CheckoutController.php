<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Stripe\StripeClient;
use Stripe\Webhook;

class CheckoutController extends Controller
{
    public function create(CartController $cart)
    {
        $data = $cart->summary();
        abort_if(empty($data['cart']), 302, 'Your bag is empty.');

        return Inertia::render('Store/Checkout', $data);
    }

    public function store(Request $r, CartController $cart)
    {
        $data = $cart->summary();
        if (empty($data['cart'])) {
            return redirect()->route('cart.index');
        }$v = $r->validate(['customer_name' => 'required|string|max:120', 'email' => 'required|email', 'phone' => 'required|string|max:30', 'address' => 'required|string|max:500', 'payment_method' => 'required|in:cod,stripe']);
        if ($v['payment_method'] === 'stripe' && ! config('services.stripe.secret')) {
            return back()->with('error', 'Stripe is not configured. Add STRIPE_SECRET to .env.');
        }$o = $this->createOrder($data, $v, $v['payment_method'] === 'cod');
        if ($v['payment_method'] === 'cod') {
            session()->forget(['cart', 'coupon']);

            return redirect()->route('orders.invoice', $o)->with('success', 'Order placed successfully.');
        }try {
            $s = (new StripeClient(config('services.stripe.secret')))->checkout->sessions->create(['mode' => 'payment', 'customer_email' => $o->email, 'metadata' => ['order_id' => $o->id], 'line_items' => [['price_data' => ['currency' => 'bdt', 'product_data' => ['name' => 'Luma order '.$o->number], 'unit_amount' => (int) round($o->total * 100)], 'quantity' => 1]], 'success_url' => route('stripe.success').'?session_id={CHECKOUT_SESSION_ID}', 'cancel_url' => route('stripe.cancel', ['order' => $o])]);
            $o->update(['stripe_session_id' => $s->id]);
            session()->forget(['cart', 'coupon']);

            return Inertia::location($s->url);
        } catch (\Throwable) {
            $o->update(['status' => 'payment_failed']);

            return back()->with('error', 'Stripe Checkout could not be started.');
        }
    }

    private function createOrder(array $data, array $v, bool $decrement): Order
    {
        return DB::transaction(function () use ($data, $v, $decrement) {
            $owner = auth()->id() ?? User::where('email', 'admin@luma.test')->value('id') ?? User::query()->value('id');
            $number = 'ORD-'.strtoupper(Str::random(8));
            $values = $v + ['user_id' => $owner, 'number' => $number, 'public_token' => Str::random(40), 'subtotal' => $data['subtotal'], 'discount' => $data['discount'], 'tax' => $data['tax'], 'total' => $data['total'], 'coupon_code' => $data['coupon']?->code, 'payment_status' => 'pending', 'status' => 'pending'];
            if (! Schema::hasColumn('orders', 'user_id')) {
                unset($values['user_id']);
            }if (Schema::hasColumn('orders', 'order_number')) {
                $values['order_number'] = $number;
            }$o = Order::create($values);
            foreach ($data['cart'] as $i) {
                if ($decrement) {
                    $p = Product::lockForUpdate()->findOrFail($i['id']);
                    if ($p->stock < $i['quantity']) {
                        abort(422, "{$p->name} is out of stock.");
                    }$p->decrement('stock', $i['quantity']);
                }$o->items()->create(['product_id' => $i['id'], 'product_name' => $i['name'], 'unit_price' => $i['price'], 'quantity' => $i['quantity'], 'line_total' => $i['price'] * $i['quantity']]);
            }if ($data['coupon']) {
                $data['coupon']->increment('used_count');
            }

return $o;
        });
    }

    public function stripeSuccess(Request $r)
    {
        $s = (new StripeClient(config('services.stripe.secret')))->checkout->sessions->retrieve($r->string('session_id'));
        $o = Order::where('stripe_session_id', $s->id)->firstOrFail();
        if ($s->payment_status === 'paid') {
            $this->confirm($o, $s->payment_intent);
        }

return redirect()->route('orders.invoice', $o)->with('success', $s->payment_status === 'paid' ? 'Payment confirmed.' : 'Payment is processing.');
    }

    public function stripeCancel(Order $order)
    {
        if ($order->payment_status === 'pending') {
            $order->update(['payment_status' => 'failed']);
        }

return redirect()->route('cart.index')->with('error', 'Stripe payment was cancelled.');
    }

    public function stripeWebhook(Request $r)
    {
        try {
            $e = Webhook::constructEvent($r->getContent(), $r->header('Stripe-Signature'), config('services.stripe.webhook_secret'));
        } catch (\Throwable) {
            return response('Invalid signature', 400);
        }if ($e->type === 'checkout.session.completed') {
            $s = $e->data->object;
            $o = Order::where('stripe_session_id', $s->id)->first();
            if ($o) {
                $this->confirm($o, $s->payment_intent);
            }
        }

return response('ok');
    }

    private function confirm(Order $o, ?string $intent): void
    {
        DB::transaction(function () use ($o, $intent) {
            $o->refresh();
            if ($o->payment_status === 'paid') {
                return;
            }foreach ($o->items as $i) {
                $p = Product::lockForUpdate()->find($i->product_id);
                if (! $p || $p->stock < $i->quantity) {
                    throw new \RuntimeException('Stock unavailable.');
                }$p->decrement('stock', $i->quantity);
            }$o->update(['payment_status' => 'paid', 'status' => 'processing', 'stripe_payment_intent' => $intent]);
        });
    }

    public function invoice(Order $order)
    {
        return Inertia::render('Store/Invoice',['order' => $order->load('items')]);
    }
}
