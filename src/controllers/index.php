<?php

class IndexController
{
    private ProductModel $product;

    public function __construct()
    {
        $this->product = new ProductModel();
    }

    public function get_index()
    {
        $result = $this->product->getAllPaginated(1, 5);
        view('home', [
            'pageTitle' =>  APP_NAME,
            'products'  => $result['data'],
        ]);
    }
}
