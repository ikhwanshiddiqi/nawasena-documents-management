<?php

use App\Libraries\CIAuth;
use App\Models\Category;
use App\Models\User;
use App\Models\Setting;
use App\Models\SocialMedia;
use App\Models\SubCategory;
use App\Models\Post;
use App\Models\DataPerkara;
use Carbon\Carbon;

if (!function_exists('get_user')) {
    function get_user()
    {
        if (CIAuth::check()) {
            $user = new User();
            return $user->asObject()->where('id', CIAuth::id())->first();
        } else {
            return null;
        }
    }
}

if (!function_exists('convert_phone')) {
    function convert_phone($phone_number)
    {
        // Pastikan input adalah string dan tidak kosong
        if (is_string($phone_number) && !empty($phone_number)) {
            // Jika nomor dimulai dengan '+62', ubah menjadi '628'
            if (substr($phone_number, 0, 3) === '+62') {
                $phone_number = '62' . substr($phone_number, 3);
            }
            // Jika nomor dimulai dengan '08', ubah menjadi '628'
            elseif (substr($phone_number, 0, 2) === '08') {
                $phone_number = '628' . substr($phone_number, 2);
            }
        }
        return $phone_number;
    }
}


if (!function_exists('get_settings')) {
    function get_settings()
    {
        $settings = new Setting();
        $settings_data = $settings->asObject()->first();

        if (!$settings_data) {
            $data = array(
                'blog_title' => 'Blog Nawasena',
                'blog_email' => 'info@nawasena.test',
                'blog_phone' => null,
                'blog_meta_keywords' => null,
                'blog_meta_description' => null,
                'blog_logo' => null,
                'blog_favicon' => null,
            );
            $settings->save($data);
            $new_settings_data = $settings->asObject()->first();
            return $new_settings_data;
        } else {
            return $settings_data;
        }
    }
}

if (!function_exists('get_social_media')) {
    function get_social_media()
    {
        $result = null;
        $social_media = new SocialMedia();
        $social_media_data = $social_media->asObject()->first();

        if (!$social_media_data) {
            $data = array(
                'instagram_url' => null,
                'tiktok_url' => null,
                'youtube_url' => null,
            );
            $social_media->save($data);
            $new_social_media_data = $social_media->asObject()->first();
            $result = $new_social_media_data;
        } else {
            $result = $social_media_data;
        }
        return $result;
    }
}


if (!function_exists('current_route_name')) {
    function current_route_name()
    {
        $router = \Codeigniter\Config\Services::router();
        $router_name = $router->getMatchedRouteOptions()['as'];
        return $router_name;
    }
}


/**
 * FRONTEND FUNCTION
 */

if (!function_exists('get_parent_categories')) {
    function get_parent_categories()
    {
        $category = new Category();
        return $category->asObject()->orderBy('ordering', 'asc')->findAll();
    }
}

if (!function_exists('get_subcategories_by_parent_category_id')) {
    function get_subcategories_by_parent_category_id($id)
    {
        $subcategory = new SubCategory();
        return $subcategory->asObject()->orderBy('ordering', 'asc')->where('parent_cat', $id)->findAll();
    }
}

if (!function_exists('get_dependent_subcategories')) {
    function get_dependent_subcategories()
    {
        $subcategory = new SubCategory();
        return $subcategory->asObject()->orderBy('ordering', 'asc')->where('parent_cat', 0)->findAll();
    }
}

/** Date format */
if (!function_exists('date_formatter')) {
    Carbon::setLocale('id');
    function date_formatter($date)
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $date)->translatedFormat('d F Y');
    }
}
if (!function_exists('date_baru')) {
    function date_baru($date)
    {
        return Carbon::createFromFormat('Y-m-d H:i:s', $date)->translatedFormat('d-m-Y');
    }
}

/** Calculate reading duration */
if (!function_exists('get_reading_time')) {
    function get_reading_time($content)
    {
        $word_count = str_word_count(strip_tags($content));
        $word_per_minute = 200;
        $m = ceil($word_count / $word_per_minute);
        return $m <= 1 ? $m . ' Lama membaca' : $m . ' menit';
    }
}

/** limit word */
if (!function_exists('limit_words')) {
    function limit_words($content = null, $limit = 20)
    {
        return word_limiter($content, $limit);
    }
}

/** get home main latest post */
if (!function_exists('get_home_main_latest_post')) {
    function get_home_main_latest_post()
    {
        $post = new Post();
        return $post->asObject()->where('visibility', 1)->orderBy('created_at', 'desc')->first();
    }
}

/** get 6 home latest post */
if (!function_exists('get_6_home_latest_posts')) {
    function get_6_home_latest_posts()
    {
        $post = new Post();
        return $post->asObject()->where('visibility', 1)->limit(6, 0)->orderBy('created_at', 'desc')->get()->getResult();
    }
}

/** get 3 home latest post */
if (!function_exists('get_3_home_latest_posts')) {
    function get_3_home_latest_posts()
    {
        $post = new Post();
        return $post->asObject()->where('visibility', 1)->limit(3, 0)->orderBy('created_at', 'desc')->get()->getResult();
    }
}

/** sidebar random posts */
if (!function_exists('get_sidebar_random_posts')) {
    function get_sidebar_random_posts($max = 3)
    {
        $post = new Post();
        return $post->asObject()->where('visibility', 1)->limit($max)->orderBy('rand()')->get()->getResult();
    }
}

/** sidebar categories */
if (!function_exists('get_sidebar_categories')) {
    function get_sidebar_categories()
    {
        $subcat = new SubCategory();
        return $subcat->asObject()->orderBy('name', 'asc')->findAll();
    }
}

