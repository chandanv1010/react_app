<?php
namespace App\Traits;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

trait Transaction {

    protected mixed $repo;
    protected ?Request $request;
    protected Array $payload;
    protected Model $model;


    public function setRequest(Request $request): self{
        $this->request = $request;
        return $this;
    }


    public function rollback(): void{
        DB::rollBack();
    }

    public function beginTransaction(): self {
        DB::beginTransaction();
        return $this;
    }

    public function prepareModelData(): self {
        $fillable = $this->repo->getFillable();
        $this->payload = $this->request->only($fillable);
        return $this;
    }

    public function beforeSave(): self {
        return $this;
    }

    public function saveModel(?int $id = null): self {
        $this->model = $id ? $this->repo->update($this->payload, $id) : $this->repo->create($this->payload);
        return $this;
    }

    public function afterSave(): self {
        return $this;
    }

    public function handleRelation(): self {
        return $this;
    }

    public function commit(): self {
        DB::commit();
        return $this;
    }

    public function getResult(): Model {
        return $this->model;
    }


}
