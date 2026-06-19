<?php

class IndexController
{
    public function get_index()
    {
        view('home', ['pageTitle' =>  APP_NAME]);
    }
}
