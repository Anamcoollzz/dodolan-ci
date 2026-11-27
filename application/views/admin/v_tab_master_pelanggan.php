<section id="content">

                <div class="page page-tables-datatables">

                    <div class="pageheader">

                        <h2>Penjualan <span>Barang</span></h2>

                        <div class="page-bar">

                            <ul class="page-breadcrumb">
                                <li>
                                    <a href="#"><i class="fa fa-home"></i> Penjualan</a>
                                </li>
                                <li>
                                    <a href="#">Data</a>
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
                                     <a class="btn btn-info btn-xs" data-toggle="modal" data-target="#modalAddPelanggan" data-options="splash-2 splash-ef-5" role="button" tabindex="0"><i class="fa fa-plus mr-5"></i> Add Pelanggan</a>

                                    <center><h1 class="custom-font"><strong>Data</strong> Pelanggan</h1></center>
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
                                    <div class="row">
                                        <div class="col-md-6"><div id="tableTools"></div></div>
                                        <div class="col-md-6"><div id="colVis"></div></div>
                                    </div>
                                    <div class="table-responsive">
                                    <table class="table table-custom" id="memListTable">
                                        <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Kode Pelanggan</th>
                                            <th>Nama Pelanggan</th>
                                            <th>Alamat</th>
                                            <th>Email</th>
                                            <th>Opsi</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                          
                                    
                                        </tbody>
                                    </table>
                                </div>
                                </div>
                               
                            </section>
                           
                        </div>
                        
                    </div>
                    
                </div>
                
            </section>

<!-- ============ MODAL ADD PELANGGAN =============== -->

<div class="modal splash fade" id="modalAddPelanggan" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title custom-font">Add New Pelanggan</h3>
                    </div>
                    <form action="<?php echo site_url('pelanggan/tambah_pelanggan')?>" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">

                            <div class="form-group">
                                <label>Kode Pelanggan</label>
                                <input name="kd_pelanggan" class="form-control" type="text" value="<?php echo $kd_pelanggan; ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label>Nama Pelanggan</label>
                                <input name="nm_pelanggan" class="form-control" type="text" placeholder="Input Nama Pelanggan...">          
                            </div>

                            <div class="form-group">
                                <label>Alamat</label>
                                <input name="alamat" type="text" class="form-control" placeholder="Input Alamat...">
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input name="email" class="form-control" type="email" placeholder="Input Email..." >   
                            </div>
                                  
                    </div>
                    <div class="modal-footer">
                       <button type="submit" class="btn btn-success btn-ef btn-ef-3 btn-ef-3c"><i class="fa fa-save"></i> Save</button>
                        <button class="btn btn-lightred btn-ef btn-ef-4 btn-ef-4c" data-dismiss="modal"><i class="fa fa-arrow-left"></i> Cancel</button>
                    </div>
                </form>
                </div>
            </div>
        </div>

<script>
$(document).ready(function(){
    $('#memListTable').DataTable({
        // Processing indicator
        "processing": true,
        // DataTables server-side processing mode
        "serverSide": true,
        // Initial no order.
        "order": [],
        // Load data from an Ajax source
        "ajax": {
            "url": "<?php echo base_url('pelanggan/get_ajax'); ?>",
            "type": "POST"
        },
        //Set column definition initialisation properties
        "columnDefs": [{ 
            "targets": [0],
            "orderable": false
        }]
    });
});
</script>