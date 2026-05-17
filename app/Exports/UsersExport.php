<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromQuery, ShouldQueue, WithHeadings, WithMapping
{
    use Exportable;

    public function __construct(private readonly bool $redactPii = true)
    {
    }

    public function query()
    {
        return User::query()->orderBy('id');
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Email', 'Role', 'Subscription Tier', 'Email Verified At', 'Created At'];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $this->redactPii ? $this->redactEmail((string) $user->email) : $user->email,
            $user->role,
            $user->subscription_tier,
            optional($user->email_verified_at)?->toDateTimeString(),
            optional($user->created_at)?->toDateTimeString(),
        ];
    }

    private function redactEmail(string $email): string
    {
        return preg_replace('/(^.).*(@.*$)/', '$1***$2', $email) ?: '[redacted]';
    }
}
