<?php
class Penjualan extends CI_Controller{
    function __construct(){
        parent::__construct();
        if($this->session->userdata('login_status') != TRUE ){
            $this->session->set_flashdata('notif','LOGIN GAGAL USERNAME ATAU PASSWORD ANDA SALAH !');
            redirect('');
        };
        $this->load->model('model_app');
        $this->load->helper('currency_format_helper');
    }

    function index(){
        $data=array(
            'title'=>'Penjualan Barang',
            'active_penjualan'=>'active',
            'data_penjualan'=>$this->model_app->getAllDataPenjualan(),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('user/v_penjualan');
        $this->load->view('element/v_footer');

        $this->session->unset_userdata('limit_add_cart');
        $this->cart->destroy();
    }

//=========== SERVER SIDE PROCESSING DATATABLES ===============
    
    function get_ajax() {
        $list = $this->model_app->gettttt_datatables();
        $data = array();
        $no = @$_POST['start'];
        foreach ($list as $penjualan) {
            $no++;
            $row = array();
            $row[] = $no.".";
            $row[] = date('d M Y',strtotime($penjualan->tanggal_penjualan));
            $row[] = $penjualan->kd_penjualan;
            $row[] = $penjualan->nm_barang;
            $row[] = $penjualan->nm_pelanggan;
            $row[] = currency_format($penjualan->total_harga);

            if($penjualan->status == "Menunggu"){
                $row[] = '<button class="btn btn-danger btn-xs">'.$penjualan->status.'</button>';
            }elseif($penjualan->status == "Dikirim"){
                $row[] = '<a href="'.site_url('pengiriman/diterima/'.$penjualan->kd_penjualan).'" onclick="return confirm(\'Apakah Barang Anda Sudah Diterima?\')" class="btn btn-warning btn-xs">'.$penjualan->status.'</a>';
            }elseif($penjualan->status == "Belum Ditangani"){
                $row[] = '<button class="btn btn-danger btn-xs">'.$penjualan->status.'</button>';
            }else{
                $row[] = '<button class="btn btn-success btn-xs">'.$penjualan->status.'</button>';
            }
            
           if($penjualan->status == "Menunggu"){
             $row[] = '<a href="'.site_url('penjualan/detail_penjualan/'.$penjualan->kd_penjualan).'" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> View Beli</a>
                    <a href="'.site_url('penjualan/hapus/'.$penjualan->kd_penjualan).'" onclick="return confirm(\'Yakin Batal Beli Barang INI?\')"  class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</a>';

            }elseif($penjualan->status == "Dikirim"){
                $row[] = '<a class="btn btn-primary btn-xs" href="'.site_url('penjualan/detail_penjualan/'.$penjualan->kd_penjualan).'"><i class="fa fa-eye"></i> View Beli</a>
                <button class="btn btn-warning btn-xs"><i class="fa fa-truck"></i> Sudah Dikirim</button>
                <a href="'.site_url('penjualan/return/'.$penjualan->kd_penjualan).'" class="btn btn-danger btn-xs">Return Barang</a>';

            }elseif($penjualan->status == "Belum Ditangani"){
                $row[] = '<a class="btn btn-primary btn-xs" href="'.site_url('penjualan/detail_penjualan/'.$penjualan->kd_penjualan).'"><i class="fa fa-eye"></i> View Beli</a>
                        <a href="'.site_url('penjualan/get_komplain/'.$penjualan->kd_penjualan).'" class="btn btn-warning btn-xs"><i class="fa fa-eye"></i> View Komplain</a>';
            }else{
                $row[] = '<a class="btn btn-primary btn-xs" href="'.site_url('penjualan/detail_penjualan/'.$penjualan->kd_penjualan).'"><i class="fa fa-eye"></i> View Beli</a>
                <button class="btn btn-success btn-xs"><i class="fa fa-check"></i> Sudah Diterima</button>';
            }

            $data[] = $row;
        }

        $output = array(
                    "draw" => @$_POST['draw'],
                    "recordsTotal" => $this->model_app->counttttt_all(),
                    "recordsFiltered" => $this->model_app->counttttt_filtered(),
                    "data" => $data,
                );
        // output to json format
        echo json_encode($output);
    }

//    GET DATA
    function pages_tambah_penjualan(){
        $data=array(
            'title'=>'Tambah Penjualan Barang',
            'active_penjualan'=>'active',
            'kd_penjualan'=>$this->model_app->getKodePenjualan(),
            
            'data_barang'=>$this->model_app->getBarangJual(),
            'data_pelanggan'=>$this->model_app->getAllData('tbl_pelanggan'),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('user/v_add_penjualan');
        $this->load->view('element/v_footer');
    }

    function detail_penjualan(){
        $id= $this->uri->segment(3);
        $data=array(
            'title'=>'Detail Penjualan Barang',
            'active_penjualan'=>'active',
            'dt_penjualan'=>$this->model_app->getDataPenjualan($id),
            'barang_jual'=>$this->model_app->getBarangPenjualan($id),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('user/v_detail_penjualan');
        $this->load->view('element/v_footer');
    }

    function get_komplain(){
        $id= $this->uri->segment(3);
        $data=array(
            'title'=>'Detail Komplain',
            'active_penjualan'=>'active',
            'dt_penjualan'=>$this->model_app->getDataPenjualan($id),
            'barang_jual'=>$this->model_app->getBarangPenjualan($id),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('pages/v_detail_komplain');
        $this->load->view('element/v_footer');
    }

    function get_detail_barang(){
        $id['kd_barang']=$this->input->post('kd_barang');
        $data=array(
            'detail_barang'=>$this->model_app->getSelectedData('tbl_barang',$id)->result(),
        );
        $this->load->view('user/ajax_detail_barang',$data);
    }

    function get_detail_pelanggan(){
        $id['kd_pelanggan']=$this->input->post('kd_pelanggan');
        $data=array(
            'detail_pelanggan'=>$this->model_app->getSelectedData('tbl_pelanggan',$id)->result(),
        );
        $this->load->view('user/ajax_detail_pelanggan',$data);
    }

//    INSERT DATA
    function tambah_penjualan_to_cart(){
        $data = array(
            'id'    => $this->input->post('kd_barang'),
            'qty'   => $this->input->post('qty'),
            'price' => $this->input->post('harga'),
            'name'  => $this->input->post('nm_barang'),
            'kd_pembayaran' => $this->input->post('kd_pembayaran'),
        );
        $this->cart->insert($data);
        redirect('penjualan/pages_tambah_penjualan');
    }

    function simpan_penjualan(){
        $data = array(
            'kd_penjualan'=>$this->input->post('kd_penjualan'),
            'kd_pelanggan'=>$this->input->post('kd_pelanggan'),
            'total_harga'=>$this->input->post('total_harga'),
            'tanggal_penjualan'=>date("Y-m-d",strtotime($this->input->post('tanggal_penjualan'))),
            'kd_pegawai'=>$this->session->userdata('ID'),
            'status'=>$this->input->post('status'),
        );
        $this->model_app->insertData("tbl_penjualan_header",$data);

        foreach($this->cart->contents() as $items){
            $kd_barang = $items['id'];
            $qty = $items['qty'];
            $data_detail = array(
                'kd_penjualan' => $this->input->post('kd_penjualan'),
                'kd_barang'=> $kd_barang,
                'qty'=>$qty,
            );
            $this->model_app->insertData("tbl_penjualan_detail",$data_detail);
            
            $update['stok'] = $this->model_app->getKurangStok($kd_barang,$qty);
            $key['kd_barang'] = $kd_barang;
            $this->model_app->updateData("tbl_barang",$update,$key);
        }
        $this->session->unset_userdata('limit_add_cart');
        $this->cart->destroy();
        redirect('penjualan');
    }


//    DELETE
    function hapus_barang(){
        $id= $this->uri->segment(3);
        $bc=$this->model_app->getSelectedData("tbl_penjualan_header",$id);
        foreach($bc->result() as $dph){
            $sess_data['kd_penjualan'] = $dph->kd_penjualan;
            $this->session->set_userdata($sess_data);
        }

        $kode = explode("/",$_GET['kode']);
        if($kode[0]=="tambah")
        {
            $data = array(
                'rowid' => $kode[1],
                'qty'   => 0
            );
            $this->cart->update($data);
        }
        else if($kode[0]=="edit")
        {
            $data = array(
                'rowid' => $kode[1],
                'qty'   => 0
            );
            $this->cart->update($data);
            $hps['kd_penjualan'] = $kode[2];
            $hps['kd_barang'] = $kode[3];
            $this->model_app->deleteData("tbl_penjualan_detail",$hps);

            $key_barang['kd_barang'] = $hps['kd_barang'];
            $d_u['stok'] = $kode[4]+$kode[5];
            $this->model_app->updateData("tbl_barang",$d_u,$key_barang);
        }
        redirect('penjualan/pages_edit/'.$this->session->userdata('kd_penjualan'));
    }

    function hapus(){
        $hapus['kd_penjualan'] = $this->uri->segment(3);
        $q = $this->model_app->getSelectedData("tbl_penjualan_detail",$hapus);
        foreach($q->result() as $d){
            $d_u['stok'] = $this->model_app->getTambahStok($d->kd_barang,$d->qty);
            $key['kd_barang'] = $d->kd_barang;
            $this->model_app->updateData("tbl_barang",$d_u,$key);
        }
        $this->model_app->deleteData("tbl_penjualan_header",$hapus);
        $this->model_app->deleteData("tbl_penjualan_detail",$hapus);
        redirect('penjualan');
    }


//========== FUNCTION SELECT2 SERVER SIDE PROCESSING ==========
    public function getUsers(){
        $customer = $this->input->get('pelanggan');
        $query = $this->model_app->getUsers($customer);
        echo json_encode($query);
    }

    public function getBarang(){
        $barang = $this->input->get('barang');
        $query = $this->model_app->getBarang($barang);
        echo json_encode($query);
    }

    //========== KOMPLAIN PEMBELIAN ==========
    function return($id){
    $kd_penjualan = array('kd_penjualan' => $id);
    $data['title'] = 'Return Barang';
    $data['penjualan'] = $this->model_app->edit_data($kd_penjualan,'tbl_penjualan_header')->result();
    
    $this->load->view('element/v_header',$data);
    $this->load->view('user/v_komplain', array('error' => ' ' ));
    $this->load->view('element/v_footer');
    }

    //========== INSERT DATA KOMPLAIN ==========
    function komplain(){
        $id['kd_penjualan'] = $this->input->post('kd_penjualan');
        $kodepenjualan=$this->input->post('kd_penjualan');
        $data=array(
            'komplain'=>$this->input->post('komplain'),
            'status'=>$this->input->post('status'),
            'foto'=> $kodepenjualan.".jpg" ,
        );

        $config['upload_path']          = './assets/img/';
        $config['allowed_types']        = '*';
        $config['max_size']             = 1024;
        $config['max_width']            = 1024;
        $config['max_height']           = 768;
        $config['file_name']            =$kodepenjualan.".jpg";
        $config['overwrite']            = TRUE; 
        if (isset($_FILES['foto']['name'])) {
            if (0 < $_FILES['foto']['error']) {
                echo 'Error during file upload' . $_FILES['foto']['error'];
            } else {
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    if (!$this->upload->do_upload('foto')) {

                        echo $this->upload->display_errors();
                        echo 'Profile Failed upload';
                    } else { 
                        $this->model_app->updateData('tbl_penjualan_header',$data,$id);
                        redirect("penjualan");
                    }
            }
        } else {
            echo 'Please choose a file';
        } 
    }

}
