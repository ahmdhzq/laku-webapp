# Memasang alat

Panduan ini untuk laptop yang belum memiliki PHP, Composer, Node, dan MySQL. Sesudah semua [syarat](../README.md#syarat)
terpenuhi, lanjut ke [Menjalankan pertama kali](../README.md#menjalankan-pertama-kali).

## Sudah punya setup sendiri?

Pakai alat apa saja asalkan semua syarat di atas terpenuhi, misalnya Laravel Herd, Laragon, XAMPP atau MAMP (bila
PHP-nya 8.4 atau lebih baru), Homebrew, atau Docker (proyek ini tidak menyertakan Sail; jangan menambahkannya). Yang
penting `php -v` di terminal menunjuk ke PHP 8.4, bukan PHP lama yang juga terpasang, dan MySQL atau MariaDB menyala.
Kalau semua perintah cek sudah sesuai, langsung ke [Menjalankan pertama kali](../README.md#menjalankan-pertama-kali).

## Belum punya apa-apa? Cara paling mudah

Ikuti **satu** bagian sesuai laptopmu. Nama tombol di aplikasi bisa sedikit berbeda antar versi.

### Mac

Syarat Laravel Herd: Mac dengan chip Apple (M1 atau lebih baru) dan macOS 14.6 ke atas. Cek di menu  >
**About This Mac**. Mac Intel atau macOS lama: lihat [Mac Intel](#mac-intel-atau-macos-lama).

1. Pasang [GitHub Desktop](https://desktop.github.com), buka, lalu masuk dengan akun GitHub-mu.
2. Pasang [VS Code](https://code.visualstudio.com).
3. Pasang [Laravel Herd](https://herd.laravel.com): unduh, seret ke folder Applications, buka, ikuti sampai selesai
   (akan meminta kata sandi Mac). Herd memasang PHP, Composer, dan Node. Herd versi gratis **tidak** berisi MySQL.
4. Pilih PHP 8.4: di Herd buka **Settings > Runtimes > PHP**, pasang 8.4, lalu pilih 8.4 dari ikon Herd di bilah menu.
5. Pasang [DBngin](https://dbngin.com) (MySQL gratis). Buka, tekan **+**, pilih **MySQL**, tekan **Create**, lalu **Start**.
6. Pasang [TablePlus](https://tableplus.com/download) untuk membuat basis data. Versi gratisnya cukup.
7. Buka **Terminal** (tekan Command + Spasi, ketik `Terminal`, Enter), lalu cek semua [syarat](../README.md#syarat).

#### Mac Intel atau macOS lama

Herd tidak mendukungnya. Sebagai ganti langkah 3 dan 4, pasang [Homebrew](https://brew.sh), lalu jalankan:

```bash
brew install php composer node
```

DBngin dan TablePlus tetap dipakai. Kalau gagal, kabari Haziq.

### Windows 10 atau lebih baru

1. Pasang [GitHub Desktop](https://desktop.github.com), buka, lalu masuk dengan akun GitHub-mu.
2. Pasang [VS Code](https://code.visualstudio.com).
3. Pasang [Git for Windows](https://git-scm.com/download/win): tekan **Next** sampai selesai.
4. Pasang [Laravel Herd untuk Windows](https://herd.laravel.com/windows) sebagai administrator, buka, ikuti sampai
   selesai. Herd memasang PHP, Composer, dan Node. Herd versi gratis **tidak** berisi MySQL.
5. Pilih PHP 8.4: buka pengaturan Herd, tab **PHP**, pasang 8.4, lalu pilih 8.4 dari menu ikon Herd di pojok kanan
   bawah layar.
6. Pasang [DBngin](https://dbngin.com) (MySQL gratis). Buka, tekan **+**, pilih **MySQL**, tekan **Create**, lalu **Start**.
7. Pasang [TablePlus](https://tableplus.com/download) untuk membuat basis data. Versi gratisnya cukup.
8. Tutup semua jendela terminal, buka **PowerShell** (tombol Windows, ketik `PowerShell`, Enter), lalu cek semua
   [syarat](../README.md#syarat).

#### Windows: pengganti bila Herd gagal

Pakai [Laragon](https://laragon.org/download/) edisi **Full**. Isinya sudah termasuk PHP, MySQL, Composer, Node, dan
Git, jadi Herd dan DBngin tidak diperlukan. Untuk tugas kuliah (non-komersial) boleh tanpa lisensi, hanya muncul
pengingat saat dibuka.

1. Pasang dan buka Laragon, lalu tekan **Start All** (ini menyalakan MySQL).
2. Buka menu Laragon > **Tools > Path > Add Laragon to Path**, lalu tutup dan buka lagi PowerShell.
3. Kalau `php -v` menunjukkan versi di bawah 8.4: tambahkan lewat **Menu > Tools > Quick add**, lalu pilih versi itu
   di menu **PHP > Version**.

Hasil cek belum sesuai?

- `node -v` lebih lama dari v22.12 (di Herd): jalankan `herd node:install 24`, lalu `nvm use 24`.
- `git --version` di Mac menawarkan memasang *command line developer tools*: tekan **Install**.
- Muncul "command not found" atau "is not recognized": tutup terminal, buka lagi. Masih muncul? Alat itu belum
  terpasang.
