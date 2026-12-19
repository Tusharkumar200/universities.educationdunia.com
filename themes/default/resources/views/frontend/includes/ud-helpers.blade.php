@php
    // Presentation-only helpers for the new theme (global functions, defined once).
    if (!function_exists('udGridCols')) {
        /** Map an admin column setting ("col-md-6", "col-md-4 col-sm-6", "blog_colum_2") to 1-4 grid columns */
        function udGridCols($setting)
        {
            $setting = (string) $setting;
            $cols = 1;
            if (preg_match('/blog_colum_(\d)/', $setting, $m)) {
                $cols = (int) $m[1];
            } elseif (preg_match_all('/col-(?:[a-z]{2}-)?(\d{1,2})/', $setting, $m) && count($m[1])) {
                $cols = (int) round(12 / max(1, (int) min($m[1])));
            }
            return min(4, max(1, $cols));
        }
    }
@endphp
