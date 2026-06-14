<?php

namespace App\Support;

class WaterAnalysisMetrics
{
    /**
     * labResults.ph — Good 6.5–8.5, Warning 5.5–6.4 or 8.6–9.5, Bad otherwise.
     */
    public static function phBand(float $v): string
    {
        if ($v < 5.5 || $v > 9.5) {
            return 'bad';
        }
        if ($v >= 6.5 && $v <= 8.5) {
            return 'good';
        }
        if (($v >= 5.5 && $v <= 6.4) || ($v >= 8.6 && $v <= 9.5)) {
            return 'warning';
        }

        return 'warning';
    }

    /** labResults.tds — Good 0–500, Warning &gt;500–1000, Bad &gt;1000. */
    public static function tdsBand(float $v): string
    {
        if ($v < 0) {
            return 'bad';
        }
        if ($v <= 500) {
            return 'good';
        }
        if ($v <= 1000) {
            return 'warning';
        }

        return 'bad';
    }

    /** labResults.turbidity (NTU) — Good 0–5, Warning &gt;5–10, Bad &gt;10. */
    public static function turbidityBand(float $v): string
    {
        if ($v < 0) {
            return 'bad';
        }
        if ($v <= 5) {
            return 'good';
        }
        if ($v <= 10) {
            return 'warning';
        }

        return 'bad';
    }

    /** labResults.temperature (°C) — Good 5–25, Warning 26–30, Bad &lt;5 or &gt;30. */
    public static function temperatureBand(float $v): string
    {
        if ($v < 5 || $v > 30) {
            return 'bad';
        }
        if ($v <= 25) {
            return 'good';
        }

        return 'warning';
    }

    /** labResults.uvIntensity — Bad ≤9, Warning 10–20, Good ≥21. */
    public static function uvIntensityBand(float $v): string
    {
        if ($v <= 9) {
            return 'bad';
        }
        if ($v <= 20) {
            return 'warning';
        }

        return 'good';
    }

    /** labResults.volumetricFlowRate (L/min) — Good 0.5–5, Warning &gt;5–10, Bad &lt;0.5 or &gt;10. */
    public static function volumetricFlowRateBand(float $v): string
    {
        if ($v < 0.5 || $v > 10) {
            return 'bad';
        }
        if ($v <= 5) {
            return 'good';
        }

        return 'warning';
    }

    public static function statusClass(string $band): string
    {
        return match ($band) {
            'good' => 'metric_status--good',
            'warning' => 'metric_status--warning',
            'bad' => 'metric_status--bad',
            default => 'metric_status--warning',
        };
    }

    public static function statusLabel(string $band): string
    {
        return match ($band) {
            'good' => 'Good',
            'warning' => 'Warning',
            'bad' => 'Bad',
            default => 'Warning',
        };
    }
}
