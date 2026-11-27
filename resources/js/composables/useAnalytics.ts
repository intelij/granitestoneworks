/**
 * Lightweight analytics event dispatcher.
 *
 * Events are forwarded to whichever providers are configured
 * (Google Analytics via gtag, Meta Pixel via fbq). Both are
 * loaded conditionally in the root template only when their
 * measurement IDs are set via environment variables.
 */
declare global {
    interface Window {
        gtag?: (...args: unknown[]) => void;
        fbq?: (...args: unknown[]) => void;
    }
}

export type AnalyticsEvent =
    | 'quote_form_start'
    | 'quote_submit'
    | 'whatsapp_click'
    | 'phone_click'
    | 'email_click'
    | 'portfolio_view'
    | 'contact_click';

export function trackEvent(
    event: AnalyticsEvent,
    params: Record<string, string | number | boolean> = {},
): void {
    if (typeof window === 'undefined') {
        return;
    }

    window.gtag?.('event', event, params);
    window.fbq?.('trackCustom', event, params);
}

export function useAnalytics() {
    return { trackEvent };
}
