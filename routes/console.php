<?php

use App\Models\Album;
use App\Models\Concert;
use App\Models\KpopGroup;
use App\Models\Member;
use App\Models\Song;
use Illuminate\Support\Facades\Artisan;

Artisan::command('kpop:demo-queries', function (): void {
    $this->info('Consulta 1: grupos activos con agencia, ordenados por fecha de debut');
    $activeGroups = KpopGroup::query()
        ->with('agency')
        ->where('status', 'active')
        ->orderBy('debut_date')
        ->limit(5)
        ->get();

    $activeGroups->each(fn (KpopGroup $group) => $this->line(
        "{$group->name} - {$group->agency->name} - {$group->debut_date?->toDateString()}"
    ));

    $this->newLine();
    $this->info('Consulta 2: albumes con ventas fisicas altas y canciones title track');
    $albums = Album::query()
        ->where('physical_sales', '>=', 150000)
        ->whereHas('songs', fn ($query) => $query->where('is_title_track', true))
        ->withCount('songs')
        ->orderByDesc('physical_sales')
        ->limit(5)
        ->get();

    $albums->each(fn (Album $album) => $this->line(
        "{$album->title} - {$album->physical_sales} ventas - {$album->songs_count} canciones"
    ));

    $this->newLine();
    $this->info('Consulta 3: integrantes activos japoneses o tailandeses con grupos');
    $members = Member::query()
        ->where('is_active', true)
        ->whereIn('nationality', ['Japanese', 'Thai'])
        ->whereHas('groups')
        ->with('groups')
        ->orderBy('stage_name')
        ->limit(5)
        ->get();

    $members->each(fn (Member $member) => $this->line(
        "{$member->stage_name} - {$member->nationality} - ".$member->groups->pluck('name')->join(', ')
    ));

    $this->newLine();
    $this->info('Consulta 4: canciones title track con creditos de integrantes');
    $songs = Song::query()
        ->where('is_title_track', true)
        ->where('duration_seconds', '<=', 220)
        // Se usa eager loading porque por cada cancion se muestran album, grupo e integrantes.
        // Sin with(), Laravel ejecutaria consultas adicionales por cada fila y caeria en N+1.
        ->with(['album', 'group', 'members'])
        ->orderBy('duration_seconds')
        ->limit(5)
        ->get();

    $songs->each(fn (Song $song) => $this->line(
        "{$song->title} - {$song->group->name} - {$song->album->title} - creditos: ".
        $song->members->pluck('stage_name')->join(', ')
    ));

    $this->newLine();
    $this->info('Consulta 5: conciertos sold out con tour, grupo y setlist');
    $concerts = Concert::query()
        ->where('sold_out', true)
        ->where('country', '!=', 'South Korea')
        ->with(['tour.group', 'songs' => fn ($query) => $query->orderBy('concert_song.set_order')])
        ->orderByDesc('attendance')
        ->limit(5)
        ->get();

    $concerts->each(fn (Concert $concert) => $this->line(
        "{$concert->tour->group->name} - {$concert->city}, {$concert->country} - ".
        "{$concert->attendance} asistentes - setlist: ".$concert->songs->take(3)->pluck('title')->join(' | ')
    ));
})->purpose('Muestra 5 consultas Eloquent con relaciones, filtros, ordenamiento y eager loading.');
