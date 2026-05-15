<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\LinkedinPage;
use App\Models\LinkedinProfile;
use App\Models\TiktokAccount;
use App\Models\FacebookPage;
use App\Models\InstagramPage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
class ClientsController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();
        $query->with(['facebookPages', 'instagramPages', 'linkedinProfiles', 'linkedinPages', 'tiktokPages']);
        $page = $request->page;
        $query->orderBy('updated_at', 'desc');
        $clients = $query->paginate(10, ['*'], 'page', $page);
        return $clients;
    }
    public function allClients(Request $request)
    {

        $clients = Client::orderBy('updated_at', 'desc')->with(['facebookPages', 'instagramPages', 'linkedinProfiles', 'linkedinPages', 'tiktokPages'])->get()->toArray();
        return $clients;
    }
    public function store(Request $request)
    {
        $name = $request->name;
        $description = $request->description;
        $linkedin_pages = $request->linkedin_pages;
        $linkedin_profiles = $request->linkedin_profiles;
        $linkedin_token = $request->linkedin_access_token;
        $linkedin_expiration = $request->linkedin_expiration;
        $tiktok_access_token = $request->tiktok_access_token;
        $tiktok_refresh_token = $request->tiktok_refresh_token;
        $tiktok_expires_in = $request->tiktok_expires_in;
        $tiktok_refresh_expires = $request->tiktok_refresh_expires;
        $tiktok_scopes = $request->tiktok_scopes;
        $tiktok_openid = $request->tiktok_openid;
        $facebook_pages = $request->facebook_pages;
        $instagram_pages = $request->instagram_pages;

        try {
            DB::beginTransaction();
            $client = Client::create([
                'name' => $name,
                'description' => $description,
                'unique_hash' => Str::uuid()->toString()
            ]);
            //linkedin
            if (is_array(json_decode($linkedin_pages))) {
                foreach (json_decode($linkedin_pages) as $page) {
                    if ($page->id != "") {
                        LinkedinPage::create([
                            'user_id' => $client->id,
                            'access_token' => $linkedin_token,
                            'expiration' => $linkedin_expiration,
                            'page_id' => $page->id,
                            'page_name' => $page->name
                        ]);
                    }

                }
            }
            if (is_array(json_decode($linkedin_profiles))) {
                foreach (json_decode($linkedin_profiles) as $profile) {
                    if ($profile->id != "") {
                        LinkedinProfile::create([
                            'user_id' => $client->id,
                            'access_token' => $linkedin_token,
                            'expiration' => $linkedin_expiration,
                            'profile_id' => $profile->id,
                            'first_name' => $profile->first_name,
                            'last_name' => $profile->last_name
                        ]);
                    }

                }
            }
            //tiktok
            if ($tiktok_access_token != null && $tiktok_access_token != "") {
                TiktokAccount::create([
                    'user_id' => $client->id,
                    'access_token' => $tiktok_access_token,
                    'expires_in' => $tiktok_expires_in,
                    'refresh_expires_in' => $tiktok_refresh_expires,
                    'refresh_token' => $tiktok_refresh_token,
                    'scope' => $tiktok_scopes,
                    'open_id' => $tiktok_openid
                ]);
            }
            //Facebook
            if (is_array(json_decode($facebook_pages))) {
                foreach (json_decode($facebook_pages) as $page) {
                    if ($page->id != "") {
                        FacebookPage::create([
                            'user_id' => $client->id,
                            'access_token' => $page->access_token,
                            'expires_in' => Carbon::now()->addMonths(3),
                            'page_id' => $page->id,
                            'page_name' => $page->name,

                        ]);
                    }

                }
            }
            //Instagram
            if (is_array(json_decode($instagram_pages))) {
                foreach (json_decode($instagram_pages) as $page) {
                    if ($page->id != "") {
                        InstagramPage::create([
                            'user_id' => $client->id,
                            'access_token' => $page->access_token,
                            'expires_in' => Carbon::now()->addMonths(3),
                            'page_id' => $page->id,
                            'page_name' => $page->username,

                        ]);
                    }

                }
            }
            DB::commit();
            return 1;
        } catch (\Throwable $th) {
            DB::rollBack();
            return $th;

        }



    }
}
