<?php

namespace App\Models;

use App\Libraries\PromptRules;
use CodeIgniter\Model;

/**
 * Analítica Nivel 1: contadores diarios puramente agregados en servidor.
 * Sin cookies, sin identificadores individuales, sin direcciones IP ni eventos individuales.
 */
class DailyAnalyticsModel extends Model
{
    protected $table      = 'analytics_daily_stats';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    private const CATEGORIES = ['texto', 'imagen', 'video', 'audio', 'datos', 'codigo', 'proyecto'];

    public function recordPageview(string $path, string $device, string $referrerHost, string $utmSource, string $utmMedium, string $utmCampaign): void
    {
        $today = date('Y-m-d');
        $this->ensureDayRow($today);

        $pageCol = str_starts_with($path, '/app') ? 'pageviews_app' : 'pageviews_home';
        $devCol  = match ($device) {
            'mobile' => 'device_mobile',
            'tablet' => 'device_tablet',
            default  => 'device_desktop',
        };

        $this->db->table($this->table)
            ->set($pageCol, "{$pageCol} + 1", false)
            ->set($devCol, "{$devCol} + 1", false)
            ->where('stat_date', $today)
            ->update();

        $utmSrc  = self::sanitizeUtm($utmSource, 48);
        $utmMed  = self::sanitizeUtm($utmMedium, 48);
        $utmCamp = self::sanitizeUtm($utmCampaign, 64);
        $channel = self::classifyChannel($referrerHost, $utmSrc);

        $srcTable = $this->db->table('analytics_daily_sources');
        $existing = $srcTable->where([
            'stat_date'    => $today,
            'channel'      => $channel,
            'utm_source'   => $utmSrc,
            'utm_medium'   => $utmMed,
            'utm_campaign' => $utmCamp,
        ])->get()->getRowArray();

        if (is_array($existing)) {
            $srcTable->set('hits_count', 'hits_count + 1', false)
                ->where('id', $existing['id'])
                ->update();
        } else {
            $srcTable->insert([
                'stat_date'    => $today,
                'channel'      => $channel,
                'utm_source'   => $utmSrc,
                'utm_medium'   => $utmMed,
                'utm_campaign' => $utmCamp,
                'hits_count'   => 1,
            ]);
        }
    }

    public function recordGenerator(string $kind, ?string $category): void
    {
        $today = date('Y-m-d');
        $this->ensureDayRow($today);

        $builder = $this->db->table($this->table)->where('stat_date', $today);
        if ($kind === 'final') {
            $builder->set('prompts_total', 'prompts_total + 1', false);
            if ($category !== null) {
                $cat = in_array($category, self::CATEGORIES, true)
                    ? $category
                    : PromptRules::legacyCategory($category);
                if (in_array($cat, self::CATEGORIES, true)) {
                    $catCol = 'cat_' . $cat;
                    $builder->set($catCol, "{$catCol} + 1", false);
                }
            }
        } else {
            $builder->set('questions_total', 'questions_total + 1', false);
        }
        $builder->update();
    }

    public function recordRegistration(): void
    {
        $today = date('Y-m-d');
        $this->ensureDayRow($today);

        $this->db->table($this->table)
            ->set('registrations_total', 'registrations_total + 1', false)
            ->where('stat_date', $today)
            ->update();
    }

