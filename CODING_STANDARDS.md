# Coding Standards - Sistem Peminjaman Peralatan Olahraga

## 📋 Standar Penulisan Kode

### 1. **File Header**
Setiap file PHP harus dimulai dengan dokumentasi:
```php
<?php
/**
 * NamaFile.php
 * Deskripsi singkat tentang file ini
 */
```

### 2. **Class Structure**
```php
class NamaClass {
    // Properties
    private $property1;
    protected $property2;
    public $property3;
    
    /**
     * Constructor
     */
    public function __construct() {
        // Initialization
    }
    
    /**
     * Method description
     * @param type $param Description
     * @return type Description
     */
    public function methodName($param) {
        // Implementation
    }
}
```

### 3. **Naming Conventions**
- **Class**: PascalCase → `UserController`, `PeminjamanModel`
- **Method**: camelCase → `getUserData()`, `processLogin()`
- **Variable**: camelCase → `$userData`, `$isValid`
- **Constant**: UPPER_CASE → `BASEURL`, `DB_HOST`
- **Database Table**: snake_case → `peminjaman`, `log_aktivitas`

### 4. **Indentation & Spacing**
- Gunakan 4 spasi untuk indentasi (bukan tab)
- Buka kurung kurawal `{` di baris yang sama
- Tutup kurung kurawal `}` di baris baru
- Spasi setelah keyword: `if (`, `for (`, `while (`
- Spasi sebelum dan sesudah operator: `$a = $b + $c`

### 5. **Comments**
```php
// Single line comment untuk penjelasan singkat

/**
 * Multi-line comment untuk dokumentasi method/class
 * Jelaskan apa yang dilakukan, parameter, dan return value
 */

/* Block comment untuk section besar */
```

### 6. **Error Handling**
```php
try {
    // Code that might throw exception
    $result = $this->processData();
} catch (Exception $e) {
    // Handle error gracefully
    error_log($e->getMessage());
    return false;
}
```

### 7. **Database Queries**
```php
// Gunakan prepared statements
$stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
```

### 8. **Security Best Practices**
- ✅ Gunakan `password_hash()` dan `password_verify()`
- ✅ Gunakan prepared statements untuk SQL
- ✅ Validasi semua input user
- ✅ Escape output dengan `htmlspecialchars()`
- ✅ Gunakan HTTPS untuk production
- ✅ Set proper session configuration

### 9. **File Organization**
```
app/
├── config/         # Konfigurasi (database, constants)
├── controllers/    # Business logic
├── models/         # Database operations
├── views/          # HTML templates
│   ├── admin/
│   ├── petugas/
│   ├── peminjam/
│   └── layout/     # Header, Footer, Sidebar
└── core/           # Core framework files
```

### 10. **View Files**
```php
<?php include '../app/views/layout/Header.php'; ?>

<div class="content">
    <h3><?= htmlspecialchars($data['title']); ?></h3>
    
    <?php foreach ($data['items'] as $item): ?>
        <div class="item">
            <?= htmlspecialchars($item['name']); ?>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../app/views/layout/Footer.php'; ?>
```

## 🎯 Checklist Sebelum Commit

- [ ] Kode sudah diformat dengan rapi
- [ ] Tidak ada kode yang di-comment tanpa alasan
- [ ] Semua variable memiliki nama yang jelas
- [ ] Tidak ada hardcoded values (gunakan constants)
- [ ] Error handling sudah ditambahkan
- [ ] SQL injection sudah dicegah dengan prepared statements
- [ ] XSS sudah dicegah dengan htmlspecialchars()
- [ ] Session management sudah benar
- [ ] Tidak ada sensitive data di log/output

## 📝 Contoh Kode yang Baik

### Controller
```php
<?php
/**
 * PeminjamanController.php
 * Menangani proses peminjaman alat
 */

class PeminjamanController extends Controller {
    
    /**
     * Tampilkan daftar peminjaman
     */
    public function index() {
        $data['title'] = 'Daftar Peminjaman';
        $data['peminjaman'] = $this->model('PeminjamanModel')->getAll();
        $this->view('admin/peminjaman/index', $data);
    }
    
    /**
     * Proses pengajuan peminjaman baru
     */
    public function ajukan() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASEURL . '/peminjaman');
            exit;
        }
        
        $idAlat = (int)$_POST['id_alat'];
        $jumlah = (int)$_POST['jumlah'];
        
        if ($this->model('PeminjamanModel')->create($idAlat, $jumlah)) {
            $_SESSION['success'] = 'Peminjaman berhasil diajukan';
        } else {
            $_SESSION['error'] = 'Gagal mengajukan peminjaman';
        }
        
        header('Location: ' . BASEURL . '/peminjaman');
        exit;
    }
}
```

### Model
```php
<?php
/**
 * PeminjamanModel.php
 * Model untuk operasi database peminjaman
 */

class PeminjamanModel {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->conn;
    }
    
    /**
     * Ambil semua data peminjaman
     * @return array
     */
    public function getAll() {
        $sql = "SELECT p.*, u.nama, a.nama_alat 
                FROM peminjaman p
                JOIN pengguna u ON p.id_pengguna = u.id_pengguna
                JOIN alat a ON p.id_alat = a.id_alat
                ORDER BY p.created_at DESC";
        
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
    
    /**
     * Buat peminjaman baru
     * @param int $idAlat
     * @param int $jumlah
     * @return bool
     */
    public function create($idAlat, $jumlah) {
        $stmt = $this->db->prepare("
            INSERT INTO peminjaman (id_alat, jumlah, status) 
            VALUES (?, ?, 'Pending')
        ");
        $stmt->bind_param("ii", $idAlat, $jumlah);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
}
```

## 🚀 Tips Produktivitas

1. **Gunakan IDE yang baik**: VS Code, PHPStorm
2. **Install extensions**: PHP Intelephense, PHP CS Fixer
3. **Gunakan version control**: Git
4. **Write tests**: PHPUnit untuk testing
5. **Code review**: Minta rekan review kode Anda
6. **Refactor regularly**: Jangan biarkan technical debt menumpuk

---
**Last Updated**: 2024
**Maintainer**: Development Team