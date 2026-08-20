
include "koneksi.php";

$jmlUser = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$jmlAlamat = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM addresses"));
$jmlPerusahaan = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM companies"));

$query = mysqli_query($conn,"
SELECT
    users.name,
    users.email,
    addresses.city,
    companies.name AS perusahaan
FROM users
LEFT JOIN addresses
    ON users.id = addresses.user_id
LEFT JOIN companies
    ON users.company_id = companies.id
");

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data User</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f0f2f5;
        padding: 30px 20px;
        color: #2d2d2d;
    }

    .container {
        max-width: 1100px;
        margin: 0 auto;
    }

    .page-header {
        margin-bottom: 24px;
    }

    .page-header h1 {
        font-size: 26px;
        color: #1a1a2e;
        margin-bottom: 4px;
    }

    .page-header p {
        color: #777;
        font-size: 14px;
    }

    /* Kartu ringkasan */
    .stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 16px;
        margin-bottom: 28px;
    }

    .stat-card {
        background: #fff;
        border-radius: 12px;
        padding: 18px 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        border-left: 4px solid #5b6ee1;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .stat-card .icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #fff;
        flex-shrink: 0;
    }

    .stat-card.user .icon { background: #5b6ee1; }
    .stat-card.alamat .icon { background: #22b8a0; }
    .stat-card.perusahaan .icon { background: #f0a336; }

    .stat-card .value {
        font-size: 22px;
        font-weight: 700;
        color: #1a1a2e;
        line-height: 1.1;
    }

    .stat-card .label {
        font-size: 13px;
        color: #888;
    }

    /* Kartu tabel */
    .table-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        overflow: hidden;
    }

    .table-card-header {
        padding: 18px 22px;
        border-bottom: 1px solid #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .table-card-header h2 {
        font-size: 17px;
        color: #1a1a2e;
    }

    #searchInput {
        padding: 8px 14px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        width: 220px;
        transition: border-color 0.2s;
    }

    #searchInput:focus {
        border-color: #5b6ee1;
    }

    .table-wrap {
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    thead th {
        text-align: left;
        padding: 14px 20px;
        background: #f7f8fc;
        color: #555;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    tbody td {
        padding: 14px 20px;
        border-bottom: 1px solid #f2f2f2;
        color: #333;
    }

    tbody tr:last-child td {
        border-bottom: none;
    }

    tbody tr {
        transition: background 0.15s;
    }

    tbody tr:hover {
        background: #f5f7ff;
    }

    .no-cell {
        color: #aaa;
        font-weight: 600;
    }

    .name-cell {
        font-weight: 600;
        color: #1a1a2e;
    }

    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge.city {
        background: #e6fbf7;
        color: #0f9d84;
    }

    .badge.company {
        background: #fff3e0;
        color: #c9781f;
    }

    .empty-badge {
        color: #bbb;
        font-style: italic;
        font-size: 13px;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }

    @media (max-width: 600px) {
        #searchInput {
            width: 100%;
        }
    }
</style>
</head>
<body>

<div class="container">

    <div class="page-header">
        <h1>Data User</h1>
        <p>Daftar user beserta alamat dan perusahaannya</p>
    </div>

    <!-- Ringkasan -->
    <div class="stats">
        <div class="stat-card user">
            <div class="icon">👤</div>
            <div>
                <div class="value"><?= $jmlUser; ?></div>
                <div class="label">Total User</div>
            </div>
        </div>
        <div class="stat-card alamat">
            <div class="icon">📍</div>
            <div>
                <div class="value"><?= $jmlAlamat; ?></div>
                <div class="label">Total Alamat</div>
            </div>
        </div>
        <div class="stat-card perusahaan">
            <div class="icon">🏢</div>
            <div>
                <div class="value"><?= $jmlPerusahaan; ?></div>
                <div class="label">Total Perusahaan</div>
            </div>
        </div>
    </div>

    <!-- Tabel -->
    <div class="table-card">
        <div class="table-card-header">
            <h2>Daftar Lengkap</h2>
            <input type="text" id="searchInput" placeholder="Cari nama atau email...">
        </div>

        <div class="table-wrap">
            <table id="dataTable">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Kota</th>
                    <th>Perusahaan</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($query) > 0) {
                    while ($d = mysqli_fetch_assoc($query)) {
                ?>
                <tr>
                    <td class="no-cell"><?= $no++; ?></td>
                    <td class="name-cell"><?= htmlspecialchars($d['name']); ?></td>
                    <td><?= htmlspecialchars($d['email']); ?></td>
                    <td>
                        <?php if (!empty($d['city'])): ?>
                            <span class="badge city"><?= htmlspecialchars($d['city']); ?></span>
                        <?php else: ?>
                            <span class="empty-badge">-</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!empty($d['perusahaan'])): ?>
                            <span class="badge company"><?= htmlspecialchars($d['perusahaan']); ?></span>
                        <?php else: ?>
                            <span class="empty-badge">-</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php
                    }
                } else {
                ?>
                <tr>
                    <td colspan="5" class="empty-state">Tidak ada data ditemukan</td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
    // Fitur pencarian sederhana di sisi client
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('dataTable');
    const rows = table.querySelectorAll('tbody tr');

    searchInput.addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });
</script>

</body>
</html>