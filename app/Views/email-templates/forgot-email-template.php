<p>Yang Terhormat, <?= $mail_data['user']->name ?></p>
<p>
    Kami menerima request untuk reset password akun nawasena dari <i><?= $mail_data['user']->email  ?></i>.
    Anda bisa melakukan reset dengan menekan tombol dibawah ini:
    <br><br>
    <a href="<?= $mail_data['actionLink'] ?>" style="color:#fff;border-color:#22bc66;border-stye:solid;border-width:5px 10px;background-color:#22bc66;display:inline-block;text-decoration:none;border-radius:3px;box-shadow:0 2px 3px rgba(0,0,0,0.16);-webkit-text-size-adjust:none;box-sizing:border-box;" target="_blank">Reset Password</a>
    <br><br>
    <b>NB:</b> Link ini akan tetap valid selama 15 menit.
    <br><br>
    Jika anda tidak melakukan request ini, abaikan pesan ini.
</p>