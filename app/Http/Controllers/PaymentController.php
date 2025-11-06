<?php

namespace App\Http\Controllers;

use App\Mail\Purchase;
use App\Models\Episode;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\CouponTransaction;
use App\Models\User;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Event\SubscriberTypeAlreadyRegisteredException;
use Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    public function store($id, $type)
    {
        $token = Str::uuid()->toString();
        $user = Auth::user();

        if ($type == 'plan') {
            $plan = Plan::find($id);
            $transaction = Transaction::create([
                'token' => $token,
                'user_id' => Auth::user()->id ?? null,
                'plan_id' => $plan->id,
                'amount' => $plan->monthly_price,
                'net_amount' => $plan->monthly_price,
                'type' => 'subscription',
                'status' => 'pending'
            ]);
        } elseif ($type == 'episode') {
            $episode = Episode::find($id);
            $transaction = Transaction::create([
                'token' => $token,
                'user_id' => Auth::user()->id ?? null,
                'episode_id' => $episode->id,
                'amount' => $episode->price,
                'net_amount' => $episode->price,
                'type' => 'single_purchase',
                'status' => 'pending'
            ]);
        }
        return redirect(route('payment.data', ['token' => $transaction->token]));
    }

    public function data($token = null)
    {
        $transaction = Transaction::where('token', $token)->first();
        $token = Str::uuid()->toString();

        return view('pages.Payment.data', compact('transaction'));
    }

    public function resume($token = null)
    {
        $transaction = Transaction::where('token', $token)->first();
        return view('pages.Payment.resume', compact('transaction'));
    }
    public function cart($token = null)
    {
        $transaction = Transaction::where('token', $token)->first();
        return view('pages.Payment.cart', compact('transaction'));
    }

    public function finish($id = null)
    {
        $transaction = Transaction::find($id);

        if ($transaction->plan_id) {
            $subscription = Subscription::where('user_id', $transaction->user_id)->where('plan_id', $transaction->plan_id)->first();

            $startDate = Carbon::now();

            $endDate = $startDate->addDays(30);

            if ($subscription) {
                $subscription->update([
                    'start_date' => Carbon::now(),
                    'end_date' => $endDate,
                    'status' => 'active'
                ]);
            } else {
                $subscription = Subscription::create([
                    'user_id' => $transaction->user_id,
                    'plan_id' => $transaction->plan_id,
                    'start_date' => Carbon::now(),
                    'end_date' => $endDate,
                    'status' => 'active'
                ]);

                //ENvio de Email
                Mail::to(Auth::user()->email)->send(
                    (new Purchase())->with([
                        'clienteName' => Auth::user()->name,
                        'aquisicao' => $transaction->plan->name,
                        'descricao' => $transaction->plan->description,
                        'preco' => $transaction->amount,
                    ])
                );
            }

            $url = route("home");
        } else {
            $url = route("episode.index", ["slug" => $transaction->episode->slug]);

            //ENvio de Email
            Mail::to(Auth::user()->email)->send(
                (new Purchase())->with([
                    'clienteName' => Auth::user()->name,
                    'aquisicao' => $transaction->episode->title,
                    'descricao' => $transaction->episode->description,
                    'preco' => $transaction->amount,
                ])
            );
        }

        $transaction->update([
            'status' => 'completed'
        ]);

        return response()->json($url);
    }

    public function storeData($id = null, Request $request)
    {
        $data = $request->except('_token');

        if (!Auth::user()->document || !Auth::user()->mobile_phone) {
            $request->validate([
                'document' => 'required',
                'mobile_phone' => 'required',
            ]);

            $user = Auth::user();
            $user->update([
                'document' => $data['document'],
                'mobile_phone' => $data['mobile_phone'],
            ]);
        }
        $transaction = Transaction::find($id);

        $transaction->update([
            'user_id' => Auth::user()->id,
        ]);
    }
    public function UserTransaction($id = null)
    {
        $transaction = Transaction::find($id);

        $transaction->update([
            'user_id' => Auth::user()->id,
        ]);
    }

    public function storeLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            if (auth()->user()->role === 'user') {
                return response()->json(['status' => 'ok']);
            } else {
                return response()->json(['error' => 'Você não tem permissão para acessar.'], 403);
            }
        } else {
            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json(['error' => 'E-mail ou senha inválidos'], 422);
            }

            return response()->json(['error' => 'Credenciais inválidas'], 422);
        }
    }

    public function SearchCoupon(Request $request)
    {
        $data = $request->except('_token');

        $coupon = Coupon::where('code', strtoupper($data['coupon']))->first();

        if (!$coupon) {
            return response()->json(['error' => 'Cupom não encontrado'], 404);
        } else {
            if ($coupon->status != 'active') {
                return response()->json(['error' => 'Este cupom não está mais ativo'], 404);
            }

            if ($coupon->UsedCoupon() <= 0) {
                return response()->json(['error' => 'Este cupom já atingiu o limite de usos'], 404);
            }

            $hoje = Carbon::now();

            if ($hoje < $coupon->valid_from || $hoje > $coupon->valid_until) {
                return response()->json(['error' => 'Este cupom está expirado'], 404);
            }

            if ($request->filled('transaction')) {
                $transaction = Transaction::find($request->transaction);
                $valor_total = floatval($request->amount);
                $desconto = 0;
                if ($coupon->discount_amount != "0.00") {
                    $desconto = floatval($coupon->discount_amount);
                }

                if ($coupon->discount_percentage != "0.00") {
                    $porc = ($coupon->discount_percentage / 100) * $valor_total;
                    $desconto = floatval($porc);
                }
                $valor_liquido = max(0, $valor_total - $desconto);

                $transaction->update([
                    'discount_amount' => $desconto,
                    'net_amount' => $valor_liquido,
                ]);

                $coupon_transaction = CouponTransaction::where('transaction_id', $transaction->id)->first();

                if ($coupon_transaction) {
                    $coupon_transaction->update([
                        'coupon_id' => $coupon->id
                    ]);
                } else {
                    $coupon_transaction = CouponTransaction::create([
                        'coupon_id' => $coupon->id,
                        'transaction_id' => $transaction->id
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Cupom aplicado com sucesso!',
            'coupon' => $coupon,
            'discount_amount' => $desconto,
            'net_amount' => $valor_liquido
        ]);
    }
}
