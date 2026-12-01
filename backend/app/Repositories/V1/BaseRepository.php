<?php
namespace App\Repositories\V1;
use Illuminate\Database\Eloquent\Model;

class BaseRepository {

    protected Model $model;

    public function __construct(
        Model $model
    ){
        $this->model = $model;
    }

    public function findById(int $id = 0): Model | null {
        return $this->model->find($id);
    }

    public function getFillable(): array{
        return $this->model->getFillable();
    }

    public function create(array $payload = []): Model | null {
        return $this->model->create($payload)->fresh();
    }

    public function update(array $payload = [], int $id){
        $model = $this->findById($id);
        $model->fill($payload);
        $model->save();
        $model->fresh();
        return $model;
    }

}
