<?php
session_start();
if (!isset($_SESSION['products'])) {
    $_SESSION['products'] = [
        'sp1' => [
            'name' => 'Áo dài thêu họa tiết',
            'img' => 'https://simg.zalopay.com.vn/zlp-website/assets/cach_tao_dang_chup_ao_dai_tet_13_caf69d454d.jpg',
            'price' => 450000
        ],
        'sp2' => [
            'name' => 'Áo dài truyền thống',
            'img' => 'https://pos.nvncdn.com/3d26e0-79464/ps/20250113_MysjIxZ8uH.jpeg?v=1736759884',
            'price' => 400000
        ],
        'sp3' => [
            'name' => 'Áo dài',
            'img' => 'https://cdn.hstatic.net/200000503583/file/g-chup-anh-khi-mac-ao-dai-cardina__6__bb5a96d6c5fd4789b0d8757099da8a6e.jpg',
            'price' => 350000
        ],
        'sp4' => [
            'name' => 'Áo dài hiện đại',
            'img' => 'https://images.pexels.com/photos/36312718/pexels-photo-36312718/free-photo-of-ng-i-ph-n-trong-trang-ph-c-truy-n-th-ng-vi-t-nam-v-i-non.jpeg?cs=tinysrgb&dpr=1&w=500',
            'price' => 500000
        ]
    ];
}
$product = $_SESSION['products'];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm bán chạy</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial;
            padding: 30px;
        }

        h2 {
            margin-bottom: 25px;
        }

        /* Hiển thị 4 sản phẩm nằm ngang */
        .row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
        }

        /* Khung sản phẩm */
        .card {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        /* Hình ảnh */
        .card img {
            width: 100%;
            height: 350px;
            object-fit: cover;
        }
        .name {
            margin: 10px 0;
            font-size: 16px;
        }
        .price {
            margin-bottom: 10px;
        }

        button {
            padding: 8px 20px;
            background: white;
            border: 1px solid #a6b865;
            cursor: pointer;
        }  button:hover {
            background: #f6f9ec;
        }
    </style>
</head>

<body>

    <h2>Sản phẩm bán chạy</h2>

    <div class="row">

        <?php
        foreach ($product as $index => $item) {
        ?>
            <div class="card">
                <img src="<?php echo $item['img']; ?>">
                <div class="name">
                    <?php echo $item['name']; ?>
                </div>
                <div class="price">
                    <?php echo number_format($item['price']); ?>đ
                </div>
                <button>🛒 Thêm vào giỏ</button>
            </div>
        <?php
        }
        ?>
    </div>

</body>
</html>
