<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 · ENT Inventory</title>
    <style>
        body {
            font-family: Inter, Arial, sans-serif;
            background: #f2f6f8;
            color: #1b3140;
            min-height: 100vh;
            display: grid;
            place-items: center;
            margin: 0;
            padding: 20px
        }

        main {
            max-width: 500px;
            background: #fff;
            border: 1px solid #dce5e9;
            border-radius: 18px;
            padding: 34px;
            box-shadow: 0 16px 42px #19374b14
        }

        .code {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .16em;
            color: #4b788b
        }

        h1 {
            font-size: 25px;
            margin: 10px 0
        }

        p {
            font-size: 14px;
            line-height: 1.7;
            color: #607383
        }

        a {
            display: inline-block;
            margin-top: 12px;
            padding: 11px 16px;
            background: #173f53;
            color: #fff;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700
        }
    </style>
</head>

<body>
    <main>
        <div class="code">ENT INVENTORY · ERROR 403</div>
        <h1>Akses tidak diizinkan</h1>
        <p>Akunmu belum memiliki izin untuk membuka halaman ini. Jika merasa seharusnya memiliki akses, hubungi pengelola ENT.</p><a href="<?php echo e(url('/dashboard')); ?>">Kembali ke Dashboard</a>
    </main>
</body>

</html><?php /**PATH C:\wamp64\www\inventarisENT\resources\views\errors/403.blade.php ENDPATH**/ ?>