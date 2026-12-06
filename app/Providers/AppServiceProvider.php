<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Catch accidental N+1 lazy loading during local development and testing.
        Model::preventLazyLoading(! app()->isProduction());

        Gate::define('admin', fn (User $user): bool => (bool) $user->is_admin);

        Gate::define('manage-product', fn (User $user, Product $product): bool => $user->is_admin || $product->user_id === $user->id);

        Gate::define('manage-order', fn (User $user, Order $order): bool => $user->is_admin || $order->user_id === $user->id);
    }
}
