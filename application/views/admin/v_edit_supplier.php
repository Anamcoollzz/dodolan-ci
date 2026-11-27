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
                                    <a href="#">Edit</a>
                                </li>
                                <li>
                                    <a href="#">Pelanggan</a>
                                </li>
                            </ul>
                            
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-12">
 
                            <section class="tile">

                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>Edit</strong> Pelanggan</h1>
                                    <ul class="controls">
                                        <li class="dropdown">

                                            <a role="button" tabindex="0" class="dropdown-toggle settings" data-toggle="dropdown">
                                                <i class="fa fa-cog"></i>
                                                <i class="fa fa-spinner fa-spin"></i>
                                            </a>

                                            <ul class="dropdown-menu pull-right with-arrow animated littleFadeInUp">
                                                <li>
                                                    <a role="button" tabindex="0" class="tile-toggle">
                                                        <span class="minimize"><i class="fa fa-angle-down"></i>&nbsp;&nbsp;&nbsp;Minimize</span>
                                                        <span class="expand"><i class="fa fa-angle-up"></i>&nbsp;&nbsp;&nbsp;Expand</span>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a role="button" tabindex="0" class="tile-refresh">
                                                        <i class="fa fa-refresh"></i> Refresh
                                                    </a>
                                                </li>
                                                <li>
                                                    <a role="button" tabindex="0" class="tile-fullscreen">
                                                        <i class="fa fa-expand"></i> Fullscreen
                                                    </a>
                                                </li>
                                            </ul>

                                        </li>
                                        <li class="remove"><a role="button" tabindex="0" class="tile-close"><i class="fa fa-times"></i></a></li>
                                    </ul>
                                </div>
           
                                <div class="tile-body">

                                    

<?php 
foreach($supplier as $row){
 ?>

<form name="form1" role="form" id="form1"enctype="multipart/form-data" method="post" action="<?php echo site_url('supplier/edit_supplier')?>">

    <div class="form-group">
        <label>Kode Supplier</label>
        <input type="text" class="form-control" name="kd_supplier" value="<?php echo $row->kd_supplier ?>" readonly required>
    </div>

    <div class="form-group">
        <label>Nama Supplier</label>
        <input type="text" class="form-control" name="nm_supplier" value="<?php echo $row->nm_supplier ?>" required>
    </div>

    <div class="form-group">
        <label>Tgl Masuk</label>
        <input type="date" class="form-control" name="tgl_msk" value="<?php echo $row->tgl_msk ?>" required>
    </div>
    
    <div class="control-group">
        <div class="controls">
            <button type="submit" class="btn btn-warning"><i class="fa fa-save"></i> Update</button>
            <a href="<?php echo site_url('supplier') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Cancel</a>
        </div>
    </div>
</form>

<?php }?>
                            </section>
                        </div>
                    </div>
                </div>
            </section>



