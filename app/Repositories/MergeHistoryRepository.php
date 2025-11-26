<?php
namespace App\Repositories;

use App\Models\MergeHistory;

class MergeHistoryRepository
{
    public function create(array $data): MergeHistory
    {
        return MergeHistory::create($data);
    }
}
