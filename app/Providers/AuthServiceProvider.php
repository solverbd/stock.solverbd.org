<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Contracts\Auth\Access\Gate as GateContract;
class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot(GateContract $gate)
    {
        $this->registerPolicies($gate);

        $gate->define('isAdmin', function($user){
            return $user->user_type == 'admin';
        });
    
        $gate->define('isUser', function($user){
            return $user->user_type == 'user';
        });

        $gate->define('isManager', function($user){
            return $user->user_type == 'manager';
        });
        
        $gate->define('isAccountant', function($user){
            return $user->user_type == 'accountant';
        });
        
        $gate->define('isManagement', function($user){
            return $user->user_type == 'management';
        });
        
        
        $gate->define('isSalesManager', function($user){
            return $user->user_type == 'sales_manager';
        });
        
        $gate->define('isSeniorManager', function($user){
            return $user->user_type == 'senior_manager';
        });
        
        $gate->define('isAppsUser', function($user){
            return $user->user_type == 'apps_user';
        });
        
        $gate->define('isUser2', function($user){
            return $user->user_type == 'user2';
        });
        $gate->define('isReportUser', function($user){
            return $user->user_type == 'report_user';
        });

    }
}
