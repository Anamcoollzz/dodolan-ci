<?php
class Barang extends CI_Controller{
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
            'title'=>'Data Barang',
            'active_barang'=>'active',
            'kd_barang'=>$this->model_app->getKodeBarang(),
            'data_barang'=>$this->model_app->getAllData('tbl_barang'),
        );
        $this->load->view('element/v_header',$data);
        $this->load->view('admin/v_tab_master_barang', array('error' => ' ' ));
        $this->load->view('element/v_footer');
    }


//=========== SERVER SIDE PROCESSING DATATABLES ===============
    function get_ajax() {
        $list = $this->model_app->gett_datatables();
        $data = array();
        $no = @$_POST['start'];
        foreach ($list as $barang) {
            $no++;
            $row = array();
            $row[] = $no.".";
            $row[] = $barang->foto != null ? '<img src="'.base_url('assets/img/'.$barang->foto).'" class="img" style="width:50px"; height="50px">' : null;
            $row[] = $barang->kd_barang;
            $row[] = $barang->nm_barang;
            $row[] = $barang->stok;
            $row[] = number_format($barang->harga);
            
            $row[] = '<a href="'.site_url('barang/update/'.$barang->kd_barang).'" class="btn btn-primary btn-xs"><i class="fa fa-pencil"></i> Update</a>
                    <a href="'.site_url('barang/hapus_barang/'.$barang->kd_barang).'" onclick="return confirm(\'Yakin hapus data?\')"  class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> Delete</a>';
            $data[] = $row;
        }
        $output = array(
                    "draw" => @$_POST['draw'],
                    "recordsTotal" => $this->model_app->countt_all(),
                    "recordsFiltered" => $this->model_app->countt_filtered(),
                    "data" => $data,
                );
        // output to json format
        echo json_encode($output);
    }

//
//    ===================== INSERT =====================
    function tambah_barang(){
        $kodebarang=$this->input->post('kd_barang');
        
        $data=array(
            'kd_barang'=>$kodebarang,
            'nm_barang'=>$this->input->post('nm_barang'),
            'stok'=>$this->input->post('stok'),
            'harga'=>$this->input->post('harga'),
            'desk'=>$this->input->post('desk'),
            'foto'=> $kodebarang.".jpg" ,
        );
        $config['upload_path']          = './assets/img/';
        $config['allowed_types']        = '*';
        $config['max_size']             = 1024;
        $config['max_width']            = 1024;
        $config['max_height']           = 768;
        $config['file_name']            =$kodebarang.".jpg";
        $config['overwrite']            = TRUE; 
        if (isset($_FILES['file']['name'])) {
            if (0 < $_FILES['file']['error']) {
                echo 'Error during file upload' . $_FILES['file']['error'];
            } else {
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    if (!$this->upload->do_upload('file')) {

                        echo $this->upload->display_errors();
                        echo 'Profile Failed upload';
                    } else { 
                        $this->model_app->insertData('tbl_barang',$data);
                        redirect("barang");
                    }
            }
        } else {
            echo 'Please choose a file';
        } 
    }


//    ======================== EDIT =======================

    function update($id){
    $kd_barang = array('kd_barang' => $id);
    $data['title'] = 'Edit Barang';
    $data['barang'] = $this->model_app->edit_data($kd_barang,'tbl_barang')->result();
    
    $this->load->view('element/v_header',$data);
    $this->load->view('pages/v_edit_barang', array('error' => ' ' ));
    $this->load->view('element/v_footer');
    }

    function edit_barang(){
        $id['kd_barang'] = $this->input->post('kd_barang');
        $kodebarang=$this->input->post('kd_barang');
        $data=array(
            'nm_barang'=>$this->input->post('nm_barang'),
            'stok'=>$this->input->post('stok'),
            'harga'=>$this->input->post('harga'),
            'desk'=>$this->input->post('desk'),
            'foto'=> $kodebarang.".jpg" ,
        );

        $config['upload_path']          = './assets/img/';
        $config['allowed_types']        = '*';
        $config['max_size']             = 1024;
        $config['max_width']            = 1024;
        $config['max_height']           = 768;
        $config['file_name']            =$kodebarang.".jpg";
        $config['overwrite']            = TRUE; 
        if (isset($_FILES['file']['name'])) {
            if (0 < $_FILES['file']['error']) {
                echo 'Error during file upload' . $_FILES['file']['error'];
            } else {
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    if (!$this->upload->do_upload('file')) {

                        echo $this->upload->display_errors();
                        echo 'Profile Failed upload';
                    } else { 
                        $this->model_app->updateData('tbl_barang',$data,$id);
                        redirect("barang");
                    }
            }
        } else {
            echo 'Please choose a file';
        } 
    }

//    ========================== DELETE =======================
    function hapus_barang(){
        $id['kd_barang'] = $this->uri->segment(3);
        $this->model_app->deleteData('tbl_barang',$id);
        redirect("barang");
    }
}


