<?php include("config.php");
                 
                      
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

            <h2>ประวัติ</h2>
                  <hr>
                  <div class="d-flex gap-3">
                    
                    <input type="text" id="search" onkeyup="searchTable()" class="form-control" placeholder="ค้นหา........">
                  </div>
                <table id="mytable" class="table table-hover text-center">
                    <thread>
                        <tr>
                            <th>ชื่อ</th>
                            <th>กระทำ</th>
                            <th>จำนวณ</th>
                            <th>ประเภท</th>
                            <th>เวลา</th>
                        </tr>
                    </thread>
                     <?php 
                     $sql = "SELECT * FROM material_log";
                     $res = $conn->query($sql);
                     while($row = $res->fetch()) : ?>
                        <tr>
                            <td><?php echo $row['username'];?></td>
                            <td><?php echo $row['action'];?></td>
                            <td><?php echo $row['weight'];?></td>
                            <td><?php echo $row['material_name'];?></td>
                            <td><?php echo $row['date'];?></td>
                        </tr>
                        <?php endwhile; ?>
                </table>
            

        </div>
    </div>
    <script>
        function searchTable(){
            let search = document.getElementById("search").value.toLowerCase();
            let rows = document.querySelectorAll("#mytable, thread, tr");
   
          rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(search) ? "" : "none";
          });
        }
    </script>    
</body>
</html>