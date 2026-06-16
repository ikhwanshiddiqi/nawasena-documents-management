<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\CIAuth;
use App\Models\User;
use CodeIgniter\Config\Services as ConfigServices;
use Config\Services;
use App\Libraries\Hash;
use App\Models\Category;
use App\Models\Setting;
use Config\App;
use App\Models\SocialMedia;
use SSP;
use App\Models\SubCategory;
use Mberecall\CI_Slugify\SlugService;
use App\Models\Post;
use App\Models\DataPerkara;
use Dompdf\Dompdf;

use function PHPUnit\Framework\assertNotNull;

class AdminController extends BaseController
{
    protected $helpers = ['url', 'form', 'CIMail', 'CIFunctions'];
    protected $db;

    public function __construct()
    {
        require_once APPPATH . 'ThirdParty/ssp.php';
        $this->db = db_connect();
    }

    public function index()
    {
        $user = new User();
        $perkara = new DataPerkara();
        $post = new Post();

        $data = [
            'pageTitle' => 'Dashboard',
            'user' => $user->asObject()->findAll(),
            'perkara' => $perkara->asObject()->findAll(),
            'post' => $post->asObject()->findAll()
        ];
        return view('backend/pages/home', $data);
    }

    public function logoutHandler()
    {
        CIAuth::forget();
        return redirect()->route('admin.login.form')->with('fail', 'Anda Telah Log Out!');
    }

    public function profile()
    {
        $data = array(
            'pageTitle' => 'Profil'
        );
        return view('backend/pages/profile', $data);
    }

    public function updatePersonalDetails()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();
        $user_id = CIAuth::id();

