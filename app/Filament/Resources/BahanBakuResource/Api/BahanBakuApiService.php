<?php
namespace App\Filament\Resources\BahanBakuResource\Api;

use Rupadana\ApiService\ApiService;
use App\Filament\Resources\BahanBakuResource;
use Illuminate\Routing\Router;


class BahanBakuApiService extends ApiService
{
    protected static string | null $resource = BahanBakuResource::class;

    public static function handlers() : array
    {
        return [
            Handlers\CreateHandler::class,
            Handlers\UpdateHandler::class,
            Handlers\DeleteHandler::class,
            Handlers\PaginationHandler::class,
            Handlers\DetailHandler::class
        ];

    }
}
