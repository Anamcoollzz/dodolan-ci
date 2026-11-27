<?php
class Pegawai extends CI_Controller{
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
            'title'=>'Data Pegawai',
            'active_pegawai'=>'active',
            'kd_pegawai'=>$this->model_app->getKodePegawai(),
            'data_pegawai'=>$this->model_app->getAllData('tbl_pegawai'),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('admin/v_tab_master_pegawai', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }

//=========== SERVER SIDE PROCESSING DATATABLES ===============
    
    function get_ajax() {
        $list = $this->model_app->getttt_datatables();
        $data = array();
        $no = @$_POST['start'];
        foreach ($list as $pegawai) {
            $no++;
            $row = array();
            $row[] = $no.".";
            $row[] = $pegawai->kd_pegawai;
            $row[] = $pegawai->username;
            $row[] = $pegawai->nama;
            $row[] = $pegawai->level;
            
            $row[] = '<a href="'.site_url('pegawai/update/'.$pegawai->kd_pegawai).'" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i> Update</a>
                    <a href="'.site_url('pegawai/hapus_pegawai/'.$pegawai->kd_pegawai).'" onclick="return confirm(\'Yakin hapus data?\')"  class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</a>';
            $data[] = $row;
        }
        $output = array(
                    "draw" => @$_POST['draw'],
                    "recordsTotal" => $this->model_app->countttt_all(),
                    "recordsFiltered" => $this->model_app->countttt_filtered(),
                    "data" => $data,
                );
        // output to json format
        echo json_encode($output);
    }

//
//    ===================== INSERT =====================
    
    function tambah_pegawai(){
        $data=array(
            'kd_pegawai'=> $this->input->post('kd_pegawai'),
            'username'=>$this->input->post('username'),
            'password'=>$this->input->post('password'),
            'nama'=> $this->input->post('nama'),
            'level'=>$this->input->post('level'),
        );
        $this->model_app->insertData('tbl_pegawai',$data);
        redirect("pegawai");
    }


//    ======================== EDIT =======================

    function update($id){
    $kd_pegawai = array('kd_pegawai' => $id);
    $data['title'] = 'Edit Pegawai';
    $data['pegawai'] = $this->model_app->edit_data($kd_pegawai,'tbl_pegawai')->result();
    
    $this->load->view('element/v_header',$data);
    $this->load->view('pages/v_edit_pegawai', array('error' => ' ' ));
    $this->load->view('element/v_footer');
    }

    function edit_pegawai(){
        $id['kd_pegawai'] = $this->input->post('kd_pegawai');
        $data=array(
            'username'=>$this->input->post('username'),
            'password'=>$this->input->post('password'),
            'nama'=> $this->input->post('nama'),
            'level'=>$this->input->post('level'),
        );
        $this->model_app->updateData('tbl_pegawai',$data,$id);
        redirect("pegawai");
    }

//    ========================== DELETE =======================
    
    function hapus_pegawai(){
        $id['kd_pegawai'] = $this->uri->segment(3);
        $this->model_app->deleteData('tbl_pegawai',$id);
        redirect("pegawai");
    }
}


