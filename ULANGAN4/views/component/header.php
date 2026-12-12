<?php
$zona = $zona ?? 'public';
$bodyClass = match ($zona) {
    'public' => 'bg-light',
    'auth' => 'bg-light',
    'user' => 'bg-light',
    default => 'bg-light'
};
$judulHalaman = $judulHalaman ?? APP_NAME;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($judulHalaman); ?> | <?= APP_NAME; ?></title>
    <!-- GOOGLE FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- BOOTSTRAP 5.3.8 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- BOOTSTRAP ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- DATATABLES BOOTSTRAP 5 (OPSIONAL UNTUK TABEL) -->
    <link href="https://cdn.datatables.net/2.3.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- CUSTOM STYLE -->
    <style>
        *{box-sizing:border-box}
        body{font-family:'Inter',Arial,sans-serif;font-size:11px;color:#343a40}
        .container-fluid{padding-left:18px;padding-right:18px}
        .form-control,.form-select,.btn{font-size:11px}
        .table{font-size:10px;vertical-align:middle}
        .table th{white-space:nowrap}
        .form-label{font-weight:600}
        .navbar,.dropdown-menu{font-size:11px}
        .card{border:1px solid #e9ecef}
        .card-header{font-weight:600}
        .img-thumbnail{object-fit:cover}
        .btn i,.nav-link i{margin-right:3px}
        .public-wrapper{min-height:100vh;display:flex;flex-direction:column}
        .public-content{flex:1}
    </style>
</head>
<body class="<?= $bodyClass; ?>">
<div class="wrapper">
