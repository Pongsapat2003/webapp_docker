<?php
include "db.php";

$per_page = 5;
$total_result = $conn->query("SELECT COUNT(*) as total FROM tickets")->fetch_assoc()['total'];
$total_page = ceil($total_result / $per_page);

// จำกัด total_page ให้ไม่เกิน 3
$total_page = min($total_page, 3);

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, min($page, $total_page));
$start = ($page - 1) * $per_page;

$result = $conn->query("SELECT * FROM tickets LIMIT $start, $per_page");
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Ticket Service</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; }
.pagination .page-item .page-link {
    color: black; /* ตัวหนังสือปกติสีดำ */
    transition: background-color 0.3s, color 0.3s;
}

.pagination .page-item.active .page-link {
    background-color: #e86c8bff; /* ปุ่มหน้าปัจจุบันพื้นหลัง magenta */
    color: white; /* ตัวหนังสือสีขาว */
    font-weight: bold;
    border-color: magenta;
}
.ticket-table tr:hover { background-color: #ffe6f0; transition: background-color 0.3s; }
.header-custom {
    background: linear-gradient(90deg, #e86c8bff, #cb2f70ff);
    color: white; padding: 30px 0; text-align: center; border-radius: 0 0 20px 20px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.ticket-table th, .ticket-table td {
    text-align: center;
    vertical-align: middle;
}
</style>
</head>
<body>

<div class="header-custom">
    <h1>Ticket Service</h1>
    <p>ระบบบริการดูและจัดการตั๋วแบบง่าย ๆ</p>
</div>

<div class="container py-5">
    <div id="ticket-list" class="card shadow-sm p-3">
        <table class="table table-striped table-hover ticket-table">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>ชื่อตั๋ว</th>
                    <th>ราคา (บาท)</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row["id"] ?></td>
                    <td><?= $row["name"] ?></td>
                    <td><?= number_format($row["price"],2) ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

        <!-- Pagination แค่ 3 หน้า -->
        <nav>
            <ul class="pagination justify-content-center mt-3">
                <?php for($i=1; $i<=$total_page; $i++): ?>
                <li class="page-item <?= ($i==$page)?'active':'' ?>">
                    <a class="page-link" href="?page=<?= $i ?>">หน้า <?= $i ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</div>

<script>
const ticketList = document.getElementById('ticket-list');
ticketList.style.opacity = 0;
window.onload = () => {
    setTimeout(()=>{ ticketList.style.transition = 'opacity 0.5s'; ticketList.style.opacity = 1; },50);
};
</script>

</body>
</html>
