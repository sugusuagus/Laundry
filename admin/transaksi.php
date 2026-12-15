<?php include 'header.php'; ?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Data transaksi </h4>
        </div>
        <div class="panel-body">
            <a href="transaksi_tambah.php" class="btn btn-sm btn-info pull-right">Tambah</a>
            
            <br><br>
            <table class="table table-bordered table-stripped">
                <tr>
                    <th width="1%">No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Berat (kg)</th>
                    <th>Tanggal Selesai</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th width="18%">Opsi</th>
                </tr>
                <?php
                    require_once '../koneksi.php';
                    $data = mysqli_query($koneksi, "select * from pelanggan,transaksi where pelanggan.pelanggan_id = transaksi.pelanggan_id order by transaksi_id");
                    $no = 1;
                    while ($d=mysqli_fetch_array($data)) {
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['transaksi_id'] ?></td>
                    <td><?php echo $d['transaksi_tgl'] ?></td>
                    <td><?php echo $d['pelanggan_nama'] ?></td>
                    <td><?php echo $d['transaksi_berat'] ?></td>
                    <td><?php echo $d['transaksi_tgl_selesai'] ?></td>
                    <td><?php echo "Rp. ".number_format($d['transaksi_harga']).",-"; ?></td>
                    <td>
                    <?php
                        $st = strtolower(trim($d['transaksi_status']));
                        if ($st=="0" || $st=="proses"){
                            echo "<div class='label label-warning'>PROSES</div>";
                        }elseif ($st=="1" || $st=="dicuci"){
                            echo "<div class='label label-info'>DICUCI</div>";
                        }elseif ($st=="2" || $st=="selesai"){
                            echo "<div class='label label-success'>SELESAI</div>";
                        }else{
                            echo "<div class='label label-default'>".htmlspecialchars($d['transaksi_status'])."</div>";
                        }
                    ?>
                    </td>
                    <td>
                        <a href="transaksi_invoice.php?id=<?php echo $d['transaksi_id']; ?>"
                        target="_blank" class="btn btn-sm btn-warning">Invoice</a>
                        <a href="transaksi_edit.php?id=<?php echo $d['transaksi_id']; ?>" 
                        class="btn btn-sm btn-info">Edit</a>
                        <a href="transaksi_hapus.php?id=<?php echo $d['transaksi_id']; ?>"
                        class="btn btn-sm btn-danger">Batalkan</a>
                    </td>
                </tr>
                <?php
                    }
                ?>
            </table>
        </div>
    </div>
</div>