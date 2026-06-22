<?php

// user controller 
class MyController
{

    public function get_index()
    {
        view('my/profile', ['pageTitle' => 'profilku']);
    }
}
