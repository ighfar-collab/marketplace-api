<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Tambahkan ini
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Eloquent\CategoryRepository;
use App\Repositories\Contracts\BrandRepositoryInterface;
use App\Repositories\Eloquent\BrandRepository;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Eloquent\ProductRepository;
use App\Repositories\Contracts\ProductImageRepositoryInterface;
use App\Repositories\Eloquent\ProductImageRepository;
use App\Repositories\Contracts\CartRepositoryInterface;
use App\Repositories\Eloquent\CartRepository;
use App\Repositories\Contracts\CheckoutRepositoryInterface;
use App\Repositories\Eloquent\CheckoutRepository;
use App\Repositories\Contracts\WishlistRepositoryInterface;
use App\Repositories\Eloquent\WishlistRepository;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Eloquent\OrderRepository;
use App\Repositories\Contracts\OrderItemRepositoryInterface;
use App\Repositories\Eloquent\OrderItemRepository;
use App\Repositories\Contracts\ReviewRepositoryInterface;
use App\Repositories\Eloquent\ReviewRepository;
use App\Repositories\Contracts\AuthRepositoryInterface;
use App\Repositories\Eloquent\AuthRepository;

//use App\Repositories\Interfaces\AuthRepositoryInterface;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */public function register(): void
{
    $this->app->bind(
        CategoryRepositoryInterface::class,
        CategoryRepository::class
    );

     $this->app->bind(
        AuthRepositoryInterface::class,
        AuthRepository::class
    );
    $this->app->bind(
        BrandRepositoryInterface::class,
        BrandRepository::class
    );

    $this->app->bind(
        ProductRepositoryInterface::class,
        ProductRepository::class
    );
    $this->app->bind(
    ProductImageRepositoryInterface::class,
    ProductImageRepository::class
);
    $this->app->bind(
    CartRepositoryInterface::class,
    CartRepository::class
);


$this->app->bind(
    CheckoutRepositoryInterface::class,
    CheckoutRepository::class
);
 $this->app->bind(
        WishlistRepositoryInterface::class,
        WishlistRepository::class
    );
 $this->app->bind(
    OrderRepositoryInterface::class,
    OrderRepository::class
);


    $this->app->bind(
        OrderItemRepositoryInterface::class,
        OrderItemRepository::class
    );

$this->app->bind(
    ReviewRepositoryInterface::class,
    ReviewRepository::class
);
$this->app->bind(
        AuthRepositoryInterface::class,
        AuthRepository::class
    );
}
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}