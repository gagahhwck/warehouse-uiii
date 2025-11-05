<?php

namespace App\Providers;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
  /**
   * Register any application services.
   *
   * @return void
   */
  public function register()
  {
    //
  }

  /**
   * Bootstrap any application services.
   *
   * @return void
   */
  public function boot()
  {
    if (config('app.env') !== 'local') {
      URL::forceScheme('https');
    }

    Blade::if('permission', function ($permission) {
      $explode = explode('|', $permission);
      if (count($explode) > 1) {
        foreach ($explode as $value) {
          if (in_array($value, session('user')->permission_names)) {
            return true;
          }
        }
        return false;
      } else {
        return in_array($permission, session('user')->permission_names);
      }
    });

    Blade::if('role', function ($role) {
      $explode = explode('|', $role);
      if (count($explode) > 1) {
        foreach ($explode as $value) {
          if (in_array($value, session('user')->role_names)) {
            return true;
          }
        }
        return false;
      } else {
        return in_array($role, session('user')->role_names);
      }
    });

    Blade::directive('IDR', function ($expression) {
      return "Rp. <?php echo number_format($expression,0,',','.'); ?>";
    });

    Blade::directive('TOTAL', function ($expression) {
      return "<?php echo number_format($expression,0,',','.'); ?>";
    });

    Blade::directive('numbering', function ($expression, $loop) {
      return ($expression->current_page - 1) * $expression->per_page + $loop->index + 1;
    });
  }
}
