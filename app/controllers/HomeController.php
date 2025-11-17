<?php
class HomeController extends Controller{public function index(){$data=['titulo'=>'Inicio'];$this->view('home/index',$data);}}