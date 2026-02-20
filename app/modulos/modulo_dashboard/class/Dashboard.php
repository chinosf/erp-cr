<?php
/**
 * Dashboard Controller
 */

class Dashboard extends Controller {

    public function __construct() {
        parent::__construct();
    }

    public function index() {
        $this->render('modulo_dashboard/tpl/index');
    }
}