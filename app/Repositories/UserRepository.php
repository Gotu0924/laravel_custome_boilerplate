<?php

namespace App\Repositories;

use App\Models\User;
use App\Traits\QueryGenerator;

/**
 * UserRepository
 *
 * This repository provides a base implementation for User data access.
 * You can override or extend this class to customize query logic or add new methods.
 */
class UserRepository
{
    use QueryGenerator;

    // The Category model instance.
    protected User $model;
    
    /**
     * Constructor.
     *
     * @param User $model The User model instance.
     * You can override this constructor in a child class if needed.
     */
    public function __construct(User $model)
    {
        $this->model = $model;
    }

   public function index($payload, array $searchable = [], $relation = [])
    {
        $status = isset($payload['status'])  
                  ? [$payload['status']] 
                  : [true, false];
        
        $roles = $payload['roles'] ?? [];
        
        $search = $payload['search'] ?? [];

        // $search = $this->ignoredSearchable($search, $searchable);
        
        $full_search = $payload['full_search'] ?? null;

        $take = $payload['show'] ?? 10;
        $page = $payload['page'] ?? 1;
        $skip = ($page > 1) ? ($take * ($page - 1)) : 0;
        $order = $payload['sort']['order'] ?? null;
        $sort = $payload['sort']['column'] ?? null;
        
        $selected_relation = collect($relation)->map(function($value, $index) {
                                return !empty($value)
                                    ? $index . ':' . implode(',', $value)
                                    : $index;
                            })
                            ->values()
                            ->toArray();

        $data = $this->model->with($selected_relation)
            ->whereIn('status', $status)
            ->when(!empty($roles), function($q) use($roles, $selected_relation){
                $q->where(function($q) use ($roles) {
                    $q->whereHas('roles', function($sub) use ($roles) {
                        $sub->whereIn('name', $roles);
                    });
                });
            })
            ->newQuery();
        
        
        $data->searchColumns($search);
        $data->fullSearch($full_search, $searchable);

        $total = $data->count();
        $list = $data->skip($skip)
                     ->take($take)
                     ->when(isset($payload['sort']), function($q) use($sort, $order){
                         $q->orderBy($sort, $order);
                     })
                     ->get()
                     ->map(function($q){
                        if(in_array('merchant', $q->roles->pluck('name')->toArray())){
                            if(!$q->stores){
                                $q->stores_user_id = null;
                                $q->stores_logo = null;
                                $q->stores_bank_id = null;
                                $q->stores_account_no = null;
                            }else{
                                $q->stores->logo = $q->stores->image;
                                unset($q->stores->image);
                            }
                        }
                        
                        $array = $q->toArray();

                        ksort($array);
                        return $array;
                     });
        
        
        return [
            'message' => 'These are the results.',
            'error' => null,
            'current_page' => $take > 0 ? intval($skip / $take) + 1 : 1,
            'from' => $skip + 1,
            'to' => min(($skip + $take), $total),
            'last_page' => ($take > 0) ? ceil($total / $take) : 1,
            'skip' => $skip,
            'take' => $take,
            'total' => $total,
            'body' => $list,
            'searchable' => $searchable
        ];
    }

    // You can override or add methods here to customize repository
}
