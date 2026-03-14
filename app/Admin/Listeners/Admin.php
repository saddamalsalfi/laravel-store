<?php

namespace App\Admin\Listeners;

class Admin
{
    /**
     * Send mail on updating password.
     *
     * @param  \App\User\Models\Admin  $admin
     * @return void
     */
    public function afterPasswordUpdated($admin) {}
}
