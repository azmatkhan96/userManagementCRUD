<?php

namespace App\Services;

use App\DAO\UserDAO;
use App\BO\UserBO;
use Illuminate\Support\Facades\Cache;

class UserService
{
  protected $dao;
  protected $bo;

  public function __construct(UserDAO $dao, UserBO $bo)
  {
    $this->dao = $dao;
    $this->bo  = $bo;
  }

  public function createUser(array $data)
  {
    $data = $this->bo->prepareUserData($data);
    $user = $this->dao->create($data);
    Cache::forget("user_all"); // invalidate cache
    return $user;
  }

  public function updateUser(int $id, array $data)
  {
    $user = $this->dao->findById($id);
    if (!$user) return null;

    $data = $this->bo->prepareUserData($data);
    $user = $this->dao->update($user, $data);

    Cache::forget("user_{$id}");
    Cache::forget("user_all");

    return $user;
  }

  public function getUserById(int $id)
  {
    return Cache::remember("user_{$id}", 3600, function () use ($id) {
      return $this->dao->findById($id);
    });
  }

  public function getAllUsers()
  {
    return Cache::remember("user_all", 3600, function () {
      return $this->dao->all();
    });
  }

  public function deleteUser(int $id): bool
  {
    $user = $this->dao->findById($id);
    if (!$user) return false;

    $this->dao->delete($user);

    // Invalidate cache
    Cache::forget("user_{$id}");
    Cache::forget("user_all");

    return true;
  }
}
