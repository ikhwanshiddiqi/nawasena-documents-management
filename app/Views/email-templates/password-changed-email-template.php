<p>Yang Terhormat, <b><?= $mail_data['user']->name ?></b></p>
<br>
<p>
    Password anda pada sistem Nawasena sudah berhasil diubah. Berikut adalah rincian informasi baru akun anda:
    <br><br>
    <b>Login ID: </b> <?= $mail_data['user']->username ?> atau <?= $mail_data['user']->email; ?>
    <br>
    <b>Password: </b> <?= $mail_data['new_password'] ?>
</p>
<br><br>
Tolong jaga kerahasiaan informasi akun anda, karena data dan informasi ini adalah milik anda dan jangan pernah membagikannya kepada orang lain.
<p>
    Kami tidak bertanggung jawab jika terjadi penyalahgunaan username atau password anda.
</p>
<br>
---------------------------------------------------------------------
<p>
    Email ini dikirim otomatis oleh sistem Nawasena, tidak perlu untuk membalasnya.
</p>