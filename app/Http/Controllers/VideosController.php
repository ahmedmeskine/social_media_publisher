<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\Filesystem;
use Superbalist\Flysystem\GoogleStorage\GoogleStorageAdapter;
use Google\Cloud\Storage\StorageClient;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use function PHPUnit\Framework\isArray;

class VideosController extends Controller
{
    public function index(Request $request)
    {


        try {

            $page = max((int) $request->get('page', 1), 1);
            $perPage = max((int) $request->get('per_page', 10), 1);
            $cacheKey = 'gcs_grouped_files_v^'; // global cache key for grouped data

            // Try to get from cache first
            $grouped = Cache::remember($cacheKey, now()->addMinutes(30), function () {
                $storage = new StorageClient([
                    'projectId' => config('filesystems.disks.gcs.project_id'),
                    'keyFilePath' => config('filesystems.disks.gcs.key_file'),
                ]);
                $bucketName = config('filesystems.disks.gcs.bucket');
                $bucket = $storage->bucket($bucketName);

                $result = [];

                foreach ($bucket->objects() as $object) {
                    $name = $object->name(); // e.g. "2323/image.png"
                    $parts = explode('/', $name);

                    // Skip root files (no folder prefix)
                    if (count($parts) < 2) {
                        continue;
                    }

                    $folder = $parts[0];      // "2323"
                    $filename = end($parts);  // "image.png"

                    // Determine type
                    if (preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $filename)) {
                        $type = 'images';
                    } elseif (preg_match('/\.(mp4|mov|avi|mkv|webm)$/i', $filename)) {
                        $type = 'videos';
                    } else {
                        $type = 'other';
                    }

                    // Get metadata (creation time etc.)
                    $info = $object->info();
                    $created = $info['timeCreated'] ?? null;
                    // Parse the ISO 8601 string (Z = UTC)
                    $carbonDate = Carbon::parse($created);


                    // Public URL (works if your bucket or file is public)
                    $url = sprintf(
                        'https://storage.googleapis.com/%s/%s',
                        $bucketName,
                        $name
                    );

                    $result[$folder][$type][] = [
                        'name' => $filename,
                        'url' => $url,
                        'created_at' => $carbonDate->format('d M Y H:i:s'),
                    ];
                }
                // Optional: only keep folders that have both images and videos
                foreach ($result as $folderName => $types) {
                    if (isset($types['images']) && isset($types['videos'])) {
                        $filteredResult[$folderName] = $types;
                    }
                }

                return $filteredResult;

            });

            // Pagination
            $folders = array_keys($grouped);
            $total = count($folders);
            $offset = ($page - 1) * $perPage;
            $pagedFolders = array_slice($folders, $offset, $perPage);

            $paginatedData = [];
            foreach ($pagedFolders as $folder) {
                $paginatedData[$folder] = $grouped[$folder];
            }

            return response()->json([
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'last_page' => ceil($total / $perPage),
                'data' => $paginatedData,
                'cached' => true,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }

    }
    public function generateDPP(Request $request)
    {
        $url = $request->url;
        if ($url == 'null') {
            return response()->json([
                'status' => 500,
                'message' => 'Vous devez mettre le lien de votre produit'
            ]);
        }
        $payload = [
            'url' => $url
        ];
        $GenResr = $this->sendPayloadGenerateDPP($payload);
        if ($GenResr == 200) {
            return response()->json([
                'status' => 200,
                'message' => "Votre vidéo est en cours de publication"
            ]);
        } else {
            return response()->json([
                'status' => 500,
                'message' => 'Une erreur est survenue'
            ]);
        }

    }
    public function publishVideo(Request $request)
    {
        $facebook_page = $request->facebook_page;
        $instagram_page = $request->instagram_page;
        $linkedin_page = $request->linkedin_page;
        $tiktok_page = $request->tiktok_page;
        $linkedin_profile = $request->linkedin_profile;
        $video = $request->video;
        $post_fb = false;
        $post_insta = false;
        $post_linked_page = false;
        $post_linked_profile = false;
        $post_tiktok = false;
        $fb_token = "";
        $fb_page_id = "";
        $insta_token = "";
        $insta_id = "";
        $tiktok_token = "";
        $link_page_token = "";
        $link_page_id = "";
        $link_profile_token = "";
        $link_prfoile_id = "";
        $video_url = "";

        if ($facebook_page == 'null' && $instagram_page == 'null' && $linkedin_page == 'null' && $tiktok_page == 'null' && $linkedin_profile == 'null') {
            return response()->json([
                'status' => 500,
                'message' => 'Vous devez choisir au moin un compte'
            ]);
        }
        if ($video == 'null') {
            return response()->json([
                'status' => 500,
                'message' => 'Vous devez choisir au moin un compte'
            ]);
        }
        if ($video != 'null' && isArray(json_decode($video))) {
            $video_url = json_decode($video)->videos[0]->url;
        }
        if ($tiktok_page != 'null' && isArray(json_decode($tiktok_page))) {

            $refresh_token = json_decode($tiktok_page)->refresh_token;
            $resRefresh = $this->refreshTiktokToken($refresh_token);
            if ($resRefresh['status'] == 500) {

            } else {
                $post_tiktok = true;
                $tiktok_token = $resRefresh['message']['access_token'];

            }

        }
        if ($facebook_page != 'null' && isArray(json_decode($facebook_page))) {
            $post_fb = true;
            $fb_token = json_decode($facebook_page)->access_token;
            $fb_page_id = json_decode($facebook_page)->page_id;
        }
        if ($instagram_page != 'null' && isArray(json_decode($instagram_page))) {
            $post_insta = true;
            $insta_token = json_decode($instagram_page)->access_token;
            $insta_id = json_decode($instagram_page)->page_id;
        }
        if ($linkedin_page != 'null' && isArray(json_decode($linkedin_page))) {
            $post_linked_page = true;
            $link_page_token = json_decode($linkedin_page)->access_token;
            $link_page_id = json_decode($linkedin_page)->page_id;
        }
        if ($linkedin_profile != 'null' && isArray(json_decode($linkedin_profile))) {
            $post_linked_profile = true;
            $link_profile_token = json_decode($linkedin_profile)->access_token;
            $link_prfoile_id = json_decode($linkedin_profile)->profile_id;
        }
        $payload = [
            "facebook_access_token" => $fb_token,
            "instagram_access_token" => $insta_token,
            "fb_page_id" => $fb_page_id,
            "insta_page_id" => $insta_id,
            "linkedin_page_token" => $link_page_token,
            "linkedin_profile_token" => $link_profile_token,
            "tiktok_access_token" => $tiktok_token,
            "linkedin_company_page_id" => $link_page_id,
            "linkedin_profile_page_id" => $link_prfoile_id,
            "post_linkedin_company" => $post_linked_page,
            "post_linkedin_profile" => $post_linked_profile,
            "post_insta" => $post_insta,
            "post_tiktok" => $post_tiktok,
            "post_fb" => $post_fb,
            "caption" => "",
            "file_url" => $video_url,
        ];

        $sendRes = $this->sendPayloadPostSocial($payload);

        if ($sendRes == 200) {
            return response()->json([
                'status' => 200,
                'message' => "Votre vidéo est en cours de publication"
            ]);
        } else {
            return response()->json([
                'status' => 500,
                'message' => 'Une erreur est survenue'
            ]);
        }




    }
    public function sendPayloadPostSocial($payload)
    {
        $webhookUrl = 'https://n8n.braindcode.com/webhook-test/post-social-media';

        try {
            $ch = curl_init($webhookUrl);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_RETURNTRANSFER => true, // Capture response
                CURLOPT_TIMEOUT_MS => 10000,
                CURLOPT_CONNECTTIMEOUT_MS => 10000,
            ]);

            $response = curl_exec($ch);
            $errorNo = curl_errno($ch);
            $errorMsg = curl_error($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($errorNo) {
                // Log error for debugging
                error_log("Webhook error ({$errorNo}): {$errorMsg}");

                // Distinguish between connection issues and others
                if (in_array($errorNo, [CURLE_COULDNT_CONNECT, CURLE_OPERATION_TIMEDOUT])) {
                    return 503; // Service unavailable
                }
                return 500; // Other cURL error
            }

            return $status ?: 200; // Return actual HTTP code if available

        } catch (\Throwable $e) {
            error_log("Webhook exception: " . $e->getMessage());
            return 500;
        }
    }
    public function sendPayloadGenerateDPP($payload)
    {
        //changer ce url avec le webhook pour le workflow generation dpp 
        $webhookUrl = 'https://n8n.braindcode.com/webhook-test/post-social-media';

        try {
            $ch = curl_init($webhookUrl);
            curl_setopt_array($ch, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $payload,
                CURLOPT_RETURNTRANSFER => true, // Capture response
                CURLOPT_TIMEOUT_MS => 10000,
                CURLOPT_CONNECTTIMEOUT_MS => 10000,
            ]);

            $response = curl_exec($ch);
            $errorNo = curl_errno($ch);
            $errorMsg = curl_error($ch);
            $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($errorNo) {
                // Log error for debugging
                error_log("Webhook error ({$errorNo}): {$errorMsg}");

                // Distinguish between connection issues and others
                if (in_array($errorNo, [CURLE_COULDNT_CONNECT, CURLE_OPERATION_TIMEDOUT])) {
                    return 503; // Service unavailable
                }
                return 500; // Other cURL error
            }

            return $status ?: 200; // Return actual HTTP code if available

        } catch (\Throwable $e) {
            error_log("Webhook exception: " . $e->getMessage());
            return 500;
        }
    }
    public function refreshTiktokToken($refresh_token)
    {

        $client_key = config('tiktok.client_key');
        $client_secret = config('tiktok.client_secret');
        $response = Http::asForm()->post('https://open.tiktokapis.com/v2/oauth/token/', [
            'grant_type' => 'refresh_token',

            'client_key' => $client_key,
            'client_secret' => $client_secret,
            'refresh_token' => $refresh_token,
        ]);
        $data = $response->json();
        if (array_key_exists('error', $data)) {
            return [
                "status" => 500,
                "message" => $data
            ];
        } else {
            return [
                "status" => 200,
                "message" => $data
            ];
        }
    }
}
