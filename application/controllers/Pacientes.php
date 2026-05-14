<?php
defined('BASEPATH') OR exit('no acceso al codigo');

class Pacientes extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Paciente_model');
        $this->load->library('form_validation');
    }

    //creando el  CRUD

    //READ
    public function index() {
        // Obtenemos los datos desde el modelo
        $data['pacientes'] = $this->Paciente_model->get_all();
        // Cargamos la vista pasando los datos
        $this->load->view('/pacientes/index', $data);
    }
    //CREATE - mostrar formulario
    public function crear(){
        $this->load->view('pacientes/form');
    }

    //CREATE - guarda en la bd
    public function guardar(){
        //validacion
        $this->form_validation->set_rules('nombre_completo','Nombre_completo','required');
        $this->form_validation->set_rules('diagnostico','Diagnóstico','required');
        $this->form_validation->set_rules('fecha_ingreso','Fecha de ingreso','required|date');

        if($this->form_validation->run() == FALSE){
            $this->load->view('pacientes/form');
        } else {
            $data = [
                'nombre_completo' => $this->input->post('nombre_completo'),
                'diagnostico' => $this->input->post('diagnostico'),
                'fecha_ingreso' => $this->input->post('fecha_ingreso'),
            ];
            $this->Paciente_model->crear($data);
            redirect('pacientes');
        }
        
        

    }
    public function editar($id){
        $data['paciente'] = $this->Paciente_model->get_by_id($id);
        $this->load->view('pacientes/form',$data);

    }
    public function actualizar($id){
        $this->form_validation->set_rules('nombre_completo','Nombre_completo','required');
        $this->form_validation->set_rules('diagnostico','Diagnóstico','required');
        $this->form_validation->set_rules('fecha_ingreso','Fecha de ingreso','required|date');

        if($this->form_validation->run() == FALSE){
            $data['pacientes'] = $this->Paciente_model->get_by_id($id);
            $this->load->view('pacientes/form',$data);
        } else {
            $data = [
                'nombre_completo' => $this->input->post('nombre_completo'),
                'diagnostico' => $this->input->post('diagnostico'),
                'fecha_ingreso' => $this->input->post('fecha_ingreso'),
            ];
            $this->Paciente_model->actualizar($id,$data);
            redirect('pacientes');
        }
    }
    //eliminar
    public function eliminar($id){
        $this->Paciente_model->eliminar($id);
        redirect('pacientes');
    }
}
?>