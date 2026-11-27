<?php
class Pengiriman extends CI_Controller{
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
            'title'=>'Pengiriman Barang',
            'active_pengiriman'=>'active',
            'data_penjualan'=>$this->model_app->getAllDataPenjualan(),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('ekspedisi/v_pengiriman');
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
            $row[] = currency_format($penjualan->total_harga);

            if($penjualan->status == "Menunggu"){
                $row[] = '<a href="'.site_url('pengiriman/dikirim/'.$penjualan->kd_penjualan).'" class="btn btn-danger btn-xs">'.$penjualan->status.'</a>';
            }elseif($penjualan->status == "Dikirim"){
                $row[] = '<button class="btn btn-warning btn-xs">'.$penjualan->status.'</button>';
            }elseif($penjualan->status == "Belum Ditangani"){
                $row[] = '<a href="'.site_url('pengiriman/dikirim/'.$penjualan->kd_penjualan).'" class="btn btn-danger btn-xs">'.$penjualan->status.'</a>';
            }else{
                $row[] = '<button class="btn btn-success btn-xs">'.$penjualan->status.'</button>';
            }
            
           if($penjualan->status == "Menunggu"){
             $row[] = '<a href="'.site_url('penjualan/detail_penjualan/'.$penjualan->kd_penjualan).'" class="btn btn-primary btn-xs"><i class="fa fa-eye"></i> View</a>';

            }elseif($penjualan->status == "Dikirim"){
                $row[] = '<a class="btn btn-primary btn-xs" href="'.site_url('penjualan/detail_penjualan/'.$penjualan->kd_penjualan).'"><i class="fa fa-eye"></i> View</a>
                <button class="btn btn-warning btn-xs"><i class="fa fa-truck"></i> Sudah Dikirim</button>
                ';

            }elseif($penjualan->status == "Belum Ditangani"){
                $row[] = '<a class="btn btn-primary btn-xs" href="'.site_url('penjualan/detail_penjualan/'.$penjualan->kd_penjualan).'"><i class="fa fa-eye"></i> View Beli</a>
                        <a href="'.site_url('penjualan/get_komplain/'.$penjualan->kd_penjualan).'" class="btn btn-warning btn-xs"><i class="fa fa-eye"></i> View Komplain</a>';
            }else{
                $row[] = '<a class="btn btn-primary btn-xs" href="'.site_url('penjualan/detail_penjualan/'.$penjualan->kd_penjualan).'"><i class="fa fa-eye"></i> View</a>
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

    //====== UPDATE STATUS MENJADI DIKIRIM ==========//

    function dikirim(){
        $id['kd_penjualan'] = $this->uri->segment(3);
        $data['status'] = 'Dikirim';
        $this->model_app->updateData('tbl_penjualan_header',$data,$id);
        redirect("pengiriman");
    }

    //====== UPDATE STATUS MENJADI DITERIMA ==========//

    function diterima(){
        $id['kd_penjualan'] = $this->uri->segment(3);
        $data['status'] = 'Diterima';
        $this->model_app->updateData('tbl_penjualan_header',$data,$id);
        redirect("penjualan");
    }
}
