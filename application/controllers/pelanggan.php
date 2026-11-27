<?php
class Pelanggan extends CI_Controller{
    function __construct(){
        parent::__construct();
        if($this->session->userdata('login_status') != TRUE ){
            $this->session->set_flashdata('notif','LOGIN GAGAL USERNAME ATAU PASSWORD ANDA SALAH !');
            redirect('');
        };
        $this->load->helper(array('form', 'url')); 
        $this->load->model('model_app');
        $this->load->helper('currency_format_helper');
    }

    function index(){
        $data=array(
            'title'=>'Data Pelanggan',
            'active_pelanggan'=>'active',
            'kd_pelanggan'=>$this->model_app->getKodePelanggan(),
            'data_pelanggan'=>$this->model_app->getAllData('tbl_pelanggan'),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('admin/v_tab_master_pelanggan', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }

//=========== SERVER SIDE PROCESSING DATATABLES ===============
    
    function get_ajax() {
        $list = $this->model_app->get_datatables();
        $data = array();
        $no = @$_POST['start'];
        foreach ($list as $pelanggan) {
            $no++;
            $row = array();
            $row[] = $no.".";
            $row[] = $pelanggan->kd_pelanggan;
            $row[] = $pelanggan->nm_pelanggan;
            $row[] = $pelanggan->alamat;
            $row[] = $pelanggan->email;
            
            $row[] = '<a href="'.site_url('pelanggan/update/'.$pelanggan->kd_pelanggan).'" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i> Update</a>
                    <a href="'.site_url('pelanggan/hapus_pelanggan/'.$pelanggan->kd_pelanggan).'" onclick="return confirm(\'Yakin hapus data?\')"  class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</a>';
            $data[] = $row;
        }
        $output = array(
                    "draw" => @$_POST['draw'],
                    "recordsTotal" => $this->model_app->count_all(),
                    "recordsFiltered" => $this->model_app->count_filtered(),
                    "data" => $data,
                );
        // output to json format
        echo json_encode($output);
    }

//
//    ===================== INSERT =====================
    
    function tambah_pelanggan(){
        $data=array(
            'kd_pelanggan'=> $this->input->post('kd_pelanggan'),
            'nm_pelanggan'=>$this->input->post('nm_pelanggan'),
            'alamat'=>$this->input->post('alamat'),
            'email'=>$this->input->post('email'),
        );
        $this->model_app->insertData('tbl_pelanggan',$data);
        redirect("pelanggan");
    }


//    ======================== EDIT =======================
    
    function update($id){
    $kd_pelanggan = array('kd_pelanggan' => $id);
    $data['title'] = 'Edit Pelanggan';
    $data['pelanggan'] = $this->model_app->edit_data($kd_pelanggan,'tbl_pelanggan')->result();
    
    $this->load->view('element/v_header',$data);
    $this->load->view('pages/v_edit_pelanggan', array('error' => ' ' ));
    $this->load->view('element/v_footer');
    }

    function edit_pelanggan(){
        $id['kd_pelanggan'] = $this->input->post('kd_pelanggan');
        $data=array(
            'nm_pelanggan'=>$this->input->post('nm_pelanggan'),
            'alamat'=>$this->input->post('alamat'),
            'email'=>$this->input->post('email'),
        );
        $this->model_app->updateData('tbl_pelanggan',$data,$id);
        redirect("pelanggan");
    }

//    ========================== DELETE =======================
    
    function hapus_pelanggan(){
        $id['kd_pelanggan'] = $this->uri->segment(3);
        $this->model_app->deleteData('tbl_pelanggan',$id);
        redirect("pelanggan");
    }
}


