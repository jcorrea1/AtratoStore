<?php

namespace Custom\Marketplace\Services;

use Custom\Marketplace\Models\Seller;
use Custom\Marketplace\Repositories\SellerRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SellerService
{
    public function __construct(protected SellerRepository $sellerRepo) {}

    /**
     * Registra un nuevo vendedor vinculado a un customer de Bagisto.
     */
    public function register(int $customerId, array $data): Seller
    {
        if ($this->sellerRepo->findByCustomerId($customerId)) {
            throw new \RuntimeException('Este usuario ya tiene una cuenta de vendedor.');
        }

        return $this->sellerRepo->create(array_merge($data, [
            'customer_id' => $customerId,
        ]));
    }

    /**
     * Actualiza perfil del vendedor, manejando uploads de logo/banner.
     */
    public function updateProfile(Seller $seller, array $data): Seller
    {
        if (isset($data['shop_logo']) && $data['shop_logo'] instanceof UploadedFile) {
            $this->deleteOldFile($seller->shop_logo);
            $data['shop_logo'] = $this->storeFile($data['shop_logo'], 'marketplace/logos');
        }

        if (isset($data['shop_banner']) && $data['shop_banner'] instanceof UploadedFile) {
            $this->deleteOldFile($seller->shop_banner);
            $data['shop_banner'] = $this->storeFile($data['shop_banner'], 'marketplace/banners');
        }

        return $this->sellerRepo->update($seller, $data);
    }

    private function storeFile(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, 'public');
    }

    private function deleteOldFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
