<?php
namespace App\Services\V1\Impls;
use Illuminate\Http\Request;
use App\Traits\Transaction;

abstract class BaseService{

    use Transaction;

    public function __construct(
        mixed $repo
    ){
        $this->repo = $repo;
    }

    public function create(Request $request){
        try {
            return $this->beginTransaction()
                    ->setRequest($request)
                    ->prepareModelData()
                    ->beforeSave()
                    ->saveModel()
                    ->afterSave()
                    ->handleRelation()
                    ->commit()
                    ->getResult();

        } catch (\Throwable $th) {
            $this->rollback();
            throw $th;
        }
    }

    public function update(Request $request, int $id){
        try {
            return $this->beginTransaction()
            ->setRequest($request)
            ->prepareModelData()
            ->beforeSave()
            ->saveModel($id)
            ->afterSave()
            ->handleRelation()
            ->commit()
            ->getResult();

        } catch (\Throwable $th) {
            $this->rollback();
            throw $th;
        }
    }

}

