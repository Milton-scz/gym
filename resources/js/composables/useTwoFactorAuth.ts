import { computed, ref } from 'vue';

/**
 * Helper function to fetch JSON from an API endpoint
 */
const fetchJson = async <T>(url: string): Promise<T> => {
    const response = await fetch(url, {
        headers: { Accept: 'application/json' },
    });

    if (!response.ok) {
        throw new Error(`Failed to fetch: ${response.status}`);
    }

    return response.json();
};

// Reactive state
const errors = ref<string[]>([]);
const manualSetupKey = ref<string | null>(null);
const qrCodeSvg = ref<string | null>(null);
const recoveryCodesList = ref<string[]>([]);

// Derived state
const hasSetupData = computed<boolean>(() => {
    return qrCodeSvg.value !== null && manualSetupKey.value !== null;
});

/**
 * Composable for managing Two-Factor Authentication
 */
export const useTwoFactorAuth = () => {
    /**
     * Fetch the QR code SVG from the backend
     */
    const fetchQrCode = async (): Promise<void> => {
        try {
            const { svg } = await fetchJson<{ svg: string }>(
                '/two-factor-qr-code'
            );
            qrCodeSvg.value = svg;
        } catch {
            errors.value.push('Failed to fetch QR code');
            qrCodeSvg.value = null;
        }
    };

    /**
     * Fetch the manual setup key (secret key)
     */
    const fetchSetupKey = async (): Promise<void> => {
        try {
            const { secretKey } = await fetchJson<{ secretKey: string }>(
                '/two-factor-secret-key'
            );
            manualSetupKey.value = secretKey;
        } catch {
            errors.value.push('Failed to fetch a setup key');
            manualSetupKey.value = null;
        }
    };

    /**
     * Fetch recovery codes
     */
    const fetchRecoveryCodes = async (): Promise<void> => {
        try {
            clearErrors();
            recoveryCodesList.value = await fetchJson<string[]>(
                '/two-factor-recovery-codes'
            );
        } catch {
            errors.value.push('Failed to fetch recovery codes');
            recoveryCodesList.value = [];
        }
    };

    /**
     * Fetch both QR code and secret key in parallel
     */
    const fetchSetupData = async (): Promise<void> => {
        try {
            clearErrors();
            await Promise.all([fetchQrCode(), fetchSetupKey()]);
        } catch {
            qrCodeSvg.value = null;
            manualSetupKey.value = null;
        }
    };

    /**
     * Clear QR code and manual setup key
     */
    const clearSetupData = (): void => {
        manualSetupKey.value = null;
        qrCodeSvg.value = null;
        clearErrors();
    };

    /**
     * Clear all errors
     */
    const clearErrors = (): void => {
        errors.value = [];
    };

    /**
     * Clear all 2FA-related state
     */
    const clearTwoFactorAuthData = (): void => {
        clearSetupData();
        clearErrors();
        recoveryCodesList.value = [];
    };

    return {
        qrCodeSvg,
        manualSetupKey,
        recoveryCodesList,
        errors,
        hasSetupData,
        clearSetupData,
        clearErrors,
        clearTwoFactorAuthData,
        fetchQrCode,
        fetchSetupKey,
        fetchSetupData,
        fetchRecoveryCodes,
    };
};
