<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Magazine;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class MagazineController extends Controller
{
    public function index(Request $request)
    {
        Config::set('global.active_tab', 'magazine');
        apply_seo_meta(find_cms_page('magazine'), [
            'title' => 'Magazine',
        ]);
        apply_structured_data_for_magazine(url()->full(), 'Magazine');

        $magazineYears = magazineYears();
        $year = (int) $request->query('year');

        if (empty($magazineYears)) {
            return view('web.magazine', [
                'year' => null,
                'month' => null,
                'month_label' => null,
                'archive' => [],
                'empty_archive' => true,
            ]);
        }

        if ($year < 1) {
            return redirect()->route('magazine.index', ['year' => $magazineYears[0]]);
        }

        if (!in_array($year, $magazineYears, true)) {
            abort(404);
        }

        $month = (int) $request->query('month');
        $month = ($month >= 1 && $month <= 12) ? $month : null;

        if ($month !== null) {
            $availableMonths = array_keys(magazineMonthsForYear($year));
            if (!in_array($month, $availableMonths, true)) {
                abort(404);
            }
        }

        return view('web.magazine', [
            'year' => $year,
            'month' => $month,
            'month_label' => $month ? Carbon::create(null, $month, 1)->format('F') : null,
            'archive' => $this->buildArchive($year, $month),
            'empty_archive' => false,
        ]);
    }

    public function yearArchive(Request $request, $year)
    {
        return redirect()->route('magazine.index', ['year' => (int) $year]);
    }

    private function buildArchive(int $year, ?int $month = null): array
    {
        $magazines = Magazine::query()
            ->where('is_active', 1)
            ->whereYear('magazine_date', $year)
            ->when($month !== null, fn ($q) => $q->whereMonth('magazine_date', $month))
            ->orderBy('magazine_date', 'asc')
            ->orderByRaw("CASE WHEN title LIKE '% RE%' OR title LIKE '%RE %' THEN 1 ELSE 0 END")
            ->get();

        $grouped = [];
        foreach ($magazines as $magazine) {
            $month = (int) $magazine->magazine_date->format('n');
            if (!isset($grouped[$month])) {
                $grouped[$month] = [
                    'month' => $month,
                    'label' => Carbon::create(null, $month, 1)->format('F'),
                    'issues' => [],
                ];
            }
            $grouped[$month]['issues'][] = [
                'title' => $magazine->title,
                'pdf_url' => upload_asset('uploads/magazine/' . $magazine->pdf_file),
            ];
        }
        ksort($grouped);

        return array_values($grouped);
    }
}
