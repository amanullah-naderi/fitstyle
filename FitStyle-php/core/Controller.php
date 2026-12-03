<?php
/*
FitStyle
*/
namespace app\core;

class Controller
{
    protected Model $_model;
    protected View $_view;
    protected string $_actionName;
    public function __construct($db)
    {
        $this->_model = new Model($db);
        $this->_view = new View();
        $this->_actionName = '';
    }
}
//