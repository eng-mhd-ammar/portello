<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Core\Concerns\BelongsToWorkspace;

abstract class WorkspaceOwnedModel extends Model
{
    use BelongsToWorkspace;
}
