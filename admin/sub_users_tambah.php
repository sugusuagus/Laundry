<?php
    include 'header.php';
?>

<div class="container">
    <br><br><br>
    <div class="col-md-5 col-md-offset-3">
        <div class="panel">
            <div class="panel-heading">
                <h4>Tambah User baru</h4>
            </div>
            <div class="panel-body">
                <form method="post" action="sub_users_aksi.php">
                    <input type="hidden" name="aksi" value="tambah">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Hak Akses</label>
                        <input type="number" name="hak_akses" class="form-control">
                    </div>
                    <br>
                    <input type="submit" class="btn btn-primary" value="tambah">
                </form>
            </div>
        </div>
    </div>
</div>
