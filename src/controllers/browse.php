<?php

class BrowseController
{
    public function get_index()
    {
                view('browse', ['pageTitle' => 'cari di ' . APP_NAME]);

    }
}