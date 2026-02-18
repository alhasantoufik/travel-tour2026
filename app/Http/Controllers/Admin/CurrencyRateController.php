<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CurrencyRate;
use Illuminate\Support\Facades\Http;

class CurrencyRateController extends Controller
{
    public function index()
    {
         $this->fetchRates();
        $rates = CurrencyRate::orderBy('currency')->paginate(10);
        $allCurrencies = CurrencyRate::orderBy('currency')->get();

        return view('frontend.layouts.pages.currency.index', compact('rates', 'allCurrencies'));
    }



    // Fetch ALL currency rate from API
    public function fetchRates()
    {
        $response = Http::get('https://open.er-api.com/v6/latest/USD');

        if ($response->successful()) {

            $data = $response->json();

            if (isset($data['rates'])) {

                foreach ($data['rates'] as $currency => $rate) {

                    CurrencyRate::updateOrCreate(
                        ['currency' => $currency],
                        ['rate' => $rate]
                    );
                }

                return redirect()->back()->with('success', 'All currency rates updated successfully!');
            }
        }

        return redirect()->back()->with('error', 'Failed to fetch currency rates.');
    }



    // Convert currency manually
    public function convert(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'from_currency' => 'required|string',
            'to_currency' => 'required|string',
        ]);

        $fromRate = CurrencyRate::where('currency', $request->from_currency)->first();
        $toRate = CurrencyRate::where('currency', $request->to_currency)->first();

        if (!$fromRate || !$toRate) {
            return redirect()->back()->with('error', 'Currency not found!');
        }

        $convertedAmount = ($request->amount / $fromRate->rate) * $toRate->rate;

        return redirect()->back()->with('converted', [
            'amount' => $request->amount,
            'from' => $request->from_currency,
            'to' => $request->to_currency,
            'result' => round($convertedAmount, 2)
        ]);
    }
}
