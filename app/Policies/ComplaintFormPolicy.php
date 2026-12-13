<?php
namespace App\Policies;
use App\Models\ComplaintForm;
use App\Models\User;
class ComplaintFormPolicy
{
    public function view(User $user, ComplaintForm $form): bool
    {
        return $user->isAdmin() || $form->created_by === $user->id || $form->received_by === $user->id;
    }
    public function update(User $user, ComplaintForm $form): bool
    {
        return $user->isAdmin() || ($form->created_by === $user->id && $form->status->value === 'draft');
    }
    public function print(User $user, ComplaintForm $form): bool
    {
        return $user->isAdmin() || $form->created_by === $user->id;
    }
}
