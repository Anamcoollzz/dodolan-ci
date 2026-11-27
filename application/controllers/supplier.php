<?php
class Supplier extends CI_Controller{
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
            'title'=>'Data Supplier',
            'active_supplier'=>'active',
            'kd_supplier'=>$this->model_app->getKodeSupplier(),
            'data_supplier'=>$this->model_app->getAllData('tbl_supplier'),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('admin/v_supplier', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }

//=========== SERVER SIDE PROCESSING DATATABLES ===============
    
    function get_ajax() {
        $list = $this->model_app->gettt_datatables();
        $data = array();
        $no = @$_POST['start'];
        foreach ($list as $supplier) {
            $no++;
            $row = array();
            $row[] = $no.".";
            $row[] = $supplier->kd_supplier;
            $row[] = $supplier->nm_supplier;
            $row[] = $supplier->tgl_msk;
            
            $row[] = '<a href="'.site_url('supplier/update/'.$supplier->kd_supplier).'" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i> Update</a>
                    <a href="'.site_url('supplier/hapus_supplier/'.$supplier->kd_supplier).'" onclick="return confirm(\'Yakin hapus data?\')"  class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</a>';
            $data[] = $row;
        }
        $output = array(
                    "draw" => @$_POST['draw'],
                    "recordsTotal" => $this->model_app->counttt_all(),
                    "recordsFiltered" => $this->model_app->counttt_filtered(),
                    "data" => $data,
                );
        // output to json format
        echo json_encode($output);
    }

//    ===================== INSERT =====================

     function tambah_supplier(){
        $data=array(
            'kd_supplier'=> $this->input->post('kd_supplier'),
            'nm_supplier'=>$this->input->post('nm_supplier'),
            'tgl_msk'=>$this->input->post('tgl_msk'),
        );
        $this->model_app->insertData('tbl_supplier',$data);
        redirect("supplier");
    }


//    ======================== EDIT =======================
    
    function update($id){
    $kd_supplier = array('kd_supplier' => $id);
    $data['title'] = 'Edit Supplier';
    $data['supplier'] = $this->model_app->edit_data($kd_supplier,'tbl_supplier')->result();
    
    $this->load->view('element/v_header',$data);
    $this->load->view('pages/v_edit_supplier', array('error' => ' ' ));
    $this->load->view('element/v_footer');
    }

    function edit_supplier(){
        $id['kd_supplier'] = $this->input->post('kd_supplier');
        $data=array(
            'nm_supplier'=>$this->input->post('nm_supplier'),
            'tgl_msk'=>$this->input->post('tgl_msk'),
        );
        $this->model_app->updateData('tbl_supplier',$data,$id);
        redirect("supplier");
    }

//    ========================== DELETE =======================
    function hapus_supplier(){
        $id['kd_supplier'] = $this->uri->segment(3);
        $this->model_app->deleteData('tbl_supplier',$id);
        redirect("supplier");
    }
}


