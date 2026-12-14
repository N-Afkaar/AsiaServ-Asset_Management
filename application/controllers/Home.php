<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    public function index()
    {
        header('Location: ' . $_SERVER['SCRIPT_NAME'] . '/auth/login');
        exit;
    }
}