<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Post;
use App\Models\SubCategory;
use App\Models\User;
use App\Models\DataPerkara;
use CodeIgniter\HTTP\ResponseInterface;

class BlogController extends BaseController
{
    protected $helpers = ['url', 'form', 'CIMail', 'CIFunctions', 'text'];


    public function index()
    {
        $data = [
            'pageTitle' => get_settings()->blog_title
        ];
        return view('frontend/pages/home', $data);
    }

    public function halBerita()
    {
        $data = [
            'pageTitle' => 'Berita'
        ];
        return view('frontend/pages/berita', $data);
    }

    public function categoryPosts($category_slug)
    {
        $subcat = new SubCategory();
        $subcategory = $subcat->asObject()->where('slug', $category_slug)->first();

        if (!$subcategory) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Category not found: ' . $category_slug);
        }

        $post = new Post();
        $data = [];
        $data['pageTitle'] = 'Kategori: ' . $subcategory->name;
        $data['category'] = $subcategory;
        $data['page'] = (int)($this->request->getVar('page') ?? 1);
        $data['perPage'] = 6;

        // Menghitung total posting
        $data['total'] = $post->where('visibility', 1)
            ->where('category_id', $subcategory->id)
            ->countAllResults(false);

        // Mengambil posting untuk halaman saat ini
        $data['posts'] = $post->asObject()
            ->where('visibility', 1)
            ->where('category_id', $subcategory->id)
            ->orderBy('created_at', 'desc')
            ->paginate($data['perPage'], 'default', $data['page']);

        // Mengatur pager
        $data['pager'] = $post->pager;

