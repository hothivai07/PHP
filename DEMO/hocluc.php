
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Xét học lực</title>


</head>
<body>

    <h2> XÉT HỌC LỰC</h2>

    <div class="container">

        <form method="POST" action="">

            <div class="dong">
                HK1:
                <input type="number" name="hk1"
                min="0" max="10" step="0.1"
                value="<?php echo $_POST['hk1'] ?? ''; ?>" required>
            </div>

            <div class="dong">
                HK2:
                <input type="number" name="hk2"
                min="0" max="10" step="0.1"
                value="<?php echo $_POST['hk2'] ?? ''; ?>" required>
            </div>

            <div class="dong">
                Năm:
                <select name="nam">
                    <option value="1" <?php if(isset($_POST['nam']) && $_POST['nam']=="1") echo "selected"; ?>>1</option>
                    <option value="2" <?php if(isset($_POST['nam']) && $_POST['nam']=="2") echo "selected"; ?>>2</option>
                </select>
            </div>

            <div class="dong">
                ĐTB:
                <input type="text" readonly
                value="<?php
                    if(isset($_POST['ok'])) {
                        echo number_format(($_POST['hk1'] + $_POST['hk2']) / 2, 1);
                    }
                ?>">
            </div>

            <button type="submit" name="ok">OK</button>

        </form>

        <?php
            include("xuly.php");
        ?>

    </div>

</body>
</html>
