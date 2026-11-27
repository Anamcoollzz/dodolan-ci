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
                                    <a href="#">Data</a>
                                </li>
                                <li>
                                    <a href="#">Contact</a>
                                </li>
                            </ul>
                            
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-12">

                            <section class="tile">

                                <div class="tile-header dvd dvd-btm">
                                    <h1 class="custom-font"><strong>Data</strong> Contact</h1>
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
                           
                           
                                <?php if(isset($data_contact)){
                                foreach ($data_contact as $row){
                                ?>
                <div class="tile-body">
                        
<form name="form1" role="form" id="form1" method="post" action="<?php echo site_url('contact/edit_contact')?>">
    <div class="form-group">
        <label>Nama Perusahaan</label>
        <input  class="form-control" name="nama" type="text" value="<?php echo $row->nama?>" required readonly maxlength="30">
    </div>

    <div class="form-group">
        <label>Deskripsi Perusahaan</label>
        <input  class="form-control" name="desc" type="text" value="<?php echo $row->desc?>" required readonly maxlength="100">
    </div>

    <div class="form-group">
        <label>Pemilik Perusahaan</label>
        <input  class="form-control" name="owner" type="text" value="<?php echo $row->owner?>" required readonly maxlength="30">
    </div>

    <div class="form-group">
        <label>Telp / HP </label>
        <input  class="form-control" name="telp" type="text" value="<?php echo $row->telp?>" required readonly maxlength="30">
    </div>

    <div class="form-group">
        <label>Email</label>
        <input  class="form-control" name="email" type="email" value="<?php echo $row->email?>" required readonly maxlength="30">
    </div>

    <div class="form-group">
        <label>Website</label>
        <input  class="form-control" name="website" type="text" value="<?php echo $row->website?>" required readonly maxlength="50">
    </div>

    <div class="form-group">
        <label>Alamat</label>
        <textarea  class="form-control" name="alamat" rows="5" readonly required><?php echo $row->alamat?></textarea>
    </div>

    <input name="id" type="hidden" value="1">
    
    <div class="control-group">
        <div class="controls">
            <button type="submit" class="btn btn-info"><i class="icon-edit icon-white"></i> Update Contact</button>
        </div>
    </div>

</form>

<?php }
}
?>
                            </section>
                        </div>
                    </div>
                </div>
            </section>
