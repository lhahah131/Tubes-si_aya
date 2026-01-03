# 🔐 Dokumentasi Akses Admin - Aybi's Supermarket

File ini berisi informasi penting mengenai akses ke panel admin sistem. Mohon simpan informasi ini dengan aman.

## 🔗 Link Akses
**URL Login Admin:**  
`http://localhost:8000/admin/login`

> **Catatan:** Halaman login admin terpisah dari halaman login user biasa demi keamanan.

---

## 👤 Kredensial Akun (Hardcoded)
Saat ini sistem menggunakan akun server-side (tidak tersimpan di database user biasa).

| Field | Value |
| :--- | :--- |
| **Username (ID)** | `admin` |
| **Password (Kunci)** | `admin123` |

---

## 🛡️ Fitur Keamanan
1.  **Sesi Terpisah:** Login sebagai Admin **TIDAK** akan membuat Anda login sebagai User di halaman depan.
    *   *Admin* = Mengelola data di `/admin/*`
    *   *User* = Berbelanja di halaman utama
2.  **Auto-Redirect:** Jika mencoba membuka Dashboard tanpa login, sistem akan otomatis mengarahkan kembali ke halaman login.
3.  **Logout Aman:** Logout dari admin akan mengembalikan Anda ke halaman login admin, bukan halaman user.

---

## ⚠️ Troubleshooting
Jika mengalami masalah "Page Expired" (419) saat login:
1.  Refresh halaman.
2.  Pastikan cache browser bersih.
3.  Pastikan `php artisan serve` berjalan.
