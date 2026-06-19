<?php

Class ProductController {
    public function get_view($slug) {

        view('view-product', ['pageTitle' => $slug. ' id ' . APP_NAME]);
    }
}