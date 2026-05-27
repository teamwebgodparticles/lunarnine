<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{
	public function index()
	{
		$data['viewpage'] = 'home';
		$this->load->view('welcome_message', $data);
	}

	public function about()
	{
		$data['viewpage'] = 'about';
		$this->load->view('welcome_message', $data);
	}

	public function baskin_robbins()
	{
		$data['viewpage'] = 'baskin-robbins';
		$this->load->view('welcome_message', $data);
	}

	public function gallery()
	{
		$data['viewpage'] = 'gallery';
		$this->load->view('welcome_message', $data);
	}
	
	public function contact()
	{
		$data['viewpage'] = 'contact';
		$this->load->view('welcome_message', $data);
	}
	public function privacy_policy()
	{
	    $data['viewpage'] = 'privacy-policy';
	    $this->load->view('welcome_message', $data);
	}
}