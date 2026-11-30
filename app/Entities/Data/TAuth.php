<?php


namespace App\Entities\Data;

use App\Entities\BaseEntity;

/**
 * スタッフマスタ
 * m_staff
 */
class TAuth extends BaseEntity
{
	protected string $auth_key;
	protected int $staff_no;
	protected ?string $ip_address;
	protected ?string $ua;
	protected string $auth_date;
	protected string $reauth_date;
}
