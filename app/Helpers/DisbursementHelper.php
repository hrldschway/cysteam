<?php

namespace App\Helpers;

class DisbursementHelper
{
    /**
     * Check if enhanced disbursement feature is enabled
     */
    public static function isEnhancedEnabled(): bool
    {
        return config('disbursement.enabled', true);
    }

    /**
     * Check if upgrade banner should be shown
     */
    public static function shouldShowUpgradeBanner(): bool
    {
        return config('disbursement.show_upgrade_banner', true);
    }

    /**
     * Get partner search configuration
     */
    public static function getSearchConfig(): array
    {
        return config('disbursement.partner_search', [
            'debounce_delay' => 300,
            'max_results' => 15,
            'min_characters' => 1,
        ]);
    }

    /**
     * Get the appropriate disbursement create route
     */
    public static function getCreateRoute(): string
    {
        return self::isEnhancedEnabled() 
            ? route('disbursements.createLivewire')
            : route('disbursements.create');
    }

    /**
     * Format currency for display
     */
    public static function formatCurrency(float $amount): string
    {
        return '₱' . number_format($amount, 2);
    }

    /**
     * Check if feature is enabled
     */
    public static function isFeatureEnabled(string $feature): bool
    {
        return config("disbursement.features.{$feature}", false);
    }
}