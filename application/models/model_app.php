<?php
class Model_app extends CI_Model{
    function __construct(){
        parent::__construct();
    }

    //  ================= AUTOMATIC CODE ==================

    //    KODE PENJUALAN
    public function getKodePenjualan()
    {
        $q = $this->db->query("select MAX(RIGHT(kd_penjualan,3)) as kd_max from tbl_penjualan_header");
        $kd = "";
        if($q->num_rows()>0)
        {
            foreach($q->result() as $k)
            {
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%03s", $tmp);
            }
        }
        else
        {
            $kd = "001";
        }
        return "O-".$kd;
    }

    //    KODE SUPPLIER
    public function getKodeSupplier()
    {
        $q = $this->db->query("select MAX(RIGHT(kd_supplier,3)) as kd_max from tbl_supplier");
        $kd = "";
        if($q->num_rows()>0)
        {
            foreach($q->result() as $k)
            {
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%03s", $tmp);
            }
        }
        else
        {
            $kd = "001";
        }
        return "S-".$kd;
    }

    //    KODE BARANG
    function getKodeBarang(){
        $q = $this->db->query("select MAX(RIGHT(kd_barang,3)) as kd_max from tbl_barang");
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%03s", $tmp);
            }
        }else{
            $kd = "001";
        }
        return "B-".$kd;
    }

    //    KODE PELANGGAN
    public function getKodePelanggan(){
        $q = $this->db->query("select MAX(RIGHT(kd_pelanggan,3)) as kd_max from tbl_pelanggan");
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%03s", $tmp);
            }
        }else{
            $kd = "001";
        }
        return "P-".$kd;
    }

    //    KODE PEGAWAI
    public function getKodePegawai(){
        $q = $this->db->query("select MAX(RIGHT(kd_pegawai,3)) as kd_max from tbl_pegawai");
        $kd = "";
        if($q->num_rows()>0){
            foreach($q->result() as $k){
                $tmp = ((int)$k->kd_max)+1;
                $kd = sprintf("%03s", $tmp);
            }
        }else{
            $kd = "001";
        }
        return "K-".$kd;
    }

    //    SELECT TAMBAH STOK
    public function getTambahStok($kd_barang,$tambah)
    {
        $q = $this->db->query("select stok from tbl_barang where kd_barang='".$kd_barang."'");
        $stok = "";
        foreach($q->result() as $d)
        {
            $stok = $d->stok + $tambah;
        }
        return $stok;
    }

    //    SELECT KURANG STOK
    public function getKurangStok($kd_barang,$kurangi)
    {
        $q = $this->db->query("select stok from tbl_barang where kd_barang='".$kd_barang."'");
        $stok = "";
        foreach($q->result() as $d)
        {
            $stok = $d->stok - $kurangi;
        }
        return $stok;
    }

    //    SELECT KEMBALIKAN STOK
    public function getKembalikanStok($kd_barang)
    {
        $q = $this->db->query("select stok from tbl_barang where kd_barang='".$kd_barang."'");
        $stok = "";
        foreach($q->result() as $d)
        {
            $stok = $d->stok;
        }
        return $stok;
    }

    //    TAMPILKAN SEMUA DATA
    public function getAllData($table)
    {
        return $this->db->get($table)->result();
    }

    //    SELECT WHERE
    public function getSelectedData($table,$data)
    {
        return $this->db->get_where($table, $data);
    }

    //    UPDATE DATA
    function updateData($table,$data,$field_key)
    {
        $this->db->update($table,$data,$field_key);
    }

    //    DELETE DATA
    function deleteData($table,$data)
    {
        $this->db->delete($table,$data);
    }

    //    INSERT DATA
    function insertData($table,$data)
    {
        $this->db->insert($table,$data);
    }

    //    MANUAL QUERY
    function manualQuery($q)
    {
        return $this->db->query($q);
    }

    //    GET WHERE DATA
    function edit_data($where,$table){      
    return $this->db->get_where($table,$where);
    }

     // START DATATABLES DATA BARANG
    var $columnn_order = array(null,'foto','kd_barang','nm_barang','stok','harga'); //set column field database for datatable orderable
    var $columnn_search = array('kd_barang','nm_barang'); //set column field database for datatable searchable
    var $orderr = array('kd_barang' => 'asc'); // default order 

    private function _get_datatables_query() {
        $this->db->select('*');
        $this->db->from('tbl_barang');

        $i = 0;
        foreach ($this->columnn_search as $item) { // loop column 
            if(@$_POST['search']['value']) { // if datatable send POST for search
                if($i===0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);

                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if(count($this->columnn_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) { // here order processing
            $this->db->order_by($this->columnn_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        }  else if(isset($this->orderr)) {
            $orderr = $this->orderr;
            $this->db->order_by(key($orderr), $orderr[key($orderr)]);
        }
    }
    function gett_datatables() {
        $this->_get_datatables_query();
        if(@$_POST['length'] != -1)
        $this->db->limit(@$_POST['length'], @$_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
    function countt_filtered() {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
    function countt_all() {
        $this->db->from('tbl_barang');
        return $this->db->count_all_results();
    }
    // END DATATABLES DATA BARANG


    // START DATATABLES DATA SUPPLIER
    var $columnnn_order = array(null,'kd_supplier','nm_supplier','tgl_msk'); //set column field database for datatable orderable
    var $columnnn_search = array('kd_supplier','nm_supplier'); //set column field database for datatable searchable
    var $orderrr = array('kd_supplier' => 'asc'); // default order 
 
    private function _gettt_datatables_query() {
        $this->db->select('*');
        $this->db->from('tbl_supplier');
        
        $i = 0;
        foreach ($this->columnnn_search as $item) { // loop column 
            if(@$_POST['search']['value']) { // if datatable send POST for search
                if($i===0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if(count($this->columnnn_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) { // here order processing
            $this->db->order_by($this->columnnn_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        }  else if(isset($this->orderrr)) {
            $orderrr = $this->orderrr;
            $this->db->order_by(key($orderrr), $orderrr[key($orderrr)]);
        }
    }
    function gettt_datatables() {
        $this->_gettt_datatables_query();
        if(@$_POST['length'] != -1)
        $this->db->limit(@$_POST['length'], @$_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
    function counttt_filtered() {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
    function counttt_all() {
        $this->db->from('tbl_supplier');
        return $this->db->count_all_results();
    }
    // END DATATABLES DATA SUPPLIER


    // START DATATABLES DATA PEGAWAI
    var $columnnnn_order = array(null,'kd_pegawai','username','nama','level'); //set column field database for datatable orderable
    var $columnnnn_search = array('kd_pegawai','username','nama','level'); //set column field database for datatable searchable
    var $orderrrr = array('kd_pegawai' => 'asc'); // default order 
 
    private function _getttt_datatables_query() {
        $this->db->select('*');
        $this->db->from('tbl_pegawai');
        
        $i = 0;
        foreach ($this->columnnnn_search as $item) { // loop column 
            if(@$_POST['search']['value']) { // if datatable send POST for search
                if($i===0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if(count($this->columnnnn_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) { // here order processing
            $this->db->order_by($this->columnnnn_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        }  else if(isset($this->orderrrr)) {
            $orderrrr = $this->orderrrr;
            $this->db->order_by(key($orderrrr), $orderrrr[key($orderrrr)]);
        }
    }
    function getttt_datatables() {
        $this->_getttt_datatables_query();
        if(@$_POST['length'] != -1)
        $this->db->limit(@$_POST['length'], @$_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
    function countttt_filtered() {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
    function countttt_all() {
        $this->db->from('tbl_pegawai');
        return $this->db->count_all_results();
    }
    // END DATATABLES DATA PEGAWAI



    // START DATATABLES DATA PELANGGAN
    var $column_order = array(null,'kd_pelanggan','nm_pelanggan','alamat','email'); //set column field database for datatable orderable
    var $column_search = array('kd_pelanggan','nm_pelanggan','alamat','email'); //set column field database for datatable searchable
    var $order = array('kd_pelanggan' => 'asc'); // default order 
 
    private function _gett_datatables_query() {
        $this->db->select('*');
        $this->db->from('tbl_pelanggan');
        
        $i = 0;
        foreach ($this->column_search as $item) { // loop column 
            if(@$_POST['search']['value']) { // if datatable send POST for search
                if($i===0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) { // here order processing
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        }  else if(isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }
    function get_datatables() {
        $this->_gett_datatables_query();
        if(@$_POST['length'] != -1)
        $this->db->limit(@$_POST['length'], @$_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
    function count_filtered() {
        $this->_gett_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
    function count_all() {
        $this->db->from('tbl_pelanggan');
        return $this->db->count_all_results();
    }
    // END DATATABLES DATA PELANGGAM


    // START DATATABLES DATA PENJUALAN
    var $columnnnnn_order = array(null,'tanggal_penjualan','kd_penjualan','total_harga','nm_pelanggan','nm_barang'); //set column field database for datatable orderable
    var $columnnnnn_search = array('kd_penjualan','nm_pelanggan','nm_barang'); //set column field database for datatable searchable
    var $orderrrrr = array('kd_penjualan' => 'desc'); // default order 
 
    private function _gettttt_datatables_query() {
        $this->db->select('a.kd_penjualan,a.tanggal_penjualan,a.total_harga,a.status,c.nm_barang,d.nm_pelanggan');
        $this->db->from('tbl_penjualan_header a');
        $this->db->join('tbl_penjualan_detail b', 'a.kd_penjualan = b.kd_penjualan');
        $this->db->join('tbl_pelanggan d', 'a.kd_pelanggan = d.kd_pelanggan');
        $this->db->join('tbl_barang c', 'b.kd_barang = c.kd_barang');
        
        $i = 0;
        foreach ($this->columnnnnn_search as $item) { // loop column 
            if(@$_POST['search']['value']) { // if datatable send POST for search
                if($i===0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
                if(count($this->columnnnnn_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if(isset($_POST['order'])) { // here order processing
            $this->db->order_by($this->columnnnnn_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        }  else if(isset($this->orderrrrr)) {
            $orderrrrr = $this->orderrrrr;
            $this->db->order_by(key($orderrrrr), $orderrrrr[key($orderrrrr)]);
        }
    }
    function gettttt_datatables() {
        $this->_gettttt_datatables_query();
        if(@$_POST['length'] != -1)
        $this->db->limit(@$_POST['length'], @$_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }
    function counttttt_filtered() {
        $this->_gett_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }
    function counttttt_all() {
        $this->db->from('tbl_penjualan_header');
        return $this->db->count_all_results();
    }
    // END DATATABLES DATA PENJUALAN

    // GET DATA STOK BARANG
    function getBarangJual(){
        return $this->db->query ("SELECT * from tbl_barang where stok > 0")->result();
    }

    // GET ALL JOIN DATA PENJUALAN
    function getAllDataPenjualan(){
        return $this->db->query("SELECT
                a.kd_penjualan,
                a.tanggal_penjualan,
                a.total_harga,a.status,
			    (select count(kd_penjualan) as jum from tbl_penjualan_detail where kd_penjualan=a.kd_penjualan) as jumlah
			    from tbl_penjualan_header a
			    ORDER BY a.kd_penjualan DESC")->result();
    }

    // GET ALL JOIN DATA PENJUALAN
    function getDataPenjualan($id){
        return $this->db->query("SELECT * from tbl_penjualan_header a
                left join tbl_pelanggan b on a.kd_pelanggan=b.kd_pelanggan
                left join tbl_pegawai c on a.kd_pegawai=c.kd_pegawai
                where a.kd_penjualan = '$id'")->result();
    }

    // GET ALL JOIN DATA BARANG DAN PENJUALAN DETAIL
    function getBarangPenjualan($id){
        return $this->db->query("
                select a.kd_barang,a.qty,b.nm_barang,b.harga
                from tbl_penjualan_detail a
                left join tbl_barang b on a.kd_barang=b.kd_barang
                where a.kd_penjualan = '$id'")->result();
    }

    // GET LAPORAN PENJUALAN PER TANGGAL
    function getLapPenjualan($tgl_awal,$tgl_akhir){
        return $this->db->query("SELECT * FROM tbl_penjualan_header a
                LEFT JOIN tbl_pelanggan b ON a.kd_pelanggan=b.kd_pelanggan
                LEFT JOIN tbl_pegawai c ON a.kd_pegawai=c.kd_pegawai
                where a.tanggal_penjualan BETWEEN '$tgl_awal' AND '$tgl_akhir'
                ")->result();
    }

    // GET DATA PELANGGAN + PENCARIAN DATA PELANGGAM
    function getUsers($customer){
        $this->db->select('*');
        $this->db->limit(10);
        $this->db->from('tbl_pelanggan');
        $this->db->like('nm_pelanggan', $customer);
        return $this->db->get()->result_array();
    }

    // GET DATA BARANG + PENCARIAN DATA BARANG
    function getBarang($barang){
        $this->db->select('*');
        $this->db->limit(10);
        $this->db->from('tbl_barang');
        $this->db->like('nm_barang', $barang);
        return $this->db->get()->result_array();
    }

    // GET DATA LOGIN + CHECK SESSION
    function login($username, $password) {
        //create query to connect user login database
        $this->db->select('*');
        $this->db->from('tbl_pegawai');
        $this->db->where('username', $username);
        $this->db->where('password', $password);
        $this->db->limit(1);

        //get query and processing
        $query = $this->db->get();
        if($query->num_rows() == 1) {
            return $query->result(); //if data is true
        } else {
            return false; //if data is wrong
        }
    }

}