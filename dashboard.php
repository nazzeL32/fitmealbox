<?php

include 'koneksi.php';

header('Content-Type: application/json');

/*
|--------------------------------------------------------------------------
| Total Pesanan
|--------------------------------------------------------------------------
*/

$qPesanan = mysqli_query(
    $conn,
    "SELECT COUNT(*) as total FROM pesanan"
);

$totalPesanan = mysqli_fetch_assoc($qPesanan)['total'] ?? 0;


/*
|--------------------------------------------------------------------------
| Total Pendapatan
|--------------------------------------------------------------------------
| sementara dihitung Rp25.000 per pesanan
*/

$qPendapatan = mysqli_query(
    $conn,
    "SELECT SUM(total) as total FROM pesanan"
);

$totalPendapatan = mysqli_fetch_assoc($qPendapatan)['total'] ?? 0;


/*
|--------------------------------------------------------------------------
| Sedang Dikirim
| Tangkap status bahasa Indonesia DAN bahasa Inggris (data lama)
|--------------------------------------------------------------------------
*/

$qDikirim = mysqli_query(
    $conn,
    "SELECT COUNT(*) as total
     FROM pesanan
     WHERE status IN ('Dikirim', 'delivering')"
);

$totalDikirim = mysqli_fetch_assoc($qDikirim)['total'] ?? 0;


/*
|--------------------------------------------------------------------------
| Pesanan Terbaru
|--------------------------------------------------------------------------
*/

$orders = [];

$qOrders = mysqli_query(
    $conn,
    "SELECT *
     FROM pesanan
     ORDER BY id DESC
     LIMIT 10"
);

// Normalisasi status lama ke bahasa Indonesia
$statusMap = [
    'processing' => 'Menunggu Pembayaran',
    'delivering' => 'Dikirim',
    'delivered'  => 'Selesai',
    'done'       => 'Selesai',
];

while($row = mysqli_fetch_assoc($qOrders)){

    $rawStatus = $row['status'];
    $normalizedStatus = $statusMap[$rawStatus] ?? $rawStatus;

    $orders[] = [

        "id"       => $row['order_id'],

        "customer" => $row['nama_penerima'],

        "menu"     => "Pesanan Catering",

        "total"    => 25000,

        "status"   => $normalizedStatus
    ];
}


/*
|--------------------------------------------------------------------------
| Data Grafik Mingguan
|--------------------------------------------------------------------------
*/

$weekly = [];

$qWeekly = mysqli_query(
    $conn,
    "SELECT
        DAYNAME(created_at) as hari,
        COUNT(*) as jumlah
     FROM pesanan
     WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
     GROUP BY DAY(created_at)"
);

while($row = mysqli_fetch_assoc($qWeekly)){

    $weekly[] = [
        "day"    => $row['hari'],
        "orders" => (int)$row['jumlah']
    ];
}


/*
|--------------------------------------------------------------------------
| Output JSON
|--------------------------------------------------------------------------
*/

echo json_encode([

    "success"          => true,

    "totalPesanan"     => (int)$totalPesanan,

    "totalPendapatan"  => (int)$totalPendapatan,

    "totalDikirim"     => (int)$totalDikirim,

    "rating"           => 4.8,

    "orders"           => $orders,

    "weekly"           => $weekly

]);
