<?php include("config.php");

if(isset($_POST['submit'])){
    $material_name = $_POST['material_name'];

    $sql = "INSERT INTO material (material_name) VALUES (?)";
    $res = $conn->prepare($sql);
    $res->execute([$material_name]);

        echo "<script>
       alert('เพิ่มประเภทสำเร็จ!');
       window.location='add_material.php';
       </script>";
       exit();
}
if(isset($_POST['delete'])){
    $id = $_POST['delete'];
    $sql = "DELETE FROM material WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$id]);

        echo "<script>
       alert('ลบประเภทสำเร็จ!');
       window.location='add_material.php';
       </script>";
       exit();    
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
<div class="container-fluid p-4">
    <div class="card shadow rounded-4 p-4">
        <h2>เพิ่มประเภทของเก่า</h2>
          <hr>
        <form method="POST">

            <div class="mb-3">
                <label>ชื่อประเภทของเก่า</label>
                <input type="text" name="material_name"class="form-control">
            </div>

            <button type="submit" name="submit" class="btn-solid theme-primary">เพิ่ม</button>
            <button type="reset" class="btn-solid theme-danger">ล้าง</button>


        </form>
        <table class="table table-hover text-center">
            <thread>
                <tr>
                    <th>ID</th>
                    <th>ประเภทขยะ</th>
                    <th>จัดการ</th>
                </tr>
            </thread>
             <?php 
             $sql = "SELECT * FROM material";
             $res = $conn->query($sql);
             while($row = $res->fetch()) :?>
                <tr>
                    <td><?php echo $row['id'];?></td>
                    <td><?php echo $row['material_name'];?></td>
                    <td>
                        <form method="POST">
                            <a href="edit_material.php?id=<?php echo $row['id'];?>" class="btn-solid theme-warning">แก้ไข</a>
                            <button name="delete" value="<?php echo $row['id'];?>" class="btn-solid theme-danger" onclick="return confirm('คุณต้องการลบประเภทนี้ใช่หรือไม่')">ลบ</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
        </table>
    </div>
</div>
    
</body>
</html>