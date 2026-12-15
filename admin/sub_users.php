<?php 
 include 'header.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data Users</h4>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-stripped">
                <a href="sub_users_tambah.php" class="btn btn-sm btn-info pull-right">Tambah</a>
                <br><br>
                <tr>
                    <th width="1%">No</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th width="15%">Opsi</th>
                </tr>
                <?php
                    require_once '../koneksi.php';
                    $data = mysqli_query($koneksi, "SELECT * FROM admin");
                    $no = 1;
                    while ($d=mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['username'] ?></td>
                    <td><?php echo $d['password']?></td>
                    <td>
                        <a href="sub_users_edit.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="sub_users_hapus.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
                <?php
                    }
                ?>
            </table>
        </div>
    </div>
</div>
