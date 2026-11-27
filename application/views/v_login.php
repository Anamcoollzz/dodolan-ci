<!doctype html>
<html class="no-js" lang="">

<head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
        <title><?php echo $title; ?></title>
        <link rel="icon" type="image/ico" href="<?php echo base_url('assets/assets/images/favicon.ico')?>" />
        <meta name="description" content="">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="stylesheet" href="<?php echo base_url('assets/assets/css/vendor/bootstrap.min.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/css/vendor/animate.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/css/vendor/font-awesome.min.css') ?>">
        <link rel="stylesheet" href="<?php echo base_url('assets/assets/js/vendor/animsition/css/animsition.min.css') ?>">

        <link rel="stylesheet" href="<?php echo base_url('assets/assets/css/main.css') ?>">
        
        <script src="<?php echo base_url('assets/assets/js/vendor/modernizr/modernizr-2.8.3-respond-1.4.2.min.js') ?>"></script>
        
</head>

    <body id="minovate" class="appWrapper">

        <div id="wrap" class="animsition">

            <div class="page page-core page-login">

                <div class="text-center"><h3 class="text-light text-white"><span class="text-lightred">P</span>ENJUALAN</h3></div>

                 <div class="container w-420 p-15 bg-white mt-40 text-center">

                    <h2 class="text-light text-greensea">Silahkan Login</h2>

                    <form method="POST" action="<?= site_url('login/cek_login')?>" name="form" class="form-validation mt-20" novalidate="">
                    <?php
                                $message = $this->session->flashdata('notif');
                                if($message){
                                    echo '<p class="alert alert-danger text-center">'.$message .'</p>';
                                }?>
                                <hr class="b-3x">
                        <div class="form-group">
                            <input type="text" class="form-control underline-input" name="username" placeholder="Username ...">
                        </div>

                        <div class="form-group">
                            <input type="password" placeholder="Password ..." class="form-control underline-input" name="password">
                        </div>

                        <div class="form-group">
                            <center><button type="submit" class="btn btn-greensea b-0 br-2 mr-5">Login</button></center>
                        </div>

                    </form>

                    <hr class="b-3x">

                </div>

            </div>

        </div>
        
        <script src="<?php echo base_url('assets/jquery.min.js') ?>"></script>
        <script>window.jQuery || document.write('<script src="<?php echo base_url('assets/assets/js/vendor/jquery/jquery-1.11.2.min.js') ?>"><\/script>')</script>

        <script src="<?php echo base_url('assets/assets/js/vendor/bootstrap/bootstrap.min.js') ?>"></script>

        <script src="<?php echo base_url('assets/assets/js/vendor/jRespond/jRespond.min.js') ?>"></script>

        <script src="<?php echo base_url('assets/assets/js/vendor/sparkline/jquery.sparkline.min.js') ?>"></script>

        <script src="<?php echo base_url('assets/assets/js/vendor/slimscroll/jquery.slimscroll.min.js') ?>"></script>

        <script src="<?php echo base_url('assets/assets/js/vendor/animsition/js/jquery.animsition.min.js') ?>"></script>

        <script src="<?php echo base_url('assets/assets/js/vendor/screenfull/screenfull.min.js') ?>"></script>
       
        <script src="<?php echo base_url('assets/assets/js/main.js') ?>"></script>
        
        <script>
            $(window).load(function(){
            });
        </script>
        
        <script>
            (function(b,o,i,l,e,r){b.GoogleAnalyticsObject=l;b[l]||(b[l]=
            function(){(b[l].q=b[l].q||[]).push(arguments)});b[l].l=+new Date;
            e=o.createElement(i);r=o.getElementsByTagName(i)[0];
            e.src='../../www.google-analytics.com/analytics.js';
            r.parentNode.insertBefore(e,r)}(window,document,'script','ga'));
            ga('create','UA-XXXXX-X','auto');ga('send','pageview');
        </script>

    </body>

</html>