/** count posts by category id */
if (!function_exists('posts_by_category_id')) {
    function posts_by_category_id($id)
    {
        $post = new Post();
        $posts = $post->where('category_id', $id)->findAll();
        return count($posts);
    }
}

if (!function_exists('sidebar_latest_posts')) {
    function sidebar_latest_posts($except = null)
    {
        $post = new Post();
        return $post->where('visibility', 1)->where('id !=', $except)->orderBy('created_at', 'desc')->limit(3)->get()->getResult();
    }
}

/** sidebar tags */
if (!function_exists('get_tags')) {
    function get_tags()
    {
        $post = new Post();
        $tagsArray = [];
        $posts = $post->asObject()->where('visibility', 1)->where('tags !=', '')->orderBy('created_at', 'desc')->findAll();
        foreach ($posts as $post) {
            array_push($tagsArray, $post->tags);
        }
        $tagsList = implode(',', $tagsArray);
        return array_unique(array_map('trim', array_filter(explode(',', $tagsList), 'trim')));
    }
}

if (!function_exists('get_tags_by_post_id')) {
    function get_tags_by_post_id($id)
    {
        $post = new Post();
        $tags = $post->asObject()->find($id)->tags;
        return $tags != '' ? explode(',', $tags) : [];
    }
}

/** get related posts */
if (!function_exists('get_related_posts_by_id')) {
    function get_related_posts_by_id($id, $limit = 3)
    {
        $post = new Post();
        $tags = $post->asObject()->find($id)->tags;
        $tagsArray = $tags != '' ? explode(',', $tags) : [];
        if (empty($tagsArray)) {
            $related_posts = [];
        } else {
            $post->select('*');
            $post->groupStart();
            foreach ($tagsArray as $tag) {
                $post->orLike('title', $tag)->orLike('tags', $tag);
            }
            $post->groupEnd();
            $posts = $post->asObject()->where('id !=', $id)->where('visibility', 1)->limit($limit)->get()->getResult();
            $related_posts = count($posts) > 0 ? $posts : [];
        }
        return $related_posts;
    }
}

/** get previous and next posts */
if (!function_exists('get_previous_post')) {
    function get_previous_post($id)
    {
        $post = new Post();
        $prev_post = $post->asObject()->where('id <', $id)->where('visibility', 1)->limit(1)->orderBy('id', 'desc')->first();
        return !empty($prev_post) ? $prev_post : [];
    }
}

if (!function_exists('get_next_post')) {
    function get_next_post($id)
    {
        $post = new Post();
        $next_post = $post->asObject()->where('id >', $id)->where('visibility', 1)->limit(1)->orderBy('id', 'asc')->first();
        return !empty($next_post) ? $next_post : [];
    }
}

if (!function_exists('total_kasus')) {
    function total_kasus()
    {
        $dataperkara = new DataPerkara();
        return $dataperkara->countAll();
    }
}

if (!function_exists('total_kasus_selesai')) {
    function total_kasus_selesai()
    {
        $dataperkara = new DataPerkara();
        return $dataperkara->asObject()->where('status', 1)->countAllResults();
    }
}

if (!function_exists('total_kasus_damai')) {
    function total_kasus_damai()
    {
        $dataperkara = new DataPerkara();
        return $dataperkara->asObject()->where('status', 2)->countAllResults();
    }
}

if (!function_exists('total_kasus_proses')) {
    function total_kasus_proses()
    {
        $dataperkara = new DataPerkara();
        return $dataperkara->asObject()->where('status', 0)->countAllResults();
    }
}

if (!function_exists('total_postingan')) {
    function total_postingan()
    {
        $post = new Post();
        return $post->countAll();
    }
}

/** sidebar categories */
if (!function_exists('get_all_putusan')) {
    function get_all_putusan()
    {
        $putusan = new DataPerkara();
        return $putusan->asObject()->where('status', 1)->orderBy('updated_at', 'desc')->findAll();
    }
}

if (!function_exists('hitung_perdata')) {
    function hitung_perdata()
    {
        $dataperkara = new DataPerkara();
        return $dataperkara->where('status', 1)->where('jenis_perkara', 'Perdata')->countAllResults();
    }
}

if (!function_exists('hitung_pidana')) {
    function hitung_pidana()
    {
        $dataperkara = new DataPerkara();
        return $dataperkara->where('status', 1)->where('jenis_perkara', 'Pidana')->countAllResults();
    }
}

if (!function_exists('sidebar_putusan')) {
    function sidebar_putusan()
    {
        $perkara = new DataPerkara();

        // Ambil data berdasarkan status dan kelompokkan berdasarkan jenis_perkara
        $result = $perkara->asObject()
            ->where('status', 1)
            ->orderBy('jenis_perkara', 'asc')
            ->findAll();

        // Kelompokkan data berdasarkan jenis_perkara
        $groupedData = [];
        foreach ($result as $item) {
            $groupedData[$item->jenis_perkara][] = $item;
        }
        return $groupedData;
    }

    if (!function_exists('get_sidebar_perkara')) {
        function get_sidebar_perkara()
        {
            return ['Perdata', 'Pidana'];
        }
    }

    if (!function_exists('checkDeskripsi')) {
        function checkDeskripsi()
        {
            $perkara = new DataPerkara();
            if ($perkara) {
                return !empty($perkara->deskripsi) ? $perkara->deskripsi : 'Tidak ada deskripsi';
            }

            return 'Tidak ada data ditemukan';
        }
    }
}
