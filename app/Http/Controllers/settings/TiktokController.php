<?php

namespace App\Http\Controllers\settings;

use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TiktokController extends Controller
{
     function setting(Request $request)
    {

        $client_key = config('tiktok.client_key');
        $url = 'https://www.tiktok.com/v2/auth/authorize/';
        $query = http_build_query([
            'response_type' => 'code',
            'client_key' => $client_key,
            'redirect_uri' => route('clients.add'),
            'state' => 'random_string',
            'code_challenge' => "",
            'disable_auto_auth' => 1,
            'scope' => "user.info.basic,video.publish,video.upload",
        ]);





        return redirect($url . '?' . $query);

    }
    function access_token(Request $request)
    {

        $code = $request->code;
        $client_key = config('tiktok.client_key');
        $client_secret = config('tiktok.client_secret');
        $response = Http::asForm()->post('https://open.tiktokapis.com/v2/oauth/token/', [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'client_key' => $client_key,
            'client_secret' => $client_secret,
            'redirect_uri' => route('clients.add'),
        ]);
        $data = $response->json();
        return $data;



    }
}
