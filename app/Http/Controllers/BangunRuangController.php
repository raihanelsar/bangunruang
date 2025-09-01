<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BangunRuangController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function hitung(Request $request)
    {
        $bangun = $request->input('bangun');
        $data = $request->except('_token', 'bangun');
        $hasil = [];

        switch ($bangun) {
            case 'kubus':
                $s = $data['sisi'];
                $hasil = [
                    'volume' => $s ** 3,
                    'luas_permukaan' => 6 * ($s ** 2),
                ];
                break;

            case 'balok':
                $p = $data['panjang'];
                $l = $data['lebar'];
                $t = $data['tinggi'];
                $hasil = [
                    'volume' => $p * $l * $t,
                    'luas_permukaan' => 2 * ($p * $l + $p * $t + $l * $t),
                ];
                break;

            case 'bola':
                $r = $data['jari_jari'];
                $hasil = [
                    'volume' => (4/3) * pi() * ($r ** 3),
                    'luas_permukaan' => 4 * pi() * ($r ** 2),
                ];
                break;

            case 'tabung':
                $r = $data['jari_jari'];
                $t = $data['tinggi'];
                $hasil = [
                    'volume' => pi() * ($r ** 2) * $t,
                    'luas_permukaan' => 2 * pi() * $r * ($r + $t),
                ];
                break;

            case 'kerucut':
                $r = $data['jari_jari'];
                $t = $data['tinggi'];
                $s = sqrt($r**2 + $t**2); // garis pelukis
                $hasil = [
                    'volume' => (1/3) * pi() * ($r ** 2) * $t,
                    'luas_permukaan' => pi() * $r * ($r + $s),
                ];
                break;

            case 'limas_segiempat':
                $p = $data['panjang_alas'];
                $l = $data['lebar_alas'];
                $t = $data['tinggi_limas'];
                $luas_alas = $p * $l;
                $tinggi_sisi_tegak = sqrt(($p/2)**2 + $t**2); // asumsi simetris
                $luas_sisi_tegak = 2 * (0.5 * $p * $tinggi_sisi_tegak) + 2 * (0.5 * $l * $tinggi_sisi_tegak);
                $hasil = [
                    'volume' => (1/3) * $luas_alas * $t,
                    'luas_permukaan' => $luas_alas + $luas_sisi_tegak,
                ];
                break;

            default:
                return redirect()->back()->withErrors(['bangun' => 'Bangun tidak valid.']);
        }

        return view('hasil', compact('bangun', 'data', 'hasil'));
    }
}
