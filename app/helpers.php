<?php

use App\Services\IdEncryptionHelper;
use Inertia\Inertia;

if (!function_exists('encrypt_id')) {
    /**
     * Encrypt an integer ID to an obfuscated UUID-like string.
     */
    function encrypt_id(mixed $id): string
    {
        return IdEncryptionHelper::encrypt($id);
    }
}

if (!function_exists('decrypt_id')) {
    /**
     * Decrypt an obfuscated UUID-like string back to its integer ID.
     */
    function decrypt_id(mixed $value): mixed
    {
        return IdEncryptionHelper::decrypt($value);
    }
}

if (!function_exists('inertia_view')) {
    /**
     * Render any application view as an Inertia + ReactJS page component.
     * Extracts only the inner content section so the React layout (SuperLayout,
     * CustomerLayout, PublicLayout, AuthLayout, AdminLayout, PrintLayout) wraps it
     * and keeps PHP memory usage minimal.
     */
    function inertia_view(string $viewName, array $data = [], ?string $component = null): \Inertia\Response
    {
        $title = $data['title'] ?? 'CSS Depo & Warehouse Management';

        // Determine layout type from view namespace
        if (str_ends_with($viewName, '_print')) {
            $layoutType = 'print';
        } elseif (str_starts_with($viewName, 'super.')) {
            $layoutType = 'super';
        } elseif (str_starts_with($viewName, 'customer.')) {
            $layoutType = 'customer';
        } elseif (str_starts_with($viewName, 'auth.')) {
            $layoutType = 'auth';
        } elseif (str_starts_with($viewName, 'admin.')) {
            $layoutType = 'admin';
        } else {
            $layoutType = 'public';
        }

        // Convert dot view name to React component path (e.g. super.finance.invoices -> Super/Finance/Invoices)
        if (!$component) {
            $segments = explode('.', $viewName);
            if ($layoutType === 'public' && $segments[0] !== 'home') {
                array_unshift($segments, 'public');
            } elseif ($segments[0] === 'home') {
                $segments[0] = 'public';
            }
            $component = implode('/', array_map(
                fn (string $seg) => str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $seg))),
                $segments
            ));
        }

        $viewData = array_merge([
            'errors' => session('errors') ?: new \Illuminate\Support\ViewErrorBag(),
        ], $data, ['__inertia_partial' => true]);

        $html = view($viewName, $viewData)->render();

        // If standalone HTML print document (has <!DOCTYPE or <body), extract styles + body content
        if (stripos($html, '<body') !== false) {
            $styles = '';
            if (preg_match_all('/<style\b[^>]*>.*?<\/style>/is', $html, $styleMatches)) {
                $styles = implode("\n", $styleMatches[0]);
            }
            if (preg_match('/<body\b[^>]*>(.*?)<\/body>/is', $html, $bodyMatch)) {
                $html = $styles . "\n" . $bodyMatch[1];
            }
        }

        return Inertia::render($component, [
            'title' => $title,
            'viewName' => $viewName,
            'layoutType' => $layoutType,
            'htmlContent' => $html,
        ]);
    }
}
