<?php
namespace HyvaAssignment\ElectronicsProductPage\ViewModel;
use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Framework\View\Asset\Repository as AssetRepository;

class ProductData implements ArgumentInterface
{   
    protected $assetRepository;
    public function __construct(AssetRepository $assetRepository) {
        $this->assetRepository = $assetRepository;
    }
    public function getProductData() : array
    {
        $imageUrl = $this->assetRepository->getUrl('HyvaAssignment_ElectronicsProductPage::images/samsung_mobile.png');

        return [
            'name' => 'Samsung Galaxy A23 64GB - Black',
            'sku' => '1MM10010010416BLK',
            'price' => '599.00 QAR',
            'image_url' => $imageUrl,
            'stock_status' => 'In Stock',
            'is_wishlist' => false,
            // NEW: Bullet points for short description
            'short_features' => [
                '6.6 inches, 104.9 cm2',
                'Android',
                '64 GB',
                '50 MP Wide | 5 MP Ultrawide Camera'
            ],
            // NEW: Data for the "More Information" table
            'attributes' => [
                'Barcode' => '8806094271782',
                'Product Types' => 'ANDROID',
                'Brand' => 'Samsung',
                'Model' => '6626227400',
                'Color' => 'Black',
                'Network Technology' => 'GSM, HSPA, LTE',
                'Connectivity' => 'SIM Card, Wi-Fi, Bluetooth, GPS, NFC, AUX',
                'Dimensions' => '164.5 x 76.9 x 8.4 mm',
                'Display Size' => '6.6 Inches, 104.9 cm2 (~83.0% screen-to-body ratio)',
                'Display Type' => 'PLS LCD'
            ]
        ];   
    }
}
