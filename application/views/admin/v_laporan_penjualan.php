<!--================ Content Wrapper===========================================-->
<section id="content">
                <div class="page page-tables-datatables col-xs-12">

                    <div class="pageheader col-xs-12">

                        <h2>Penjualan <span>Barang</span></h2>

                        <div class="page-bar col-xs-12">

                            <ul class="page-breadcrumb">
                                <li>
                                    <a href="#"><i class="fa fa-home"></i> Penjualan</a>
                                </li>
                                <li>
                                    <a href="#">Data</a>
                                </li>
                                <li>
                                    <a href="#">Penjualan</a>
                                </li>
                            </ul>

                        </div>

                    </div>

                    <div class="row">
                        
                        <div class="col-xs-12">

                            <section class="tile">

                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>Data</strong> Penjualan</h1>
                                    
                                    <ul class="controls">
                                        <li>
                                            <a href="#" role="button" tabindex="0"><i class="fa fa-setting mr-5"></i> No Action</a>
                                        </li>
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
                                        <div class="col-xs-8"><div id="tableTools"></div></div>
                                        <div class="col-xs-8"><div id="colVis"></div></div>
                                    </div>
                                    <div class="table-responsive">
                                    <table class="table table-custom" id="memListTable">
                                        <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal</th>
                                            <th>Kode Penjualan</th>
                                            <th>Nama Barang</th>
                                            <th>Nama Pelanggan</th>
                                            <th>Total Harga</th>
                                            <th>Status</th>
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
            "url": "<?php echo base_url('laporan/get_ajax'); ?>",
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