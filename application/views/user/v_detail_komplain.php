<!--========================= Content Wrapper ==============================-->
<section id="content">

<div class="col-md-12 mt-20">
    <div class="well">
        <h4 class="alert alert-primary" style="text-align: center">Keterangan</h4>
        <div class="row-fluid">
            <?php if(isset($dt_penjualan)){
                foreach($dt_penjualan as $row){
                    ?>
                    <div class="span6">
                        <dl class="dl-horizontal">
                            <dt>Kode Penjualan :</dt>
                            <dd><?php echo $row->kd_penjualan?></dd>
                            <br/>
                            <dt>Tanggal Penjualan :</dt>
                            <dd><?php echo date("d M Y",strtotime($row->tanggal_penjualan));?></dd>
                            <br/>
                            <dt>Total Harga :</dt>
                            <dd><strong><u><?= currency_format($row->total_harga); ?></u></strong></dd>
                        </dl>
                    </div>
                    <div class="span6">
                        <dl class="dl-horizontal">
                            <dt>Pelanggan :</dt>
                            <dd><?php echo $row->nm_pelanggan?></dd>
                            <br/>
                            <dt>Alamat :</dt>
                            <dd><?php echo $row->alamat?></dd>
                            <br/>
                            <dt>Email :</dt>
                            <dd><?php echo $row->email?></dd>
                            <br/>
                            <dt>Pegawai :</dt>
                            <dd><?php echo $row->nama?></dd>
                        </dl>
                    </div>
                <?php }
            }
            ?>
        </div>
    </div>


    <div class="well">
        <h4 class="alert alert-primary" style="text-align: center"> Daftar Barang</h4>
        <div class="row-fluid">
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th>Qty</th>
                    <th>Harga</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $no=1;
                if(isset($barang_jual)){
                    foreach($barang_jual as $row ){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row->kd_barang?></td>
                            <td><?php echo $row->nm_barang?></td>
                            <td><?php echo $row->qty?></td>
                            <td><?php echo currency_format($row->harga)?></td>
                        </tr>
                    <?php }
                }
                ?>
                </tbody>
            </table><br/><br/>

            
        </div>
    </div>

    <div class="well">
        <h4 class="alert alert-primary" style="text-align: center"> Komplain</h4>
        <div class="row-fluid">
            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Komplain</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php
                $no=1;
                if(isset($dt_penjualan)){
                    foreach($dt_penjualan as $row ){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><img data-toggle="modal" width="50" height="50" data-options="splash-2 splash-ef-5" data-target="#viewfoto" src="<?php echo base_url('assets/img/'.$row->foto) ?>"></td>
                            <td><?php echo $row->komplain ?></td>
                            <td><?php echo $row->status ?></td>
                        </tr>
                    <?php }
                }
                ?>
                </tbody>
            </table><br/><br/>

            
        </div>
    </div>

</div>
</section>


<div class="modal splash fade" id="viewfoto" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Foto Komplain</h3>
                    </div>
                    <form>
                        <div class="modal-body">

                            <img src="<?php echo base_url('assets/img/'.$row->foto) ?>">
                                  
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Kembali</button>
                    </div>
                </form>
                </div>
            </div>
        </div>