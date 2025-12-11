<?php
// No namespace here, because this file is loaded via classmap
use App\Core\Controller;

class index_controller extends Controller
{
    function _get()
    {
        $data = [
            'pageTitle' => 'Taska with RouteOne!',
            'message' => 'The autoloading issue is now fixed with classmap.'
        ];
        $this->view('home.index', $data);
    }
}