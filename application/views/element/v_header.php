<!doctype html>
<html class="no-js" lang="">

<head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title><?php echo $title; ?></title>
        <link rel="icon" type="image/ico" href="<?php echo base_url('assets/assets/images/favicon.ico') ?>" />
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="stylesheet" type="text/css" href="<?php echo base_url('assets/jquery.dataTables.min.css') ?>">
        <script type="text/javascript" src="<?php echo base_url('assets/jquery-3.3.1.js') ?>"></script>
        <script type="text/javascript" src="<?php echo base_url('assets/jquery.dataTables.min.js') ?>"></script>
        <link href="<?= base_url() ?>assets/select2/dist/css/select2.min.css" rel="stylesheet" />

        <script src="<?= base_url() ?>assets/jquery-3.3.1.min.js"></script>
        
        <script src="<?= base_url() ?>assets/select2/dist/js/select2.min.js"></script>
        
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/css/vendor/bootstrap.min.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/css/vendor/animate.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/css/vendor/font-awesome.min.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/js/vendor/animsition/css/animsition.min.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/js/vendor/datatables/css/jquery.dataTables.min.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/js/vendor/datatables/datatables.bootstrap.min.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/js/vendor/datatables/extensions/ColReorder/css/dataTables.colReorder.min.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/js/vendor/datatables/extensions/Responsive/css/dataTables.responsive.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/js/vendor/datatables/extensions/ColVis/css/dataTables.colVis.min.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/js/vendor/datatables/extensions/TableTools/css/dataTables.tableTools.min.css') ?>">

        <link rel="stylesheet" href="<?php echo base_url('assets/assets/css/main.css') ?>">
        
        <script src="<?php echo base_url('assets/assets/js/vendor/modernizr/modernizr-2.8.3-respond-1.4.2.min.js') ?>"></script>
        
</head>

    <body id="minovate" class="appWrapper">

        <div id="wrap" class="animsition">

            <section id="header">
                <header class="clearfix">

                    <div class="branding">
                        <a class="brand" href="#">
                            <span><strong>PEN</strong>JUALAN</span>
                        </a>
                        <a href="#" class="offcanvas-toggle visible-xs-inline"><i class="fa fa-bars"></i></a>
                    </div>
                    
                </header>

            </section>
            
            <div id="controls">
            
            <?php if ($this->session->userdata('LEVEL') == 'admin'){ ?>
                <aside id="sidebar">

                    <div id="sidebar-wrap">

                        <div class="panel-group slim-scroll" role="tablist">
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" href="#sidebarNav">
                                            Navigation <i class="fa fa-angle-up"></i>
                                        </a>
                                    </h4>
                                </div>
                                <div id="sidebarNav" class="panel-collapse collapse in" role="tabpanel">
                                    <div class="panel-body">

                                        <ul id="navigation">

                                            <li class="<?php if(isset($active_dashboard)){echo $active_dashboard ;}?>"><a href="<?php echo site_url('dashboard')?>"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
                                            <li>

                                            <a href="#"><i class="fa fa-desktop"></i> <span>Data Master</span> </a>
                                                <ul>
                                                    <li class="<?php if(isset($active_barang)){echo $active_barang ;}?>"><a href="<?php echo site_url('barang')?>"><i class="fa fa-caret-right"></i> Barang</a></li>

                                                    <li class="<?php if(isset($active_pelanggan)){echo $active_pelanggan ;}?>"><a href="<?php echo site_url('pelanggan')?>"><i class="fa fa-caret-right"></i> Pelanggan</a></li>

                                                    <li class="<?php if(isset($active_supplier)){echo $active_supplier ;}?>"><a href="<?php echo site_url('supplier')?>"><i class="fa fa-caret-right"></i> Supplier</a></li>

                                                    <li class="<?php if(isset($active_contact)){echo $active_contact ;}?>"><a href="<?php echo site_url('contact')?>"><i class="fa fa-caret-right"></i> Contact</a></li>

                                                    <li class="<?php if(isset($active_pegawai)){echo $active_pegawai ;}?>"><a href="<?php echo site_url('pegawai')?>"><i class="fa fa-caret-right"></i> Pegawai</a></li>
                                                </ul>
                                            </li>

                                            <li class="<?php if(isset($active_laporan)){echo $active_laporan ;}?>"><a href="<?php echo site_url('laporan')?>"><i class="fa fa-file"></i> Laporan Penjualan</a>
                                            </li>
                                            
                                            <li>
                                                <a href="<?php echo site_url('login/logout')?>"><i class="fa fa-sign-out"></i> <span>Logout</span> </a>
                                            </li>

                                        </ul>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </aside>

                <?php } ?>

                <?php if ($this->session->userdata('LEVEL') == 'user'){ ?>
                <aside id="sidebar">

                    <div id="sidebar-wrap">

                        <div class="panel-group slim-scroll" role="tablist">
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" href="#sidebarNav">
                                            Navigation <i class="fa fa-angle-up"></i>
                                        </a>
                                    </h4>
                                </div>
                                <div id="sidebarNav" class="panel-collapse collapse in" role="tabpanel">
                                    <div class="panel-body">

                                        <ul id="navigation">

                                            <li class="<?php if(isset($active_dashboard)){echo $active_dashboard ;}?>"><a href="<?php echo site_url('dashboard')?>"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
                                            
                                            <li class="<?php if(isset($active_penjualan)){echo $active_penjualan ;}?>">
                                                <a href="<?php echo site_url('penjualan')?>"><i class="fa fa-shopping-cart"></i> <span>Penjualan</span> </a>
                                            </li>

                                            <li>
                                                <a href="<?php echo site_url('login/logout')?>"><i class="fa fa-sign-out"></i> <span>Logout</span> </a>
                                            </li>

                                        </ul>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </aside>

              <?php } ?>

              <?php if ($this->session->userdata('LEVEL') == 'ekspedisi'){ ?>
                <aside id="sidebar">

                    <div id="sidebar-wrap">

                        <div class="panel-group slim-scroll" role="tablist">
                            <div class="panel panel-default">
                                <div class="panel-heading" role="tab">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" href="#sidebarNav">
                                            Navigation <i class="fa fa-angle-up"></i>
                                        </a>
                                    </h4>
                                </div>
                                <div id="sidebarNav" class="panel-collapse collapse in" role="tabpanel">
                                    <div class="panel-body">

                                        <ul id="navigation">

                                            <li class="<?php if(isset($active_dashboard)){echo $active_dashboard ;}?>"><a href="<?php echo site_url('dashboard')?>"><i class="fa fa-dashboard"></i> <span>Dashboard</span></a></li>
                                            
                                            <li class="<?php if(isset($active_pengiriman)){echo $active_pengiriman ;}?>">
                                                <a href="<?php echo site_url('pengiriman')?>"><i class="fa fa-truck"></i> <span>Pengiriman</span> </a>
                                            </li>

                                            <li>
                                                <a href="<?php echo site_url('login/logout')?>"><i class="fa fa-sign-out"></i> <span>Logout</span> </a>
                                            </li>

                                        </ul>
                    
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </aside>

              <?php } ?>

            </div>

        </div>