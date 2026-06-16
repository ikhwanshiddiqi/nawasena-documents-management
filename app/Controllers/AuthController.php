<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\CIAuth;
use App\Libraries\Hash;
use App\Models\User;
use App\Models\PasswordResetToken;
use Carbon\Carbon;
use CodeIgniter\Config\Services as ConfigServices;
use Config\Services;

class AuthController extends BaseController
{
    protected $helpers = ['url', 'form', 'CIMail', 'CIFunctions'];

    public function loginForm()
    {
        $data = [
            'pageTitle' => 'Login',
            'validation' => null
        ];
        return view('backend/pages/auth/login', $data);
    }
    public function loginHandler()
    {
        $fieldType = filter_var($this->request->getVar('login_id'), FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if ($fieldType == 'email') {
            $isValid = $this->validate([
                'login_id' => [
                    'rules' => 'required|valid_email|is_not_unique[users.email]',
                    'errors' => [
                        'required' => 'Isi Email anda!',
                        'valid_email' => 'Cek kembali Email anda karena tidak valid!',
                        'is_not_unique' => 'Email anda tidak ada dalam sistem kami.'
                    ]
                ],
                'password' => [
                    'rules' => 'required|min_length[5]|max_length[45]',
                    'errors' => [
                        'required' => 'Isi password anda!',
                        'min_length' => 'Password minimal terdiri dari 5 karakter.',
                        'max_length' => 'Password tidak boleh lebih dari 45 karakter.'
                    ]
                ]
            ]);
        } else {
            $isValid = $this->validate([
                'login_id' => [
                    'rules' => 'required|is_not_unique[users.username]',
                    'errors' => [
                        'required' => 'Isi Username anda!',
                        'is_not_unique' => 'Username anda tidak ada dalam sistem kami.'
                    ]
                ],
                'password' => [
                    'rules' => 'required|min_length[5]|max_length[45]',
                    'errors' => [
                        'required' => 'Isi Email anda!',
                        'min_length' => 'Password minimal terdiri dari 5 karakter.',
                        'max_length' => 'Password tidak boleh lebih dari 45 karakter.'
                    ]
                ]
            ]);
        }
        if (!$isValid) {
            return view('backend/pages/auth/login', [
                'pageTitle' => 'Login',
                'validation' => $this->validator
            ]);
        } else {
            $user = new User();
            $userInfo = $user->where($fieldType, $this->request->getVar('login_id'))->first();
            $check_password = Hash::check($this->request->getVar('password'), $userInfo['password']);

            if (!$check_password) {
                return redirect()->route('admin.login.form')->with('fail', 'Password Salah')->withInput();
            } else {
                CIAuth::setCIAuth($userInfo); //important line
                return redirect()->route('admin.home');
            }
        }
    }

    public function forgotForm()
    {
        $data = array(
            'pageTitle' => 'Lupa Password',
            'validation' => null,
        );
        return view('backend/pages/auth/forgot', $data);
    }

    public function sendPasswordResetLink()
    {
        $isValid = $this->validate([
            'email' => [
                'rules' => 'required|valid_email|is_not_unique[users.email]',
                'errors' => [
                    'required' => 'Isi Email Anda',
                    'valid_email' => 'Cek kembali Email anda karena tidak valid!',
                    'is_not_unique' => 'Email anda tidak ada dalam sistem kami.'
                ]
            ]
        ]);

        if (!$isValid) {
            return view('backend/pages/auth/forgot', [
                'pageTitle' => 'Lupa Password',
                'validation' => $this->validator,
            ]);
        } else {
            // get user (admin) details
            $user = new User();
            $user_info = $user->asObject()->where('email', $this->request->getVar('email'))->first();

            // generate token
            $token = bin2hex(openssl_random_pseudo_bytes(65));

            // get reset password token
            $password_reset_token = new PasswordResetToken();
            $isOldTokenExists = $password_reset_token->asObject()->where('email', $user_info->email)->first();

            if ($isOldTokenExists) {
                // update existing token
                $password_reset_token->where('email', $user_info->email)
                    ->set(['token' => $token, 'created_at' => Carbon::now()])
                    ->update();
            } else {
                $password_reset_token->insert([
                    'email' => $user_info->email,
                    'token' => $token,
                    'created_at' => Carbon::now()
                ]);
            }

            // create action link
            // $actionLink = route_to('admin.reset-password', $token);
            $actionLink = base_url(route_to('admin.reset-password', $token));


            $mail_data = array(
                'actionLink' => $actionLink,
                'user' => $user_info,
            );

            $view = \Config\Services::renderer();
            $mail_body = $view->setVar('mail_data', $mail_data)->render('email-templates/forgot-email-template');

            $mailConfig = array(
                'mail_from_email' => env('EMAIL_FROM_ADDRESS'),
                'mail_from_name' => env('EMAIL_FROM_NAME'),
                'mail_recipient_email' => $user_info->email,
                'mail_recipient_name' => $user_info->name,
                'mail_subject' => 'Reset Password',
                'mail_body' => $mail_body,
            );

            // send email
            if (sendEmail($mailConfig)) {
                return redirect()->route('admin.forgot.form')->with('success', 'Link Reset Password sudah dikirim ke email anda!');
            } else {
                return redirect()->route('admin.forgot.form')->with('fail', 'Terjadi Kesalahan');
            }
        }
    }

    public function resetPassword($token)
    {
        $passwordResetPassword = new PasswordResetToken();
        $check_token = $passwordResetPassword->asObject()->where('token', $token)->first();

        if (!$check_token) {
            return redirect()->route('admin.forgot.form')->with('fail', 'Token tidak valid. Silahkan request link reset password lainnya!');
        } else {
            // check if token not expired (not older than 15 minutes)
            $diffMins = Carbon::createFromFormat('Y-m-d H:i:s', $check_token->created_at)->diffInMinutes(Carbon::now());

            if ($diffMins > 15) {
                // if token expired (older than 15 minutes)
                return redirect()->route('admin.forgot.form')->with('fail', 'Token kadaluarsa. Silahkan request link reset password lainnya!');
            } else {
                return view('backend/pages/auth/reset', [
                    'pageTitle' => 'Reset Password',
                    'validation' => null,
                    'token' => $token
                ]);
            }
        }
    }

    public function resetPasswordHandler($token)
    {
        $isValid = $this->validate([
            'new_password' => [
                'rules' => 'required|min_length[5]|max_length[20]|is_password_strong[new_password]',
                'errors' => [
                    'required' => 'Masukkan Password Baru',
                    'min_length' => 'Password baru minimal terdiri dari 5 karakter.',
                    'max_length' => 'Password baru maksimal terdiri dari 20 karakter.',
                    'is_password_strong' => 'Password baru harus setidaknya memiliki 1 huruf kapital, 1 huruf kecil, 1 angka, dan 1 simbol.',

                ]
            ],
            'confirm_new_password' => [
                'rules' => 'required|matches[new_password]',
                'errors' => [
                    'required' => 'Konfirmasi Password Baru',
                    'matches' => 'Password tidak cocok.'
                ]
            ]
        ]);
        if (!$isValid) {
            return view('backend/pages/auth/reset', [
                'pageTitle' => 'Reset Password',
                'validation' => null,
                'token' => $token,
            ]);
        } else {
            // get token details
            $passwordResetPassword = new PasswordResetToken();
            $get_token = $passwordResetPassword->asObject()->where('token', $token)->first();

            // get user (admin details)
            $user = new User();
            $user_info = $user->asObject()->where('email', $get_token->email)->first();

            if (!$get_token) {
                return redirect()->back()->with('fail', 'Token tidak valid!')->withInput();
            } else {
                // update admin password in DB
                $user->where('email', $user_info->email)
                    ->set(['password' => Hash::make($this->request->getVar('new_password'))])
                    ->update();

                // send notification to user(admin) email address
                $mail_data = array(
                    'user' => $user_info,
                    'new_password' => $this->request->getVar('new_password')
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

                if (sendEmail($mailConfig)) {
                    // delete token
                    $passwordResetPassword->where('email', $user_info->email)->delete();

                    // redirect and display message on login page
                    return redirect()->route('admin.login.form')->with('success', 'Selesai! Password anda sudah diubah. Gunakan password baru untuk login.');
                } else {
                    return redirect()->back()->with('fail', 'Oops.. Terjadi kesalahan')->withInput();
                }
            }
        }
    }
}
