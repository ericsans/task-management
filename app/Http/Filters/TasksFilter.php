<?php

namespace App\Http\Filters;

use Illuminate\Contracts\Database\Eloquent\Builder;

class TasksFilter extends Filter
{
    /**
     * Filter tasks by project id
     *
     * @param int $projectId The selected project id
     * @return Builder
     */
    public function projectId(int $projectId): Builder
    {
        return $this->builder->where('project_id', $projectId);
    }
}
