<?php

namespace App\Services;

use App\Repositories\UserRepository;

class DashboardService
{
    protected UserRepository $userRepository;

    public function __construct
    (
        UserRepository $userRepository
    )
    {
        $this->userRepository = $userRepository;
    }

    public function getTotalCustomers()
    {
        $data = $this->userRepository->index([
            'search' => [
                ['key' =>'status', 'value'=>true],
            ],
            'roles' => ['customer'],
            'show'  => 0
        ]);

        return $data['total'];
    }

}