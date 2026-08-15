<?php

namespace App\Services;

use App\Repositories\Contracts\ReviewRepositoryInterface;
 use Illuminate\Support\Facades\Auth;

class ReviewService
{
    public function __construct(
        protected ReviewRepositoryInterface $repository
    ) {}

    public function paginate($perPage = 10)
    {
        return $this->repository->paginate($perPage);
    }

    public function find($id)
    {
        return $this->repository->find($id);
    }

  
public function create(array $data)
{
    $userId = Auth::id();

    if (!$this->repository->hasPurchased(
        $userId,
        $data['product_id'],
        $data['order_id']
    )) {

        throw new \Exception(
            'You have not purchased this product.'
        );
    }

    if ($this->repository->hasReviewed(
        $userId,
        $data['product_id'],
        $data['order_id']
    )) {

        throw new \Exception(
            'You have already reviewed this product.'
        );
    }

    $data['user_id'] = $userId;

    return $this->repository->create($data);
}

    public function update($id,array $data)
    {
        return $this->repository->update($id,$data);
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
}