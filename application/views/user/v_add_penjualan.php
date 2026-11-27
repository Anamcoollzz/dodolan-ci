<!--================ Content Wrapper===========================================-->
<section id="content">

                <div class="page page-forms-validate">

                    <div class="pageheader">

                        <h2>Penjualan <span>Barang</span></h2>

                        <div class="page-bar">

                            <ul class="page-breadcrumb">
                                <li>
                                    <a href="#"><i class="fa fa-home"></i> Penjualan</a>
                                </li>
                                <li>
                                    <a href="#">Add</a>
                                </li>
                                <li>
                                    <a href="form-validate.html">Penjualan</a>
                                </li>
                            </ul>
                            
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-12">

                            <section class="tile">

<div class="well">
    <form>
        <label class="control-label">Kode Penjualan</label>
        <div class="controls">
            <input type="text" class="form-control" style="width: 100px;" value="<?php echo $kd_penjualan; ?>" readonly>
        </div><br/>
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>penjualan</th>
                <th>Harga</th>
                <th>Subtotal</th>
                <th class="span3">
                    <a href="#modalAddPenjualanBarang" class="btn btn-primary btn-block" data-toggle="modal">
                        <i class="fa fa-plus"></i> Tambah Barang
                    </a>
                </th>
            </tr>
            </thead>
            <tbody>
            <?php $i=1; $no=1;?>
            <?php foreach($this->cart->contents() as $items): ?>
                <?php echo form_hidden('rowid[]', $items['rowid']); ?>

                <tr class="gradeX">
                    <td><?php echo $no; ?></td>
                    <td><?php echo $items['id']; ?></td>
                    <td><?php echo $items['name']; ?></td>
                    <td><?php echo $items['qty']; ?></td>
                    <td>Rp. <?php echo $this->cart->format_number($items['price']); ?></td>
                    <td>Rp. <?php echo $this->cart->format_number($items['subtotal']); ?></td>
                    <td>
                        <a class="btn btn-mini btn-danger btn-block delbutton" href="#" class="delbutton"
                           id="<?php echo 'tambah/'.$items['rowid'].'/'.$kd_penjualan.'/'.$items['id'].'/'.$items['qty']; ?>">
                            <i class="icon-trash icon-white"></i> Hapus Barang</a>
                    </td>
                </tr>

                <?php $i++; $no++;?>
            <?php endforeach; ?>
            </tbody>
        </table>

    </form><br/>

    <form action="<?php echo site_url('penjualan/simpan_penjualan') ?>" method="post">
        <div class="row-fluid">
            <div class="span8">
                <div class="control-group">
                    <label class="control-label"> <strong>Daftar Pelanggan</strong></label>
                    <div class="controls">
                        <select id="kd_pelanggan" class="pelanggan" name="kd_pelanggan" style='width: 300px;'>
                        <option value="" hidden="">-- Daftar Pelanggan --</option>
                        </select>

                    </div>
                </div>

                <div id="detail_pelanggan"></div>
            </div>
            <div class="span4 badge pull-right">
                <div class="control-group">
                    <label class="control-label" style="text-align: center"><h4>Total Harga</h4></label>
                    <div class="controls">
                        <input type="text" style="background: black; height: 30px; font-size: 14px;"
                               value="Rp. <?php echo $this->cart->format_number($this->cart->total()); ?>">
                    </div>
                </div>

                <input type="hidden" name="kd_penjualan" value="<?= $kd_penjualan; ?>" readonly>
                <input type="hidden" name="total_harga" value="<?= $this->cart->total()?>">
                <input id="tanggal_penjualan" type="hidden" name="tanggal_penjualan" data-date-format="dd-mm-yyyy" value="<?php echo isset($date) ? $date : date('d-m-Y')?>" data-date="12-02-2012">

            </div>
        </div><br/>
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button>
            <a href="<?php echo site_url('penjualan')?>" class="btn btn-danger"><i class="fa fa-remove"></i> Cancel</a>
        </div>
    </form>
</div>

<!-- ============ MODAL ADD PENJUALAN BARANG =============== -->



                                            </div>
                                        </div>
                                    </div>
                                </section>
                            </div>
                        </div>
                    </div>
                </section>

                <div class="modal splash fade" id="modalAddPenjualanBarang" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Add Barang</h3>
                    </div>
                    <form id="frm" name="frm" action="<?php echo site_url('penjualan/tambah_penjualan_to_cart')?>" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">

                        <select id="kd_barang" class="kd_barang" name="kd_barang" style='width: 100%'>
                        <option value="" hidden="">-- Daftar Barang --</option>
                        </select>

                    <div id="detail_barang"></div>
                                  
                    </div>
                    <div class="modal-footer">
                       <button type="submit" class="btn btn-greensea btn-ef btn-ef-3 btn-ef-3c"><i class="fa fa-save"></i> Save</button>
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
                </form>
                </div>
            </div>
        </div>

<script type="text/javascript">
        $(".kd_barang").select2({
                ajax: { 
                    url: '<?= base_url('penjualan/getBarang'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            barang: params.term // search term
                        };
                    },
                    processResults: function (data) {
                        var results = [];
                        $.each(data, function(index,item){
                            results.push({
                                id : item.kd_barang,
                                text : item.nm_barang
                            });
                        });
                        return {
                            results: results
                        };
                    },
                    cache: true
                }
            });

        $("#kd_barang").change(function(){
            var kd_barang = $("#kd_barang").val();
            $.ajax({
                type: "POST",
                url : "<?php echo base_url('penjualan/get_detail_barang'); ?>",
                data: "kd_barang="+kd_barang,
                cache:false,
                success: function(data){
                    $('#detail_barang').html(data);
                    document.frm.add.disabled=false;
                }
            });
        });
</script>

<script type="text/javascript">
            $(".pelanggan").select2({
                ajax: { 
                    url: '<?= base_url('penjualan/getUsers'); ?>',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            pelanggan: params.term // search term
                        };
                    },
                    processResults: function (data) {
                        var results = [];
                        $.each(data, function(index,item){
                            results.push({
                                id : item.kd_pelanggan,
                                text : item.nm_pelanggan
                            });
                        });
                        return {
                            results: results
                        };
                    },
                    cache: true
                }
            });

            $(".pelanggan").change(function(){
            var kd_pelanggan = $(".pelanggan").val();
            $.ajax({
                type: "POST",
                url : "<?php echo base_url('penjualan/get_detail_pelanggan'); ?>",
                data: "kd_pelanggan="+kd_pelanggan,
                cache:false,
                success: function(data){
                    $('#detail_pelanggan').html(data);
                }
            });
        });
    </script>

    <script type="text/javascript">
        $(".delbutton").click(function(){
            var element = $(this);
            var del_id = element.attr("id");
            var info = del_id;
            if(confirm("Anda yakin akan menghapus?"))
            {
                $.ajax({
                    url: "<?php echo base_url(); ?>penjualan/hapus_penjualan",
                    data: "kode="+info,
                    cache: false,
                    success: function(){
                    }
                });
                $(this).parents(".gradeX").animate({ opacity: "hide" }, "slow");
            }
            return false;
        });
    </script>