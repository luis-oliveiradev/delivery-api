<?php

namespace App\Service;

class WebService
{
    public function welcome()
    {
        return [
            'success' => true,
            'message' => 'It works from Service',
            'data' => []
        ];
    }
}