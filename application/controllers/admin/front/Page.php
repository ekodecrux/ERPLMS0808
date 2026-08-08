<?php

if (!defined('BASEPATH')) {
    exit('No direct script access allowed');
}

class Page extends Admin_Controller
{

    public function __construct()
    {
        parent::__construct();
        $config = array(
            'field' => 'slug',
            'title' => 'title',
            'table' => 'front_cms_pages',
            'id'    => 'id',
        );
        $this->load->library('slug', $config);
        $this->load->config('ci-blog');
        $this->load->library('imageResize');
    }

    public function index()
    {
        if (!$this->rbac->hasPrivilege('pages', 'can_view')) {
            access_denied();
        }
        $data = array();
        $this->session->set_userdata('top_menu', 'Front CMS');
        $this->session->set_userdata('sub_menu', 'admin/front/page');
        $listPages = $this->cms_page_model->get();

        $data['listPages'] = $listPages;
        $this->load->view('layout/header');
        $this->load->view('admin/front/pages/index', $data);
        $this->load->view('layout/footer');
    }

    public function create()
    {
        if (!$this->rbac->hasPrivilege('pages', 'can_add')) {
            access_denied();
        }
        $data['title']      = 'Add Book';
        $data['title_list'] = 'Book Details';
        $this->session->set_userdata('top_menu', 'Front CMS');
        $this->session->set_userdata('sub_menu', 'admin/front/page');
        $data['category'] = $this->customlib->getPageContentCategory();
        $this->form_validation->set_rules('title', $this->lang->line('title'), 'trim|required|xss_clean');
        $this->form_validation->set_rules('description', $this->lang->line('description'), 'trim|required');

        if ($this->form_validation->run() == false) {
            $this->load->view('layout/header');
            $this->load->view('admin/front/pages/create', $data);
            $this->load->view('layout/footer');
        } else {
            $category = $this->input->post('content_category');
            if (isset($category)) {
                $contents_category = $category;
            } else {
                $contents_category = "";
            }

            $data = array(
                'title'            => $this->input->post('title'),
                'description'      => htmlspecialchars_decode($this->input->post('description', false)),
                'home_section1_active'       => $this->input->post('home_section1_active'),
                'home_section1_title'       => $this->input->post('home_section1_title'),
                'home_section1_image'       => $this->input->post('home_section1_image'),
                'home_section1_pt1'       => $this->input->post('home_section1_pt1'),
                'home_section1_pt2'       => $this->input->post('home_section1_pt2'),
                'home_section1_pt3'       => $this->input->post('home_section1_pt3'),
                'home_section1_pt4'       => $this->input->post('home_section1_pt4'),
                'home_section2_active'       => $this->input->post('home_section2_active'),
                'home_section2_title'       => $this->input->post('home_section2_title'),
                'home_section2_description'       => $this->input->post('home_section2_description'),
                'home_section2_image'       => $this->input->post('home_section2_image'),
                'home_section2_pt1head'       => $this->input->post('home_section2_pt1head'),
                'home_section2_pt1desc'       => $this->input->post('home_section2_pt1desc'),
                'home_section2_pt2head'       => $this->input->post('home_section2_pt2head'),
                'home_section2_pt2desc'       => $this->input->post('home_section2_pt2desc'),
                'home_section2_pt3head'       => $this->input->post('home_section2_pt3head'),
                'home_section2_pt3desc'       => $this->input->post('home_section2_pt3desc'),
                'home_section2_pt4head'       => $this->input->post('home_section2_pt4head'),
                'home_section2_pt4desc'       => $this->input->post('home_section2_pt4desc'),
                'home_teachers_active'       => $this->input->post('home_teachers_active'),
                'events_active'       => $this->input->post('events_active'),
                'news_active'       => $this->input->post('news_active'),
                'gallery_active'       => $this->input->post('gallery_active'),
                'home_facilities_active'       => $this->input->post('home_facilities_active'),
                'home_facilities_title'       => $this->input->post('home_facilities_title'),
                'home_facilities_pt1head'       => $this->input->post('home_facilities_pt1head'),
                'home_facilities_pt1desc'       => $this->input->post('home_facilities_pt1desc'),
                'home_facilities_pt2head'       => $this->input->post('home_facilities_pt2head'),
                'home_facilities_pt2desc'       => $this->input->post('home_facilities_pt2desc'),
                'home_facilities_pt3head'       => $this->input->post('home_facilities_pt3head'),
                'home_facilities_pt3desc'       => $this->input->post('home_facilities_pt3desc'),
                'home_facilities_pt4head'       => $this->input->post('home_facilities_pt4head'),
                'home_facilities_pt4desc'       => $this->input->post('home_facilities_pt4desc'),
                'home_facilities_pt5head'       => $this->input->post('home_facilities_pt5head'),
                'home_facilities_pt5desc'       => $this->input->post('home_facilities_pt5desc'),
                'home_facilities_pt6head'       => $this->input->post('home_facilities_pt6head'),
                'home_facilities_pt6desc'       => $this->input->post('home_facilities_pt6desc'),
                'home_testimo_active'       => $this->input->post('home_testimo_active'),
                'home_testimo1_name'       => $this->input->post('home_testimo1_name'),
                'home_testimo1_title'       => $this->input->post('home_testimo1_title'),
                'home_testimo1_descri'       => $this->input->post('home_testimo1_descri'),
                'home_testimo2_name'       => $this->input->post('home_testimo2_name'),
                'home_testimo2_title'       => $this->input->post('home_testimo2_title'),
                'home_testimo2_descri'       => $this->input->post('home_testimo2_descri'),
                'home_testimo3_name'       => $this->input->post('home_testimo3_name'),
                'home_testimo3_title'       => $this->input->post('home_testimo3_title'),
                'home_testimo3_descri'       => $this->input->post('home_testimo3_descri'),
                'home_testimo1_pic'       => $this->input->post('home_testimo1_pic'),
                'home_testimo2_pic'       => $this->input->post('home_testimo2_pic'),
                'home_testimo3_pic'       => $this->input->post('home_testimo3_pic'),
                'teacher_name1'       => $this->input->post('teacher_name1'),
                'teacher_photo1'       => $this->input->post('teacher_photo1'),
                'teacher_subject1'       => $this->input->post('teacher_subject1'),
                'teacher_name2'       => $this->input->post('teacher_name2'),
                'teacher_photo2'       => $this->input->post('teacher_photo2'),
                'teacher_subject2'       => $this->input->post('teacher_subject2'),
                'teacher_name3'       => $this->input->post('teacher_name3'),
                'teacher_photo3'       => $this->input->post('teacher_photo3'),
                'teacher_subject3'       => $this->input->post('teacher_subject3'),
                'stats_active'       => $this->input->post('stats_active'),
                'stats1_title'       => $this->input->post('stats1_title'),
                'stats1_number'       => $this->input->post('stats1_number'),
                'stats2_title'       => $this->input->post('stats2_title'),
                'stats2_number'       => $this->input->post('stats2_number'),
                'stats3_title'       => $this->input->post('stats3_title'),
                'stats3_number'       => $this->input->post('stats3_number'),
                'stats4_title'       => $this->input->post('stats4_title'),
                'stats4_number'       => $this->input->post('stats4_number'),
                'about_section1_active'       => $this->input->post('about_section1_active'),
                'about_section1_title'       => $this->input->post('about_section1_title'),
                'about_section1_description'       => $this->input->post('about_section1_description'),
                'about_section1_image'       => $this->input->post('about_section1_image'),
                'about_section1_pt1'       => $this->input->post('about_section1_pt1'),
                'about_section1_pt2'       => $this->input->post('about_section1_pt2'),
                'about_section1_pt3'       => $this->input->post('about_section1_pt3'),
                'about_section1_pt4'       => $this->input->post('about_section1_pt4'),
                'about_section2_active'       => $this->input->post('about_section2_active'),
                'about_section2_title'       => $this->input->post('about_section2_title'),
                'about_section2_description'       => $this->input->post('about_section2_description'),
                'about_section2_image'       => $this->input->post('about_section2_image'),
                'dir_active'       => $this->input->post('dir_active'),
                'dir_title'       => $this->input->post('dir_title'),
                'dir_message'       => $this->input->post('dir_message'),
                'dir_name'       => $this->input->post('dir_name'),
                'dir_email'       => $this->input->post('dir_email'),
                'dir_photo'       => $this->input->post('dir_photo'),
                'timetable_active'       => $this->input->post('timetable_active'),
                'timetable'       => $this->input->post('timetable'),
                'footer_description'       => $this->input->post('footer_description'),
                'map_url'       => $this->input->post('map_url'),
                'meta_title'       => $this->input->post('meta_title'),
                'meta_keyword'     => $this->input->post('meta_keywords'),
                'feature_image'    => $this->input->post('image'),
                'feature_image2'    => $this->input->post('image2'),
                // 'publish' => $this->input->post('publish'),
                'type'             => 'page',
                'sidebar'          => $this->input->post('sidebar'),
                'meta_description' => $this->input->post('meta_description'),
            );
            $data['slug']     = $this->slug->create_uri($data);
            $data['url']      = $this->config->item('ci_front_page_url') . $data['slug'];
            $insert_id        = $this->cms_page_model->add($data);
            $content_category = $this->input->post('content_category');
            if (isset($content_category)) {
                if ($content_category != "standard") {
                    $contents   = array();
                    $contents[] = array('page_id' => $insert_id, 'content_type' => $content_category);
                    $insert_id  = $this->cms_page_content_model->batch_insert($contents);
                }
            }
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('success_message') . '</div>');
            redirect('admin/front/page');
        }
    }

    public function edit($slug)
    {
        if (!$this->rbac->hasPrivilege('pages', 'can_edit')) {
            access_denied();
        }
        $data['title']      = 'Edit Book';
        $data['title_list'] = 'Book Details';
        $this->session->set_userdata('top_menu', 'Front CMS');
        $this->session->set_userdata('sub_menu', 'admin/front/page');
        $result = $this->cms_page_model->getBySlug(urldecode($slug));

        if (empty($result['category_content'])) {
            $result['category_content'] = array('standard');
        }

        $data['category'] = $this->customlib->getPageContentCategory();
        $data['result']   = $result;
        $this->form_validation->set_rules('title', $this->lang->line('title'), 'trim|required|xss_clean');

        $this->form_validation->set_rules('description', $this->lang->line('description'), 'trim|required');

        if ($this->form_validation->run() == false) {
            $listbook         = $this->book_model->listbook();
            $data['listbook'] = $listbook;
            $this->load->view('layout/header');
            $this->load->view('admin/front/pages/edit', $data);
            $this->load->view('layout/footer');
        } else {
            $data = array(
                'id'               => $this->input->post('id'),
                'title'            => $this->input->post('title'),
                'description'      => htmlspecialchars_decode($this->input->post('description', false)),
                'home_section1_active'       => $this->input->post('home_section1_active'),
                'home_section1_title'       => $this->input->post('home_section1_title'),
                'home_section1_image'       => $this->input->post('home_section1_image'),
                'home_section1_pt1'       => $this->input->post('home_section1_pt1'),
                'home_section1_pt2'       => $this->input->post('home_section1_pt2'),
                'home_section1_pt3'       => $this->input->post('home_section1_pt3'),
                'home_section1_pt4'       => $this->input->post('home_section1_pt4'),
                'home_section2_active'       => $this->input->post('home_section2_active'),
                'home_section2_title'       => $this->input->post('home_section2_title'),
                'home_section2_description'       => $this->input->post('home_section2_description'),
                'home_section2_image'       => $this->input->post('home_section2_image'),
                'home_section2_pt1head'       => $this->input->post('home_section2_pt1head'),
                'home_section2_pt1desc'       => $this->input->post('home_section2_pt1desc'),
                'home_section2_pt2head'       => $this->input->post('home_section2_pt2head'),
                'home_section2_pt2desc'       => $this->input->post('home_section2_pt2desc'),
                'home_section2_pt3head'       => $this->input->post('home_section2_pt3head'),
                'home_section2_pt3desc'       => $this->input->post('home_section2_pt3desc'),
                'home_section2_pt4head'       => $this->input->post('home_section2_pt4head'),
                'home_section2_pt4desc'       => $this->input->post('home_section2_pt4desc'),
                'home_teachers_active'       => $this->input->post('home_teachers_active'),
                'events_active'       => $this->input->post('events_active'),
                'news_active'       => $this->input->post('news_active'),
                'gallery_active'       => $this->input->post('gallery_active'),
                'home_facilities_active'       => $this->input->post('home_facilities_active'),
                'home_facilities_title'       => $this->input->post('home_facilities_title'),
                'home_facilities_pt1head'       => $this->input->post('home_facilities_pt1head'),
                'home_facilities_pt1desc'       => $this->input->post('home_facilities_pt1desc'),
                'home_facilities_pt2head'       => $this->input->post('home_facilities_pt2head'),
                'home_facilities_pt2desc'       => $this->input->post('home_facilities_pt2desc'),
                'home_facilities_pt3head'       => $this->input->post('home_facilities_pt3head'),
                'home_facilities_pt3desc'       => $this->input->post('home_facilities_pt3desc'),
                'home_facilities_pt4head'       => $this->input->post('home_facilities_pt4head'),
                'home_facilities_pt4desc'       => $this->input->post('home_facilities_pt4desc'),
                'home_facilities_pt5head'       => $this->input->post('home_facilities_pt5head'),
                'home_facilities_pt5desc'       => $this->input->post('home_facilities_pt5desc'),
                'home_facilities_pt6head'       => $this->input->post('home_facilities_pt6head'),
                'home_facilities_pt6desc'       => $this->input->post('home_facilities_pt6desc'),
                'home_testimo_active'       => $this->input->post('home_testimo_active'),
                'home_testimo1_name'       => $this->input->post('home_testimo1_name'),
                'home_testimo1_title'       => $this->input->post('home_testimo1_title'),
                'home_testimo1_descri'       => $this->input->post('home_testimo1_descri'),
                'home_testimo2_name'       => $this->input->post('home_testimo2_name'),
                'home_testimo2_title'       => $this->input->post('home_testimo2_title'),
                'home_testimo2_descri'       => $this->input->post('home_testimo2_descri'),
                'home_testimo3_name'       => $this->input->post('home_testimo3_name'),
                'home_testimo3_title'       => $this->input->post('home_testimo3_title'),
                'home_testimo3_descri'       => $this->input->post('home_testimo3_descri'),
                'home_testimo1_pic'       => $this->input->post('home_testimo1_pic'),
                'home_testimo2_pic'       => $this->input->post('home_testimo2_pic'),
                'home_testimo3_pic'       => $this->input->post('home_testimo3_pic'),
                'teacher_name1'       => $this->input->post('teacher_name1'),
                'teacher_photo1'       => $this->input->post('teacher_photo1'),
                'teacher_subject1'       => $this->input->post('teacher_subject1'),
                'teacher_name2'       => $this->input->post('teacher_name2'),
                'teacher_photo2'       => $this->input->post('teacher_photo2'),
                'teacher_subject2'       => $this->input->post('teacher_subject2'),
                'teacher_name3'       => $this->input->post('teacher_name3'),
                'teacher_photo3'       => $this->input->post('teacher_photo3'),
                'teacher_subject3'       => $this->input->post('teacher_subject3'),
                'stats_active'       => $this->input->post('stats_active'),
                'stats1_title'       => $this->input->post('stats1_title'),
                'stats1_number'       => $this->input->post('stats1_number'),
                'stats2_title'       => $this->input->post('stats2_title'),
                'stats2_number'       => $this->input->post('stats2_number'),
                'stats3_title'       => $this->input->post('stats3_title'),
                'stats3_number'       => $this->input->post('stats3_number'),
                'stats4_title'       => $this->input->post('stats4_title'),
                'stats4_number'       => $this->input->post('stats4_number'),
                'about_section1_active'       => $this->input->post('about_section1_active'),
                'about_section1_title'       => $this->input->post('about_section1_title'),
                'about_section1_description'       => $this->input->post('about_section1_description'),
                'about_section1_image'       => $this->input->post('about_section1_image'),
                'about_section1_pt1'       => $this->input->post('about_section1_pt1'),
                'about_section1_pt2'       => $this->input->post('about_section1_pt2'),
                'about_section1_pt3'       => $this->input->post('about_section1_pt3'),
                'about_section1_pt4'       => $this->input->post('about_section1_pt4'),
                'about_section2_active'       => $this->input->post('about_section2_active'),
                'about_section2_title'       => $this->input->post('about_section2_title'),
                'about_section2_description'       => $this->input->post('about_section2_description'),
                'about_section2_image'       => $this->input->post('about_section2_image'),
                'dir_active'       => $this->input->post('dir_active'),
                'dir_title'       => $this->input->post('dir_title'),
                'dir_message'       => $this->input->post('dir_message'),
                'dir_name'       => $this->input->post('dir_name'),
                'dir_email'       => $this->input->post('dir_email'),
                'dir_photo'       => $this->input->post('dir_photo'),
                'timetable_active'       => $this->input->post('timetable_active'),
                'timetable'       => $this->input->post('timetable'),
                'footer_description'       => $this->input->post('footer_description'),
                'map_url'       => $this->input->post('map_url'),
                'meta_title'       => $this->input->post('meta_title'),
                'meta_keyword'     => $this->input->post('meta_keywords'),
                'feature_image'    => $this->input->post('image'),
                'feature_image2'    => $this->input->post('image2'),
                'sidebar'          => $this->input->post('sidebar'),
                'meta_description' => $this->input->post('meta_description'),
            );

            $content_category = $this->input->post('content_category');

            if (isset($content_category)) {
                if ($content_category != "standard") {
                    $contents  = array('page_id' => $this->input->post('id'), 'content_type' => $content_category);
                    $insert_id = $this->cms_page_content_model->insertOrUpdate($contents);
                } else {
                    $insert_id = $this->cms_page_content_model->deleteByPageID($this->input->post('id'));
                }
            }
            $data['slug'] = $this->slug->create_uri($data, $this->input->post('id'));
            $data['url']  = $this->config->item('ci_front_page_url') . $data['slug'];
            $this->cms_page_model->add($data);
            $this->session->set_flashdata('msg', '<div class="alert alert-success text-left">' . $this->lang->line('update_message') . '</div>');
            redirect('admin/front/page');
        }
    }

    public function delete($slug)
    {
        if (!$this->rbac->hasPrivilege('pages', 'can_delete')) {
            access_denied();
        }
        $data['title'] = 'Fees Master List';
        $this->cms_page_model->removeBySlug(urldecode($slug));
        redirect('admin/front/page');
    }

}