    public function summary(string $range = '30d'): array
    {
        $since = match ($range) {
            'today' => date('Y-m-d'),
            '7d'    => date('Y-m-d', time() - 7 * 86400),
            '30d'   => date('Y-m-d', time() - 30 * 86400),
            default => null,
        };

        $q = $this->db->table($this->table);
        if ($since !== null) {
            $q->where('stat_date >=', $since);
        }
        $rows = $q->orderBy('stat_date', 'DESC')->get()->getResultArray();

        $totals = [
            'pageviewsHome' => 0,
            'pageviewsApp'  => 0,
            'pageviewsAll'  => 0,
            'desktop'       => 0,
            'mobile'        => 0,
            'tablet'        => 0,
            'questions'     => 0,
            'prompts'       => 0,
            'registrations' => 0,
        ];
        $cats = array_fill_keys(self::CATEGORIES, 0);

        foreach ($rows as $r) {
            $totals['pageviewsHome'] += (int) $r['pageviews_home'];
            $totals['pageviewsApp']  += (int) $r['pageviews_app'];
            $totals['desktop']       += (int) $r['device_desktop'];
            $totals['mobile']        += (int) $r['device_mobile'];
            $totals['tablet']        += (int) $r['device_tablet'];
            $totals['questions']     += (int) $r['questions_total'];
            $totals['prompts']       += (int) $r['prompts_total'];
            $totals['registrations'] += (int) $r['registrations_total'];
            foreach (self::CATEGORIES as $c) {
                $cats[$c] += (int) $r['cat_' . $c];
            }
        }
        $totals['pageviewsAll'] = $totals['pageviewsHome'] + $totals['pageviewsApp'];
        arsort($cats);

        $srcQ = $this->db->table('analytics_daily_sources');
        if ($since !== null) {
            $srcQ->where('stat_date >=', $since);
        }
        $srcRows = $srcQ->get()->getResultArray();

        $channels  = [];
        $campaigns = [];
        foreach ($srcRows as $s) {
            $ch = (string) $s['channel'];
            $channels[$ch] = ($channels[$ch] ?? 0) + (int) $s['hits_count'];

            if ($s['utm_source'] !== '' || $s['utm_campaign'] !== '') {
                $key = $s['utm_source'] . '|' . $s['utm_medium'] . '|' . $s['utm_campaign'];
                if (! isset($campaigns[$key])) {
                    $campaigns[$key] = [
                        'utm_source'   => $s['utm_source'],
                        'utm_medium'   => $s['utm_medium'],
                        'utm_campaign' => $s['utm_campaign'],
                        'hits'         => 0,
                    ];
                }
                $campaigns[$key]['hits'] += (int) $s['hits_count'];
            }
        }
        arsort($channels);
        usort($campaigns, static fn (array $a, array $b): int => $b['hits'] <=> $a['hits']);

        return [
            'totals'     => $totals,
            'categories' => $cats,
            'channels'   => $channels,
            'campaigns'  => array_slice($campaigns, 0, 10),
        ];
    }

    /**
     * Serie diaria cronológica (ASC) para gráficos de evolución en el dashboard.
     *
     * @return list<array{date:string,pageviews:int,prompts:int,questions:int,registrations:int}>
     */
    public function dailySeries(string $range = '30d'): array
    {
        $since = match ($range) {
            'today' => date('Y-m-d'),
            '7d'    => date('Y-m-d', time() - 7 * 86400),
            '30d'   => date('Y-m-d', time() - 30 * 86400),
            default => null,
        };

        $q = $this->db->table($this->table);
        if ($since !== null) {
            $q->where('stat_date >=', $since);
        }
        $rows = $q->orderBy('stat_date', 'ASC')->get()->getResultArray();

        $series = [];
        foreach ($rows as $r) {
            $series[] = [
                'date'          => (string) $r['stat_date'],
                'pageviews'     => (int) $r['pageviews_home'] + (int) $r['pageviews_app'],
                'prompts'       => (int) $r['prompts_total'],
                'questions'     => (int) $r['questions_total'],
                'registrations' => (int) $r['registrations_total'],
            ];
        }

        return $series;
    }

    public static function sanitizeUtm(string $val, int $max): string
    {
        $v = mb_strtolower(trim($val));
        if ($v === '' || str_contains($v, '@') || strlen($v) > $max) {
            return '';
        }

        return preg_replace('/[^a-z0-9._-]/', '', $v) ?: '';
    }

    public static function classifyChannel(string $referrerHost, string $utmSource): string
    {
        $needle = strtolower($utmSource !== '' ? $utmSource : $referrerHost);
        if ($needle === '' || $needle === 'directo') {
            return 'directo';
        }
        if (str_contains($needle, 'linkedin')) {
            return 'LinkedIn';
        }
        if (str_contains($needle, 'reddit')) {
            return 'Reddit';
        }
        if (str_contains($needle, 'facebook') || str_contains($needle, 'fb.') || $needle === 'fb') {
            return 'Facebook';
        }
        if (str_contains($needle, 'twitter') || str_contains($needle, 't.co') || $needle === 'x' || str_contains($needle, 'x.com')) {
            return 'X / Twitter';
        }
        if (str_contains($needle, 'google') || str_contains($needle, 'bing') || str_contains($needle, 'duckduckgo')) {
            return 'Buscadores';
        }
        if ($referrerHost !== 'directo' && $referrerHost !== '') {
            return 'Webs externas';
        }

        return 'Otras redes';
    }

    private function ensureDayRow(string $date): void
    {
        $exists = $this->db->table($this->table)->where('stat_date', $date)->countAllResults() > 0;
        if (! $exists) {
            $this->db->table($this->table)->insert(['stat_date' => $date]);
        }
    }
}
