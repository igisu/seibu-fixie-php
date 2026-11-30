<?php

namespace App\Entities\Api;

use App\Entities\BaseEntity;
use DateTime;


class ApiWeekAbility extends BaseEntity
{
   protected ?int $ability_cd;
   protected ?string $ability_name;
   protected int $require_resource = 0;
}