        if ($request->isAJAX()) {
            $validationRules = [
                'name' => [
                    'rules' => 'required|min_length[3]',
                    'errors' => [
                        'required' => 'Isi nama anda!',
                        'min_length' => 'Minimal terdiri dari 3 karakter'
                    ]
                ],
                'username' => [
                    'rules' => 'required|min_length[4]|is_unique[users.username,id,' . $user_id . ']',
                    'errors' => [
                        'required' => 'Isi username anda!',
                        'min_length' => 'Username terdiri dari minimal 4 karakter',
                        'is_unique' => 'Username sudah digunakan!'
                    ]
                ],
                'bio' => [
                    'rules' => 'permit_empty',
                    'errors' => []
                ]
            ];

            $validation->setRules($validationRules); // Set the validation rules
            log_message('info', 'Validation Rules: ' . json_encode($validationRules)); // Tambahkan log di sini

            if (!$validation->withRequest($this->request)->run()) { // Run the validation
                $errors = $validation->getErrors();
                log_message('error', 'Validation Errors: ' . json_encode($errors)); // Tambahkan log di sini
                return $this->response->setJSON(['status' => 0, 'error' => $errors]);
            } else {
                // Lakukan update data pengguna di sini
                $data = [
                    'name' => $request->getPost('name'),
                    'username' => $request->getPost('username'),
                    'bio' => $request->getPost('bio')
                ];

                $userModel = new User();
                $userModel->update($user_id, $data);

                return $this->response->setJSON(['status' => 1, 'msg' => 'Data berhasil diperbarui!', 'user_info' => $data]);
            }
        }
    }

    public function updateProfilePicture()
    {
        $request = \Config\Services::request();
        $user_id = CIAuth::id();
        $user = new User();
        $user_info = $user->asObject()->where('id', $user_id)->first();

        $path = 'images/users/';
        $file = $request->getFile('user_profile_file');
        $old_picture = $user_info->picture;
        $new_filename = 'UIMG_' . $user_id . $file->getRandomName();

        $upload_image = \Config\Services::image()
            ->withFile($file)
            ->resize(450, 450, true, 'height')
            ->save($path . $new_filename);

        if ($upload_image) {
            if ($old_picture != null && file_exists($path . $new_filename)) {
                unlink($path . $old_picture);
            }
            $user->where('id', $user_info->id)
                ->set(['picture' => $new_filename])
                ->update();

            echo json_encode(['status' => 1, 'msg' => 'Selesai! Foto profil anda berhasil diubah.']);
        } else {
            echo json_encode(['status' => 0, 'msg' => 'Terjadi kesalahan.']);
        }
    }

    public function changePassword()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $validation = \Config\Services::validation();
            $user_id = CIAuth::id();
            $user = new User();
            $user_info = $user->asObject()->where('id', $user_id)->first();

            // validate form
            $validationRules = [
                'current_password' => [
                    'rules' => 'required|min_length[5]|check_current_password[current_password]',
                    'errors' => [
                        'required' => 'Isi password anda saat ini!',
                        'min_length' => 'Password terdiri dari minimal 5 karakter',
                        'check_current_password' => 'Password salah!'
                    ]
                ],
                'new_password' => [
                    'rules' => 'required|min_length[5]|max_length[20]|is_password_strong[new_password]',
                    'errors' => [
                        'required' => 'Isi password baru anda!',
                        'min_length' => 'Password terdiri dari minimal 5 karakter',
                        'max_length' => 'Password terdiri dari maksimal 20 karakter',
                        'is_password_strong' => 'Password baru harus setidaknya memiliki 1 huruf kapital, 1 huruf kecil, 1 angka, dan 1 simbol.',
                    ]
                ],
                'confirm_new_password' => [
                    'rules' => 'required|matches[new_password]',
                    'errors' => [
                        'required' => 'Konfirmasi Password Baru!',
                        'matches' => 'Password tidak cocok!'
                    ]
                ]
            ];

            // Set rules for validation
            $validation->setRules($validationRules);

            if (!$validation->withRequest($this->request)->run()) {
                $errors = $validation->getErrors();
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
            } else {
                // If validation passes, you can perform the password update logic here.
                // Update user(admin) password in db
                $user->where('id', $user_info->id)
                    ->set(['password' => Hash::make($request->getVar('new_password'))])
                    ->update();

                // send email notification to user(admin) email address
                $mail_data = array(
                    'user' => $user_info,
                    'new_password' => $request->getVar('new_password')
                );

                $view = \Config\Services::renderer();
                $mail_body = $view->setVar('mail_data', $mail_data)->render('email-templates/password-changed-email-template');

                $mailConfig = array(
                    'mail_from_email' => env('EMAIL_FROM_ADDRESS'),
                    'mail_from_name' => env('EMAIL_FROM_NAME'),
                    'mail_recipient_email' => $user_info->email,
                    'mail_recipient_name' => $user_info->name,
                    'mail_subject' => 'Password Sudah Diubah',
                    'mail_body' => $mail_body,
                );

                sendEmail($mailConfig);
                return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Selesai! Password anda berhasil diubah']);
            }
        }
    }
    public function settings()
    {
        $data = [
            'pageTitle' => 'Pengaturan'
        ];
        return view('backend/pages/settings', $data);
    }

    public function updateGeneralSettings()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $validation = \Config\Services::validation();

            $this->validate([
                'blog_title' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Isi judul blog anda!'
                    ]
                ],
                'blog_email' => [
                    'rules' => 'required|valid_email',
                    'errors' => [
                        'required' => 'Isi email blog anda!',
                        'valid_email' => 'Email tidak valid'
                    ]
                ]
            ]);

            if ($validation->run() === FALSE) {
                $errors = $validation->getErrors();
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
            } else {
                $settings = new Setting();
                $setting_id = $settings->asObject()->first()->id;
                $update = $settings->where('id', $setting_id)
                    ->set([
                        'blog_title' => $request->getVar('blog_title'),
                        'blog_email' => $request->getVar('blog_email'),
                        'blog_phone' => $request->getVar('blog_phone'),
                        'blog_meta_keywords' => $request->getVar('blog_meta_keywords'),
                        'blog_meta_description' => $request->getVar('blog_meta_description')
                    ])
                    ->update();

                if ($update) {
                    return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Pengaturan General berhasil diubah.']);
                } else {
                    return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan.']);
                }
            }
        }
    }

    public function updateBlogLogo()
    {
        $request = \Config\Services::request();
        if ($request->isAJAX()) {
            $settings = new Setting();
            $path = 'images/blog/';
            $file = $request->getFile('blog_logo');
            $setting_data = $settings->asObject()->first();
            $old_blog_logo = $setting_data->blog_logo;
            $new_filename = 'Nawasena_logo' . $file->getRandomName();

            if ($file->move($path, $new_filename)) {
                if ($old_blog_logo != null && file_exists($path . $old_blog_logo)) {
                    unlink($path . $old_blog_logo);
                }
                $update = $settings->where('id', $setting_data->id)
                    ->set(['blog_logo' => $new_filename])
                    ->update();
                if ($update) {
                    return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Logo berhasil diupload.']);
                } else {
                    return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan dalam mengupdate logo']);
                }
            } else {
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan dalam mengupload logo.']);
            }
        }
    }

    public function updateFaviconLogo()
    {
        $request = \Config\Services::request();
        if ($request->isAJAX()) {
            $settings = new Setting();
            $path = 'images/blog/';
            $file = $request->getFile('blog_favicon');
            $setting_data = $settings->asObject()->first();
            $old_blog_favicon = $setting_data->blog_favicon;
            $new_filename = 'Nawasena_favicon' . $file->getRandomName();

            if ($file->move($path, $new_filename)) {
                if ($old_blog_favicon != null && file_exists($path . $old_blog_favicon)) {
                    unlink($path . $old_blog_favicon);
                }
                $update = $settings->where('id', $setting_data->id)
                    ->set(['blog_favicon' => $new_filename])
                    ->update();
                if ($update) {
                    return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Favicon berhasil diupload.']);
                } else {
                    return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan dalam mengupdate favicon']);
                }
            } else {
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan dalam mengupload favicon.']);
            }
        }
    }

    public function updateSocialMedia()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();

        if ($request->isAJAX()) {
            // Pastikan validasi dijalankan dengan aturan yang benar
            $validationRules = [
                'instagram_url' => [
                    'rules' => 'permit_empty|valid_url_strict',
                    'errors' => [
                        'valid_url_strict' => 'URL yang anda masukkan tidak valid.',
                    ]
                ],
                'tiktok_url' => [
                    'rules' => 'permit_empty|valid_url_strict',
                    'errors' => [
                        'valid_url_strict' => 'URL yang anda masukkan tidak valid.',
                    ]
                ],
                'youtube_url' => [
                    'rules' => 'permit_empty|valid_url_strict',
                    'errors' => [
                        'valid_url_strict' => 'URL yang anda masukkan tidak valid.',
                    ]
                ]
            ];

            // Panggil setRules dengan aturan yang benar dan jalankan validasi
            if (!$validation->setRules($validationRules)->run($request->getPost())) {
                $errors = $validation->getErrors();
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
            } else {
                $social_media = new SocialMedia();
                $social_media_id = $social_media->asObject()->first()->id;
                $update = $social_media->where('id', $social_media_id)
                    ->set([
                        'instagram_url' => $request->getVar('instagram_url'),
                        'tiktok_url' => $request->getVar('tiktok_url'),
                        'youtube_url' => $request->getVar('youtube_url'),
                    ])
                    ->update();

                if ($update) {
                    return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Selesai! Data berhasil diperbarui.']);
                } else {
                    return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan.']);
                }
            }
        }
    }

    public function categories()
    {
        $data = [
            'pageTitle' => 'Kategori'
        ];
        return view('backend/pages/categories', $data);
    }

    public function addCategory()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();

        if ($request->isAJAX()) {
            // Pastikan validasi dijalankan dengan aturan yang benar
            $validationRules = [
                'category_name' => [
                    'rules' => 'required|is_unique[categories.name]',
                    'errors' => [
                        'required' => 'Isi nama kategori!',
                        'is_unique' => 'Kategori ini sudah ada.',
                    ]
                ]
            ];

            // Panggil setRules dengan aturan yang benar dan jalankan validasi
            if (!$validation->setRules($validationRules)->run($request->getPost())) {
                $errors = $validation->getErrors();
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
            } else {
                $category = new Category();
                $save = $category->save(['name' => $request->getVar('category_name')]);

                if ($save) {
                    return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Selesai! Kategori berhasil ditambahkan.']);
                } else {
                    return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan.']);
                }
            }
        }
    }

    public function getCategories()
    {
        $category = new Category();
        $subcategory = new SubCategory();

        $dbDetails = array(
            "host" => $this->db->hostname,
            "user" => $this->db->username,
            "pass" => $this->db->password,
            "db" => $this->db->database,
        );
        $table = "categories";
        $primaryKey = "id";
        $columns = array(
            array(
                "db" => "id",
                "dt" => 0
            ),
            array(
                "db" => "name",
                "dt" => 1
            ),
            array(
                "db" => "id",
                "dt" => 2,
                "formatter" => function ($d, $row) use ($category, $subcategory) {

                    // return "(x) belum ditambahkan";
                    $subcategory = new SubCategory();
                    $subcategories = $subcategory->where(['parent_cat' => $row['id']])->findAll();
                    return count($subcategories);
                }
            ),
            array(
                "db" => "id",
                "dt" => 3,
                "formatter" => function ($d, $row) {
                    return "<div class='btn-group'>
                    <button class='btn btn-sm btn-link p-0 mx-1 editCategoryBtn' data-id='" . $row['id'] . "'>Edit</button>
                    <button class='btn btn-sm btn-link p-0 mx-1 deleteCategoryBtn' data-id='" . $row['id'] . "'>Hapus</button>
                    </div>";
                }
            ),
            array(
                "db" => "ordering",
                "dt" => 4
            ),
        );
        return json_encode(
            SSP::simple($_GET, $dbDetails, $table, $primaryKey, $columns)
        );
    }

    public function getCategory()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $id = $request->getVar('category_id');
            $category = new Category();
            $category_data = $category->find($id);
            return $this->response->setJSON(['data' => $category_data]);
        }
    }

    public function updateCategory()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();
        $category = new Category(); // Pastikan Anda menggunakan nama model yang benar

        // Validasi input
        $validationRules = [
            'category_name' => [
                'rules' => 'required|max_length[255]',
                'errors' => [
                    'required' => 'Nama kategori wajib diisi.',
                    'max_length' => 'Nama kategori terlalu panjang.',
                ],
            ],
        ];

        if (!$validation->setRules($validationRules)->run($request->getPost())) {
            $errors = $validation->getErrors();
            return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
        }

        $category_id = $request->getVar('category_id');

        // Memperbarui kategori
        $updateData = [
            'name' => $request->getVar('category_name'),
        ];

        try {
            $update = $category->update($category_id, $updateData);

            if ($update) {
                return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Kategori berhasil diperbarui.']);
            } else {
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Gagal memperbarui kategori.']);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }


    public function deleteCategory()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $id = $request->getVar('category_id');
            $category = new Category();

            // check related sub categories

            // check related posts

            // delete category


            $subcategory = new SubCategory();
            $subcategories = $subcategory->where('parent_cat', $id)->findAll();
            if ($subcategories) {
                $msg = count($subcategories) == 1 ? 'Ada (' . count($subcategories) . ') sub kategori yang termasuk ke dalam kategori induk ini, jadi sub kategori ini tidak bisa dihapus.' : 'Ada (' . count($subcategories) . ') sub kategori yang termasuk ke dalam kategori induk ini, jadi sub kategori ini tidak bisa dihapus.';
                return $this->response->setJSON(['status' => 0, 'msg' => $msg]);
            } else {
                $delete = $category->where('id', $id)->delete();
                if ($delete) {
                    return $this->response->setJSON(['status' => 1, 'msg' => 'Kategori berhasil dihapus.']);
                } else {
                    return $this->response->setJSON(['status' => 0, 'msg' => 'Terjadi kesalahan']);
                }
            }
        }
    }

    public function reorderCategories()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $positions = $request->getVar('positions');
            $subcategory = new SubCategory();

            foreach ($positions as $position) {
                $index = $position[0];
                $newPosition = $position[1];
                $subcategory->where('id', $index)
                    ->set(['ordering' => $newPosition])
                    ->update();
            }

            return $this->response->setJSON(['status' => 1, 'msg' => 'Permintaan anda berhasil diperbarui.']);
        }
    }

    public function getParentCategories()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $id = $request->getVar('parent_category_id');
            $options = '<option value="0">Belum dikategorikan</option>';
            $category = new Category();
            $parent_categories = $category->findAll();

            if (count($parent_categories)) {
                $added_options = '';
                foreach ($parent_categories as $parent_category) {
                    $isSelected = $parent_category['id'] == $id ? 'selected' : '';
                    $added_options .= '<option value="' . $parent_category['id'] . '" ' . $isSelected . '>' . $parent_category['name'] . '</option>';
                }
                $options = $options . $added_options;
                return $this->response->setJSON(['status' => 1, 'data' => $options]);
            } else {
                return $this->response->setJSON(['status' => 1, 'data' => $options]);
            }
        }
    }

    public function addSubCategory()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();

        if ($request->isAJAX()) {
            // Pastikan validasi dijalankan dengan aturan yang benar
            $validationRules = [
                'subcategory_name' => [
                    'rules' => 'required|is_unique[sub_categories.name]',
                    'errors' => [
                        'required' => 'Isi nama sub kategori!',
                        'is_unique' => 'Sub kategori ini sudah ada.',
                    ]
                ]
            ];

            // Panggil setRules dengan aturan yang benar dan jalankan validasi
            if (!$validation->setRules($validationRules)->run($request->getPost())) {
                $errors = $validation->getErrors();
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
            } else {
                $subcategory = new SubCategory();
                $subcategory_name = $request->getVar('subcategory_name');
                $subcategory_description = $request->getVar('description');
                $subcategory_parent_category = $request->getVar('parent_cat');
                $subcategory_slug = SlugService::model(SubCategory::class)->make($subcategory_name);

                $save = $subcategory->save([
                    'name' => $subcategory_name,
                    'parent_cat' => $subcategory_parent_category,
                    'slug' => $subcategory_slug,
                    'description' => $subcategory_description,
                ]);

                if ($save) {
                    return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Selesai! Sub kategori berhasil ditambahkan.']);
                } else {
                    return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan.']);
                }
            }
        }
    }

    public function getSubCategories()
    {
        $category = new Category();
        $subcategory = new SubCategory();

        $dbDetails = array(
            "host" => $this->db->hostname,
            "user" => $this->db->username,
            "pass" => $this->db->password,
            "db" => $this->db->database,
        );
        $table = "sub_categories";
        $primaryKey = "id";
        $columns = array(
            array(
                "db" => "id",
                "dt" => 0
            ),
            array(
                "db" => "name",
                "dt" => 1
            ),
            array(
                "db" => "id",
                "dt" => 2,
                "formatter" => function ($d, $row) use ($category, $subcategory) {
                    // Ambil data subkategori berdasarkan ID
                    $subcategory_data = $subcategory->asObject()->where("id", $row['id'])->first();

                    if (!$subcategory_data) {
                        log_message('error', 'Subkategori dengan ID ' . $row['id'] . ' tidak ditemukan.');
                        return 'Kategori induk tidak ditemukan';
                    }

                    // Dapatkan ID kategori induk
                    $parent_cat_id = $subcategory_data->parent_cat;
                    $parent_cat_name = ' _ ';

                    // Jika ID kategori induk bukan 0, cari namanya
                    if ($parent_cat_id != 0) {
                        $parent_category = $category->asObject()->where('id', $parent_cat_id)->first();
                        if ($parent_category) {
                            $parent_cat_name = $parent_category->name;
                        } else {
                            log_message('error', 'Kategori induk dengan ID ' . $parent_cat_id . ' tidak ditemukan.');
                        }
                    }

                    // Kembalikan nama kategori induk
                    return $parent_cat_name;
                }
            ),

            array(
                "db" => "id",
                "dt" => 3,
                "formatter" => function ($d, $row) {
                    $post = new Post();
                    $posts = $post->where(['category_id' => $row['id']])->findAll();
                    return count($posts);
                }
            ),
            array(
                "db" => "id",
                "dt" => 4,
                "formatter" => function ($d, $row) {
                    return "<div class='btn-group'>
                    <button class='btn btn-sm btn-link p-0 mx-1 editSubCategoryBtn' data-id='" . $row['id'] . "'>Edit</button>
                    <button class='btn btn-sm btn-link p-0 mx-1 deleteSubCategoryBtn' data-id='" . $row['id'] . "'>Hapus</button>
                    </div>";
                }

            ),
            array(
                "db" => "ordering",
                "dt" => 5
            ),
        );
        return json_encode(
            SSP::simple($_GET, $dbDetails, $table, $primaryKey, $columns)
        );
    }

    public function getSubCategory()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $id = $request->getVar('subcategory_id');

            // Debug: Log ID yang diterima
            log_message('debug', 'Mengambil Subcategory ID: ' . $id);

            $subcategory = new SubCategory();

            // Cek apakah ID subkategori ditemukan
            $subcategory_data = $subcategory->find($id);

            if ($subcategory_data) {
                return $this->response->setJSON(['success' => true, 'data' => $subcategory_data]);
            } else {
                return $this->response->setJSON(['success' => false, 'error' => 'Sub kategori tidak ditemukan.']);
            }
        }
    }

    public function updateSubCategory()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();

        if ($request->isAJAX()) {
            // Ambil ID subkategori
            $id = $request->getVar('subcategory_id');

            // Debug: Tampilkan ID subkategori
            log_message('debug', 'Subcategory ID: ' . $id);

            // Pastikan ID subkategori ditemukan
            if (!$id) {
                return $this->response->setJSON([
                    'status' => 0,
                    'token' => csrf_hash(),
                    'msg' => 'ID subkategori tidak ditemukan.'
                ]);
            }

            // Aturan validasi
            $validationRules = [
                'subcategory_name' => [
                    'rules' => 'required|is_unique[sub_categories.name,id,' . $id . ']',
                    'errors' => [
                        'required' => 'Isi nama sub kategori!',
                        'is_unique' => 'Sub kategori ini sudah ada.',
                    ]
                ]
            ];

            // Jalankan validasi
            if (!$validation->setRules($validationRules)->run($request->getPost())) {
                $errors = $validation->getErrors();
                return $this->response->setJSON([
                    'status' => 0,
                    'token' => csrf_hash(),
                    'error' => $errors
                ]);
            } else {
                // Buat instance model
                $subcategory = new \App\Models\SubCategory();

                // Data yang akan diperbarui
                $data = [
                    'name' => $request->getVar('subcategory_name'),
                    'parent_cat' => $request->getVar('parent_cat'),
                    'description' => $request->getVar('description')
                ];

                // Update subkategori berdasarkan ID
                if ($subcategory->find($id)) {
                    $save = $subcategory->update($id, $data);

                    if ($save) {
                        return $this->response->setJSON([
                            'status' => 1,
                            'token' => csrf_hash(),
                            'msg' => 'Sub kategori berhasil diubah.'
                        ]);
                    } else {
                        return $this->response->setJSON([
                            'status' => 0,
                            'token' => csrf_hash(),
                            'msg' => 'Terjadi kesalahan saat memperbarui sub kategori.'
                        ]);
                    }
                } else {
                    return $this->response->setJSON([
                        'status' => 0,
                        'token' => csrf_hash(),
                        'msg' => 'Sub kategori tidak ditemukan di database.'
                    ]);
                }
            }
        }
    }




    public function deleteSubCategory()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $id = $request->getVar('subcategory_id');
            $subcategory = new SubCategory();

            $post = new Post();
            $posts = $post->where('category_id', $id)->findAll();
            $msg = '';
            if ($posts) {
                $msg = count($posts) == 1 ? 'Ada (' . count($posts) . ') postingan yang termasuk ke dalam sub kategori ini, jadi ini tidak bisa dihapus.' : 'Ada (' . count($posts) . ') postingan yang termasuk ke dalam sub kategori ini, jadi ini tidak bisa dihapus.';
                return $this->response->setJSON(['status' => 0, 'msg' => $msg]);
            } else {
                $delete = $subcategory->where('id', $id)->delete();
                if ($delete) {
                    return $this->response->setJSON(['status' => 1, 'msg' => 'Kategori berhasil dihapus.']);
                } else {
                    return $this->response->setJSON(['status' => 0, 'msg' => 'Terjadi kesalahan']);
                }
            }
        }
    }

    public function reorderSubCategories()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $positions = $request->getVar('positions');
            $subcategory = new SubCategory();

            foreach ($positions as $position) {
                $index = $position[0];
                $newPosition = $position[1];
                $subcategory->where('id', $index)
                    ->set(['ordering' => $newPosition])
                    ->update();
            }

            return $this->response->setJSON(['status' => 1, 'msg' => 'Permintaan anda berhasil diperbarui.']);
        }
    }

    public function addPost()
    {
        $subcategory = new SubCategory();
        $data = [
            'pageTitle' => 'Tambah Postingan',
            'categories' => $subcategory->asObject()->findAll()
        ];
        return view('backend/pages/new-post', $data);
    }

    public function createPost()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();

        if ($request->isAJAX()) {
            // Pastikan validasi dijalankan dengan aturan yang benar
            $validationRules = [
                'title' => [
                    'rules' => 'required|is_unique[posts.title]',
                    'errors' => [
                        'required' => 'Isi judul postingan!',
                        'is_unique' => 'Judul ini sudah ada.',
                    ]
                ],
                'content' => [
                    'rules' => 'required|min_length[20]',
                    'errors' => [
                        'required' => 'Isi konten postingan!',
                        'is_unique' => 'Konten minimal terdiri dari 20 karakter',
                    ]
                ],
                'category' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Pilih kategori postingan!'
                    ]
                ],
                'featured_image' => [
                    'rules' => 'uploaded[featured_image]|is_image[featured_image]|max_size[featured_image,2048]',
                    'errors' => [
                        'uploaded' => 'Pilih foto postingan!',
                        'is_image' => 'Pilih file dengan tipe jpg, jpeg, atau png!',
                        'max_size' => 'Pilih gambar yang tidak lebih dari 2MB!',
                    ]
                ]
            ];

            // Panggil setRules dengan aturan yang benar dan jalankan validasi
            if (!$validation->setRules($validationRules)->run($request->getPost())) {
                $errors = $validation->getErrors();
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
            } else {
                $user_id = CIAuth::id();
                $path = 'images/posts/';
                $file = $request->getFile('featured_image');
                // $filename = $file->getClientName();
                $filename = 'pimg_' . time() . $file->getClientName();

                // make post featured images folder is not exists
                if (!is_dir($path)) {
                    mkdir($path, 0777, true);
                }

                // upload featured image
                if ($file->move($path, $filename)) {
                    \Config\Services::image()
                        ->withFile($path . $filename)
                        ->fit(150, 150, 'center')
                        ->save($path . 'thumb_' . $filename);

                    // create resized image
                    \Config\Services::image()
                        ->withFile($path . $filename)
                        ->resize(450, 300, true, 'auto')
                        ->save($path . 'resized_' . $filename);

                    // save new post details

                    $post = new Post();

                    $data = array(
                        'author_id' => $user_id,
                        'category_id' => $request->getVar('category'),
                        'title' => $request->getVar('title'),
                        'slug' => SlugService::model(Post::class)->make($request->getVar('title')),
                        'content' => $request->getVar('content'),
                        'featured_image' => $filename,
                        'tags' => $request->getVar('tags'),
                        'meta_keywords' => $request->getVar('meta_keywords'),
                        'meta_description' => $request->getVar('meta_description'),
                        'visibility' => $request->getVar('visibility')
                    );
                    $save = $post->insert($data);
                    $last_id = $post->getInsertID();

                    if ($save) {
                        return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Selesai! Postingan baru berhasil ditambahkan.']);
                    } else {
                        return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan.']);
                    }
                } else {
                    return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan saat mengunggah gambar.']);
                }
            }
        }
    }


    public function allPosts()
    {
        $data = [
            'pageTitle' => 'Tambah Postingan'
        ];
        return view('backend/pages/all-posts', $data);
    }

    public function getPosts()
    {
        $request = \Config\Services::request();

        $postModel = new Post();

        // SSP parameters
        $draw = intval($request->getVar('draw'));
        $start = intval($request->getVar('start'));
        $length = intval($request->getVar('length'));
        $searchValue = $request->getVar('search')['value'] ?? ''; // Ambil parameter pencarian

        // Base query
        $builder = $postModel->asObject();

        // Join dengan tabel sub_categories dan alias kolom id
        $builder->select('posts.id as post_id, posts.*, sub_categories.name as category_name');
        $builder->join('sub_categories', 'posts.category_id = sub_categories.id', 'left');

        // Total records tanpa filter
        $totalRecords = $builder->countAllResults(false);

        // Tambahkan logika pencarian jika ada nilai pencarian
        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('posts.title', $searchValue)      // Filter berdasarkan judul
                ->orLike('posts.tags', $searchValue)    // Filter berdasarkan tags
                ->orLike('sub_categories.name', $searchValue) // Filter berdasarkan nama kategori
                ->groupEnd();
        }

        // Total records setelah filter pencarian
        $totalFiltered = $builder->countAllResults(false);

        // Pagination dan sorting
        $builder->orderBy('posts.id', 'DESC');
        $posts = $builder->findAll($length, $start);

        // Buat response data
        $data = [];
        foreach ($posts as $post) {
            $data[] = [
                $post->post_id,
                "<img src='/images/posts/thumb_{$post->featured_image}' class='img-thumbnail' style='max-width:70px;'>",
                "<span style='display:block; max-width:200px; white-space:normal; word-wrap:break-word; overflow-wrap:break-word;'>{$post->title}</span>", // Gaya CSS inline
                $post->category_name,
                $post->visibility == 1 ? 'Publik' : 'Privat',
                "<div class='btn-group'>
                    <a href='" . route_to('read-post', $post->slug) . "' class='btn btn-sm btn-link p-0 mx-1' target='_blank'>Lihat</a>
                    <a href='" . route_to('edit-post', $post->post_id) . "' class='btn btn-sm btn-link p-0 mx-1'>Edit</a>
                    <button class='btn btn-sm btn-link p-0 mx-1 deletePostBtn' data-id='{$post->post_id}'>Hapus</button>
                </div>"
            ];
        }


        $response = [
            "draw" => $draw,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalFiltered, // Total setelah pencarian
            "data" => $data
        ];

        return $this->response->setJSON($response);
    }




    public function editPost($id)
    {
        $subcategory = new SubCategory();
        $post = new Post();
        $data = [
            'pageTitle' => 'Edit Postingan',
            'categories' => $subcategory->asObject()->findAll(),
            'post' => $post->asObject()->find($id)
        ];
        return view('backend/pages/edit-post', $data);
    }

    public function updatePost()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $validation = \Config\Services::validation();
            $post = new Post();
            $post_id = $request->getVar('post_id');
            $user_id = CIAuth::id();

            $validationRules = [
                'title' => [
                    'rules' => 'required|is_unique[posts.title,id,' . $post_id . ']',
                    'errors' => [
                        'required' => 'Isi judul postingan!',
                        'is_unique' => 'Judul ini sudah ada.',
                    ]
                ],
                'content' => [
                    'rules' => 'required|min_length[20]',
                    'errors' => [
                        'required' => 'Isi konten postingan!',
                        'min_length' => 'Konten minimal terdiri dari 20 karakter',
                    ]
                ]
            ];

            // Tambahkan validasi gambar jika ada unggahan
            if (isset($_FILES['featured_image']['name']) && !empty($_FILES['featured_image']['name'])) {
                $validationRules['featured_image'] = [
                    'rules' => 'uploaded[featured_image]|is_image[featured_image]|max_size[featured_image,2048]',
                    'errors' => [
                        'uploaded' => 'Pilih foto postingan!',
                        'is_image' => 'Pilih file dengan tipe jpg, jpeg, atau png!',
                        'max_size' => 'Pilih gambar yang tidak lebih dari 2MB!',
                    ]
                ];
            }

            if (!$validation->setRules($validationRules)->run($request->getPost())) {
                $errors = $validation->getErrors();
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
            }

            // Siapkan data update
            $data = [
                'author_id' => $user_id,
                'category_id' => $request->getVar('category'),
                'title' => $request->getVar('title'),
                'slug' => SlugService::model(Post::class)->make($request->getVar('title')),
                'content' => $request->getVar('content'),
                'tags' => $request->getVar('tags'),
                'meta_keywords' => $request->getVar('meta_keywords'),
                'meta_description' => $request->getVar('meta_description'),
                'visibility' => $request->getVar('visibility')
            ];

            // Proses gambar jika ada unggahan
            if (isset($_FILES['featured_image']['name']) && !empty($_FILES['featured_image']['name'])) {
                $path = 'images/posts/';
                $file = $request->getFile('featured_image');
                $filename = 'pimg_' . time() . $file->getClientName();
                $old_post_featured_image = $post->asObject()->find($post_id)->featured_image;

                if ($file->move($path, $filename)) {
                    \Config\Services::image()
                        ->withFile($path . $filename)
                        ->fit(150, 150, 'center')
                        ->save($path . 'thumb_' . $filename);

                    \Config\Services::image()
                        ->withFile($path . $filename)
                        ->resize(450, 300, true, 'auto') // Resize dengan rasio yang proporsional
                        ->save($path . 'resized_' . $filename);

                    // Hapus gambar lama
                    if ($old_post_featured_image && file_exists($path . $old_post_featured_image)) {
                        unlink($path . $old_post_featured_image);
                    }
                    if (file_exists($path . 'thumb_' . $old_post_featured_image)) {
                        unlink($path . 'thumb_' . $old_post_featured_image);
                    }
                    if (file_exists($path . 'resized_' . $old_post_featured_image)) {
                        unlink($path . 'resized_' . $old_post_featured_image);
                    }

                    // Tambahkan nama file baru ke data
                    $data['featured_image'] = $filename;
                } else {
                    return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan saat mengunggah gambar.']);
                }
            }

            // Update post
            $update = $post->update($post_id, $data);

            if ($update) {
                return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Selesai! Postingan berhasil diupdate.']);
            } else {
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan.']);
            }
        }
    }


    public function deletePost()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $path = 'images/posts/';
            $post_id = $request->getVar('post_id');
            $post = new Post();
            $postInfo = $post->asObject()->find($post_id);
            $post_featured_image = $postInfo->featured_image;

            // delete post

            if ($post_featured_image != null && file_exists($path . $post_featured_image)) {
                unlink($path . $post_featured_image);
            }

            if (file_exists($path . 'thumb_' . $post_featured_image)) {
                unlink($path . 'thumb_' . $post_featured_image);
            }

            if (file_exists($path . 'resized_' . $post_featured_image)) {
                unlink($path . 'resized_' . $post_featured_image);
            }

            $delete = $post->delete($post_id);

            if ($delete) {
                return $this->response->setJSON(['status' => 1, 'msg' => 'Postingan ini berhasil dihapus.']);
            } else {
                return $this->response->setJSON(['status' => 0, 'msg' => 'Terjadi kesalahan']);
            }
        }
    }

    public function dataPerkara()
    {
        $data = [
            'pageTitle' => 'Data Pihak Berperkara'
        ];
        return view('backend/pages/data-perkara', $data);
    }

    public function addPerkara()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();

        if ($request->isAJAX()) {
            // Pastikan validasi dijalankan dengan aturan yang benar
            $validationRules = [
                'nama' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Isi nama!'
                    ]
                ],
                'jenis_kelamin' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Isi jenis kelamin!'
                    ]
                ],
                'alamat' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Isi alamat!'
                    ]
                ],
                'jenis_perkara' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Isi jenis perkara!'
                    ]
                ],

            ];

            // Panggil setRules dengan aturan yang benar dan jalankan validasi
            if (!$validation->setRules($validationRules)->run($request->getPost())) {
                $errors = $validation->getErrors();
                return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
            } else {
                $perkara = new DataPerkara();
                $data = array(
                    'nama' => $request->getVar('nama'),
                    'jenis_kelamin' => $request->getVar('jenis_kelamin'),
                    'alamat' => $request->getVar('alamat'),
                    'jenis_perkara' => $request->getVar('jenis_perkara')
                );
                $save = $perkara->insert($data);

                if ($save) {
                    return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Selesai! Data berhasil ditambahkan.']);
                } else {
                    return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Terjadi kesalahan.']);
                }
            }
        }
    }

    public function getPerkara()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('data_perkara');

        $search = $this->request->getGet('search')['value'] ?? ''; // Ambil parameter pencarian
        $start = $this->request->getGet('start');                  // Ambil offset untuk pagination
        $length = $this->request->getGet('length');                // Ambil limit untuk pagination
        $orderColumn = $this->request->getGet('order')[0]['column']; // Kolom yang diurutkan
        $orderDir = $this->request->getGet('order')[0]['dir'];       // Arah urutan (asc/desc)

        // Pemetaan kolom untuk sorting
        $columns = [
            4 => 'status' // Hanya kolom ke-4 (Dokumen) yang dapat diurutkan
        ];

        // Base query untuk data
        $builder->select('nama, jenis_kelamin, alamat, jenis_perkara, id, status')
            ->where('jenis_perkara', 'Perdata');

        // Tambahkan logika pencarian
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama', $search)
                ->orLike('jenis_kelamin', $search)
                ->orLike('alamat', $search)
                ->orLike('jenis_perkara', $search)
                ->groupEnd();
        }

        // Salin query sebelum pagination
        $filteredBuilder = clone $builder;

        // Urutan berdasarkan kolom dan arah
        if (isset($columns[$orderColumn])) {
            $builder->orderBy($columns[$orderColumn], $orderDir);
        }

        // Pagination
        $builder->limit($length, $start);
        $query = $builder->get();
        $result = $query->getResult();

        // Buat data yang akan dikembalikan
        $data = [];
        foreach ($result as $row) {
            $status = ($row->status == 0)
                ? '<button type="button" class="btn btn-warning">Proses</button>'
                : (($row->status == 1)
                    ? '<button type="button" class="btn btn-success">Selesai</button>'
                    : '<button type="button" class="btn btn-info">Damai</button>');
            $data[] = [
                $row->nama,
                $row->jenis_kelamin,
                $row->alamat,
                $row->jenis_perkara,
                $status,
                "<div class='btn-group'>
            <button class='btn btn-sm btn-link p-0 mx-1 editPerkaraBtn' data-id='" . $row->id . "'>Edit</button>
            <button class='btn btn-sm btn-link p-0 mx-1 deletePerkaraBtn' data-id='" . $row->id . "'>Hapus</button>
        </div>"
            ];
        }

        // Total records dan records yang difilter
        $recordsTotal = $db->table('data_perkara')->where('jenis_perkara', 'Perdata')->countAllResults();
        $recordsFiltered = $filteredBuilder->countAllResults();

        return $this->response->setJSON([
            "data" => $data,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered
        ]);
    }


    public function getPerkaras()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $id = $request->getVar('perkara_id');
            $perkara = new DataPerkara();
            $perkara_data = $perkara->find($id);
            return $this->response->setJSON(['data' => $perkara_data]);
        }
    }

    public function editPerkara()
    {
        // Ambil request dan validasi dari service
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();
        $perkara = new DataPerkara(); // Pastikan Anda sudah meng-load model DataPerkara

        // Validasi input
        $validationRules = [
            'nama' => [
                'rules' => 'required',
                'errors' => ['required' => 'Nama harus diisi!']
            ],
            'jenis_kelamin' => [
                'rules' => 'required',
                'errors' => ['required' => 'Jenis kelamin harus diisi!']
            ],
            'alamat' => [
                'rules' => 'required',
                'errors' => ['required' => 'Alamat harus diisi!']
            ],
            'jenis_perkara' => [
                'rules' => 'required',
                'errors' => ['required' => 'Jenis perkara harus diisi!']
            ],
        ];

        // Jika validasi gagal, kembalikan pesan kesalahan
        if (!$validation->setRules($validationRules)->run($request->getPost())) {
            $errors = $validation->getErrors();
            return $this->response->setJSON([
                'status' => 0,
                'token' => csrf_hash(),
                'error' => $errors
            ]);
        }

        // Ambil ID perkara yang akan diupdate
        $perkara_id = $request->getPost('perkara_id');

        // Data yang akan diupdate
        $updateData = [
            'nama' => $request->getPost('nama'),
            'jenis_kelamin' => $request->getPost('jenis_kelamin'),
            'alamat' => $request->getPost('alamat'),
            'jenis_perkara' => $request->getPost('jenis_perkara')
        ];

        // Cek apakah ID valid dan melakukan update
        if (!empty($perkara_id)) {
            try {
                $update = $perkara->update($perkara_id, $updateData);

                if ($update) {
                    // Jika berhasil diupdate
                    return $this->response->setJSON([
                        'status' => 1,
                        'token' => csrf_hash(),
                        'msg' => 'Perkara berhasil diperbarui.'
                    ]);
                } else {
                    // Jika gagal diupdate
                    return $this->response->setJSON([
                        'status' => 0,
                        'token' => csrf_hash(),
                        'msg' => 'Gagal memperbarui perkara.'
                    ]);
                }
            } catch (\Exception $e) {
                // Tangani error jika terjadi exception
                return $this->response->setJSON([
                    'status' => 0,
                    'token' => csrf_hash(),
                    'msg' => 'Terjadi kesalahan: ' . $e->getMessage()
                ]);
            }
        } else {
            // Jika ID perkara kosong
            return $this->response->setJSON([
                'status' => 0,
                'token' => csrf_hash(),
                'msg' => 'ID perkara tidak ditemukan.'
            ]);
        }
    }

    public function deletePerdata()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $path = FCPATH . 'uploads/dokumenperdata/';  // Pastikan folder upload berada di public path
            $perkara_id = $request->getVar('perkara_id');
            $perkara = new DataPerkara();
            $perkaraInfo = $perkara->asObject()->find($perkara_id);
            $dokumen = $perkaraInfo->dokumen;

            // delete post

            if ($dokumen != null && file_exists($path . $dokumen)) {
                unlink($path . $dokumen);
            }

            $delete = $perkara->delete($perkara_id);

            if ($delete) {
                return $this->response->setJSON(['status' => 1, 'msg' => 'Postingan ini berhasil dihapus.']);
            } else {
                return $this->response->setJSON(['status' => 0, 'msg' => 'Terjadi kesalahan']);
            }
        }
    }

    public function deletePidana()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $path = FCPATH . 'uploads/dokumenpidana/';  // Pastikan folder upload berada di public path
            $perkara_id = $request->getVar('perkara_id');
            $perkara = new DataPerkara();
            $perkaraInfo = $perkara->asObject()->find($perkara_id);
            $dokumen = $perkaraInfo->dokumen;

            // delete post

            if ($dokumen != null && file_exists($path . $dokumen)) {
                unlink($path . $dokumen);
            }

            $delete = $perkara->delete($perkara_id);

            if ($delete) {
                return $this->response->setJSON(['status' => 1, 'msg' => 'Postingan ini berhasil dihapus.']);
            } else {
                return $this->response->setJSON(['status' => 0, 'msg' => 'Terjadi kesalahan']);
            }
        }
    }


    public function dataPidana()
    {
        $data = [
            'pageTitle' => 'Data Terdakwa'
        ];
        return view('backend/pages/data-pidana', $data);
    }

    public function getPidana()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('data_perkara');

        $search = $this->request->getGet('search')['value'] ?? ''; // Ambil parameter pencarian
        $start = $this->request->getGet('start');                  // Ambil offset untuk pagination
        $length = $this->request->getGet('length');                // Ambil limit untuk pagination
        $orderColumn = $this->request->getGet('order')[0]['column']; // Kolom yang diurutkan
        $orderDir = $this->request->getGet('order')[0]['dir'];       // Arah urutan (asc/desc)

        // Pemetaan kolom untuk sorting
        $columns = [
            4 => 'status' // Hanya kolom ke-4 (Dokumen) yang dapat diurutkan
        ];

        // Base query untuk data
        $builder->select('nama, jenis_kelamin, alamat, jenis_perkara, status, id')
            ->where('jenis_perkara', 'Pidana');

        // Tambahkan logika pencarian
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama', $search)
                ->orLike('jenis_kelamin', $search)
                ->orLike('alamat', $search)
                ->orLike('jenis_perkara', $search)
                ->groupEnd();
        }

        // Salin query sebelum pagination
        $filteredBuilder = clone $builder;

        // Urutan berdasarkan kolom dan arah
        if (isset($columns[$orderColumn])) {
            $builder->orderBy($columns[$orderColumn], $orderDir);
        }

        // Pagination
        $builder->limit($length, $start);
        $query = $builder->get();
        $result = $query->getResult();

        // Buat data yang akan dikembalikan
        $data = [];
        foreach ($result as $row) {
            $status = ($row->status == 0)
                ? '<button type="button" class="btn btn-warning">Proses</button>'
                : (($row->status == 1)
                    ? '<button type="button" class="btn btn-success">Selesai</button>'
                    : '<button type="button" class="btn btn-info">Damai</button>');
            $data[] = [
                $row->nama,
                $row->jenis_kelamin,
                $row->alamat,
                $row->jenis_perkara,
                $status,
                "<div class='btn-group'>
            <button class='btn btn-sm btn-link p-0 mx-1 editPerkaraBtn' data-id='" . $row->id . "'>Edit</button>
            <button class='btn btn-sm btn-link p-0 mx-1 deletePerkaraBtn' data-id='" . $row->id . "'>Hapus</button>
        </div>"
            ];
        }

        // Total records dan records yang difilter
        $recordsTotal = $db->table('data_perkara')->where('jenis_perkara', 'Pidana')->countAllResults();
        $recordsFiltered = $filteredBuilder->countAllResults();

        return $this->response->setJSON([
            "data" => $data,
            "recordsTotal" => $recordsTotal,
            "recordsFiltered" => $recordsFiltered
        ]);
    }


    public function dokumenPerkara()
    {
        $data = [
            'pageTitle' => 'Dokumen Perdata'
        ];
        return view('backend/pages/dokumen-perkara', $data);
    }

    public function getDokumenPerkara()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('data_perkara');

        $search = $this->request->getGet('search')['value'] ?? '';  // Ambil parameter pencarian
        $start = $this->request->getGet('start');                   // Offset untuk pagination
        $length = $this->request->getGet('length');                 // Limit untuk pagination
        $orderColumn = $this->request->getGet('order')[0]['column']; // Kolom yang diurutkan
        $orderDir = $this->request->getGet('order')[0]['dir'];       // Arah urutan (asc/desc)

        // Pemetaan kolom DataTables ke kolom database
        $columns = [
            2 => 'updated_at' // Hanya kolom ke-4 (Tanggal Diarsipkan) yang bisa diurutkan
        ];

        // Base query untuk data
        $builder->select('nama, no_perkara, pasal, jenis_perkara, dokumen, updated_at, id, desc, status')
            ->where('jenis_perkara', 'Perdata') // Filter jenis_perkara Perdata
            ->whereIn('status', [1, 2]);       // Filter status = 1 atau 2


        // Tambahkan logika pencarian
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama', $search)
                ->orLike('no_perkara', $search)
                ->orLike('pasal', $search)
                ->orLike('jenis_perkara', $search)
                ->orLike('updated_at', $search)
                ->groupEnd();
        }

        // Salin query sebelum pagination
        $filteredBuilder = clone $builder;

        // Urutan berdasarkan kolom dan arah
        if (isset($columns[$orderColumn])) {
            $builder->orderBy($columns[$orderColumn], $orderDir);
        }

        // Pagination
        $builder->limit($length, $start);
        $query = $builder->get();
        $result = $query->getResult();

        $data = [];
        foreach ($result as $row) {
            $status = ($row->status == 2)
                ? '<button type="button" class="btn btn-info">Damai</button>'
                : '<button type="button" class="btn btn-success">Selesai</button>';
            $date = date_formatter($row->updated_at);
            $data[] = [
                $row->nama,
                $row->no_perkara,
                $date,
                $status,
                "<div class='btn-group'>
                    <button class='btn btn-sm btn-link p-0 mx-1 editDokumenBtn' data-id='" . $row->id . "'>Edit</button>
                    <button class='btn btn-sm btn-link p-0 mx-1 deleteDokumenBtn' data-id='" . $row->id . "'>Hapus</button>
                </div>"
            ];
        }

        // Hitung total records dan records yang difilter
        $totalRecords = $db->table('data_perkara')
            ->where('jenis_perkara', 'Perdata')
            ->where('dokumen IS NOT NULL')
            ->where('dokumen !=', '')
            ->countAllResults();

        $filteredRecords = $filteredBuilder->countAllResults();

        return $this->response->setJSON([
            "data" => $data,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $filteredRecords
        ]);
    }



    public function getNamaPerkara()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            // Mengambil ID perkara jika ada (dikirim dari frontend)
            $id = $request->getVar('perkara_id');

            // Model untuk tabel DataPerkara
            $data_perkara = new DataPerkara();

            // Ambil semua data nama dari tabel DataPerkara
            $nama_bersangkutan = $data_perkara->where('jenis_perkara', 'Perdata')->where('status', '0')->findAll();

            // Inisialisasi opsi pertama "Belum Dipilih"
            $options = '<option value="0">Belum Dipilih</option>';

            // Jika ada data, tambahkan ke dalam options
            if (count($nama_bersangkutan)) {
                foreach ($nama_bersangkutan as $nama) {
                    $isSelected = ($nama['id'] == $id) ? 'selected' : ''; // Set opsi terpilih jika ID cocok
                    $options .= '<option value="' . $nama['id'] . '" ' . $isSelected . '>' . $nama['nama'] . '</option>';
                }
            }

            // Kembalikan data sebagai JSON
            return $this->response->setJSON(['status' => 1, 'data' => $options]);
        }

        // Jika bukan permintaan AJAX, kembalikan error
        return $this->response->setJSON(['status' => 0, 'message' => 'Invalid request']);
    }

    public function addDokumenPerkara()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();
        $dataPerkaraModel = new DataPerkara(); // Gunakan model yang sesuai

        // Ambil nilai dari input
        $status = $request->getPost('status');

        // Validasi input form
        $validationRules = [
            'nama_bersangkutan' => [
                'rules' => 'required|is_not_unique[data_perkara.id]', // Pastikan ID ada di tabel data_perkara
                'errors' => [
                    'required' => 'Nama bersangkutan harus dipilih!',
                    'is_not_unique' => 'Isi Nama!'
                ]
            ],
            'no_perkara' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No. Perkara harus diisi!'
                ]
            ],
            'pasal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Pasal harus diisi!'
                ]
            ],
            'status' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Status harus diisi!'
                ]
            ]
        ];

        // Tambahkan validasi dokumen hanya jika status = 1 (Berlanjut)
        if ($status == 1) {
            $validationRules['dokumen'] = [
                'rules' => 'uploaded[dokumen]|ext_in[dokumen,pdf]|max_size[dokumen,2048]', // hanya PDF dengan maksimal 2MB
                'errors' => [
                    'uploaded' => 'File dokumen harus diunggah!',
                    'ext_in' => 'Format file harus PDF!',
                    'max_size' => 'Ukuran file maksimal 2MB!'
                ]
            ];
        }

        if (!$validation->setRules($validationRules)->run($request->getPost())) {
            // Jika validasi gagal, kirimkan error
            $errors = $validation->getErrors();
            return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
        }

        // Proses unggah dokumen jika status = 1
        $dokumenFile = $request->getFile('dokumen');
        $newFileName = null; // Nama file default

        if ($status == 1 && $dokumenFile->isValid() && !$dokumenFile->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/dokumenperdata';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $newFileName = $dokumenFile->getClientName();
            $dokumenFile->move($uploadPath, $newFileName);
        }

        // Data yang akan disimpan ke database
        $data = [
            'no_perkara' => $request->getPost('no_perkara'),
            'pasal' => $request->getPost('pasal'),
            'status' => $status,
            'desc' => $request->getPost('deskripsi'),
            'dokumen' => $newFileName // Jika tidak ada dokumen, nilainya tetap null
        ];

        // Simpan data ke database
        $namaBersangkutanId = $request->getPost('nama_bersangkutan');
        $save = $dataPerkaraModel->where('id', $namaBersangkutanId)->set($data)->update();

        if ($save) {
            return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Dokumen berhasil ditambahkan.']);
        } else {
            return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Gagal menambahkan dokumen.']);
        }
    }



    public function getDokumenPerkaras()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $id = $request->getVar('perkara_id');
            $perkara = new DataPerkara();
            $perkara_data = $perkara->find($id);
            return $this->response->setJSON(['data' => $perkara_data]);
        }
    }

    public function editDokumenPerkara()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();
        $perkaraModel = new DataPerkara(); // Gunakan model yang sesuai

        // Ambil data dari request
        $perkara_id = $request->getVar('perkara_id');
        $nama_baru_id = $request->getVar('nama_bersangkutan');
        $status_baru = $request->getVar('status');
        $desc = $request->getVar('desc');
        $file = $this->request->getFile('dokumen');

        // Ambil data perkara lama
        $perkara_lama = $perkaraModel->find($perkara_id);
        if (!$perkara_lama) {
            return $this->response->setJSON(['status' => 0, 'msg' => 'Data tidak ditemukan.']);
        }

        // Validasi minimal
        if (!$status_baru || !$nama_baru_id) {
            return $this->response->setJSON([
                'status' => 0,
                'error' => 'Status dan nama bersangkutan harus diisi.',
                'token' => csrf_hash()
            ]);
        }

        // Siapkan aturan validasi
        $validationRules = [
            'no_perkara' => 'required',
            'pasal' => 'required',
            'status' => 'required'
        ];

        if ($status_baru == 1 && $file && $file->isValid()) {
            $validationRules['dokumen'] = 'uploaded[dokumen]|ext_in[dokumen,pdf]|max_size[dokumen,2048]';
        }

        // Jalankan validasi
        if (!$validation->setRules($validationRules)->run($request->getPost())) {
            return $this->response->setJSON(['status' => 0, 'error' => $validation->getErrors(), 'token' => csrf_hash()]);
        }

        // Siapkan data untuk update
        $dataUpdate = [
            'status' => $status_baru,
            'desc' => $desc,
            'no_perkara' => $request->getVar('no_perkara'),
            'pasal' => $request->getVar('pasal'),
        ];

        // Proses dokumen jika ada unggahan
        if (isset($_FILES['dokumen']['name']) && !empty($_FILES['dokumen']['name'])) {
            $newFileName = $file->getClientName();
            $file->move(FCPATH . 'uploads/dokumenperdata/', $newFileName);

            // Hapus dokumen lama
            if (!empty($perkara_lama['dokumen'])) {
                $oldFilePath = FCPATH . 'uploads/dokumenperdata/' . $perkara_lama['dokumen'];
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $dataUpdate['dokumen'] = $newFileName;
        }

        // Update nama bersangkutan jika diubah
        if ($perkara_id != $nama_baru_id) {
            $perkaraModel->update($nama_baru_id, $dataUpdate);
            $perkaraModel->update($perkara_id, [
                'status' => 0,
                'no_perkara' => null,
                'pasal' => null,
                'dokumen' => null,
                'desc' => null,
            ]);
            return $this->response->setJSON(['status' => 1, 'msg' => 'Data berhasil dipindahkan.']);
        }

        // Update data perkara
        $perkaraModel->update($perkara_id, $dataUpdate);
        return $this->response->setJSON(['status' => 1, 'msg' => 'Data berhasil diperbarui.']);
    }


    public function deleteDokumen()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $path = FCPATH . 'uploads/dokumenperdata/';  // Pastikan folder upload berada di writable path
            $perkara_id = $request->getVar('perkara_id');

            $perkaraModel = new DataPerkara();
            $perkaraInfo = $perkaraModel->asObject()->find($perkara_id);

            if (!$perkaraInfo) {
                return $this->response->setJSON(['status' => 0, 'msg' => 'Data tidak ditemukan.']);
            }

            $dokumen = $perkaraInfo->dokumen;

            // Hapus file dokumen jika ada
            if ($dokumen != null && file_exists($path . $dokumen)) {
                unlink($path . $dokumen);
            }

            // Kosongkan data di database
            $updateData = [
                'no_perkara' => null,
                'pasal' => null,
                'desc' => null,
                'status' => 0,
                'dokumen' => null
            ];

            // Update data di database
            $update = $perkaraModel->update($perkara_id, $updateData);

            if ($update) {
                return $this->response->setJSON(['status' => 1, 'msg' => 'Data berhasil dihapus.']);
            } else {
                return $this->response->setJSON(['status' => 0, 'msg' => 'Terjadi kesalahan saat menghapus data.']);
            }
        }
    }

    public function dokumenPidana()
    {
        $data = [
            'pageTitle' => 'Dokumen Pidana'
        ];
        return view('backend/pages/dokumen-pidana', $data);
    }

    public function getDokumenPidana()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('data_perkara');

        $search = $this->request->getGet('search')['value'] ?? '';  // Ambil parameter pencarian
        $start = $this->request->getGet('start');                   // Offset untuk pagination
        $length = $this->request->getGet('length');                 // Limit untuk pagination
        $orderColumn = $this->request->getGet('order')[0]['column']; // Kolom yang diurutkan
        $orderDir = $this->request->getGet('order')[0]['dir'];       // Arah urutan (asc/desc)

        // Pemetaan kolom DataTables ke kolom database
        $columns = [
            2 => 'updated_at' // Hanya kolom ke-4 (Tanggal Diarsipkan) yang bisa diurutkan
        ];

        // Base query untuk data
        $builder->select('nama, no_perkara, pasal, jenis_perkara, dokumen, updated_at, id, desc, status')
            ->where('jenis_perkara', 'Pidana') // Filter jenis_perkara Pidana
            ->whereIn('status', [1, 2]);       // Filter status = 1 atau 2


        // Tambahkan logika pencarian
        if (!empty($search)) {
            $builder->groupStart()
                ->like('nama', $search)
                ->orLike('no_perkara', $search)
                ->orLike('pasal', $search)
                ->orLike('jenis_perkara', $search)
                ->orLike('updated_at', $search)
                ->groupEnd();
        }

        // Salin query sebelum pagination
        $filteredBuilder = clone $builder;

        // Urutan berdasarkan kolom dan arah
        if (isset($columns[$orderColumn])) {
            $builder->orderBy($columns[$orderColumn], $orderDir);
        }

        // Pagination
        $builder->limit($length, $start);
        $query = $builder->get();
        $result = $query->getResult();

        $data = [];
        foreach ($result as $row) {
            $status = ($row->status == 2)
                ? '<button type="button" class="btn btn-info">Damai</button>'
                : '<button type="button" class="btn btn-success">Selesai</button>';
            $date = date_formatter($row->updated_at);
            $data[] = [
                $row->nama,
                $row->no_perkara,
                $date,
                $status,
                "<div class='btn-group'>
                    <button class='btn btn-sm btn-link p-0 mx-1 editDokumenBtn' data-id='" . $row->id . "'>Edit</button>
                    <button class='btn btn-sm btn-link p-0 mx-1 deleteDokumenBtn' data-id='" . $row->id . "'>Hapus</button>
                </div>"
            ];
        }

        // Hitung total records dan records yang difilter
        $totalRecords = $db->table('data_perkara')
            ->where('jenis_perkara', 'Pidana')
            ->where('dokumen IS NOT NULL')
            ->where('dokumen !=', '')
            ->countAllResults();

        $filteredRecords = $filteredBuilder->countAllResults();

        return $this->response->setJSON([
            "data" => $data,
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $filteredRecords
        ]);
    }

    public function getNamaPidana()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            // Mengambil ID perkara jika ada (dikirim dari frontend)
            $id = $request->getVar('perkara_id');

            // Model untuk tabel DataPerkara
            $data_perkara = new DataPerkara();

            // Ambil semua data nama dari tabel DataPerkara
            $nama_bersangkutan = $data_perkara->where('jenis_perkara', 'Pidana')->where('status', '0')->findAll();

            // Inisialisasi opsi pertama "Belum Dipilih"
            $options = '<option value="0">Belum Dipilih</option>';

            // Jika ada data, tambahkan ke dalam options
            if (count($nama_bersangkutan)) {
                foreach ($nama_bersangkutan as $nama) {
                    $isSelected = ($nama['id'] == $id) ? 'selected' : ''; // Set opsi terpilih jika ID cocok
                    $options .= '<option value="' . $nama['id'] . '" ' . $isSelected . '>' . $nama['nama'] . '</option>';
                }
            }

            // Kembalikan data sebagai JSON
            return $this->response->setJSON(['status' => 1, 'data' => $options]);
        }

        // Jika bukan permintaan AJAX, kembalikan error
        return $this->response->setJSON(['status' => 0, 'message' => 'Invalid request']);
    }

    public function addDokumenPidana()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();
        $dataPerkaraModel = new DataPerkara(); // Gunakan model yang sesuai

        // Ambil nilai dari input
        $status = $request->getPost('status');

        // Validasi input form
        $validationRules = [
            'nama_bersangkutan' => [
                'rules' => 'required|is_not_unique[data_perkara.id]', // Pastikan ID ada di tabel data_perkara
                'errors' => [
                    'required' => 'Nama bersangkutan harus dipilih!',
                    'is_not_unique' => 'Isi Nama!'
                ]
            ],
            'no_perkara' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'No. Perkara harus diisi!'
                ]
            ],
            'pasal' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Pasal harus diisi!'
                ]
            ],
            'status' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Status harus diisi!'
                ]
            ]
        ];

        // Tambahkan validasi dokumen hanya jika status = 1 (Berlanjut)
        if ($status == 1) {
            $validationRules['dokumen'] = [
                'rules' => 'uploaded[dokumen]|ext_in[dokumen,pdf]|max_size[dokumen,2048]', // hanya PDF dengan maksimal 2MB
                'errors' => [
                    'uploaded' => 'File dokumen harus diunggah!',
                    'ext_in' => 'Format file harus PDF!',
                    'max_size' => 'Ukuran file maksimal 2MB!'
                ]
            ];
        }

        if (!$validation->setRules($validationRules)->run($request->getPost())) {
            // Jika validasi gagal, kirimkan error
            $errors = $validation->getErrors();
            return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'error' => $errors]);
        }

        // Proses unggah dokumen jika status = 1
        $dokumenFile = $request->getFile('dokumen');
        $newFileName = null; // Nama file default

        if ($status == 1 && $dokumenFile->isValid() && !$dokumenFile->hasMoved()) {
            $uploadPath = FCPATH . 'uploads/dokumenpidana';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            $newFileName = $dokumenFile->getClientName();
            $dokumenFile->move($uploadPath, $newFileName);
        }

        // Data yang akan disimpan ke database
        $data = [
            'no_perkara' => $request->getPost('no_perkara'),
            'pasal' => $request->getPost('pasal'),
            'status' => $status,
            'desc' => $request->getPost('deskripsi'),
            'dokumen' => $newFileName // Jika tidak ada dokumen, nilainya tetap null
        ];

        // Simpan data ke database
        $namaBersangkutanId = $request->getPost('nama_bersangkutan');
        $save = $dataPerkaraModel->where('id', $namaBersangkutanId)->set($data)->update();

        if ($save) {
            return $this->response->setJSON(['status' => 1, 'token' => csrf_hash(), 'msg' => 'Dokumen berhasil ditambahkan.']);
        } else {
            return $this->response->setJSON(['status' => 0, 'token' => csrf_hash(), 'msg' => 'Gagal menambahkan dokumen.']);
        }
    }

    public function editDokumenPidana()
    {
        $request = \Config\Services::request();
        $validation = \Config\Services::validation();
        $perkaraModel = new DataPerkara(); // Gunakan model yang sesuai

        // Ambil data dari request
        $perkara_id = $request->getVar('perkara_id');
        $nama_baru_id = $request->getVar('nama_bersangkutan');
        $status_baru = $request->getVar('status');
        $desc = $request->getVar('desc');
        $file = $this->request->getFile('dokumen');

        // Ambil data perkara lama
        $perkara_lama = $perkaraModel->find($perkara_id);
        if (!$perkara_lama) {
            return $this->response->setJSON(['status' => 0, 'msg' => 'Data tidak ditemukan.']);
        }

        // Validasi minimal
        if (!$status_baru || !$nama_baru_id) {
            return $this->response->setJSON([
                'status' => 0,
                'error' => 'Status dan nama bersangkutan harus diisi.',
                'token' => csrf_hash()
            ]);
        }

        // Siapkan aturan validasi
        $validationRules = [
            'no_perkara' => 'required',
            'pasal' => 'required',
            'status' => 'required'
        ];

        if ($status_baru == 1 && $file && $file->isValid()) {
            $validationRules['dokumen'] = 'uploaded[dokumen]|ext_in[dokumen,pdf]|max_size[dokumen,2048]';
        }

        // Jalankan validasi
        if (!$validation->setRules($validationRules)->run($request->getPost())) {
            return $this->response->setJSON(['status' => 0, 'error' => $validation->getErrors(), 'token' => csrf_hash()]);
        }

        // Siapkan data untuk update
        $dataUpdate = [
            'status' => $status_baru,
            'desc' => $desc,
            'no_perkara' => $request->getVar('no_perkara'),
            'pasal' => $request->getVar('pasal'),
        ];

        // Proses dokumen jika ada unggahan
        if (isset($_FILES['dokumen']['name']) && !empty($_FILES['dokumen']['name'])) {
            $newFileName = $file->getClientName();
            $file->move(FCPATH . 'uploads/dokumenpidana/', $newFileName);

            // Hapus dokumen lama
            if (!empty($perkara_lama['dokumen'])) {
                $oldFilePath = FCPATH . 'uploads/dokumenpidana/' . $perkara_lama['dokumen'];
                if (file_exists($oldFilePath)) {
                    unlink($oldFilePath);
                }
            }

            $dataUpdate['dokumen'] = $newFileName;
        }

        // Update nama bersangkutan jika diubah
        if ($perkara_id != $nama_baru_id) {
            $perkaraModel->update($nama_baru_id, $dataUpdate);
            $perkaraModel->update($perkara_id, [
                'status' => 0,
                'no_perkara' => null,
                'pasal' => null,
                'dokumen' => null,
                'desc' => null,
            ]);
            return $this->response->setJSON(['status' => 1, 'msg' => 'Data berhasil dipindahkan.']);
        }

        // Update data perkara
        $perkaraModel->update($perkara_id, $dataUpdate);
        return $this->response->setJSON(['status' => 1, 'msg' => 'Data berhasil diperbarui.']);
    }


    public function deleteDokumenPidana()
    {
        $request = \Config\Services::request();

        if ($request->isAJAX()) {
            $path = FCPATH . 'uploads/dokumenpidana/';  // Pastikan folder upload berada di writable path
            $perkara_id = $request->getVar('perkara_id');

            $perkaraModel = new DataPerkara();
            $perkaraInfo = $perkaraModel->asObject()->find($perkara_id);

            if (!$perkaraInfo) {
                return $this->response->setJSON(['status' => 0, 'msg' => 'Data tidak ditemukan.']);
            }

            $dokumen = $perkaraInfo->dokumen;

            // Hapus file dokumen jika ada
            if ($dokumen != null && file_exists($path . $dokumen)) {
                unlink($path . $dokumen);
            }

            // Kosongkan data di database
            $updateData = [
                'no_perkara' => null,
                'pasal' => null,
                'desc' => null,
                'status' => 0,
                'dokumen' => null
            ];

            // Update data di database
            $update = $perkaraModel->update($perkara_id, $updateData);

            if ($update) {
                return $this->response->setJSON(['status' => 1, 'msg' => 'Data berhasil dihapus.']);
            } else {
                return $this->response->setJSON(['status' => 0, 'msg' => 'Terjadi kesalahan saat menghapus data.']);
            }
        }
    }

    public function cetakPdfPerkara()
    {
        $data = [
            'pageTitle' => 'Cetak Dokumen'
        ];
        return view('backend/pages/cetak-pdf-perkara', $data);
    }

    public function laporanPdfPerdata()
    {
        $dataPerkaraModel = new DataPerkara();
        $semua = $this->request->getPost('semua_perdata');
        $startDate = $this->request->getPost('start_date_perdata');
        $endDate = $this->request->getPost('end_date_perdata');

        // Validasi input
        if (is_null($semua) || ($semua !== 'ya' && (empty($startDate) || empty($endDate)))) {
            if ($this->request->isAJAX()) {
                // Jika AJAX, kembalikan status error
                return $this->response->setJSON(['status' => 0, 'error' => 'Silakan pilih opsi atau rentang tanggal.']);
            }
            // Jika bukan AJAX, kembalikan pesan error dengan redirect
            return redirect()->back()->with('error', 'Silakan pilih opsi atau rentang tanggal.');
        }

        // Ambil data berdasarkan pilihan (cetak semua atau rentang tanggal)
        if ($semua === 'ya') {
            $dataPerkara = $dataPerkaraModel->where('jenis_perkara', 'Perdata')
                ->where('dokumen IS NOT NULL')->findAll();
        } else {
            $startDate = date('Y-m-d', strtotime($startDate));
            $endDate = date('Y-m-d', strtotime($endDate));
            $dataPerkara = $dataPerkaraModel->where('jenis_perkara', 'Perdata')
                ->where('dokumen IS NOT NULL')
                ->where('DATE(created_at) >=', $startDate)
                ->where('DATE(created_at) <=', $endDate)->findAll();
        }

        // Cek jika bukan AJAX (permintaan cetak PDF)
        if (!$this->request->isAJAX()) {
            $data = [
                'pageTitle' => 'Laporan Perdata',
                'dataPerkara' => $dataPerkara
            ];

            $html = view('backend/pages/laporan-pdf', $data);

            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');

            try {
                $dompdf->render();
                return $dompdf->stream('laporan_perdata.pdf', ['Attachment' => 0]);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        // Jika permintaan AJAX, kembalikan JSON dengan token CSRF
        return $this->response->setJSON(['status' => 1, 'token' => csrf_hash()]);
    }

    public function laporanPdfPidana()
    {
        $dataPerkaraModel = new DataPerkara();
        $semua = $this->request->getPost('semua_pidana');
        $startDate = $this->request->getPost('start_date_pidana');
        $endDate = $this->request->getPost('end_date_pidana');

        // Validasi input
        if (is_null($semua) || ($semua !== 'ya' && (empty($startDate) || empty($endDate)))) {
            if ($this->request->isAJAX()) {
                // Jika AJAX, kembalikan status error
                return $this->response->setJSON(['status' => 0, 'error' => 'Silakan pilih opsi atau rentang tanggal.']);
            }
            // Jika bukan AJAX, kembalikan pesan error dengan redirect
            return redirect()->back()->with('error', 'Silakan pilih opsi atau rentang tanggal.');
        }

        // Ambil data berdasarkan pilihan (cetak semua atau rentang tanggal)
        if ($semua === 'ya') {
            $dataPerkara = $dataPerkaraModel->where('jenis_perkara', 'Pidana')
                ->where('dokumen IS NOT NULL')->findAll();
        } else {
            $startDate = date('Y-m-d', strtotime($startDate));
            $endDate = date('Y-m-d', strtotime($endDate));
            $dataPerkara = $dataPerkaraModel->where('jenis_perkara', 'Pidana')
                ->where('dokumen IS NOT NULL')
                ->where('DATE(created_at) >=', $startDate)
                ->where('DATE(created_at) <=', $endDate)->findAll();
        }

        // Cek jika bukan AJAX (permintaan cetak PDF)
        if (!$this->request->isAJAX()) {
            $data = [
                'pageTitle' => 'Laporan Pidana',
                'dataPerkara' => $dataPerkara
            ];

            $html = view('backend/pages/laporan-pdf', $data);

            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');

            try {
                $dompdf->render();
                return $dompdf->stream('laporan_pidana.pdf', ['Attachment' => 0]);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        // Jika permintaan AJAX, kembalikan JSON dengan token CSRF
        return $this->response->setJSON(['status' => 1, 'token' => csrf_hash()]);
    }

    public function laporanPdfPerkara()
    {
        $dataPerkaraModel = new DataPerkara();
        $semua = $this->request->getPost('semua_perkara');
        $startDate = $this->request->getPost('start_date_perkara');
        $endDate = $this->request->getPost('end_date_perkara');

        // Validasi input
        if (is_null($semua) || ($semua !== 'ya' && (empty($startDate) || empty($endDate)))) {
            if ($this->request->isAJAX()) {
                // Jika AJAX, kembalikan status error
                return $this->response->setJSON(['status' => 0, 'error' => 'Silakan pilih opsi atau rentang tanggal.']);
            }
            // Jika bukan AJAX, kembalikan pesan error dengan redirect
            return redirect()->back()->with('error', 'Silakan pilih opsi atau rentang tanggal.');
        }

        if ($semua === 'ya') {
            $dataPerkara = $dataPerkaraModel
                ->where('dokumen IS NOT NULL')->findAll();
        } else {
            $startDate = date('Y-m-d', strtotime($startDate));
            $endDate = date('Y-m-d', strtotime($endDate));
            $dataPerkara = $dataPerkaraModel
                ->where('dokumen IS NOT NULL')
                ->where('DATE(created_at) >=', $startDate)
                ->where('DATE(created_at) <=', $endDate)->findAll();
        }

        // Cek jika bukan AJAX (permintaan cetak PDF)
        if (!$this->request->isAJAX()) {
            $data = [
                'pageTitle' => 'Laporan Perkara',
                'dataPerkara' => $dataPerkara
            ];

            $html = view('backend/pages/laporan-pdf', $data);

            $dompdf = new Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');

            try {
                $dompdf->render();
                return $dompdf->stream('laporan_perkara.pdf', ['Attachment' => 0]);
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
        }

        // Jika permintaan AJAX, kembalikan JSON dengan token CSRF
        return $this->response->setJSON(['status' => 1, 'token' => csrf_hash()]);
    }

    public function getChartData()
    {
        // Ambil nilai periode dari request
        $periode = $this->request->getJSON()->periode ?? null;
        log_message('debug', 'Periode yang diterima dari frontend: ' . ($periode ?? 'null'));

        if (!$periode) {
            return $this->response->setJSON(['status' => 0, 'msg' => 'Periode tidak ditemukan dalam request']);
        }

        // Allowed values for periode
        $allowedPeriods = ['semua', 'minggu', 'bulan', '6bulan', 'tahun'];
        if (!in_array($periode, $allowedPeriods)) {
            log_message('error', 'Periode tidak valid: ' . $periode);
            return $this->response->setJSON(['status' => 0, 'msg' => 'Periode tidak valid']);
        }

        $dataPerkara = new DataPerkara();
        $currentDate = date('Y-m-d H:i:s');
        $startDate = null;

        // Hitung tanggal awal berdasarkan periode
        switch ($periode) {
            case 'minggu':
                $startDate = date('Y-m-d H:i:s', strtotime('-1 week', strtotime($currentDate)));
                break;
            case 'bulan':
                $startDate = date('Y-m-d H:i:s', strtotime('-1 month', strtotime($currentDate)));
                break;
            case '6bulan':
                $startDate = date('Y-m-d H:i:s', strtotime('-6 months', strtotime($currentDate)));
                break;
            case 'tahun':
                $startDate = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($currentDate)));
                break;
            case 'semua': // Semua data
                break;
        }

        // Query data berdasarkan periode
        if ($periode === 'semua') {
            $totalKasus = $dataPerkara->countAllResults();
            $totalKasusSelesai = $dataPerkara->where('status', 1)->countAllResults();
            $totalKasusDamai = $dataPerkara->where('status', 2)->countAllResults();
            $totalKasusProses = $dataPerkara->where('status', 0)->countAllResults();  // Menambahkan kasus proses
        } else {
            $totalKasus = $dataPerkara->where('updated_at >=', $startDate)->countAllResults();
            $totalKasusSelesai = $dataPerkara->where(['updated_at >=' => $startDate, 'status' => 1])->countAllResults();
            $totalKasusDamai = $dataPerkara->where(['updated_at >=' => $startDate, 'status' => 2])->countAllResults();
            $totalKasusProses = $dataPerkara->where(['updated_at >=' => $startDate, 'status' => 0])->countAllResults();  // Menambahkan kasus proses
        }

        // Kirim data dalam bentuk JSON
        return $this->response->setJSON([
            'status' => 1,
            'totalKasus' => $totalKasus,
            'totalKasusSelesai' => $totalKasusSelesai,
            'totalKasusDamai' => $totalKasusDamai,
            'totalKasusProses' => $totalKasusProses // Mengirim data kasus proses
        ]);
    }
}