        return view('frontend/pages/category_posts', $data);
    }


    public function tagPosts($tag)
    {
        $post = new Post();
        $data = [];
        $data['pageTitle'] = 'Terkait ' . $tag;
        $data['tag'] = $tag;
        $data['page'] = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $data['perPage'] = 6;
        $data['total'] = count($post->where('visibility', 1)->like('tags', '%' . $tag . '%')->findAll());
        $data['posts'] = $post->asObject()->where('visibility', 1)->like('tags', '%' . $tag . '%')->orderBy('created_at', 'desc')->paginate($data['perPage']);
        $data['pager'] = $post->where('visibility', 1)->like('tags', '%' . $tag . '%')->pager;

        return view('frontend/pages/tag_posts', $data);
    }

    public function searchPosts()
    {
        $request = \Config\Services::request();
        $searchData = $request->getGet();
        $search = isset($searchData) && isset($searchData['q']) ? $searchData['q'] : '';
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $perPage = 6;

        // get data object
        $post = new Post();
        // get data count object
        $post2 = new Post();

        if ($search == '') {
            $paginated_data = $post->asObject()->where('visibility', 1)->paginate($perPage);
            $total = $post->where('visibility', 1)->countAllResults();
            $pager = $post->pager;
        } else {
            $keywords = explode(" ", trim($search));
            $post = $this->getSearchData($post, $keywords)->orderBy('created_at', 'desc');
            $post2 = $this->getSearchData($post2, $keywords)->orderBy('created_at', 'desc');

            $paginated_data = $post->asObject()->where('visibility', 1)->paginate($perPage);
            $total = $post2->where('visibility', 1)->countAllResults();
            $pager = $post->pager;
        }

        // Periksa jika hasil pencarian kosong
        $noResults = empty($paginated_data);

        // Data yang dikirim ke view
        $data = [
            'pageTitle' => $search ? 'Pencarian: ' . $search : 'Pencarian',
            'posts' => $paginated_data,
            'pager' => $pager,
            'page' => $page,
            'perPage' => $perPage,
            'search' => $search,
            'total' => $total,
            'noResults' => $noResults, // Menyimpan status tidak ada hasil
        ];

        return view('frontend/pages/search_posts', $data);
    }


    public function getSearchData($object, $keywords)
    {
        $object->select('posts.*')
            ->join('sub_categories', 'sub_categories.id = posts.category_id', 'left'); // Gabungkan tabel subcategories
        $object->groupStart();
        foreach ($keywords as $keyword) {
            $object->orLike('posts.title', $keyword)
                ->orLike('posts.tags', $keyword)
                ->orLike('sub_categories.name', $keyword); // Tambahkan pencarian berdasarkan nama subkategori
        }
        return $object->groupEnd();
    }


    public function readPost($slug)
    {
        $db = \Config\Database::connect();
        $postBuilder = $db->table('posts');
        $userBuilder = $db->table('users');

        try {
            // Ambil data post berdasarkan slug
            $post = $postBuilder->where('slug', $slug)->get()->getRow();

            if (!$post) {
                throw new \Exception('Post not found.');
            }

            // Ambil data user berdasarkan author ID di tabel posts
            $author = $userBuilder->where('id', $post->author_id)->get()->getRow();

            $data = [
                'pageTitle' => $post->title,
                'post' => $post,
                'author' => $author
            ];

            return view('frontend/pages/single_post', $data);
        } catch (\Exception $e) {
            throw new \Exception($e->getMessage());
        }
    }

    public function contact()
    {
        $data = [
            'pageTitle' => 'Hub Nawasena'
        ];
        return view('frontend/pages/contact', $data);
    }

    public function profil()
    {
        $data = [
            'pageTitle' => 'Profil Nawasena'
        ];
        return view('frontend/pages/profil', $data);
    }

    public function putusan()
    {
        $dataPerkara = new DataPerkara();
        $data = [];
        $data['pageTitle'] = 'Daftar Putusan';

        $data['page'] = (int)($this->request->getVar('page') ?? 1);
        $data['perPage'] = 6;

        $data['total'] = $dataPerkara->where('status', 1)->countAllResults(false);
        $data['posts'] = $dataPerkara->asObject()
            ->where('status', 1)
            ->orderBy('updated_at', 'desc')
            ->paginate($data['perPage'], 'default', $data['page']);

        // Mengatur pager
        $data['pager'] = $dataPerkara->pager;

        return view('frontend/pages/putusan', $data);
    }

    public function jenisPerkara($jenisPerkara)
    {
        $allowedPerkara = ['Perdata', 'Pidana']; // Daftar jenis perkara yang diizinkan
        if (!in_array($jenisPerkara, $allowedPerkara)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Jenis perkara tidak ditemukan: ' . $jenisPerkara);
        }

        $perkara = new DataPerkara();
        $data = [];
        $data['pageTitle'] = 'Putusan ' . $jenisPerkara;
        $data['jenisPerkara'] = $jenisPerkara;
        $data['page'] = (int)($this->request->getVar('page') ?? 1);
        $data['perPage'] = 6;

        // Menghitung total data
        $data['total'] = $perkara->where('status', 1)
            ->where('jenis_perkara', $jenisPerkara)
            ->countAllResults(false);

        // Mengambil data untuk halaman saat ini
        $data['perkaraList'] = $perkara->asObject()
            ->where('status', 1)
            ->where('jenis_perkara', $jenisPerkara)
            ->orderBy('updated_at', 'desc')
            ->paginate($data['perPage'], 'default', $data['page']);

        // Mengatur pager
        $data['pager'] = $perkara->pager;

        return view('frontend/pages/putusanperkara', $data);
    }

    public function searchPutusan()
    {
        $request = \Config\Services::request();
        $searchData = $request->getGet();
        $search = isset($searchData) && isset($searchData['q']) ? $searchData['q'] : '';
        $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
        $perPage = 6;

        // get data object
        $perkara = new DataPerkara();
        $perkara2 = new DataPerkara();

        if ($search == '') {
            $paginated_data = $perkara->asObject()->where('status', 1)->paginate($perPage);
            $total = $perkara->where('status', 1)->countAllResults();
            $pager = $perkara->pager;
        } else {
            $keywords = explode(" ", trim($search));
            $perkara = $this->getSearchPutusan($perkara, $keywords)->orderBy('updated_at', 'desc');
            $perkara2 = $this->getSearchPutusan($perkara2, $keywords)->orderBy('updated_at', 'desc');

            $paginated_data = $perkara->asObject()->where('status', 1)->paginate($perPage);
            $total = $perkara2->where('status', 1)->countAllResults();
            $pager = $perkara->pager;
        }

        $noResults = empty($paginated_data);

        $data = [
            'pageTitle' => $search ? 'Pencarian: ' . $search : 'Pencarian Putusan',
            'perkaraList' => $paginated_data,
            'pager' => $pager,
            'page' => $page,
            'perPage' => $perPage,
            'search' => $search,
            'total' => $total,
            'noResults' => $noResults,
        ];

        return view('frontend/pages/search_putusan', $data);
    }

    public function getSearchPutusan($query, $keywords)
    {
        foreach ($keywords as $keyword) {
            $query = $query->groupStart()
                ->like('no_perkara', $keyword)
                ->orLike('nama', $keyword)
                ->orLike('jenis_perkara', $keyword)
                ->groupEnd();
        }
        return $query;
    }
}
