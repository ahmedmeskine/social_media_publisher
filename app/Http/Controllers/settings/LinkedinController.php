<?php

namespace App\Http\Controllers\settings;

use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LinkedinController extends Controller
{
    function setting(Request $request)
    {

        $client_id = config('linkedin.client_id');
        $client_secret = config('linkedin.client_secret');
        $url = 'https://www.linkedin.com/oauth/v2/authorization';
        $query = http_build_query([
            'response_type' => 'code',
            'client_id' => $client_id,
            'redirect_uri' => route('clients.add'),
            'state' => 'random_string',
            'scope' => 'email w_member_social profile openid r_basicprofile r_1st_connections_size w_organization_social r_organization_social r_events rw_organization_admin',
            'prompt' => 'login',
        ]);





        return redirect($url . '?' . $query);

    }
    function access_token(Request $request)
    {

        $code = $request->code;
        $client_id = config('linkedin.client_id');
        $client_secret = config('linkedin.client_secret');
        $response = Http::asForm()->post('https://www.linkedin.com/oauth/v2/accessToken', [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'client_id' => $client_id,
            'client_secret' => $client_secret,
            'redirect_uri' => route('clients.add'),
        ]);
        $data = $response->json();

        if (key($data) != "error") {

            $access_token = $data['access_token'];
            $expiration = $data['expires_in'];

            $pages = $this->get_pages($access_token);
            $user_account = $this->get_user($access_token);


            if ($pages['code'] == 1) {
                $status = [
                    'message' => 'Le compte est ajouté avec succès',
                    'code' => 1,
                    'access_token' => $access_token,
                    'expiration' => $expiration,
                    'pages' => $pages['pages'],
                ];
            } else {
                $status = [
                    'message' => 'Un problème est survenue : erreur dans la token',
                    'code' => 0
                ];
            }
            if ($user_account['code'] == 1) {
                $status['account'] = $user_account['account'];
            }




        } else {



            $status = [
                'message' => 'Un problème est survenue : erreur dans le code',
                'code' => 0
            ];

        }

        return $status;


    }
    private function get_pages($access_token)
    {


        $url = 'https://api.linkedin.com/v2/organizationalEntityAcls?q=roleAssignee&role=ADMINISTRATOR&state=APPROVED&projection=(elements*(organizationalTarget~(id,localizedName,logoV2(original~:playableStreams))))';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $access_token,
            'Content-Type: application/json'
        ]);
        $response = curl_exec($ch);

        curl_close($ch);

        $status_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $user_data = json_decode($response);

        $data = [];
        if ($status_code == 200) {
            $pages = [];
            foreach ($user_data->elements as $page) {
                array_push($pages, [
                    'name' => $page->{'organizationalTarget~'}->localizedName,
                    'id' => $page->{'organizationalTarget~'}->id,
                ]);
            }
            $data = [
                'code' => 1,
                'pages' => $pages
            ];
        } else {
            $data = [
                'code' => 0,
                'error' => $data
            ];
        }

        return $data;

    }
    private function get_user($access_token)
    {
        $profileResponse = Http::withHeaders([
            'Authorization' => "Bearer $access_token",
        ])->get('https://api.linkedin.com/v2/me?projection=(id,localizedFirstName,localizedLastName,profilePicture(displayImage~:playableStreams))');


        $linkedinUser = $profileResponse->json();
        $linkedin_id = $linkedinUser['id'] ?? null;
        $linkedin_firstname = $linkedinUser['localizedFirstName'] ?? null;
        $linkedin_lastname = $linkedinUser['localizedLastName'] ?? null;
        $linkedin_picture = $linkedinUser['profilePicture']['displayImage~']['elements'][0]['identifiers'][0]['identifier'] ?? null;

        if (!$linkedin_id || !$linkedin_firstname || !$linkedin_lastname) {
            $data = [
                'code' => 0,
                'error' => 'aucun utilisateur trouvé'
            ];
        }
        $account = [
            'picture' => $linkedin_picture,
            'id' => $linkedin_id,
            'first_name' => $linkedin_firstname,
            'last_name' => $linkedin_lastname,
        ];
        $data = [
            'code' => 1,
            'account' => $account
        ];
        return $data;
    }
}
