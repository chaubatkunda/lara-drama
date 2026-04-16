<?php

namespace App\Http\Controllers;

use App\Interfaces\CoinPackageRepositoryInterface;
use App\Interfaces\TopUpRepositoryInterface;
use Illuminate\Http\Request;

class TopUpController extends Controller
{
    public function __construct(
        protected CoinPackageRepositoryInterface $coinPackage,
        protected TopUpRepositoryInterface $topUp,
    ) {

    }

    public function index(Request $request)
    {
        $coinPackages = $this->coinPackage->getAll();
        $returnUrl = $request->query('return_url');

        if (str()->contains($returnUrl, 'series')) {
            $text = "Lanjut Menonton";
            $icon = false;
        } else {
            $returnUrl = route('profile.index');
            $text = "Lihat Demo Saya";
            $icon = true;
        }

        $action = [
            'url' => $returnUrl,
            'text' => $text,
            'icon' => $icon,
        ];

        session(['after_payment_action' => $action]);
        return view('pages.topup.index', compact('coinPackages'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'coin_package' => 'required|exists:coin_packages,id',
        ]);
//        dd($request->all());
        $topup = $this->topUp->create($request);
//        dd($topup);

//        return to_route('topup.index');
    }
}
