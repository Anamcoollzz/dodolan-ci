<?php
class Laporan extends CI_Controller{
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
            'title'=>'Laporan Penjualan',
            'active_laporan'=>'active',
            'data_penjualan'=>$this->model_app->getAllDataPenjualan(),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('admin/v_laporan_penjualan');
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
                $row[] = '<button class="btn btn-warning btn-xs">'.$penjualan->status.'</button>';
            }else{
                $row[] = '<button class="btn btn-success btn-xs">'.$penjualan->status.'</button>';
            }
            
             $row[] = '<a href="'.site_url('penjualan/detail_penjualan/'.$penjualan->kd_penjualan).'" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> View</a>
                    <a target="_blank" href="'.site_url('cetak/print_penjualan/'.$penjualan->kd_penjualan).'"  class="btn btn-primary btn-xs"><i class="fa fa-print"></i> Print</a>';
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

    
}
