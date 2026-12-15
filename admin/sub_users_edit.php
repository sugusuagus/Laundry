<?php
    include 'header.php';
?>
<div class="container">
    <br><br><br>
    <div class="col-md-5 col-md-offset-3">
        <div class="panel">
            <div class="panel-heading">
                <h4>Edit sub</h4>
            </div>    
        <div class="panel-body">
            <?php
                include '../koneksi.php';

                $id = $_GET['id'];
                $data = mysqli_query($koneksi, "SELECT * FROM admin WHERE id='$id'");
                while($d=mysqli_fetch_array($data)){
                ?>
                    <form method="post" action="sub_users_update.php">
                        <div class="form-group">
                            <label for="">Nama</label>
                            <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                            <input type="text" name="username" value="<?php echo $d['username']; ?>" class="form-control">
                            <br>
                            <input type="password" name="password" value="<?php echo $d['password']; ?>" class="form-control">
                            <br>
                            <input type="number" name="hak_akses" value="<?php echo $d['hak_akses']; ?>" class="form-control">
                        </div>
                        <br>
                        <input type="submit" class="btn btn-primary" value="simpan">
                    </form>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
