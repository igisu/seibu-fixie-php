<?php

namespace App\Entities\Api;

use App\Entities\BaseEntity;
use DateTime;

class ApiWeekResource extends BaseEntity
{
   protected ?int $cd;
   protected ?string $name;
   protected ?array $resource_list;

   public function __construct(int $cd, string $name)
   {
      $this->cd = $cd;
      $this->name = $name;
      $this->resource_list = [];
   }

   public function setResource(ApiWeekAbility $data)
   {
      $this->resource_list[] = $data->toArray();
   }
}
