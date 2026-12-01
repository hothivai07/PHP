<?php 
$product = [
    'sp1' => [
        'name'  => 'Áo dài thêu họa tiết',
        'img'   => 'https://simg.zalopay.com.vn/zlp-website/assets/cach_tao_dang_chup_ao_dai_tet_13_caf69d454d.jpg',
        'price' => 450000
    ],
    'sp2' => [
        'name'  => 'Áo dài truyền thống',
        'img'   => 'https://pos.nvncdn.com/3d26e0-79464/ps/20250113_MysjIxZ8uH.jpeg?v=1736759884',
        'price' => 400000
    ],
    'sp3' => [
        'name'  => 'Áo dài',
        'img'   => 'https://cdn.hstatic.net/200000503583/file/g-chup-anh-khi-mac-ao-dai-cardina__6__bb5a96d6c5fd4789b0d8757099da8a6e.jpg',
        'price' => 350000
    ],
    'sp4' => [
        'name'  => 'Áo dài hiện đại',
        'img'   => 'https://images.pexels.com/photos/36312718/pexels-photo-36312718/free-photo-of-ng-i-ph-n-trong-trang-ph-c-truy-n-th-ng-vi-t-nam-v-i-non.jpeg?cs=tinysrgb&dpr=1&w=500',
        'price' => 500000
    ]
];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sản phẩm bán chạy</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #fff;
            color: #111;
            padding: 20px 30px;
        }

        h2 {
            font-size: 22px;
            font-weight: normal;
            margin-bottom: 25px;
        }

        /* Lưới 4 cột trải rộng full màn hình */
        .row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 35px;
            padding: 0 60px;
        }

        /* Khung thẻ góc vuông, viền xám mảnh */
        .card {
            border: 1px solid #d6d6d6;
            background: #fff;
            padding: 10px 10px 16px;
            text-align: center;
        }

        .card img {
            width: 100%;
            height: 460px;
            object-fit: cover;
            display: block;
        }

        .card .name {
            margin-top: 12px;
            font-size: 16px;
            color: #111;
        }

        .card .price {
            margin: 8px 0 12px;
            font-size: 14px;
            color: #222;
        }

        /* Nút giỏ hàng hình chữ nhật viền xanh nhạt giống ảnh */
        .btn-cart {
            width: 56px;
            height: 32px;
            background: #fff;
            border: 1px solid #a6b865;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-cart:hover {
            background: #f6f9ec;
        }
    </style>
</head>
<body>

    <h2>Sản phẩm bán chạy</h2>

    <div class="row">
        <?php foreach ($product as $k => $v): ?>
            <div class="card">
                <img src="<?php echo $v['img']; ?>" alt="<?php echo $v['name']; ?>">
                <div class="name"><?php echo $v['name']; ?></div>
                <div class="price"><?php echo $v['price']; ?>đ</div>
                <button class="btn-cart" title="Thêm vào giỏ hàng">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#111" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="20" r="1.5" fill="#111"/>
                        <circle cx="18" cy="20" r="1.5" fill="#111"/>
                        <path d="M2 3h3l2.4 11.2a1 1 0 0 0 1 .8h9.8a1 1 0 0 0 1-.8L21 7H6"/>
                        <line x1="9" y1="11" x2="19" y2="11"/>
                        <line x1="11" y1="7" x2="11" y2="15"/>
                        <line x1="15" y1="7" x2="15" y2="15"/>
                    </svg>
                </button>
            </div>
        <?php endforeach; ?>
    </div>

</body>
</html>
