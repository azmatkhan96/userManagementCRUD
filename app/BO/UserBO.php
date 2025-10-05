<?php

namespace App\BO;

use Illuminate\Support\Facades\Hash;

class UserBO
{
  public function prepareUserData(array $data): array
  {
    if (isset($data['password']) && $data['password']) {
      $data['password'] = Hash::make($data['password']);
    } else {
      unset($data['password']);
    }

    return $data;
  }
}
