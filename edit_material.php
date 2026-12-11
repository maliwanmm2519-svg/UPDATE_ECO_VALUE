<?php include("config.php");

$id = $_GET['id'];

if(isset($_POST['submit'])){
    $material_name = $_POST['material_name'];

    
    
    $sql = "UPDATE material SET material_name = ? WHERE id = ?";
    $res = $conn->prepare($sql);
    $res->execute([$material_name,$id]);

    echo "<script>
       alert('แก้ไขเมนูสำเร็จ!');
       window.location='add_material.php';
       </script>";
       exit();
}
$sql = "SELECT * FROM material WHERE id = ?";
$res = $conn->prepare($sql);
$res->execute([$id]);
$row = $res->fetch();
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
        <div class="card shadow bg-white rounded-4 p-4">

            <h2>จัดการเมนู</h2>
               <hr>
               <form method="POST">

                   <div class="mb-3">
                     <label>ประเภทขยะ</label>
                     <input type="text" name="material_name" class="form-control" value="<?php echo $row['material_name'];?>" required>
                   </div>
                
                   
                   <button type="submit" name="submit" class="btn-solid theme-primary">แก้ไข</button>
                   <button type="reset" name="reset" class="btn-solid theme-danger">ล้าง</button>
                   <a href="add_material.php" class="btn-solid theme-warning">ย้อนกลับ</a>
                
               </form>
            <hr>
        </div>
    </div>

    
</body>
</html>