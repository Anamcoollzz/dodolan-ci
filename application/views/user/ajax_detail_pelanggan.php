<?php
if(isset($detail_pelanggan)){
    foreach($detail_pelanggan as $row){
        ?>

        <div class="control-group ">
            <label class="control-label">Alamat</label>
            <div class="controls ">
                <input name="alamat" class="form-control" style="width: 300px;" type="text" value="<?php echo $row->alamat; ?>" readonly="readonly">
            </div>
        </div>

        <div class="control-group">
            <label class="control-label">Email</label>
            <div class="controls">
                <input name="email" class="form-control" style="width: 300px;" type="text" value="<?php echo $row->email; ?>" readonly="readonly">
            </div>
        </div>
        <input type="hidden" name="status" value="Menunggu">
    <?php
    }
}
?>
