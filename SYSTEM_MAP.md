# Project Summary
- Tujuan aplikasi: Sistem informasi manajemen persediaan bahan baku untuk proses pencatatan master bahan, supplier, penerimaan bahan, dan monitoring QC/stok melalui panel admin Filament.
- Basis aplikasi saat ini: Alur operasional utama berjalan di Filament panel (path panel di-root), sedangkan route web/api manual masih minimal.
- Tech stack:
  - Backend: Laravel 12, PHP 8.2.
  - Admin UI: Filament 3.2 + Livewire (melalui ekosistem Filament v3).
  - Auth/API: Laravel Sanctum, Filament API Service plugin, Filament Shield (RBAC), Socialite, Breezy.
  - Database: multi-driver tersedia (sqlite/mysql/mariadb/pgsql/sqlsrv), default fallback `sqlite` dari konfigurasi.
  - Queue: aktif, default connection `database`.
  - Frontend tooling: Vite 5 + Tailwind CSS 3.

# Core Logic Flow
- Flow 1 (CRUD Master Bahan Baku - Filament):
  - Filament `BahanBakuResource` -> Form/Table Resource -> `BahanBaku` model -> tabel `bahan_bakus`.
- Flow 2 (Penerimaan Bahan - Filament):
  - Filament `PenerimaanBahanResource` -> create/edit record -> `PenerimaanBahan` model -> tabel `penerimaan_bahans`.
  - Side effect model event: jika `status_qc = Lulus` saat created, stok `BahanBaku` otomatis ditambah.
- Flow 3 (Monitoring QC - Filament Action):
  - Filament `MonitoringQcResource` action `luluskan/tolak` -> update `PenerimaanBahan.status_qc` -> jika lulus, update `BahanBaku.stok`.
  - DB terdampak: `penerimaan_bahans`, `bahan_bakus`.
- Flow 4 (Auth API - kode tersedia, route manual belum diaktifkan):
  - `routes/api.php` (login route masih dikomentari) -> `AuthController@login(LoginRequest)` -> `User` + Sanctum token -> response `LoginResource`.
  - `logout(Request)` menghapus semua token user.

# Module Map (The Chapters)

## Filament Resource
- app/Filament/Resources/BahanBakuResource.php | `form`, `table`, `getPages` | CRUD master bahan baku + import/export data.
- app/Filament/Resources/SupplierResource.php | `form`, `table`, `getPages` | CRUD data supplier.
- app/Filament/Resources/PenerimaanBahanResource.php | `form`, `table`, `getPages` | Input dan kelola transaksi penerimaan bahan dari supplier.
- app/Filament/Resources/MonitoringQcResource.php | `table` (action `luluskan`, `tolak`) | Monitoring status QC batch dan sinkronisasi stok saat lulus.
- app/Filament/Resources/UserResource.php | `form`, `table`, `infolist` | Manajemen user, role assignment, import/export user.
- app/Filament/Resources/RoleResource.php | `form`, `table` | Manajemen role dan permission (integrasi Shield).

## Controller Utama
- app/Http/Controllers/Api/AuthController.php | `login`, `logout` | Login API berbasis Sanctum dan revoke token.
- app/Http/Controllers/BahanBakuController.php | `index/create/store/show/edit/update/destroy` | Resource controller bahan baku, saat ini masih stub.
- app/Http/Controllers/ContactController.php | `index/create/store/show/edit/update/destroy` | Resource controller kontak, saat ini masih stub.
- app/Http/Controllers/PostController.php | `index/create/store/show/edit/update/destroy` | Resource controller post, saat ini masih stub.

## Service
- app/Services/ApiService.php | - | Placeholder service, saat ini kosong/belum berisi logic.

## Model
- app/Models/BahanBaku.php | `penerimaanBahans`, `registerMediaConversions` | Entitas master bahan baku, menyimpan stok dan relasi penerimaan.
- app/Models/PenerimaanBahan.php | `supplier`, `bahanBaku`, `booted` | Entitas transaksi penerimaan bahan dengan status QC dan side effect stok.
- app/Models/Supplier.php | `penerimaanBahans` | Entitas pemasok bahan baku.
- app/Models/User.php | `getFilamentAvatarUrl`, `canAccessPanel` | Entitas user panel + auth token/role.
- app/Models/Post.php | - | Entitas post sederhana (legacy/contoh).
- app/Models/Contact.php | - | Entitas contact sederhana (legacy/contoh).

# Data & Config
- Lokasi config penting selain `.env`:
  - `config/database.php`: default koneksi DB dan opsi semua driver.
  - `config/queue.php`: default queue `database`, retry/failed job behavior.
  - `config/filament.php`: filesystem, cache path, setting UX Livewire loading.
  - `config/api-service.php`: pengaturan navigasi/model/route plugin API Service.
  - `config/sanctum.php`: guard, stateful domain, token policy.
  - `config/permission.php`, `config/filament-shield.php`: otorisasi role-permission.
  - `config/settings.php`, `database/settings/`: konfigurasi dinamis berbasis settings.
  - `app/Providers/Filament/AdminPanelProvider.php`: registrasi panel, plugin, middleware, auth flow Filament.

- Skema data inti (model + relasi Eloquent ringkas):
  - `Supplier` HasMany `PenerimaanBahan`.
  - `BahanBaku` HasMany `PenerimaanBahan`.
  - `PenerimaanBahan` BelongsTo `Supplier` dan BelongsTo `BahanBaku`.
  - `User` menggunakan role-permission (trait HasRoles) + token Sanctum.

- Catatan struktur DB inti:
  - `bahan_bakus`: master bahan (kode, nama, satuan, stok, deskripsi).
  - `suppliers`: master pemasok.
  - `penerimaan_bahans`: transaksi penerimaan dengan FK ke supplier dan bahan baku, plus status QC.
  - Tabel otorisasi/token mengikuti paket Laravel + Spatie Permission + Sanctum.