<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Font;

class Voice extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Voice_model', 'voice');
        is_logged_in();
    }

    // CALL REVIEW
    public function index()
    {
        check_access();
        $data['title'] = 'Summary of Voice Assesment';
        $data['user'] = $this->db->get_where('user', ['user_id' => $this->session->userdata['user_id']])->result_array();
        if (!$this->input->post()) {
            $startPeriod = date("Y-m-01", strtotime('-6 months'));
            $endPeriod = date("Y-m-01");
        } else {
            $startPeriod = date("Y-m-01", strtotime($this->input->post('selectSummaryVoiceStart')));
            $endPeriod = date("Y-m-01", strtotime($this->input->post('selectSummaryVoiceEnd')));
        }

        $data['voiceSummary'] = $this->voice->getVoiceSummaryResultByPeriod($startPeriod, $endPeriod);
        $data['voiceSummaryByAgent'] = $this->voice->getVoiceSummaryResultByAgent($startPeriod, $endPeriod);
        $data['voiceUnproperSummary'] = $this->voice->getUnproperSummaryByPeriod($startPeriod, $endPeriod);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('voice/voice-summary-new', $data);
        $this->load->view('templates/footer');
        // $this->load->view('templates/footer-voice');
    }

    public function prevsummary()
    {
        $data['title'] = 'Summary of Voice Assesment';
        $data['user'] = $this->db->get_where('user', ['user_id' => $this->session->userdata['user_id']])->result_array();
        if (!$this->input->post()) {
            $startPeriod = date("Y-m-01", strtotime('-6 months'));
            $endPeriod = date("Y-m-01");
        } else {
            $startPeriod = date("Y-m-01", strtotime($this->input->post('selectSummaryVoiceStart')));
            $endPeriod = date("Y-m-01", strtotime($this->input->post('selectSummaryVoiceEnd')));
        }

        $data['voiceSummaryByFindings'] = $this->voice->getVoiceSummaryByFindings($startPeriod, $endPeriod);
        $data['voiceSummaryByCategory'] = $this->voice->getVoiceSummaryByPeriod($startPeriod, $endPeriod);
        $data['voiceUnproperSummary'] = $this->voice->getUnproperVoiceSummaryByPeriod($startPeriod, $endPeriod);
        $data['voiceUnproperByAgent'] = $this->voice->getUnproperVoiceSummaryByAgent($startPeriod, $endPeriod);
        $data['voiceUnproperClearAgent'] = $this->voice->getUnproperVoiceSummaryClearAgent($startPeriod, $endPeriod);
        $data['voiceUnproperNotes'] = $this->voice->getUnproperVoiceSummaryNotes($startPeriod, $endPeriod);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('voice/voice-summary', $data);
        $this->load->view('templates/footer');
        // $this->load->view('templates/footer-voice');
    }

    public function detail()
    {
        check_access();
        $data['title'] = 'Details of Voice Assesment';
        $data['user'] = $this->db->get_where('user', ['user_id' => $this->session->userdata['user_id']])->result_array();
        if (!$this->input->post('voiceSummaryDateStart')) {
            $startPeriod = date("Y-m-01", strtotime('-1 months'));
            $endPeriod = date("Y-m-01");
        } else {
            $startPeriod = date("Y-m-01", strtotime($this->input->post('voiceSummaryDateStart')));
            $endPeriod = date("Y-m-01", strtotime($this->input->post('voiceSummaryDateEnd')));
        }
        $data['voiceAssesmentByPeriod'] = $this->voice->getDetailNewVoiceAssesmentByPeriod($startPeriod, $endPeriod);


        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('voice/voice-detail', $data);
        $this->load->view('templates/footer');
        // $this->load->view('templates/footer-voice');
    }

    public function byagent()
    {
        $data['title'] = 'Voice Assesment By Agent';

        $this->form_validation->set_rules('', 'voiceByAgentSelectAgent', 'required');
        if (!$this->input->post('voiceByAgentDateStart')) {
            $startPeriod = date("Y-m-01", strtotime('-1 months'));
            $endPeriod = date("Y-m-01");
            $agent = $this->session->userdata('user_id');
        } else {
            $startPeriod = date("Y-m-01", strtotime($this->input->post('voiceByAgentDateStart')));
            $endPeriod = date("Y-m-01", strtotime($this->input->post('voiceByAgentDateEnd')));
            $agent = $this->input->post('voiceByAgentSelectAgent');
        }

        $data['allAgent'] = $this->voice->getAllActiveAgent();
        $data['voiceSummaryByAgent'] = $this->voice->getSummaryNewVoiceAssesmentAgentByPeriod($startPeriod, $endPeriod, $agent);
        $data['voiceDetailByAgent'] = $this->voice->getDetailNewVoiceAssesmentAgentByPeriod($startPeriod, $endPeriod, $agent);
        $data['voiceUnproperListByAgent'] = $this->voice->getUnproperListByAgentByPeriod($startPeriod, $endPeriod, $agent);
        // getDetailVoiceAssesmentByAgentByPeriod

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('voice/voice-byagent', $data);
        $this->load->view('templates/footer');
        // $this->load->view('templates/footer-voice');
    }

    public function transition()
    {
        check_access();
        $data['title'] = 'Transition of Voice assesment';

        if (!$this->input->post()) {
            $startPeriod = date("Y-m-01", strtotime('-3 months'));
            $endPeriod = date("Y-m-01");
        } else {
            $startPeriod = date("Y-m-01", strtotime($this->input->post('selectTransitionVoiceStart')));
            $endPeriod = date("Y-m-01", strtotime($this->input->post('selectTransitionVoiceEnd')));
        }

        $data['transitionVoiceByPeriod'] = $this->voice->getTransitionVoiceByPeriod($startPeriod, $endPeriod);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('voice/voice-transition-new', $data);
        $this->load->view('templates/footer');
    }

    public function info()
    {
        $data['title'] = 'Voice assesment info';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('voice/voice-info', $data);
        $this->load->view('templates/footer');
    }

    public function survey()
    {
        check_access();
        $data['title'] = "Survey Agent's Voice";
        $data['user'] = $this->db->get_where('user', ['user_id' => $this->session->userdata['user_id']])->result_array();
        $data['allActiveAgent'] = $this->voice->getAllActiveAgent();

        $this->form_validation->set_rules('voiceSurveyFormPeriod', 'Period', 'required');
        $this->form_validation->set_rules('voiceSurveyFormAgent', 'Agent Name', 'required');
        // $this->form_validation->set_rules('voiceSurveyVoiceNumber', 'Voice Number', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/navbar', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('voice/voice-survey-new', $data);
            $this->load->view('templates/footer');
            // $this->load->view('templates/footer-voice');
        } else {
            // check voice file uploaded
            $voiceLink = NULL;
            $uploadVoiceNotif = ' (without voice file uploaded)';
            if ($_FILES['voiceSurveyFormVoiceFile']['error'] !== 4) {
                // check upload folder
                $yrs = date("Y", strtotime($this->input->post('voiceSurveyFormCallDate')));
                $mth = date("Y-m", strtotime($this->input->post('voiceSurveyFormCallDate')));
                if (!is_dir('./assets/voices/' . $yrs)) {
                    mkdir('./assets/voices/' . $yrs, 0777, TRUE);
                }
                if (!is_dir('./assets/voices/' . $yrs . '/' . $mth)) {
                    mkdir('./assets/voices/' . $yrs . '/' . $mth, 0777, TRUE);
                }
                $ext = '.' . explode('.', $_FILES['voiceSurveyFormVoiceFile']['name'])[1];

                $config['upload_path'] = './assets/voices/' . $yrs . '/' . $mth;
                $config['allowed_types'] = 'wav|mp3|aac';
                $config['max_size'] = 9128;
                $config['file_name'] = 'voice_' . strtolower($this->input->post('voiceSurveyFormAgent')) . '_' . $this->input->post('voiceSurveyFormPhone') . '_' . date("Ymd", strtotime($this->input->post('voiceSurveyFormCallDate'))) . $ext;
                $config['overwrite'] = true;
                $voiceLink = $yrs . '/' . $mth . '/' . $config['file_name'];

                $this->load->library('upload', $config);
                $this->upload->do_upload('voiceSurveyFormVoiceFile');
                $uploadVoiceNotif = ' - with Voice Record';
            }

            $newData = [
                'period' => date("Y-m-01", strtotime($this->input->post('voiceSurveyFormPeriod'))),
                'agent' => $this->input->post('voiceSurveyFormAgent'),
                'customer_phone' => $this->input->post('voiceSurveyFormPhone'),
                'survey_source' => $this->input->post('voiceSurveyTagSource'),
                'call_date' => date("Y-m-d", strtotime($this->input->post('voiceSurveyFormCallDate'))),
                'greeting' => $this->input->post('voiceSurveyFormGreeting'),
                'greeting_remark' => $this->input->post('voiceSurveyFormGreetingRemark') == '' ? NULL : $this->input->post('voiceSurveyFormGreetingRemark'),
                'smile_voice' => $this->input->post('voiceSurveyFormSmile'),
                'smile_voice_remark' => $this->input->post('voiceSurveyFormSmileRemark') == '' ? NULL : $this->input->post('voiceSurveyFormSmileRemark'),
                'accuracy' => $this->input->post('voiceSurveyFormAccuracy'),
                'accuracy_remark' => $this->input->post('voiceSurveyFormAccuracyRemark') == '' ? NULL : $this->input->post('voiceSurveyFormAccuracyRemark'),
                'closing' => $this->input->post('voiceSurveyFormClosing'),
                'closing_remark' => $this->input->post('voiceSurveyFormClosingRemark') == '' ? NULL : $this->input->post('voiceSurveyFormClosingRemark'),
                'voice_remark' => $this->input->post('voiceSurveyFormRemark') == '' ? NULL : $this->input->post('voiceSurveyFormRemark'),
                'voice_link' => $voiceLink,
                'survey_by' => $this->session->userdata('user_id'),
                'survey_at' => date("Y-m-d H:i:s")
            ];

            if ($this->voice->addNewSurveyData($newData) > 0) {
                $this->session->set_flashdata('message', 'Success!|success|Voice tapping saved' . $uploadVoiceNotif);
                redirect('voice/survey');
            }
        }
    }

    public function deleteVoiceById()
    {
        if (!$this->input->post('id')) {
            $id = $this->uri->segment(3);
        } else {
            $id = $this->input->post('id');
        }

        if ($this->voice->deleteVoiceById($id) > 0) {
            $this->session->set_flashdata('message', 'Deleted!|info|Voice tapping data deleted!');
            redirect('voice/detail');
        }
    }

    public function editVoice()
    {
        if (!$this->input->post('id')) {
            $id = $this->uri->segment(3);
        } else {
            $id = $this->input->post('id');
        }

        $data['voiceData'] = $this->db->get_where('voice_assesment_25f', ['id' => $id])->row_array();
        $data['voiceDataJson'] = json_encode($this->db->get_where('voice_assesment_25f', ['id' => $id])->row_array());
        $data['title'] = "Edit Assesment (Tapping)";
        $data['user'] = $this->db->get_where('user', ['user_id' => $this->session->userdata['user_id']])->result_array();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('voice/voice-edit-survey-new', $data);
        $this->load->view('templates/footer');
        // $this->load->view('templates/footer-voice');
    }

    public function performEditVoice()
    {
        $this->form_validation->set_rules('voiceSurveyFormPeriod', 'Period', 'required');
        $this->form_validation->set_rules('voiceSurveyFormAgent', 'Agent Name', 'required');

        // check voice file uploaded
        $voiceLink = NULL;
        $uploadVoiceNotif = ' (without voice file uploaded)';
        if ($_FILES['voiceSurveyEditVoiceFile']['error'] !== 4) {
            // check upload folder
            $yrs = date("Y", strtotime($this->input->post('voiceSurveyEditCallDate')));
            $mth = date("Y-m", strtotime($this->input->post('voiceSurveyEditCallDate')));
            if (!is_dir('./assets/voices/' . $yrs)) {
                mkdir('./assets/voices/' . $yrs, 0777, TRUE);
            }
            if (!is_dir('./assets/voices/' . $yrs . '/' . $mth)) {
                mkdir('./assets/voices/' . $yrs . '/' . $mth, 0777, TRUE);
            }
            $ext = '.' . explode('.', $_FILES['voiceSurveyEditVoiceFile']['name'])[1];

            $config['upload_path'] = './assets/voices/' . $yrs . '/' . $mth;
            $config['allowed_types'] = 'wav|mp3|aac';
            $config['max_size'] = 9128;
            $config['file_name'] = 'voice_' . strtolower($this->input->post('voiceSurveyEditAgent')) . '_' . $this->input->post('voiceSurveyEditPhone') . '_' . date("Ymd", strtotime($this->input->post('voiceSurveyEditCallDate'))) . $ext;
            $config['overwrite'] = true;
            $voiceLink = $yrs . '/' . $mth . '/' . $config['file_name'];

            $this->load->library('upload', $config);
            $this->upload->do_upload('voiceSurveyEditVoiceFile');
            $uploadVoiceNotif = ' - with Voice Record';
        } else {
            $voiceLink = $this->input->post('voiceSurveyEditVoiceLink');
        }

        $updateData = [
            'id' => $this->input->post('voiceSurveyEditId'),
            'period' => date("Y-m-01", strtotime($this->input->post('voiceSurveyEditPeriod'))),
            'agent' => $this->input->post('voiceSurveyEditAgent'),
            'customer_phone' => $this->input->post('voiceSurveyEditPhone'),
            'survey_source' => $this->input->post('voiceSurveyTagSource'),
            'call_date' => date("Y-m-d", strtotime($this->input->post('voiceSurveyEditCallDate'))),
            'greeting' => $this->input->post('voiceSurveyEditGreeting'),
            'greeting_remark' => $this->input->post('voiceSurveyEditGreetingRemark') == '' ? NULL : $this->input->post('voiceSurveyEditGreetingRemark'),
            'smile_voice' => $this->input->post('voiceSurveyEditSmile'),
            'smile_voice_remark' => $this->input->post('voiceSurveyEditSmileRemark') == '' ? NULL : $this->input->post('voiceSurveyEditSmileRemark'),
            'accuracy' => $this->input->post('voiceSurveyEditAccuracy'),
            'accuracy_remark' => $this->input->post('voiceSurveyEditAccuracyRemark') == '' ? NULL : $this->input->post('voiceSurveyEditAccuracyRemark'),
            'closing' => $this->input->post('voiceSurveyEditClosing'),
            'closing_remark' => $this->input->post('voiceSurveyEditClosingRemark') == '' ? NULL : $this->input->post('voiceSurveyEditClosingRemark'),
            'voice_remark' => $this->input->post('voiceSurveyEditRemark') == '' ? NULL : $this->input->post('voiceSurveyEditRemark'),
            'voice_link' => $voiceLink,
            'updated_by' => $this->session->userdata('user_id'),
            'updated_at' => date("Y-m-d H:i:s")
        ];

        if ($this->voice->performEditVoiceById($updateData)) {
            $this->session->set_flashdata('message', 'Updated!|success|Voice tapping data successly updated!');
            redirect('voice/detail');
        }
    }

    public function numberVoiceByAgentByPeriod()
    {
        $user_id = $this->input->post('user_id');
        $period = date("Y-m-01", strtotime($this->input->post('period')));
        $data = [
            'voiceNumber' => $this->voice->getNumberVoiceByAgentByPeriod($user_id, $period),
            'averageScore' => floatval($this->voice->getNewAverageScoreByAgentByPeriod($user_id, $period))
        ];
        echo json_encode($data);
    }

    private function _checkPoint($val)
    {
        if ($val == null) {
            return 0;
        } else {
            return $val;
        }
    }

    public function detailVoiceExportToExcel()
    {
        $startPeriod = date("Y-m-01", strtotime($this->uri->segment(3)));
        $endPeriod = date("Y-m-01", strtotime($this->uri->segment(4)));

        // Load plugin PHPExcel
        include APPPATH . 'third_party/PHPExcel/PHPExcel.php';

        // Load class PHPExcel
        $excel = new PHPExcel();

        // Settingan awal file excel
        $excel->getProperties()->setCreator('Quality Assurance')->setLastModifiedBy('Quality Assurance')->setTitle("Detail of Voice Assesment")->setSubject("Voice Assesment")->setDescription("Detail of Voice Assesment by Period")->setKeywords("Detail of Voice Assesment");

        // Buat sebuah variabel untuk menampung pengaturan style dari header tabel
        $style_col = array(
            'font' => array('bold' => true), // Set font jadi bold

            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Set text jadi ditengah secara horizontal (center)
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
            ),
            'borders' => array(
                'top' => array('style' => PHPExcel_Style_Border::BORDER_THIN), // Set border top dengan garis tipis
                'right' => array('style' => PHPExcel_Style_Border::BORDER_THIN), // Set border right dengan garis tipis
                'bottom' => array('style' => PHPExcel_Style_Border::BORDER_THIN), // Set border bottom dengan garis tipis
                'left' => array('style' => PHPExcel_Style_Border::BORDER_THIN) // Set border left dengan garis tipis
            )
        );

        // Buat sebuah variabel untuk menampung pengaturan style dari isi tabel
        $style_data_left = array(
            'alignment' => array(
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Set text jadi di tengah secara vertical (middle)
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT, // Set text jadi di tengah secara vertical (middle)
            ),
            'borders' => array(
                'top' => array('style' => PHPExcel_Style_Border::BORDER_THIN), // Set border top dengan garis tipis
                'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),  // Set border right dengan garis tipis
                'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), // Set border bottom dengan garis tipis
                'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN) // Set border left dengan garis tipis 
            )
        );

        $style_data_center = array(
            'alignment' => array(
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Set text jadi di tengah secara vertical (middle)
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Set text jadi di tengah secara vertical (middle)
            ),
            'borders' => array(
                'top' => array('style' => PHPExcel_Style_Border::BORDER_THIN), // Set border top dengan garis tipis
                'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),  // Set border right dengan garis tipis
                'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), // Set border bottom dengan garis tipis
                'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN) // Set border left dengan garis tipis 
            )
        );

        $excel->setActiveSheetIndex(0)->setCellValue('A1', "DETAIL OF VOICE ASSESMENT PERIOD: " . strtoupper(date("F Y", strtotime($startPeriod))) . " TO " . strtoupper(date("F Y", strtotime($endPeriod)))); // Set kolom A1 dengan tulisan "RESULT OF ELEARNING"
        $excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(TRUE); // Set bold kolom A1
        $excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(14); // Set font size 15 untuk kolom A1
        // $excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER); // Set text center untuk kolom A1

        // Header 1 tabel nya pada baris ke-3
        $excel->setActiveSheetIndex(0)->setCellValue('A3', "No");
        $excel->getActiveSheet()->mergeCells('A3:A4');
        $excel->setActiveSheetIndex(0)->setCellValue('B3', "Period");
        $excel->getActiveSheet()->mergeCells('B3:B4');
        $excel->setActiveSheetIndex(0)->setCellValue('C3', "Agent");
        $excel->getActiveSheet()->mergeCells('C3:C4');
        $excel->setActiveSheetIndex(0)->setCellValue('D3', "Cust. Phone");
        $excel->getActiveSheet()->mergeCells('D3:D4');
        $excel->setActiveSheetIndex(0)->setCellValue('E3', "Call date");
        $excel->getActiveSheet()->mergeCells('E3:E4');
        $excel->setActiveSheetIndex(0)->setCellValue('F3', "Greeting");
        $excel->getActiveSheet()->mergeCells('F3:G3');
        $excel->setActiveSheetIndex(0)->setCellValue('H3', "Smile Voice");
        $excel->getActiveSheet()->mergeCells('H3:I3');
        $excel->setActiveSheetIndex(0)->setCellValue('J3', "Accuracy");
        $excel->getActiveSheet()->mergeCells('J3:K3');
        $excel->setActiveSheetIndex(0)->setCellValue('L3', "Closing");
        $excel->getActiveSheet()->mergeCells('L3:M3');
        $excel->setActiveSheetIndex(0)->setCellValue('N3', "Score");
        $excel->getActiveSheet()->mergeCells('N3:N4');
        $excel->setActiveSheetIndex(0)->setCellValue('O3', "Remark");
        $excel->getActiveSheet()->mergeCells('O3:O4');

        // Header 2 tabel nya pada baris ke-4
        $excel->setActiveSheetIndex(0)->setCellValue('F4', "Score");
        $excel->setActiveSheetIndex(0)->setCellValue('G4', "Remark");
        $excel->setActiveSheetIndex(0)->setCellValue('H4', "Score");
        $excel->setActiveSheetIndex(0)->setCellValue('I4', "Remark");
        $excel->setActiveSheetIndex(0)->setCellValue('J4', "Score");
        $excel->setActiveSheetIndex(0)->setCellValue('K4', "Remark");
        $excel->setActiveSheetIndex(0)->setCellValue('L4', "Score");
        $excel->setActiveSheetIndex(0)->setCellValue('M4', "Remark");

        // Apply style header yang telah kita buat tadi ke masing-masing kolom header
        $excel->getActiveSheet()->getStyle('A3:A4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('B3:B4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('C3:c4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('D3:D4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('E3:F3')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('G3:K3')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('L3:O3')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('E4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('F4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('G4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('H4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('I4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('J4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('K4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('L4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('M4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('N4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('O4')->applyFromArray($style_col);

        // Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya        
        $voiceDetail = $this->voice->getDetailNewVoiceAssesmentByPeriod($startPeriod, $endPeriod);
        $no = 1;
        $numrow = 5;
        foreach ($voiceDetail as $vd) { // Lakukan looping pada variabel siswa
            $excel->setActiveSheetIndex(0)->setCellValue('A' . $numrow, $no);
            $excel->setActiveSheetIndex(0)->setCellValue('B' . $numrow, date("M Y", strtotime($vd['period'])));
            $excel->setActiveSheetIndex(0)->setCellValue('C' . $numrow, $vd['agent']);
            $excel->setActiveSheetIndex(0)->setCellValue('D' . $numrow, $vd['customer_phone']);
            $excel->setActiveSheetIndex(0)->setCellValue('E' . $numrow, date("d-M-y", strtotime($vd['call_date'])));
            $excel->setActiveSheetIndex(0)->setCellValue('F' . $numrow, $vd['greeting']);
            $excel->setActiveSheetIndex(0)->setCellValue('G' . $numrow, $vd['greeting_remark']);
            $excel->setActiveSheetIndex(0)->setCellValue('H' . $numrow, $vd['smile_voice']);
            $excel->setActiveSheetIndex(0)->setCellValue('I' . $numrow, $vd['smile_voice_remark']);
            $excel->setActiveSheetIndex(0)->setCellValue('J' . $numrow, $vd['accuracy']);
            $excel->setActiveSheetIndex(0)->setCellValue('K' . $numrow, $vd['accuracy_remark']);
            $excel->setActiveSheetIndex(0)->setCellValue('L' . $numrow, $vd['closing']);
            $excel->setActiveSheetIndex(0)->setCellValue('M' . $numrow, $vd['closing_remark']);
            $excel->setActiveSheetIndex(0)->setCellValue('N' . $numrow, ($vd['greeting'] + $vd['smile_voice'] + $vd['accuracy'] + $vd['closing']));
            $excel->setActiveSheetIndex(0)->setCellValue('O' . $numrow, $vd['voice_remark']);

            // Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
            $excel->getActiveSheet()->getStyle('A' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('B' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('C' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('D' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('E' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('F' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('G' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('H' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('I' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('J' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('K' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('L' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('M' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('N' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('O' . $numrow)->applyFromArray($style_data_center);
            $no++; // Tambah 1 setiap kali looping
            $numrow++; // Tambah 1 setiap kali looping    
        }

        // Set width kolom
        $excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('C')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('F')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('L')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('N')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('O')->setWidth(55);

        // Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
        $excel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(-1);
        // Set orientasi kertas jadi LANDSCAPE
        $excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
        // Set judul file excel nya
        $excel->getActiveSheet(0)->setTitle("Detail of Voice Assesment");
        $excel->setActiveSheetIndex(0);
        // Proses file excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Detail of Voice Assesment.xlsx"'); // Set nama file excel nya
        header('Cache-Control: max-age=0');
        $write = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $write->save('php://output');
    }

    public function summaryVoiceToExcel()
    {
        $startPeriod = date("Y-m-01", strtotime($this->uri->segment(3)));
        $endPeriod = date("Y-m-01", strtotime($this->uri->segment(4)));

        // Load plugin PHPExcel
        include APPPATH . 'third_party/PHPExcel/PHPExcel.php';

        // Load class PHPExcel
        $excel = new PHPExcel();

        // Settingan awal file excel
        $excel->getProperties()->setCreator('Quality Assurance')->setLastModifiedBy('Quality Assurance')->setTitle("Detail of Voice Assesment")->setSubject("Voice Assesment")->setDescription("Detail of Voice Assesment by Period")->setKeywords("Detail of Voice Assesment");

        // Buat sebuah variabel untuk menampung pengaturan style dari header tabel
        $style_col = array(
            'font' => array('bold' => true), // Set font jadi bold

            'alignment' => array(
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Set text jadi ditengah secara horizontal (center)
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER // Set text jadi di tengah secara vertical (middle)
            ),
            'borders' => array(
                'top' => array('style' => PHPExcel_Style_Border::BORDER_THIN), // Set border top dengan garis tipis
                'right' => array('style' => PHPExcel_Style_Border::BORDER_THIN), // Set border right dengan garis tipis
                'bottom' => array('style' => PHPExcel_Style_Border::BORDER_THIN), // Set border bottom dengan garis tipis
                'left' => array('style' => PHPExcel_Style_Border::BORDER_THIN) // Set border left dengan garis tipis
            )
        );

        // Buat sebuah variabel untuk menampung pengaturan style dari isi tabel
        $style_data_left = array(
            'alignment' => array(
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Set text jadi di tengah secara vertical (middle)
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT, // Set text jadi di tengah secara vertical (middle)
            ),
            'borders' => array(
                'top' => array('style' => PHPExcel_Style_Border::BORDER_THIN), // Set border top dengan garis tipis
                'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),  // Set border right dengan garis tipis
                'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), // Set border bottom dengan garis tipis
                'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN) // Set border left dengan garis tipis 
            )
        );

        $style_data_center = array(
            'alignment' => array(
                'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, // Set text jadi di tengah secara vertical (middle)
                'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, // Set text jadi di tengah secara vertical (middle)
            ),
            'borders' => array(
                'top' => array('style' => PHPExcel_Style_Border::BORDER_THIN), // Set border top dengan garis tipis
                'right' => array('style'  => PHPExcel_Style_Border::BORDER_THIN),  // Set border right dengan garis tipis
                'bottom' => array('style'  => PHPExcel_Style_Border::BORDER_THIN), // Set border bottom dengan garis tipis
                'left' => array('style'  => PHPExcel_Style_Border::BORDER_THIN) // Set border left dengan garis tipis 
            )
        );

        $excel->setActiveSheetIndex(0)->setCellValue('A1', "SUMMARY OF VOICE ASSESMENT PERIOD: " . strtoupper(date("F Y", strtotime($startPeriod))) . " TO " . strtoupper(date("F Y", strtotime($endPeriod)))); // Set kolom A1 dengan tulisan "RESULT OF ELEARNING"
        $excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(TRUE); // Set bold kolom A1
        $excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(14); // Set font size 15 untuk kolom A1
        // $excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER); // Set text center untuk kolom A1


        // Table 1 Overall Voice Assessment Summary
        $excel->setActiveSheetIndex(0)->setCellValue('A3', "A. OVERALL SUMMARY");
        $excel->setActiveSheetIndex(0)->setCellValue('A5', "No");
        $excel->getActiveSheet()->mergeCells('A5:A6');
        $excel->setActiveSheetIndex(0)->setCellValue('B5', "Item");
        $excel->getActiveSheet()->mergeCells('B5:B6');
        $excel->setActiveSheetIndex(0)->setCellValue('C5', "Assessment");
        $excel->getActiveSheet()->mergeCells('C5:C6');
        $excel->setActiveSheetIndex(0)->setCellValue('D5', "Result");
        $excel->getActiveSheet()->mergeCells('D5:G5');
        $excel->setActiveSheetIndex(0)->setCellValue('D6', "Good");
        $excel->setActiveSheetIndex(0)->setCellValue('E6', "Need improve");
        $excel->setActiveSheetIndex(0)->setCellValue('F6', "Less");
        $excel->setActiveSheetIndex(0)->setCellValue('G6', "Bad");
        $excel->setActiveSheetIndex(0)->setCellValue('H5', "Voice Qty");
        $excel->getActiveSheet()->mergeCells('H5:H6');

        $summaryVoiceOverall = $this->voice->getVoiceSummaryResultByPeriod($startPeriod, $endPeriod);

        $summaryVoiceByAgent = $this->voice->getVoiceSummaryResultByAgent($startPeriod, $endPeriod);

        // var_dump($summaryVoiceOverall);die;

        // Header 2 tabel nya pada baris ke-4
        $excel->setActiveSheetIndex(0)->setCellValue('F4', "Score");
        $excel->setActiveSheetIndex(0)->setCellValue('G4', "Remark");
        $excel->setActiveSheetIndex(0)->setCellValue('H4', "Score");
        $excel->setActiveSheetIndex(0)->setCellValue('I4', "Remark");
        $excel->setActiveSheetIndex(0)->setCellValue('J4', "Score");
        $excel->setActiveSheetIndex(0)->setCellValue('K4', "Remark");
        $excel->setActiveSheetIndex(0)->setCellValue('L4', "Score");
        $excel->setActiveSheetIndex(0)->setCellValue('M4', "Remark");

        // Apply style header yang telah kita buat tadi ke masing-masing kolom header
        $excel->getActiveSheet()->getStyle('A3:A4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('B3:B4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('C3:c4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('D3:D4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('E3:F3')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('G3:K3')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('L3:O3')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('E4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('F4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('G4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('H4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('I4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('J4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('K4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('L4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('M4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('N4')->applyFromArray($style_col);
        $excel->getActiveSheet()->getStyle('O4')->applyFromArray($style_col);

        // Panggil function view yang ada di SiswaModel untuk menampilkan semua data siswanya        
        $voiceDetail = $this->voice->getDetailNewVoiceAssesmentByPeriod($startPeriod, $endPeriod);
        $no = 1;
        $numrow = 5;
        foreach ($voiceDetail as $vd) { // Lakukan looping pada variabel siswa
            $excel->setActiveSheetIndex(0)->setCellValue('A' . $numrow, $no);
            $excel->setActiveSheetIndex(0)->setCellValue('B' . $numrow, date("M Y", strtotime($vd['period'])));
            $excel->setActiveSheetIndex(0)->setCellValue('C' . $numrow, $vd['agent']);
            $excel->setActiveSheetIndex(0)->setCellValue('D' . $numrow, $vd['customer_phone']);
            $excel->setActiveSheetIndex(0)->setCellValue('E' . $numrow, date("d-M-y", strtotime($vd['call_date'])));
            $excel->setActiveSheetIndex(0)->setCellValue('F' . $numrow, $vd['greeting']);
            $excel->setActiveSheetIndex(0)->setCellValue('G' . $numrow, $vd['greeting_remark']);
            $excel->setActiveSheetIndex(0)->setCellValue('H' . $numrow, $vd['smile_voice']);
            $excel->setActiveSheetIndex(0)->setCellValue('I' . $numrow, $vd['smile_voice_remark']);
            $excel->setActiveSheetIndex(0)->setCellValue('J' . $numrow, $vd['accuracy']);
            $excel->setActiveSheetIndex(0)->setCellValue('K' . $numrow, $vd['accuracy_remark']);
            $excel->setActiveSheetIndex(0)->setCellValue('L' . $numrow, $vd['closing']);
            $excel->setActiveSheetIndex(0)->setCellValue('M' . $numrow, $vd['closing_remark']);
            $excel->setActiveSheetIndex(0)->setCellValue('N' . $numrow, ($vd['greeting'] + $vd['smile_voice'] + $vd['accuracy'] + $vd['closing']));
            $excel->setActiveSheetIndex(0)->setCellValue('O' . $numrow, $vd['voice_remark']);

            // Apply style row yang telah kita buat tadi ke masing-masing baris (isi tabel)
            $excel->getActiveSheet()->getStyle('A' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('B' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('C' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('D' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('E' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('F' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('G' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('H' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('I' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('J' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('K' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('L' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('M' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('N' . $numrow)->applyFromArray($style_data_center);
            $excel->getActiveSheet()->getStyle('O' . $numrow)->applyFromArray($style_data_center);
            $no++; // Tambah 1 setiap kali looping
            $numrow++; // Tambah 1 setiap kali looping    
        }

        // Set width kolom
        $excel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('C')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
        $excel->getActiveSheet()->getColumnDimension('E')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('F')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('H')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('I')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('J')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('K')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('L')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('M')->setWidth(15);
        $excel->getActiveSheet()->getColumnDimension('N')->setWidth(10);
        $excel->getActiveSheet()->getColumnDimension('O')->setWidth(55);

        // Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)
        $excel->getActiveSheet()->getDefaultRowDimension()->setRowHeight(-1);
        // Set orientasi kertas jadi LANDSCAPE
        $excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
        // Set judul file excel nya
        $excel->getActiveSheet(0)->setTitle("Detail of Voice Assesment");
        $excel->setActiveSheetIndex(0);
        // Proses file excel
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Detail of Voice Assesment.xlsx"'); // Set nama file excel nya
        header('Cache-Control: max-age=0');
        $write = PHPExcel_IOFactory::createWriter($excel, 'Excel2007');
        $write->save('php://output');
    }

    // WA REVIEW
    // WA Review Summary
    public function wareviewsummary()
    {
        check_access();
        $data['title'] = 'Summary of WA Review';

        if(!$this->input->post('wareviewSummaryDateStart') && !$this->input->post('wareviewSummaryDateEnd')) {
            $data['startPeriod'] = date("Y-m-01");
            $data['endPeriod'] = date("Y-m-d");
        } else {
            $data['startPeriod'] = $this->input->post('wareviewSummaryDateStart');
            $data['endPeriod'] = $this->input->post('wareviewSummaryDateEnd');
        }

        $data['scoreList'] = array_column($this->voice->getWaReviewScorelist(), 'score', 'level');
        $data['wareviewSummaryAllTotal'] = $this->voice->getWaSummaryByPeriod($data['startPeriod'], $data['endPeriod'])[0];
        $data['wareviewSummaryAllByPeriod'] = $this->voice->getWaSummaryByPeriodByAgent($data['startPeriod'], $data['endPeriod'], NULL, 'agent', 'avg_total', 'DESC');
        $data['wareviewSummaryAllTransition'] = $this->voice->getWaSummaryByPeriodByAgent($data['startPeriod'], $data['endPeriod'], NULL, 'period', 'period', 'ASC');
        $data['wareviewUnproperAll'] = $this->voice->getWaUnproperByPeriodByAgent($data['startPeriod'], $data['endPeriod']);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('voice/wa-review-summary', $data);
        $this->load->view('templates/footer');
    }


    // detail list hasil review WA
    public function wareviewlist()
    {
        check_access();
        $data['title'] = 'WA Reply Review List';

        if(!$this->input->post('waReviewAllStartPeriod') && !$this->input->post('waReviewAllEndPeriod')) {
            $data['startPeriod'] = date("Y-m-01");
            $data['endPeriod'] = date("Y-m-d");
        } else {
            $data['startPeriod'] = $this->input->post('waReviewAllStartPeriod');
            $data['endPeriod'] = $this->input->post('waReviewAllEndPeriod');
        }

        $data['scoreList'] = array_column($this->voice->getWaReviewScorelist(), 'score', 'level');
        $data['waReviewList'] = $this->voice->getWaReviewByPeriodByAgent($data['startPeriod'], $data['endPeriod']);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('voice/wa-review-list', $data);
        $this->load->view('templates/footer');
    }

    // WA Review By Agent
    public function wareviewbyagent()
    {
        check_access();
        $data['title'] = 'Summary of WA Review';

         if (!$this->input->post('wareviewByAgentDateStart')) {
            $data['startPeriod'] = date("Y-m-01", strtotime('-1 months'));
            $data['endPeriod'] = date("Y-m-d");
            $data['agent'] = $this->session->userdata('user_id');
        } else {
            $data['startPeriod'] = date("Y-m-01", strtotime($this->input->post('wareviewByAgentDateStart')));
            $data['endPeriod'] = date("Y-m-d", strtotime($this->input->post('wareviewByAgentDateEnd')));
            $data['agent'] = $this->input->post('wareviewByAgentSelectAgent');
        }

        $data['allAgent'] = $this->voice->getAllActiveAgent();
        $data['scoreList'] = array_column($this->voice->getWaReviewScorelist(), 'score', 'level');
        $data['wareviewListByAgent'] = $this->voice->getWaReviewByPeriodByAgent($data['startPeriod'], $data['endPeriod'], $data['agent']);
        $data['wareviewSummaryByAgent'] = $this->voice->getWaSummaryByPeriodByAgent($data['startPeriod'], $data['endPeriod'], $data['agent'], 'period', 'period', 'ASC');
        $data['wareviewUnproperByAgent'] = $this->voice->getWaUnproperByPeriodByAgent($data['startPeriod'], $data['endPeriod'], $data['agent']);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('voice/wa-review-byagent', $data);
        $this->load->view('templates/footer');
    }

    // Export to Excel
    private function _output_excel_xml($filename, $sheetName, array $headers, array $rows, array $numericCols = [])
    {
        if (ob_get_level()) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $esc = function ($v) {
            return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
        };

        $safeSheet = substr(preg_replace('/[\\\\\/\?\*\[\]:]/', '', $sheetName), 0, 31);

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        ?>
        <Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
                  xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">
            <Styles>
                <Style ss:ID="Header">
                    <Font ss:Bold="1" ss:Color="#FFFFFF"/>
                    <Interior ss:Color="#2F5597" ss:Pattern="Solid"/>
                    <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
                </Style>
                <Style ss:ID="Num"><NumberFormat ss:Format="0.00"/></Style>
                <Style ss:ID="Int"><NumberFormat ss:Format="0"/></Style>
            </Styles>
            <Worksheet ss:Name="<?= $esc($safeSheet) ?>">
                <Table>
                    <Row>
                        <?php foreach ($headers as $h): ?>
                            <Cell ss:StyleID="Header"><Data ss:Type="String"><?= $esc($h) ?></Data></Cell>
                        <?php endforeach; ?>
                    </Row>
                    <?php foreach ($rows as $r): ?>
                        <Row>
                            <?php foreach (array_values($r) as $idx => $val): ?>
                                <?php
                                $mode = $numericCols[$idx] ?? null;
                                if ($mode === 'int') {
                                    echo '<Cell ss:StyleID="Int"><Data ss:Type="Number">' . (int) $val . '</Data></Cell>';
                                } elseif ($mode === 'num') {
                                    echo '<Cell ss:StyleID="Num"><Data ss:Type="Number">' . (float) $val . '</Data></Cell>';
                                } else {
                                    echo '<Cell><Data ss:Type="String">' . $esc($val) . '</Data></Cell>';
                                }
                                ?>
                            <?php endforeach; ?>
                        </Row>
                    <?php endforeach; ?>
                </Table>
            </Worksheet>
        </Workbook>
        <?php
        exit;
    }

    private function _output_xlsx($filename, $sheetTitle, array $headers, array $rows, array $numericCols = [])
    {
        if (ob_get_level()) {
            ob_end_clean();
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(substr(preg_replace('/[\\\\\/\?\*\[\]:]/', '', $sheetTitle), 0, 31));

        // Header
        foreach ($headers as $colIdx => $heading) {
            $sheet->setCellValueByColumnAndRow($colIdx + 1, 1, $heading);
        }

        // Data
        $rowNum = 2;
        foreach ($rows as $row) {
            foreach (array_values($row) as $colIdx => $val) {
                $mode = $numericCols[$colIdx] ?? null;
                if ($mode === 'int') {
                    $sheet->setCellValueByColumnAndRow($colIdx + 1, $rowNum, (int) $val);
                } elseif ($mode === 'num') {
                    $sheet->setCellValueByColumnAndRow($colIdx + 1, $rowNum, (float) $val);
                } else {
                    $sheet->setCellValueByColumnAndRow($colIdx + 1, $rowNum, (string) $val);
                }
            }
            $rowNum++;
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);
        exit;
    }

    // 1. Export Summary By Agent
    public function export_wa_summary_agent()
    {
        check_access();

        $startPeriod = $this->input->post('wareviewSummaryDateStart') ?: date('Y-m-01');
        $endPeriod   = $this->input->post('wareviewSummaryDateEnd') ?: date('Y-m-d');

        $data = $this->voice->getWaSummaryByPeriodByAgent($startPeriod, $endPeriod, NULL, 'agent', 'avg_total', 'DESC');

        $headers = ['#', 'Agent', 'Qty', 'Avg Response', 'Avg Accuracy', 'Avg Wording', 'Avg Total'];
        $rows    = [];
        $no      = 1;

        foreach ($data as $row) {
            $rows[] = [
                $no++,
                $row['agent'] ?? '',
                $row['qty'] ?? 0,
                $row['avg_score_response'] ?? 0,
                $row['avg_score_accuracy'] ?? 0,
                $row['avg_score_wording'] ?? 0,
                $row['avg_total'] ?? 0,
            ];
        }

        $filename = "wa_summary_agent_{$startPeriod}_to_{$endPeriod}.xls";
        $this->_output_xlsx($filename, 'Summary By Agent', $headers, $rows, [
            0 => 'int', 2 => 'int', 3 => 'num', 4 => 'num', 5 => 'num', 6 => 'num'
        ]);
    }

    // 2. Export Detail Data (dari no. 1)
    public function export_wa_detail_agent()
    {
        check_access();

        $startPeriod = $this->input->post('wareviewSummaryDateStart') ?: date('Y-m-01');
        $endPeriod   = $this->input->post('wareviewSummaryDateEnd') ?: date('Y-m-d');

        $data = $this->voice->getWaDetailByPeriodByAgent($startPeriod, $endPeriod, NULL);

        $headers = [
            '#', 'Period', 'Agent', 'Datetime', 'Customer Phone', 'System Code',
            'Response', 'Response Remark', 'Accuracy', 'Accuracy Remark',
            'Wording', 'Wording Remark', 'Total Score', 'Remark'
        ];
        $rows = [];
        $no   = 1;

        foreach ($data as $row) {
            $resp  = (float) ($row['score_response'] ?? 0);
            $acc   = (float) ($row['score_accuracy'] ?? 0);
            $word  = (float) ($row['score_wording'] ?? 0);
            $total = $resp + $acc + $word;

            $rows[] = [
                $no++,
                $row['period'] ?? '',
                $row['agent'] ?? '',
                $row['datetime'] ?? '',
                $row['customer_phone'] ?? '',
                $row['system_code'] ?? '',
                $resp,
                $row['response_remark'] ?? '',
                $acc,
                $row['accuracy_remark'] ?? '',
                $word,
                $row['wording_remark'] ?? '',
                $total,
                $row['remark'] ?? '',
            ];
        }

        $filename = "wa_detail_agent_{$startPeriod}_to_{$endPeriod}.xls";
        $this->_output_xlsx($filename, 'Detail Data', $headers, $rows, [
            0 => 'int', 6 => 'num', 8 => 'num', 10 => 'num', 12 => 'num'
        ]);
    }

    // 3. Export Detail Not Good Findings
    public function export_wa_unproper_agent()
    {
        check_access();

        $startPeriod = $this->input->post('wareviewSummaryDateStart') ?: date('Y-m-01');
        $endPeriod   = $this->input->post('wareviewSummaryDateEnd') ?: date('Y-m-d');

        $scoreList = array_column($this->voice->getWaReviewScorelist(), 'score', 'level');
        $maxScore  = max(1, ((int) ($scoreList['high'] ?? 5)) * 3);

        $data = $this->voice->getWaUnproperByPeriodByAgent($startPeriod, $endPeriod, NULL);

        $headers = [
            '#', 'Period', 'Agent', 'Datetime', 'Customer Phone', 'System Code',
            'Response', 'Response Remark', 'Accuracy', 'Accuracy Remark',
            'Wording', 'Wording Remark', 'Score (%)', 'Remark'
        ];
        $rows = [];
        $no   = 1;

        foreach ($data as $row) {
            $resp = (float) ($row['score_response'] ?? 0);
            $acc  = (float) ($row['score_accuracy'] ?? 0);
            $word = (float) ($row['score_wording'] ?? 0);
            $pct  = (($resp + $acc + $word) / $maxScore) * 100;

            $rows[] = [
                $no++,
                $row['period'] ?? '',
                $row['agent'] ?? '',
                $row['datetime'] ?? '',
                $row['customer_phone'] ?? '',
                $row['system_code'] ?? '',
                $resp,
                $row['response_remark'] ?? '',
                $acc,
                $row['accuracy_remark'] ?? '',
                $word,
                $row['wording_remark'] ?? '',
                round($pct, 1),
                $row['remark'] ?? '',
            ];
        }

        $filename = "wa_not_good_findings_{$startPeriod}_to_{$endPeriod}.xls";
        $this->_output_xlsx($filename, 'Not Good Findings', $headers, $rows, [
            0 => 'int', 6 => 'num', 8 => 'num', 10 => 'num', 12 => 'num'
        ]);
    }

    // isi form review balasan WA
    public function wareviewform()
    {
        check_access();
        $data['title'] = 'Filling WA Review';

        $data['allActiveAgent'] = $this->voice->getAllActiveAgent();
        $data['scoreList'] = array_column($this->voice->getWaReviewScorelist(), 'score', 'level');

        $this->form_validation->set_rules('waReviewSurveyPeriod', 'Period', 'required');
        $this->form_validation->set_rules('waReviewSurveyAgent', 'Agent Name', 'required|trim');
        $this->form_validation->set_rules('waReviewSurveyPhone', 'Customer Phone', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/navbar', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('voice/wa-review-survey', $data);
            $this->load->view('templates/footer');
        } else {
            $newData = [
                'period'          => date("Y-m-01", strtotime($this->input->post('waReviewSurveyPeriod'))),
                'datetime'        => $this->input->post('waReviewSurveyConversationDate'),
                'agent'           => $this->input->post('waReviewSurveyAgent'),
                'ticket_number'   => $this->input->post('waReviewSurveyTicket') ?: NULL,
                'system_code'     => $this->input->post('waReviewSurveySystemCode') ?: NULL,
                'customer_phone'  => $this->input->post('waReviewSurveyPhone'),
                'score_response'  => $this->input->post('waReviewSurveyResponse'),
                'response_remark' => $this->input->post('waReviewSurveyResponseRemark') ?: NULL,
                'score_accuracy'  => $this->input->post('waReviewSurveyAccuracy'),
                'accuracy_remark' => $this->input->post('waReviewSurveyAccuracyRemark') ?: NULL,
                'score_wording'   => $this->input->post('waReviewSurveyWording'),
                'wording_remark'  => $this->input->post('waReviewSurveyWordingRemark') ?: NULL,
                'remark'          => $this->input->post('waReviewSurveyRemark') ?: NULL,
                'saved_by'        => $this->session->userdata('user_id'),
                'saved_at'        => date("Y-m-d H:i:s"),
            ];

            $fileUpload = $_FILES['waReviewSurveyExcelFile'];
            $hasFile = ($fileUpload['size'] > 0);

            // --- MIMITIAN TRANSAKSI DB ---
            $this->db->trans_start();

            // 1. Tetep insert scoring heula pikeun meunangkeun ID utama
            $id = $this->voice->addNewWaReview($newData);

            $uploadSuccess = true;
            if ($hasFile && $id) {
                // 2. Insert detail chat tina Excel
                // Pastikeun fungsi waReviewUploadExcelDetail ngabalukarkeun return false/0 mun formatna gagal di-parse
                $uploadStatus = $this->waReviewUploadExcelDetail($fileUpload, $id);
                
                if ($uploadStatus <= 0) {
                    $uploadSuccess = false;
                    // Paksa DB pikeun rollback kulantaran prosés Excel gagal
                    $this->db->trans_status(FALSE); 
                }
            }

            // --- SELESAI TRANSAKSI DB ---
            $this->db->trans_complete();

            // Cek status transaksi
            if ($this->db->trans_status() === FALSE || !$uploadSuccess) {
                // Upami aya nu gagal, otomatis di-rollback ku CI3
                $this->session->set_flashdata('message', 'Gagal Disimpan!|error|Format Excel detail chat tidak sesuai!');
            } else {
                // Upami suksés kabéh
                if ($hasFile) {
                    $this->session->set_flashdata('message', 'Saved!|success|New WA review with chat raw saved!');
                } else {
                    $this->session->set_flashdata('message', 'Saved!|success|New WA review saved - Without chat raw!');
                }
            }

            // WAJIB REDIRECT boh suksés atanapi gagal pikeun nyegah double-post (F5)
            redirect('voice/wareviewform');
        }
    }

    // isi form review balasan WA
    public function wareviewedit($id)
    {
        check_access();
        $data['title'] = 'Edit WA Review';

        $data['waReviewById'] = $this->voice->getWaReviewById($id);
        $data['allActiveAgent'] = $this->voice->getAllActiveAgent();
        $data['waReviewCurrentMonthResult'] = $this->voice->getWaReviewByAgentByMonth($data['waReviewById']['agent'], $data['waReviewById']['period']);
        $data['waReviewCurrentMonthQty'] = $this->voice->getWAReviewNumberByAgentByPeriod($data['waReviewById']['agent'], $data['waReviewById']['period']);
        $data['scoreList'] = array_column($this->voice->getWaReviewScorelist(), 'score', 'level');

        $this->form_validation->set_rules('waReviewEditResponse', 'Responsiveness', 'required|trim');
        $this->form_validation->set_rules('waReviewEditAccuracy', 'Accuracy', 'required|trim');
        $this->form_validation->set_rules('waReviewEditWording', 'Wording', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('templates/navbar', $data);
            $this->load->view('templates/sidebar', $data);
            $this->load->view('voice/wa-review-edit', $data);
            $this->load->view('templates/footer');
        } else {
            $updateData = [
                'id' => $this->input->post('waReviewEditId'),
                'datetime' => $this->input->post('waReviewEditConversationDate') ?: NULL,
                'ticket_number' => $this->input->post('waReviewEditTicket') ?: NULL,
                'system_code' => $this->input->post('waReviewEditSystemCode') ?: NULL,
                'customer_phone' => $this->input->post('waReviewEditPhone'),
                'score_response' => $this->input->post('waReviewEditResponse'),
                'response_remark' => $this->input->post('waReviewEditResponseRemark') ?: NULL,
                'score_accuracy' => $this->input->post('waReviewEditAccuracy'),
                'accuracy_remark' => $this->input->post('waReviewEditAccuracyRemark') ?: NULL,
                'score_wording' => $this->input->post('waReviewEditWording'),
                'wording_remark' => $this->input->post('waReviewEditWordingRemark') ?: NULL,
                'remark' => $this->input->post('waReviewEditRemark') ?: NULL,
                'updated_by' => $this->session->userdata('user_id'),
                'updated_at' => date("Y-m-d H:i:s"),
            ];

            if ($this->voice->editWaReview($updateData) > 0 ) {
                $this->session->set_flashdata('message', 'Successly Updated!|success|WA review data updateed!');
                redirect('voice/wareviewlist');
            };
        }
    }

    public function waReviewCurrentMonthScore()
    {
        $result = $this->voice->getWaReviewByAgentByMonth($this->input->post('agent'), $this->input->post('period'));
        $maxScore = (int) $this->db->get_where('wa_review_score', ['level' => 'high'])->row_array()['score'];
        $data = [
            'averageScore' => number_format((($result['avg_score_response'] + $result['avg_score_accuracy'] + $result['avg_score_wording']) / (3 * $maxScore)) * 100, 1),
            'qty' => $result['qty']
        ];
        echo json_encode($data);
    }

    public function waReviewUploadExcelDetail($fileUpload, $id)
    {
        if (empty($fileUpload['name'])) {
            return 0;
        }

        // 1. Get file extension
        $extension = pathinfo($fileUpload['name'], PATHINFO_EXTENSION);

        if ($extension == 'csv') {
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Csv');
        } elseif ($extension == 'xlsx') {
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
        } else {
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xls');
        }

        // Supados PhpSpreadsheet kersa maca cell anu aya rumusna
        $reader->setReadDataOnly(false);

        // BUNGKUS PROSES MACA JEUNG PARSING FILE KUNA TRY-CATCH
        try {
            // Load file excel ti tmp (tiasa error upami file corrupt / ruksak)
            $spreadsheet = $reader->load($fileUpload['tmp_name']);
            $sheet = $spreadsheet->getActiveSheet();
            
            $highestRow = $sheet->getHighestRow();
            $dataUploaded = []; 
            
            date_default_timezone_set('Asia/Jakarta');

            // Looping ti baris 2 (sanggeus header) dugi ka baris pangtungtungna
            for ($rowNum = 2; $rowNum <= $highestRow; $rowNum++) {
                
                // Cokot nilai nilai tiap kolom
                // getCalculatedValue() tiasa ngalungkeun Exception upami rumusna error parah
                $valA = $sheet->getCell('A' . $rowNum)->getCalculatedValue();
                $valB = $sheet->getCell('B' . $rowNum)->getCalculatedValue();
                $valH = $sheet->getCell('H' . $rowNum)->getCalculatedValue();
                $valJ = $sheet->getCell('J' . $rowNum)->getCalculatedValue();

                // ==================================================================
                // PROSES SARINGAN (VALIDASI)
                // ==================================================================
                if (
                    empty($valA) || strpos(strval($valA), '#') === 0 || 
                    trim($valH) === '' || 
                    trim($valJ) === ''
                ) {
                    continue; // Luncat ka baris salajengna
                }
                // ==================================================================

                // Validasi tambahan: Pastikeun $valA mangrupikeun angka numerik (tanggal Excel)
                // Sangkan teu error pas dikirangan 25569
                if (!is_numeric($valA)) {
                    continue; 
                }

                // Prosés konversi tanggal Excel ka format DB MySQL
                $unix_date = ($valA - 25569) * 86400;
                $unix_date_wib = $unix_date - 25200; // Saluyukeun zona waktu WIB
                $dt = date("Y-m-d H:i:s", $unix_date_wib);

                $dataUploaded[] = [
                    'review_id'     => $id,
                    'sender'        => trim($valH),
                    'datetime'      => $dt,
                    'message'       => trim($valJ),
                    'response_time' => $valB
                ];
            }

            // Upami saatos disaring tétéla teu aya data anu lulus sensor
            if (empty($dataUploaded)) {
                return 0; 
            }

            // Upload ka database via model sacara borongan (Batch)
            if ($this->voice->performUploadWaRaw($dataUploaded) > 0) {
                return 1;
            } else {
                return 0;
            }

        } catch (\Throwable $e) {
            // TANGKAP ERROR (Boh error ti PhpSpreadsheet atanapi PHP System sapertos TypeError)
            // Opsional: Tiasa simpen log errorna kanggo debugging
            log_message('error', 'Error upload Excel WA Review: ' . $e->getMessage());
            
            // Mulangkeun 0 supados Controller utama terang ieu prosés GAGAL total
            return 0;
        }
    }

    public function wareviewdelete()
    {
        $reviewId = $this->input->post('id');
        echo json_encode($this->voice->deleteWaReviewById($reviewId));
    }

    public function wareviewdetailchat()
    {
        $reviewId = $this->input->post('id');
        echo json_encode($this->voice->getDetailWaById($reviewId));
    }

    // WA Review Summary to Excel
    public function wareviewtoexcel()
    {
        // 1. Ambil Data mentah detail ti DB
        $detail_data = $this->M_performance->get_detail_data(); 
        
        if (empty($detail_data)) {
            show_error("Data kosong, Mang. Teu tiasa di-export.");
            return;
        }

        // 2. Olah Data rakitan pikeun Table Summary All (Table 1) & Summary Agent (Table 2)
        $summary_agent = [];
        $summary_all = [
            'response' => ['good_cnt' => 0, 'improve_cnt' => 0, 'bad_cnt' => 0, 'total_score' => 0, 'count' => 0],
            'accuracy' => ['good_cnt' => 0, 'improve_cnt' => 0, 'bad_cnt' => 0, 'total_score' => 0, 'count' => 0],
            'wording'  => ['good_cnt' => 0, 'improve_cnt' => 0, 'bad_cnt' => 0, 'total_score' => 0, 'count' => 0],
        ];

        foreach ($detail_data as $row) {
            $agent = $row['agent'];
            if (!isset($summary_agent[$agent])) {
                $summary_agent[$agent] = [
                    'sample_qty' => 0,
                    'response_score_sum' => 0,
                    'accuracy_score_sum' => 0,
                    'wording_score_sum' => 0,
                ];
            }
            $summary_agent[$agent]['sample_qty']++;
            $summary_agent[$agent]['response_score_sum'] += $row['score_response'];
            $summary_agent[$agent]['accuracy_score_sum'] += $row['score_accuracy'];
            $summary_agent[$agent]['wording_score_sum'] += $row['score_wording'];

            // Mapping akumulasi data numerik ka Summary All
            $this->_count_summary_all($summary_all, 'response', $row['score_response']);
            $this->_count_summary_all($summary_all, 'accuracy', $row['score_accuracy']);
            $this->_count_summary_all($summary_all, 'wording', $row['score_wording']);
        }

        // 3. Inisialisasi Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setShowGridLines(true); // Pastikeun gridline tetep nembus katingali
        $sheet->setTitle('Performance Report');

        // Aturan Global Style Polos (Tanpa Fill)
        $fontHeader = ['name' => 'Calibri', 'bold' => true, 'color' => ['rgb' => '000000'], 'size' => 11];
        $fontSubHeader = ['name' => 'Calibri', 'bold' => true, 'color' => ['rgb' => '000000'], 'size' => 10];
        $thinBorder = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'A6A6A6'], // Warna border abu netral jiga bawaan Excel
                ],
            ],
        ];

        // ==========================================
        // TABEL 1: SUMMARY ALL
        // ==========================================
        $sheet->setCellValue('A1', 'SUMMARY ALL')->getStyle('A1')->getFont()->setSize(14)->setBold(true);
        $sheet->setCellValue('A3', 'Item')->getStyle('A3')->applyFromArray(['font' => $fontHeader]);
        $sheet->setCellValue('B3', 'Description')->getStyle('B3')->applyFromArray(['font' => $fontHeader]);
        $sheet->setCellValue('C3', 'Achievement')->getStyle('C3')->applyFromArray(['font' => $fontHeader]);
        $sheet->mergeCells('C3:E3');
        $sheet->setCellValue('F3', 'Overall')->getStyle('F3')->applyFromArray(['font' => $fontHeader]);
        $sheet->mergeCells('F3:G3');

        $sheet->fromArray(['', '', 'Good', 'Need improve', 'Bad', 'Result', 'Score'], NULL, 'A4');
        foreach(range('A','G') as $col) {
            $sheet->getStyle($col.'4')->applyFromArray(['font' => $fontSubHeader]);
            $sheet->getStyle($col.'3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($col.'4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        }

        $items_all = [
            'response' => ['Response', "Average response time between customer chat and agent's reply"],
            'accuracy' => ['Accuracy', "Accuracy of information delivered to customer"],
            'wording'  => ['Wording', "Clear sentences and unambiguous"]
        ];

        $curr_row = 5;
        $all_total_score_sum = 0;
        foreach ($items_all as $key => $meta) {
            $total_chat = $summary_all[$key]['count'] ?: 1;
            $p_good = number_format(($summary_all[$key]['good_cnt'] / $total_chat) * 100, 1) . "%";
            $p_improve = number_format(($summary_all[$key]['improve_cnt'] / $total_chat) * 100, 1) . "%";
            $p_bad = number_format(($summary_all[$key]['bad_cnt'] / $total_chat) * 100, 1) . "%";

            $comp_score = ($summary_all[$key]['total_score'] / ($total_chat * 5)) * 100;
            $all_total_score_sum += $comp_score;
            $comp_result = $comp_score >= 87 ? 'Good' : ($comp_score >= 70 ? 'Need improve' : 'Bad');

            $sheet->setCellValue('A'.$curr_row, $meta[0]);
            $sheet->setCellValue('B'.$curr_row, $meta[1]);
            $sheet->setCellValue('C'.$curr_row, "$p_good\n".$summary_all[$key]['good_cnt']." chats");
            $sheet->setCellValue('D'.$curr_row, "$p_improve\n".$summary_all[$key]['improve_cnt']." chat");
            $sheet->setCellValue('E'.$curr_row, "$p_bad\n".$summary_all[$key]['bad_cnt']." chats");
            $sheet->setCellValue('F'.$curr_row, $comp_result);
            $sheet->setCellValue('G'.$curr_row, number_format($comp_score, 1));

            $sheet->getStyle("A$curr_row:G$curr_row")->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle("C$curr_row:F$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle("A$curr_row:G$curr_row")->applyFromArray($thinBorder);
            $curr_row++;
        }

        // Total Row pikeun Summary All
        $sheet->setCellValue('A'.$curr_row, 'Total');
        $sheet->mergeCells("A$curr_row:E$curr_row");
        $sheet->getStyle("A$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        
        $final_score = $all_total_score_sum / 3;
        $final_res = $final_score >= 87 ? 'Good' : ($final_score >= 70 ? 'Need improve' : 'Bad');
        $sheet->setCellValue('F'.$curr_row, $final_res);
        $sheet->setCellValue('G'.$curr_row, number_format($final_score, 1));
        $sheet->getStyle("A$curr_row:G$curr_row")->getFont()->setBold(true);
        $sheet->getStyle("F$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("A$curr_row:G$curr_row")->applyFromArray($thinBorder);

        // ==========================================
        // TABEL 2: SUMMARY BY AGENT
        // ==========================================
        $curr_row += 3;
        $sheet->setCellValue('A'.$curr_row, 'SUMMARY BY AGENT')->getStyle('A'.$curr_row)->getFont()->setSize(14)->setBold(true);
        
        $curr_row += 2;
        $h1_agent = ['No', 'Agent', 'Sample Qty', 'Response', '', 'Accuracy', '', 'Writing', '', 'Total Score', 'Category'];
        $h2_agent = ['', '', '', 'Result', 'Score', 'Result', 'Score', 'Result', 'Score', '', ''];
        
        $sheet->fromArray($h1_agent, NULL, 'A'.$curr_row);
        $sheet->fromArray($h2_agent, NULL, 'A'.($curr_row+1));

        $sheet->mergeCells("A$curr_row:A".($curr_row+1));
        $sheet->mergeCells("B$curr_row:B".($curr_row+1));
        $sheet->mergeCells("C$curr_row:C".($curr_row+1));
        $sheet->mergeCells("D$curr_row:E$curr_row");
        $sheet->mergeCells("F$curr_row:G$curr_row");
        $sheet->mergeCells("H$curr_row:I$curr_row");
        $sheet->mergeCells("J$curr_row:J".($curr_row+1));
        $sheet->mergeCells("K$curr_row:K".($curr_row+1));

        for ($c = 1; $c <= 11; $c++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
            $sheet->getStyle($colLetter.$curr_row)->applyFromArray(['font' => $fontHeader]);
            $sheet->getStyle($colLetter.($curr_row+1))->applyFromArray(['font' => $fontHeader]);
            $sheet->getStyle($colLetter.$curr_row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($colLetter.($curr_row+1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        }

        $curr_row += 2;
        $no_ag = 1;
        foreach ($summary_agent as $agent_name => $vals) {
            $qty = $vals['sample_qty'];
            $avg_res = $vals['response_score_sum'] / $qty;
            $avg_acc = $vals['accuracy_score_sum'] / $qty;
            $avg_wrd = $vals['wording_score_sum'] / $qty;

            $res_cat = $avg_res > 4.5 ? 'Good' : ($avg_res >= 3 ? 'Need improve' : 'Bad');
            $acc_cat = $avg_acc > 4.5 ? 'Good' : ($avg_acc >= 3 ? 'Need improve' : 'Bad');
            $wrd_cat = $avg_wrd > 4.5 ? 'Good' : ($avg_wrd >= 3 ? 'Need improve' : 'Bad');

            $total_points = ($vals['response_score_sum'] + $vals['accuracy_score_sum'] + $vals['wording_score_sum']);
            $total_score_100 = ($total_points / ($qty * 15)) * 100;
            $final_agent_cat = $total_score_100 >= 87 ? 'Good' : ($total_score_100 >= 70 ? 'Need improve' : 'Bad');

            $sheet->setCellValue('A'.$curr_row, $no_ag++);
            $sheet->setCellValue('B'.$curr_row, $agent_name);
            $sheet->setCellValue('C'.$curr_row, $qty);
            $sheet->setCellValue('D'.$curr_row, $res_cat);
            $sheet->setCellValue('E'.$curr_row, number_format($avg_res, 1));
            $sheet->setCellValue('F'.$curr_row, $acc_cat);
            $sheet->setCellValue('G'.$curr_row, number_format($avg_acc, 1));
            $sheet->setCellValue('H'.$curr_row, $wrd_cat);
            $sheet->setCellValue('I'.$curr_row, number_format($avg_wrd, 1));
            $sheet->setCellValue('J'.$curr_row, number_format($total_score_100, 1));
            $sheet->setCellValue('K'.$curr_row, $final_agent_cat);

            $sheet->getStyle("A$curr_row:K$curr_row")->applyFromArray($thinBorder);
            $sheet->getStyle("A$curr_row:D$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("H$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("K$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            
            // Polos polos waé, ngan Category di-bold meh écés
            $sheet->getStyle("K$curr_row")->getFont()->setBold(true);

            $curr_row++;
        }

        // ==========================================
        // TABEL 3: DETAIL REVIEW BY AGENT
        // ==========================================
        $curr_row += 3;
        $sheet->setCellValue('A'.$curr_row, 'DETAIL REVIEW BY AGENT')->getStyle('A'.$curr_row)->getFont()->setSize(14)->setBold(true);
        
        $curr_row += 2;
        $h1_det = ["No", "Datetime", "Customer Phone", "System code", "Agent", "Response", "", "Accuracy", "", "Writing", "", "Total Point", "Score", "Remark"];
        $h2_det = ["", "", "", "", "", "Result", "Score", "Result", "Score", "Result", "Score", "", "", ""];
        
        $sheet->fromArray($h1_det, NULL, 'A'.$curr_row);
        $sheet->fromArray($h2_det, NULL, 'A'.($curr_row+1));

        $sheet->mergeCells("A$curr_row:A".($curr_row+1));
        $sheet->mergeCells("B$curr_row:B".($curr_row+1));
        $sheet->mergeCells("C$curr_row:C".($curr_row+1));
        $sheet->mergeCells("D$curr_row:D".($curr_row+1));
        $sheet->mergeCells("E$curr_row:E".($curr_row+1));
        $sheet->mergeCells("F$curr_row:G$curr_row");
        $sheet->mergeCells("H$curr_row:I$curr_row");
        $sheet->mergeCells("J$curr_row:K$curr_row");
        $sheet->mergeCells("L$curr_row:L".($curr_row+1));
        $sheet->mergeCells("M$curr_row:M".($curr_row+1));
        $sheet->mergeCells("N$curr_row:N".($curr_row+1));

        for ($c = 1; $c <= 14; $c++) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c);
            $sheet->getStyle($colLetter.$curr_row)->applyFromArray(['font' => $fontHeader]);
            $sheet->getStyle($colLetter.($curr_row+1))->applyFromArray(['font' => $fontHeader]);
            $sheet->getStyle($colLetter.$curr_row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
            $sheet->getStyle($colLetter.($curr_row+1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        }

        $curr_row += 2;
        $no_det = 1;
        foreach ($detail_data as $row) {
            $t_point = $row['score_response'] + $row['score_accuracy'] + $row['score_wording'];
            $pct_score = ($t_point / 15) * 100;

            $sheet->setCellValue('A'.$curr_row, $no_det++);
            $sheet->setCellValue('B'.$curr_row, $row['datetime']);
            $sheet->setCellValue('C'.$curr_row, $row['customer_phone']);
            $sheet->setCellValue('D'.$curr_row, $row['system_code']);
            $sheet->setCellValue('E'.$curr_row, $row['agent']);
            
            $sheet->setCellValue('F'.$curr_row, $this->_get_score_label($row['score_response']));
            $sheet->setCellValue('G'.$curr_row, $row['score_response']);
            
            $sheet->setCellValue('H'.$curr_row, $this->_get_score_label($row['score_accuracy']));
            $sheet->setCellValue('I'.$curr_row, $row['score_accuracy']);
            
            $sheet->setCellValue('J'.$curr_row, $this->_get_score_label($row['score_wording']));
            $sheet->setCellValue('K'.$curr_row, $row['score_wording']);
            
            $sheet->setCellValue('L'.$curr_row, $t_point);
            $sheet->setCellValue('M'.$curr_row, number_format($pct_score, 1));
            $sheet->setCellValue('N'.$curr_row, $row['remark']);

            $sheet->getStyle("A$curr_row:N$curr_row")->applyFromArray($thinBorder);
            $sheet->getStyle("A$curr_row:F$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("H$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("J$curr_row")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("M$curr_row")->getFont()->setBold(true);

            // Font tetep Beureum khusus numawi nilaina = 1 (Bad) saluyu indikator kanyamanan review
            foreach(['G', 'I', 'K'] as $score_col) {
                if ($sheet->getCell($score_col.$curr_row)->getValue() == 1) {
                    $sheet->getStyle($score_col.$curr_row)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0000'))->setBold(true);
                }
            }
            $curr_row++;
        }

        // Auto fitting kolom
        foreach (range('A', 'N') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->getColumnDimension('B')->setAutoSize(false)->setWidth(32); 

        // 4. Download Trigger
        $filename = 'WA_Review_period_'.date('Ymd_His').'.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'.$filename.'"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    private function _count_summary_all(&$summary_all, $key, $score) {
        $summary_all[$key]['count']++;
        $summary_all[$key]['total_score'] += $score;
        if ($score == 5) $summary_all[$key]['good_cnt']++;
        elseif ($score == 3) $summary_all[$key]['improve_cnt']++;
        elseif ($score == 1) $summary_all[$key]['bad_cnt']++;
    }

    private function _get_score_label($score) {
        if ($score == 5) return 'Good';
        if ($score == 3) return 'Need improve';
        return 'Bad';
    }
}
