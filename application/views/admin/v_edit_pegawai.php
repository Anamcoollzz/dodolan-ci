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
                                    <a href="#">Pegawai</a>
                                </li>
                            </ul>
                            
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-12">

                            <section class="tile">

                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>Edit</strong> Pegawai</h1>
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
foreach($pegawai as $row){
 ?>

<form name="form1" role="form" id="form1"enctype="multipart/form-data" method="post" action="<?php echo site_url('pegawai/edit_pegawai')?>">

    <div class="form-group">
        <label>Kode Pegawai</label>
        <input type="text" class="form-control" name="kd_pegawai" value="<?php echo $row->kd_pegawai ?>" readonly required>
    </div>

    <div class="form-group">
        <label>User ID</label>
        <input type="text" class="form-control" name="username" value="<?php echo $row->username ?>" required>
    </div>

    <div class="form-group">
        <label>Password</label>
        <input type="text" class="form-control" name="password" value="<?php echo $row->password ?>" required>
    </div>

    <div class="form-group">
        <label>Nama Pegawai</label>
        <input type="text" class="form-control" name="nama" value="<?php echo $row->nama ?>" required>
    </div>

    <div class="form-group">
        <label>Level</label>
        <select class="form-control" name="level" required>
            <option value="<?php echo $row->level ?>"><?php echo $row->level ?></option>
            <option value="admin">Admin</option>
            <option value="ekspedisi">Ekspedisi</option>
            <option value="user">User</option>
        </select>
    </div>
    
    <div class="control-group">
        <div class="controls">
            <button type="submit" class="btn btn-warning"><i class="fa fa-save"></i> Update</button>
            <a href="<?php echo site_url('pegawai') ?>" class="btn btn-danger"><i class="fa fa-arrow-left"></i> Cancel</a>
        </div>
    </div>
</form>

<?php }?>
                            </section>
                        </div>
                    </div>
                </div>
            </section>



