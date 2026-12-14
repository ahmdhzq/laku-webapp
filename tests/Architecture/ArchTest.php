<?php

arch('controller tidak memakai DB:: langsung')
    ->expect('App\Http\Controllers')
    ->not->toUse(['Illuminate\Support\Facades\DB', 'DB']);

arch('Actions hanya dipanggil dari controller atau command')
    ->expect('App\Actions')
    ->toOnlyBeUsedIn(['App\Actions', 'App\Http\Controllers', 'App\Console\Commands']);

arch('tidak ada sisa debugging')
    ->expect(['dd', 'dump', 'var_dump', 'ray'])
    ->not->toBeUsed();
