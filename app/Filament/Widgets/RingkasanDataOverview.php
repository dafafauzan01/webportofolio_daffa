<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Contact;

class RingkasanDataOverview extends BaseWidget
{
    protected static ?string $pollingInterval = '5s';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Proyek / Portofolio', Project::count())
                ->description('Proyek yang berhasil diunggah')
                ->descriptionIcon('heroicon-m-squares-plus')
                ->color('success'),

            Stat::make('Keahlian / Skills', Skill::count())
                ->description('Total skill yang dikuasai')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('warning'),

            Stat::make('Pengalaman Kerja', Experience::count())
                ->description('Riwayat organisasi & kerja')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('info'),

            Stat::make('Hubungan Kontak', Contact::count())
                ->description('Sosial media yang aktif')
                ->descriptionIcon('heroicon-m-phone')
                ->color('primary'),
        ];
    }
}