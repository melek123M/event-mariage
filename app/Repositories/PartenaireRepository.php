<?php

namespace App\Repositories;

use App\Models\Partenaire;
use App\Repositories\BaseRepository;

class PartenaireRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'user_id',
        'name',
        'last_name',
        'phone',
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return Partenaire::class;
    }
}
