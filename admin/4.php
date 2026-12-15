<?php
    include 'header.php';
    include '../koneksi.php';
?>

<div class="container">
    <br><br><br>
    
        <div class="panel">
            <div class="panel-heading">
                <h4>Transaksi Laundry baru</h4>
            </div>
            <div class="panel-body">
                <div class="col-md-8 col-md-offset-2">
                    <a href="transaksi.php" class="btn btn-sm btn-info pull-right">Kembali</a>
                    <br><br>

                    <?php
                        $id = $_GET['id'];
                        $transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE transaksi_id = '$id'");
                    
                        while ($t=mysqli_fetch_array($transaksi)) {
                    ?>

                    <form method="post" action="transaksi_update.php">
                        <div class="form-group">
                            <input type="hidden" name="id" value="<?php echo $t['transaksi_id']?>">
                            <label>Pelanggan</label>
                            <select class="form-control" name="pelanggan" required="required">
                                <option value="">- Pilih Pelanggan</option>
                                <?php
                                    $data = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                                    while($d = mysqli_fetch_array($data)){
                                ?>
                                    <option 
                                        <?php 
                                            if($d['pelanggan_id'] == $t['pelanggan_id']) {
                                                echo "selected='' selected";
                                            }; 
                                        ?>
                                        value="<?php echo $d['pelanggan_id'];?>">
                    
                                        <?php echo $d['pelanggan_nama']; ?>
                                    </option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Berat</label>
                            <input type="number" name="berat" class="form-control" placeholder="Masukkan Berat Cucian" required="required" value="<?php echo $d['transaksi_berat'];?>">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Selesai</label>
                            <input type="date" name="tgl_selesai" class="form-control" required="required"  value="<?php echo $d['transaksi_tgl_selesai'];?>">
                        </div>
                        <br>
                        <table class="table table-bordered table-striped">
                            <tr>
                                <th> Jenis Pakaian</th>
                                <th width="20%">Jumlah</th>
                            </tr>
                            <?php
                                $input = mysqli_query($koneksi, "SELECT * FROM pakaian");
                                while ($i = mysqli_fetch_array($input)) {
                            ?>
                                <tr>
                                    <td>
                                        <input 
                                            type="text" 
                                            name="pakaian_jenis" 
                                            class="form-control"
                                            <?php 
                                                if($i['pakaian_jenis'] == $t['pelanggan_id']) {
                                                    echo "inputted='' inputted";
                                                }; 
                                            ?>
                                            value="<?php echo $i['pakaian_jenis'];?>"
                                        >
                                    </td>
                                    <td>
                                        <input 
                                            type="number" 
                                            name="jumlah_pakaian[]" 
                                            class="form-control"
                                            <?php 
                                                if($i['pakaian_jumlah'] == $t['pelanggan_id']) {
                                                    echo "inputted='' inputted";
                                                }; 
                                            ?>
                                            value="<?php echo $i['pakaian_jumlah'];?>"
                                        >
                                    </td>
                                </tr>
                                <tr>
                                    <td><input type="text" name="jenis_pakaian[]" class="form-control"></td>
                                    <td><input type="number" name="jumlah_pakaian[]" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><input type="text" name="jenis_pakaian[]" class="form-control"></td>
                                    <td><input type="number" name="jumlah_pakaian[]" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><input type="text" name="jenis_pakaian[]" class="form-control"></td>
                                    <td><input type="number" name="jumlah_pakaian[]" class="form-control"></td>
                                </tr>
                                <tr>
                                    <td><input type="text" name="jenis_pakaian[]" class="form-control"></td>
                                    <td><input type="number" name="jumlah_pakaian[]" class="form-control"></td>
                                </tr>
                            <?php
                                }
                            ?>
                        </table>
                        <input type="submit" class="btn btn-primary" value="simpan">
                    </form>
                    <?php
                        }
                    ?>
                </div>
            </div>
        </div>
    
</div>